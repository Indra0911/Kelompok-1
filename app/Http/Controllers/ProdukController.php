<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Helpers\LogAktivitasHelper;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::query()->with(['kategori', 'supplier']);

        if ($request->filled('cari')) {
            $query->where('nama', 'like', '%' . $request->cari . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        $produk = $query->latest()->get();
        $kategori = Kategori::orderBy('nama')->get();


        return view('admin.produk.index', compact('produk', 'kategori'));
    }

    public function show($id)
    {
        $produk = Produk::with('kategori', 'supplier')->findOrFail($id);

        LogAktivitasHelper::log('Melihat detail produk: ' . $produk->nama); // ✅

        return view('admin.produk.show', compact('produk'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        $supplier = Supplier::all();

        return view('admin.produk.create', compact('kategori', 'supplier'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'sku' => 'required|string|unique:produk,sku',
            'kategori_id' => 'required|exists:kategori,id',
            'supplier_id' => 'required|exists:supplier,id',
            'deskripsi' => 'nullable|string',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer|min:0',
            'realstok' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('produk', 'public');
        }

        $produk = Produk::create([
            'nama' => $validated['nama'],
            'sku' => $validated['sku'],
            'kategori_id' => $validated['kategori_id'],
            'supplier_id' => $validated['supplier_id'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga_beli' => $validated['harga_beli'],
            'harga_jual' => $validated['harga_jual'],
            'stok' => $validated['stok'],
            'realstok' => $validated['realstok'],
            'gambar' => $imagePath,
        ]);

        LogAktivitasHelper::log('Menambahkan produk: ' . $produk->nama);//✅

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $kategori = Kategori::all();
        $supplier = Supplier::all();

        return view('admin.produk.edit', compact('produk', 'kategori', 'supplier'));
    }

    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'sku' => 'required|string|unique:produk,sku,' . $produk->id,
            'kategori_id' => 'required|exists:kategori,id',
            'supplier_id' => 'required|exists:supplier,id',
            'deskripsi' => 'nullable|string',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|integer|min:0',
            'realstok' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($produk->gambar && Storage::exists('public/' . $produk->gambar)) {
                Storage::delete('public/' . $produk->gambar);
            }

            $validated['gambar'] = $request->file('image')->store('produk', 'public');
        }

        $produk->update($validated);

        LogAktivitasHelper::log('Mengedit produk: ' . $produk->nama); // ✅

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->gambar && Storage::exists('public/' . $produk->gambar)) {
            Storage::delete('public/' . $produk->gambar);
        }

        $produk->delete();

        LogAktivitasHelper::log('Menghapus produk: ' . $produk->nama); // ✅

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
