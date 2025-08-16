<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Kategori;
use App\Models\Produk;
use Carbon\Carbon;
use App\Models\Transaksi;

class ManajerDashboardController extends Controller
{
    public function manajer()
    {
        $data = DB::table('produk')
            ->selectRaw('kategori_id, MONTH(created_at) as bulan, COUNT(*) as total')
            ->groupBy('kategori_id', DB::raw('MONTH(created_at)'))
            ->get();

        $kategoriList = Kategori::pluck('nama', 'id'); // Asumsi ada tabel kategori

        // Susun data per kategori untuk 12 bulan
        $grafikData = [];
        foreach ($kategoriList as $id => $nama) {
            $grafikData[$nama] = array_fill(1, 12, 0);
        }

        foreach ($data as $row) {
            $namaKategori = $kategoriList[$row->kategori_id] ?? 'Lainnya';
            $grafikData[$namaKategori][$row->bulan] = $row->total;
        }

        // Siapkan label dan datasets
        $labels = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        return view('manajer.dashboard', [
            'labels' => $labels,
            'grafikData' => $grafikData
        ]);
    }

}
