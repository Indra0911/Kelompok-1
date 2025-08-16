<?php

namespace App\Http\Controllers;

use App\Models\Atribut;
use App\Models\Produk;
use Illuminate\Http\Request;
use App\Helpers\LogAktivitasHelper; // ✅ Ganti dengan helper yang benar

class AtributController extends Controller
{
    public function index()
    {
        $atribut = Atribut::with('produk')->get();
        $atribut = Atribut::all();
        $produk = Produk::all();

        // ✅ Log aktivitas
        LogAktivitasHelper::log('Admin melihat daftar atribut produk');

        return view('admin.atribut.index', compact('atribut', 'produk'));
    }

    public function create()
    {
        $produk = Produk::all();

        // ✅ Log aktivitas
        LogAktivitasHelper::log('Admin membuka form tambah atribut produk');

        return view('admin.atribut.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'warna' => 'nullable|string',
            'ukuran' => 'nullable|string',
            'berat' => 'nullable|string',
            'material' => 'nullable|string',
        ]);

        Atribut::create($request->all());

        // ✅ Log aktivitas
        LogAktivitasHelper::log('Admin menambahkan atribut produk untuk produk ID: ' . $request->produk_id);

        return redirect()->route('admin.atribut.index')->with('success', 'Atribut produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $atribut = Atribut::findOrFail($id);
        $produk = Produk::all();

        // ✅ Log aktivitas
        LogAktivitasHelper::log('Admin membuka form edit atribut ID: ' . $id);

        return view('admin.atribut.edit', compact('atribut', 'produk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'warna' => 'nullable|string',
            'ukuran' => 'nullable|string',
            'berat' => 'nullable|string',
            'material' => 'nullable|string',
        ]);

        $atribut = Atribut::findOrFail($id);
        $atribut->update($request->all());

        // ✅ Log aktivitas
        LogAktivitasHelper::log('Admin memperbarui atribut ID: ' . $id);

        return redirect()->route('admin.atribut.index')->with('success', 'Atribut produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Atribut::findOrFail($id)->delete();

        // ✅ Log aktivitas
        LogAktivitasHelper::log('Admin menghapus atribut ID: ' . $id);

        return redirect()->route('admin.atribut.index')->with('success', 'Atribut produk berhasil dihapus.');
    }
}
