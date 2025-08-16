<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\StokOpname;
use Illuminate\Http\Request;
use App\Helpers\LogAktivitasHelper;

class StokOpnameManajerController extends Controller
{
    public function index()
    {
        $opnames = StokOpname::with('produk')->latest()->get();
        return view('manajer.opname.index', compact('opnames'));
    }

    public function show($id)
    {
        $opname = StokOpname::with(['produk', 'petugas'])->findOrFail($id);
        return view('manajer.opname.show', compact('opname'));
    }

    public function approve($id)
    {
        $opname = StokOpname::findOrFail($id);
        $produk = $opname->produk;

        // Hitung selisih stok
        $selisih = $opname->stok_fisik - $produk->realstok;

        // Update stok produk sesuai selisih
        $produk->realstok += $selisih;
        $produk->save();

        // Update status opname
        $opname->update([
            'status' => 'disetujui',
            'catatan' => null
        ]);

        // LOG AKTIVITAS
        LogAktivitasHelper::log("Menyetujui opname produk {$produk->nama}");

        return redirect()->back()->with('success', 'Opname disetujui dan stok produk diperbarui secara otomatis.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string|max:255'
        ]);

        $opname = StokOpname::findOrFail($id);
        $opname->status = 'ditolak';
        $opname->catatan = $request->catatan;
        $opname->save();

        // LOG AKTIVITAS
        LogAktivitasHelper::log("Menolak opname produk {$opname->produk->nama} dengan alasan: {$request->catatan}");

        return back()->with('success', 'Opname berhasil ditolak.');
    }
}
