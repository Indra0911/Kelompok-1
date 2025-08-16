<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Services\LaporanService;
use App\Http\Controllers\Controller;

class LaporanController extends Controller
{
    protected $laporanService;

    public function __construct(LaporanService $laporanService)
    {
        $this->laporanService = $laporanService;
    }

    public function laporanStok(Request $request)
    {
        $data = $this->laporanService->getLaporanStok(
            $request->periode_mulai,
            $request->periode_selesai,
            $request->kategori_id
        );

        $kategoriList = Kategori::all();

        return view('admin.laporan.stok', compact('data', 'kategoriList'));
    }

    public function laporanTransaksi(Request $request)
    {
        $data = $this->laporanService->getLaporanTransaksi(
            $request->periode_mulai,
            $request->periode_selesai,
            $request->jenis // masuk / keluar
        );

        $kategoriList = Kategori::all();

        return view('admin.laporan.transaksi', compact('data'));
    }

    
}
