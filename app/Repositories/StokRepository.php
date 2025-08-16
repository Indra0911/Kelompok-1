<?php

namespace App\Repositories;

use App\Models\Produk;
use App\Models\Transaksi;

class StokRepository
{
    public function getRiwayatTransaksi($limit = 50)
    {
        return Transaksi::with('produk', 'user')
            ->latest()
            ->take($limit)
            ->get();
    }

    public function getAllProduk()
    {
        return Produk::orderBy('nama')->get();
    }

    public function updateStokOpname($produkId, $stokBaru)
    {
        $produk = Produk::findOrFail($produkId);
        $produk->stok = $stokBaru;
        $produk->save();

        return $produk;
    }

    public function updateStokMinimum($produkId, $minStok)
    {
        $produk = Produk::findOrFail($produkId);
        $produk->stok_minimum = $minStok;
        $produk->save();

        return $produk;
    }
}
