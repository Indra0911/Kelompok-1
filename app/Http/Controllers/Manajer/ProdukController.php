<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Helpers\LogAktivitasHelper; // ✅

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::query()->with(['kategori', 'supplier']);

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $produk = $query->paginate(10);

        // ✅ Log aktivitas menggunakan LogAktivitasHelper
        $log = 'Manajer membuka halaman daftar produk';
        if ($request->filled('search')) {
            $log .= ' (pencarian: ' . $request->search . ')';
        }
        if ($request->filled('kategori')) {
            $kategoriNama = Kategori::find($request->kategori)?->nama ?? 'ID: ' . $request->kategori;
            $log .= ' (kategori: ' . $kategoriNama . ')';
        }

        LogAktivitasHelper::log($log); // ✅

        return view('manajer.produk.index', [
            'produk' => $produk,
            'semuaKategori' => Kategori::all()
        ]);
    }

    public function show($id)
    {
        $produk = Produk::with('kategori', 'supplier')->findOrFail($id);

        // ✅ Log aktivitas melihat detail produk
        LogAktivitasHelper::log("Manajer membuka detail produk: $produk->nama");

        return view('manajer.produk.show', compact('produk'));
    }
}
