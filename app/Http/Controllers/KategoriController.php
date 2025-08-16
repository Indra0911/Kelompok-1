<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Helpers\LogAktivitasHelper;

class KategoriController extends Controller
{
    // Tampilkan semua kategori
    public function index()
    {
        $kategori = Kategori::all();
        LogAktivitasHelper::log('Admin melihat daftar kategori');

        return view('admin.kategori.index', compact('kategori'));
    }

    // Form tambah kategori
    public function create()
    {
        LogAktivitasHelper::log('Admin membuka form tambah kategori');
        return view('admin.kategori.create');
    }

    // Simpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        Kategori::create($request->only('nama', 'deskripsi'));
        LogAktivitasHelper::log("Admin menambahkan kategori: {$request->nama}");

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Form edit kategori
    public function edit(Kategori $kategori)
    {
        LogAktivitasHelper::log("Admin membuka form edit kategori: {$kategori->nama}");
        return view('admin.kategori.edit', compact('kategori'));
    }

    // Update kategori
    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $kategori->update($request->only('nama', 'deskripsi'));
        LogAktivitasHelper::log("Admin mengubah kategori ID {$kategori->id} menjadi: {$request->nama}");

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    // Hapus kategori tunggal
    public function destroy(Kategori $kategori)
    {
        $nama = $kategori->nama;
        $kategori->delete();

        LogAktivitasHelper::log("Admin menghapus kategori: {$nama}");

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }

    public function destroyMultiple(Request $request)
    {
        $ids = $request->input('ids');

        if (!$ids) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Tidak ada kategori yang dipilih.');
        }

        Kategori::whereIn('id', $ids)->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori terpilih berhasil dihapus.');
    }



}
