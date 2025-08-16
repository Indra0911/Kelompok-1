<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan stok barang.
     */
    public function stok()
    {
        $produk = Produk::with('kategori', 'supplier')->get();
        return view('admin.laporan.stok', compact('produk'));
    }

    public function transaksi()
    {
        $transaksi = Transaksi::with(['produk', 'user'])
            ->orderByDesc('tanggal_transaksi')
            ->paginate(20);

        return view('admin.laporan.transaksi', compact('transaksi'));
    }

}
