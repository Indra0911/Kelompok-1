<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\StokOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\LogAktivitasHelper;

class StokOpnameStaffController extends Controller
{
    public function index()
    {
        $pendingCount = Transaksi::where('status', 'pending')->count();
        $produk = Produk::all();

        $riwayat = StokOpname::with('produk')
            ->where('petugas_id', auth()->id())
            ->latest()
            ->get();

        $opname = StokOpname::where('petugas_id', auth()->id())
            ->latest()
            ->first();

        $rejectedOpname = StokOpname::where('petugas_id', auth()->id())
            ->where('status', 'ditolak')
            ->latest()
            ->first();

        return view('staff.opname', compact('produk', 'pendingCount', 'riwayat', 'rejectedOpname'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'stok_fisik' => 'required|integer|min:0',
            'keterangan' => 'required|string|max:255',
        ]);

        $produk = Produk::findOrFail($id);

        $opname = StokOpname::create([
            'produk_id' => $produk->id,
            'stok_sistem' => $produk->realstok,
            'stok_fisik' => $request->stok_fisik,
            'selisih' => $request->stok_fisik - $produk->realstok,
            'keterangan' => $request->keterangan,
            'petugas_id' => auth()->id(),
            'tanggal_dibuat' => now()->format('Y-m-d'),
            'status' => 'pending',
            'kode_opname' => 'OPN-' . now()->format('YmdHis'),
        ]);

        // LOG AKTIVITAS
        LogAktivitasHelper::log("Menginput stok opname untuk produk {$produk->nama}");

        return redirect()->back()->with('success', 'Stok opname berhasil disimpan.');
    }

    public function reject(Request $request, $id)
    {
        $opname = StokOpname::findOrFail($id);
        $opname->status = 'ditolak';
        $opname->catatan = $request->catatan;
        $opname->save();

        // LOG AKTIVITAS
        LogAktivitasHelper::log("Opname produk {$opname->produk->nama} ditolak dengan catatan: {$request->catatan}");

        return redirect()->back()->with('success', 'Opname berhasil ditolak dengan catatan.');
    }

    public function perbaiki(Request $request, $id)
    {
        $request->validate([
            'stok_fisik' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        $opname = StokOpname::findOrFail($id);

        $opname->stok_fisik = $request->stok_fisik;
        $opname->keterangan = $request->keterangan;
        $opname->status = 'pending';
        $opname->save();

        // LOG AKTIVITAS
        LogAktivitasHelper::log("Memperbaiki stok opname untuk produk {$opname->produk->nama} (stok fisik baru: {$request->stok_fisik})");

        return redirect()->back()->with('success', 'Data berhasil diperbaiki dan dikirim ulang ke manajer.');
    }
}
