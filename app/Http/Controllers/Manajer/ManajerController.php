<?php

namespace App\Http\Controllers\Manajer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ManajerController extends Controller
{
    public function index(Request $request)
    {
        // ======================
        // PERIODE GRAFIK (default bulan ini)
        // ======================
        $startMonth = $request->input('start_month', now()->format('Y-m'));
        $endMonth   = $request->input('end_month', now()->format('Y-m'));

        $startDate = Carbon::createFromFormat('Y-m', $startMonth)->startOfMonth();
        $endDate   = Carbon::createFromFormat('Y-m', $endMonth)->endOfMonth();

        // ======================
        // JUMLAH PRODUK & TRANSAKSI
        // ======================
        $totalProduk = Produk::count();

        $totalMasuk = Transaksi::where('jenis_transaksi', Transaksi::JENIS_MASUK)
            ->where('status', Transaksi::STATUS_DIKONFIRMASI)
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->sum('jumlah');

        $totalKeluar = Transaksi::where('jenis_transaksi', Transaksi::JENIS_KELUAR)
            ->where('status', Transaksi::STATUS_DIKONFIRMASI)
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->sum('jumlah');

        // ======================
        // LOG AKTIVITAS TERBARU
        // ======================
        $logs = LogAktivitas::with('user')->latest()->limit(5)->get();

        // ======================
        // DATA GRAFIK BULANAN
        // ======================
        $data = Transaksi::select(
                'jenis_transaksi',
                DB::raw('MONTH(tanggal_transaksi) as bulan'),
                DB::raw('SUM(jumlah) as total')
            )
            ->where('status', Transaksi::STATUS_DIKONFIRMASI)
            ->whereBetween('tanggal_transaksi', [$startDate, $endDate])
            ->groupBy('jenis_transaksi', DB::raw('MONTH(tanggal_transaksi)'))
            ->orderBy(DB::raw('MONTH(tanggal_transaksi)'))
            ->get();

        $grafikData = [
            Transaksi::JENIS_MASUK => array_fill(0, 12, 0),
            Transaksi::JENIS_KELUAR => array_fill(0, 12, 0),
        ];

        foreach ($data as $row) {
            if (isset($grafikData[$row->jenis_transaksi])) {
                $grafikData[$row->jenis_transaksi][$row->bulan - 1] = (int) $row->total;
            }
        }

        $labels = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        // ======================
        // PRODUK STOK RENDAH
        // ======================
        $produkStokRendah = Produk::with('kategori')
            ->whereColumn('realstok', '<', 'stok')
            ->orderBy('realstok', 'asc')
            ->get();

        // ======================
        // STATISTIK HARIAN
        // ======================
        $today = Carbon::today();
        $statistikHarian = [
            'masuk' => (int) Transaksi::where('jenis_transaksi', Transaksi::JENIS_MASUK)
                ->where('status', Transaksi::STATUS_DIKONFIRMASI)
                ->whereDate('tanggal_transaksi', $today)
                ->sum('jumlah'),
            'keluar' => (int) Transaksi::where('jenis_transaksi', Transaksi::JENIS_KELUAR)
                ->where('status', Transaksi::STATUS_DIKONFIRMASI)
                ->whereDate('tanggal_transaksi', $today)
                ->sum('jumlah'),
        ];
        $statistikHarian['total_transaksi'] = $statistikHarian['masuk'] + $statistikHarian['keluar'];

        // ======================
        // STATISTIK MINGGUAN (per hari)
        // ======================
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek   = Carbon::now()->endOfWeek();

        $statistikMingguan = [];
        $totalMingguanMasuk = 0;
        $totalMingguanKeluar = 0;

        for ($date = $startOfWeek->copy(); $date->lte($endOfWeek); $date->addDay()) {
            $masuk = (int) Transaksi::where('jenis_transaksi', Transaksi::JENIS_MASUK)
                ->where('status', Transaksi::STATUS_DIKONFIRMASI)
                ->whereDate('tanggal_transaksi', $date)
                ->sum('jumlah');

            $keluar = (int) Transaksi::where('jenis_transaksi', Transaksi::JENIS_KELUAR)
                ->where('status', Transaksi::STATUS_DIKONFIRMASI)
                ->whereDate('tanggal_transaksi', $date)
                ->sum('jumlah');

            $statistikMingguan[] = [
                'hari' => $date->translatedFormat('l'), // Hari lokal
                'masuk' => $masuk,
                'keluar' => $keluar
            ];

            $totalMingguanMasuk += $masuk;
            $totalMingguanKeluar += $keluar;
        }

        // ======================
        // KIRIM DATA KE VIEW
        // ======================
        return view('manajer.dashboard', compact(
            'totalProduk',
            'totalMasuk',
            'totalKeluar',
            'logs',
            'grafikData',
            'labels',
            'produkStokRendah',
            'startMonth',
            'endMonth',
            'statistikHarian',
            'statistikMingguan',
            'totalMingguanMasuk',
            'totalMingguanKeluar'
        ));
    }
}
