<?php

namespace App\Http\Controllers\Manajer;

use App\Models\Produk;
use App\Models\StokOpname;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ActivityLogHelpers;


class StokOpnameController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        $riwayat = StokOpname::with('produk', 'user')->latest()->get();

        return view('manajer.opname.index', compact('produk', 'riwayat'));
    }

    public function show($id)
    {
        $opname = StokOpname::with(['produk', 'user'])->findOrFail($id);
        return view('manajer.opname.show', compact('opname'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'stok_fisik' => 'required|integer|min:0',
            'catatan' => 'nullable|string',
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $selisih = $request->stok_fisik - $produk->realstok;

        StokOpname::create([
            'produk_id' => $produk->id,
            'stok_sistem' => $produk->realstok,
            'stok_fisik' => $request->stok_fisik,
            'selisih' => $selisih,
            'user_id' => Auth::id(),
            'catatan' => $request->catatan,
        ]);


        ActivityLogHelpers::log('Memperbarui stok opname ');

        return back()->with('success', 'Stok opname berhasil disimpan.');
    }
}
