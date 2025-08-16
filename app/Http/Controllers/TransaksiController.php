<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityLogHelpers;
use App\Models\Produk;
use App\Models\Supplier;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['produk', 'supplier'])->orderBy('tanggal_transaksi', 'desc')->get();
        $produk = Produk::all();
        return view('manajer.transaksi.index', compact('transaksi', 'produk'));
    }

    public function show($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    public function create()
    {
        $produk = Produk::all();
        $supplier = Supplier::all();
        return view('manajer.transaksi.create', compact('produk', 'supplier'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
            'supplier_id' => 'nullable|exists:supplier,id',
            'tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:Pending,Diterima,Ditolak,Dikeluarkan',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($request->jenis_transaksi === 'keluar' && $produk->realstok < $request->jumlah) {
            return redirect()->back()->withInput()->withErrors([
                'jumlah' => '⚠️ Stok tidak mencukupi untuk transaksi keluar.',
            ]);
        }

        $this->updateRealStok($produk, $request->jumlah, $request->jenis_transaksi);

        Transaksi::create([
            'produk_id' => $request->produk_id,
            'jenis_transaksi' => $request->jenis_transaksi,
            'jumlah' => $request->jumlah,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'supplier_id' => $request->jenis_transaksi === 'masuk' ? $request->supplier_id : null,
            'tujuan' => $request->jenis_transaksi === 'keluar' ? $request->tujuan : null,
            'keterangan' => $request->keterangan,
            'status' => $request->status,
        ]);

        ActivityLogHelpers::log('Menambahkan transaksi stok baru dengan produk ID: ' . $request->produk_id);

        return redirect()->route('manajer.transaksi.index')->with('success', 'Transaksi stok berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $produk = Produk::all();
        $supplier = Supplier::all();
        return view('manajer.transaksi.edit', compact('transaksi', 'produk', 'supplier'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
            'supplier_id' => 'nullable|exists:supplier,id',
            'tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:Pending,Diterima,Ditolak,Dikeluarkan',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $produkLama = $transaksi->produk;
        $this->updateRealStok($produkLama, $transaksi->jumlah, $transaksi->jenis_transaksi, true); // Revert

        $produkBaru = Produk::findOrFail($request->produk_id);

        if ($request->jenis_transaksi === 'keluar' && $produkBaru->realstok < $request->jumlah) {
            return redirect()->back()->withInput()->withErrors([
                'jumlah' => '⚠️ Stok tidak mencukupi untuk transaksi keluar.',
            ]);
        }

        $this->updateRealStok($produkBaru, $request->jumlah, $request->jenis_transaksi);

        $transaksi->update([
            'produk_id' => $request->produk_id,
            'jenis_transaksi' => $request->jenis_transaksi,
            'jumlah' => $request->jumlah,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'supplier_id' => $request->jenis_transaksi === 'masuk' ? $request->supplier_id : null,
            'tujuan' => $request->jenis_transaksi === 'keluar' ? $request->tujuan : null,
            'keterangan' => $request->keterangan,
            'status' => $request->status,
        ]);

        ActivityLogHelpers::log('Memperbarui transaksi dengan ID: ' . $transaksi->id);

        return redirect()->route('manajer.transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $produk = $transaksi->produk;
        $this->updateRealStok($produk, $transaksi->jumlah, $transaksi->jenis_transaksi, true);
        $transaksi->delete();

        ActivityLogHelpers::log('Menghapus transaksi dengan ID: ' . $transaksi->id);

        return redirect()->route('manajer.transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    private function updateRealStok(Produk $produk, int $jumlah, string $jenis, bool $revert = false): void
    {
        if ($jenis === 'masuk') {
            $produk->realstok += $revert ? -$jumlah : $jumlah;
        } else {
            $produk->realstok -= $revert ? -$jumlah : $jumlah;
        }

        $produk->save();
    }
}
