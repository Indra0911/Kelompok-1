<?php

namespace App\Http\Controllers\Manajer;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan stok barang untuk Manajer / Staff.
     */

    public function stokBarang(Request $request)
    {
        $query = Produk::with(['kategori', 'supplier'])->orderBy('nama');

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter tanggal (sesuaikan kolomnya, misal 'created_at' atau 'tanggal_transaksi')
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }


        $produk = $query->paginate(10)->withQueryString(); // withQueryString biar pagination bawa filter
        $kategori = Kategori::all();

        return view('manajer.laporan.stokbarang', compact('produk', 'kategori'));
    }



    /**
     * Menampilkan laporan transaksi berdasarkan filter tanggal.
     */
    public function laporanTransaksi(Request $request)
    {
        // Ambil filter tanggal (default bulan ini)
        $tanggalMulai = $request->input('tanggal_mulai', now()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', now()->endOfMonth()->toDateString());

        // Ambil data transaksi + produk
        $transaksi = Transaksi::with('produk')
            ->whereBetween('tanggal_transaksi', [$tanggalMulai, $tanggalSelesai])
            ->orderBy('tanggal_transaksi', 'asc')
            ->get();

        return view('manajer.laporan.trx', [
            'transaksi' => $transaksi,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
        ]);
    }


}
