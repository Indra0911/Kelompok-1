<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class StokMasuk extends Controller
{



        public function index()
        {
            // Ambil semua transaksi dengan jenis 'masuk'
            $transaksis = Transaksi::with('produk')
                            ->where('jenis', 'masuk')
                            ->orderBy('tanggal', 'desc')
                            ->get();

            return view('staff.stokmasuk.index', compact('transaksis'));
        }



    public function store(Request $request)
        {
            $request->validate([
                'tanggal' => 'required|date',
                'produk_id' => 'required|exists:produks,id',
                'jumlah' => 'required|integer|min:1',
                'supplier_id' => 'required|exists:suppliers,id',
            ]);

            // Simpan transaksi masuk
            $transaksi = new Transaksi();
            $transaksi->tanggal = $request->tanggal;
            $transaksi->produk_id = $request->produk_id;
            $transaksi->jumlah = $request->jumlah;
            $transaksi->jenis = 'masuk';
            $transaksi->supplier_id = $request->supplier_id;
            $transaksi->keterangan = $request->keterangan;
            $transaksi->save();

            // Tambahkan ke stok produk
            $produk = Produk::findOrFail($request->produk_id);
            $produk->stok_minimum += $request->jumlah;
            $produk->save();

            return redirect()->route('staff.stokmasuk.index')->with('success', 'Barang masuk berhasil disimpan.');
        }

}
