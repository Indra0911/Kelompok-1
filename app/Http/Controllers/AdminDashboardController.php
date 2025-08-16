<?php

namespace App\Http\Controllers;


use App\Models\activity_log;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();

        $totalMasuk = Transaksi::where('jenis', 'masuk')->count();
        $totalKeluar = Transaksi::where('jenis', 'keluar')->count();

        $stokLabels = Produk::pluck('nama');
        $stokData = Produk::pluck('stok');

        $aktivitas = activity_log::with('pengguna')->latest()->limit(5)->get();

        return view('dashboard.admin', compact(
            'totalProduk', 'totalMasuk', 'totalKeluar',
            'stokLabels', 'stokData', 'aktivitas'
        ));
    }
}


