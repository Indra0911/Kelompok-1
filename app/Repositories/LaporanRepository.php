<?php

namespace App\Repositories;

use App\Models\Produk;
use App\Models\Transaksi;

class LaporanRepository
{
    public function laporanStok($mulai, $selesai, $kategoriId)
    {
        $query = Produk::query()->with('kategori');

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        if ($mulai && $selesai) {
            $query->whereBetween('updated_at', [$mulai, $selesai]);
        } elseif ($mulai) {
            $query->whereDate('updated_at', '>=', $mulai);
        } elseif ($selesai) {
            $query->whereDate('updated_at', '<=', $selesai);
        }

        return $query->get();
    }

    public function laporanTransaksi($mulai, $selesai, $jenis)
    {
        $query = Transaksi::query()->with(['produk.kategori', 'user']);

        if ($jenis) {
            $query->where('jenis_transaksi', $jenis); // masuk / keluar
        }

        if ($mulai && $selesai) {
            $query->whereBetween('tanggal_transaksi', [$mulai, $selesai]);
        } elseif ($mulai) {
            $query->whereDate('tanggal_transaksi', '>=', $mulai);
        } elseif ($selesai) {
            $query->whereDate('tanggal_transaksi', '<=', $selesai);
        }

        // Rekap total
        $totalMasuk = (clone $query)->where('jenis_transaksi', 'masuk')->sum('jumlah');
        $totalKeluar = (clone $query)->where('jenis_transaksi', 'keluar')->sum('jumlah');

        return [
            'list' => $query->orderBy('tanggal_transaksi', 'desc')->get(),
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar
        ];
    }
}
