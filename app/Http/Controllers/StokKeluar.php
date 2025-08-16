<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Helpers\ActivityLogHelpers;


class StokKeluar extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tujuan' => 'required|string|max:255',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        // Cek apakah stok cukup
        if ($request->jumlah > $produk->stok_minuman) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi.'])->withInput();
        }

        // Simpan transaksi keluar
        $transaksi = new Transaksi();
        $transaksi->tanggal = $request->tanggal;
        $transaksi->produk_id = $request->produk_id;
        $transaksi->jumlah = $request->jumlah;
        $transaksi->jenis = 'keluar';
        $transaksi->tujuan = $request->tujuan;
        $transaksi->keterangan = $request->keterangan;
        $transaksi->save();

        // Kurangi stok produk
        $produk->stok_minuman -= $request->jumlah;
        $produk->save();

        ActivityLogHelpers::log('Menghapus transaksi dengan ID');

        return redirect()->route('staff.stokkeluar.index')->with('success', 'Barang keluar berhasil disimpan.');
    }
}
