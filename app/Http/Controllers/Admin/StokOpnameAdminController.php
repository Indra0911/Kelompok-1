<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StokOpname;
use App\Models\Produk;
use Illuminate\Http\Request;
use App\Helpers\LogAktivitasHelper;

class StokOpnameAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = StokOpname::with('produk')->orderBy('perubahan_terakhir', 'desc');

        // Filter tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('tanggal_dibuat', [$request->tanggal_mulai, $request->tanggal_selesai]);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter produk
        if ($request->filled('produk_id')) {
            $query->where('produk_id', $request->produk_id);
        }

        $riwayat = $query->get();
        $produkList = Produk::all();

        // Log aktivitas
        LogAktivitasHelper::log('Melihat daftar riwayat stok opname (Admin)');

        return view('admin.opname.index', compact('riwayat', 'produkList'));
    }

    public function detail($id)
    {
        $opname = StokOpname::with(['produk', 'petugas'])->findOrFail($id);

        // Log aktivitas
        LogAktivitasHelper::log("Melihat detail stok opname untuk produk {$opname->produk->nama} (Admin)");

        return view('admin.opname.detail', compact('opname'));
    }
}
