<?php

namespace App\Http\Controllers\Admin;

use App\Models\Produk;
use Illuminate\Http\Request;
use App\Services\StokService;
use App\Http\Controllers\Controller;
use App\Helpers\LogAktivitasHelper;

class StokController extends Controller
{
    protected $stokService;

    public function __construct(StokService $stokService)
    {
        $this->stokService = $stokService;
    }

    public function riwayat()
    {
        $riwayat = $this->stokService->getRiwayatTransaksi();
        return view('admin.stok.riwayat', compact('riwayat'));
    }

    public function opname()
    {
        $produk = $this->stokService->getProdukList();
        return view('admin.stok.opname', compact('produk'));
    }

    public function storeOpname(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'stok_baru' => 'required|integer|min:0',
        ]);

        $this->stokService->stokOpname($request->produk_id, $request->stok_baru);

        return redirect()->back()->with('success', 'Stok berhasil diperbarui.');
    }

    public function minimum()
    {
        $produk = $this->stokService->getProdukList();
        return view('admin.stok.minimum', compact('produk'));
    }

    public function updateMinimum(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'stok' => 'required|integer|min:0'
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $produk->stok = $request->stok;
        $produk->save();

        LogAktivitasHelper::log('Menambahkan produk: ' . $produk->nama);

        return response()->json([
            'success' => true,
            'stok' => $produk->stok
        ]);
    }
}
