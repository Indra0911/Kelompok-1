<?php

namespace App\Http\Controllers\Admin;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // === Parameter filter ===
        $bulan       = $request->input('bulan', date('Y-m'));
        [$tahun, $bulanNumber] = explode('-', $bulan);

        $produkId    = $request->input('produk_id', '');
        $stokFilter  = $request->input('stok_filter', '');
        $startMonth  = $request->input('start_month', date('Y-m'));
        $endMonth    = $request->input('end_month', date('Y-m'));

        // Normalisasi rentang tanggal (awal–akhir bulan)
        $startDate = Carbon::createFromFormat('Y-m', $startMonth)->startOfMonth();
        $endDate   = Carbon::createFromFormat('Y-m', $endMonth)->endOfMonth();

        // === Statistik kecil (jumlah transaksi, bukan jumlah item) ===
        $totalProduk = Produk::count();
        $totalMasuk  = Transaksi::where('jenis_transaksi', Transaksi::JENIS_MASUK)
                          ->where('status', Transaksi::STATUS_DIKONFIRMASI)
                          ->count();
        $totalKeluar = Transaksi::where('jenis_transaksi', Transaksi::JENIS_KELUAR)
                          ->where('status', Transaksi::STATUS_DIKONFIRMASI)
                          ->count();

        // === Daftar produk untuk dropdown (selalu lengkap) ===
        $produkOptions = Produk::select('id','nama')->orderBy('nama')->get();

        // === Ambil produk + stok real-time (akumulasi sepanjang waktu) ===
        // stok_terbaru = total_masuk_terkonfirmasi - total_keluar_terkonfirmasi
        $produkList = Produk::withSum([
                'transaksi as total_masuk' => function ($q) {
                    $q->where('jenis_transaksi', Transaksi::JENIS_MASUK)
                      ->where('status', Transaksi::STATUS_DIKONFIRMASI);
                }
            ], 'jumlah')
            ->withSum([
                'transaksi as total_keluar' => function ($q) {
                    $q->where('jenis_transaksi', Transaksi::JENIS_KELUAR)
                      ->where('status', Transaksi::STATUS_DIKONFIRMASI);
                }
            ], 'jumlah')
            ->get()
            ->map(function ($produk) {
                $masuk  = (int) ($produk->total_masuk ?? 0);
                $keluar = (int) ($produk->total_keluar ?? 0);
                $produk->stok_terbaru = $masuk - $keluar; // <- stok real-time untuk ditampilkan & grafik
                return $produk;
            });

        // === Filter stok saat ini (opsional) ===
        if ($stokFilter === 'low') {
            // di bawah stok minimum (kolom 'stok' = stok minimum)
            $produkList = $produkList->filter(fn($p) => $p->stok_terbaru > 0 && $p->stok_terbaru < (int)($p->stok ?? 0))->values();
        } elseif ($stokFilter === 'high') {
            // sama/di atas stok minimum
            $produkList = $produkList->filter(fn($p) => $p->stok_terbaru >= (int)($p->stok ?? 0))->values();
        } elseif ($stokFilter === 'empty') {
            // habis
            $produkList = $produkList->filter(fn($p) => $p->stok_terbaru <= 0)->values();
        }

        // === Filter produk untuk tampilan & grafik ===
        if (!empty($produkId)) {
            // Koleksi → pakai filter, bukan where()
            $produkList = $produkList->filter(fn($p) => (string)$p->id === (string)$produkId)->values();
            $produkIdsForGraph = [$produkId];
        } else {
            $produkIdsForGraph = $produkList->pluck('id')->all();
        }

        // === Log aktivitas terbaru (opsional untuk dashboard) ===
        $aktivitasTerbaru = LogAktivitas::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // === Agregat per-produk untuk periode (grafik masuk & keluar) ===
        // NB: ini pakai rentang $startDate-$endDate (bukan sepanjang waktu)
        $produkMasuk = Transaksi::with('produk:id,nama')
            ->select('produk_id', DB::raw('SUM(jumlah) as total'))
            ->where('jenis_transaksi', Transaksi::JENIS_MASUK)
            ->where('status', Transaksi::STATUS_DIKONFIRMASI)
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->when(!empty($produkIdsForGraph), fn($q) => $q->whereIn('produk_id', $produkIdsForGraph))
            ->groupBy('produk_id')
            ->get()
            ->pluck('total', 'produk.nama');

        $produkKeluar = Transaksi::with('produk:id,nama')
            ->select('produk_id', DB::raw('SUM(jumlah) as total'))
            ->where('jenis_transaksi', Transaksi::JENIS_KELUAR)
            ->where('status', Transaksi::STATUS_DIKONFIRMASI)
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->when(!empty($produkIdsForGraph), fn($q) => $q->whereIn('produk_id', $produkIdsForGraph))
            ->groupBy('produk_id')
            ->get()
            ->pluck('total', 'produk.nama');

        // === Stok terbaru per produk (PAKAI stok_terbaru hasil map, BUKAN realstok) ===
        $stokProduk = $produkList
            ->filter(fn($p) => in_array($p->id, $produkIdsForGraph))
            ->pluck('realstok', 'nama');

        // === Label grafik (gabungan nama produk yang punya data) ===
        $labels = collect()
            ->merge($produkMasuk->keys())
            ->merge($produkKeluar->keys())
            ->merge($stokProduk->keys())
            ->unique()
            ->values()
            ->toArray();

        // === Dataset grafik ===
        $grafikMasuk = [];
        $grafikKeluar = [];
        $grafikStok = [];
        foreach ($labels as $namaProduk) {
            $grafikMasuk[]  = (int) ($produkMasuk[$namaProduk]  ?? 0);
            $grafikKeluar[] = (int) ($produkKeluar[$namaProduk] ?? 0);
            $grafikStok[]   = (int) ($stokProduk[$namaProduk]   ?? 0);
        }

        return view('admin.dashboard', compact(
            'produkOptions',   // untuk dropdown
            'produkList',      // list yang sudah terfilter untuk tabel/listing
            'totalProduk',
            'totalMasuk',
            'totalKeluar',
            'aktivitasTerbaru',
            'labels',
            'grafikMasuk',
            'grafikKeluar',
            'grafikStok',
            'startMonth',
            'endMonth',
            'stokFilter',
            'produkId',
            'bulan'
        ));
    }
}
