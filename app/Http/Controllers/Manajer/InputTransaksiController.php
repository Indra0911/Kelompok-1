<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Produk;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\LogAktivitasHelper; // ✅ Import helper

class InputTransaksiController extends Controller
{
    public function index()
    {
        $produk = Produk::with(['kategori', 'supplier'])->get();

        $transaksi = Transaksi::with('produk')
            ->orderByDesc('created_at')
            ->paginate(10);

        foreach ($transaksi as $trx) {
            $hargaSatuan = 0;
            if ($trx->produk) {
                $hargaSatuan = $trx->jenis_transaksi === 'masuk'
                    ? ($trx->produk->harga_beli ?? 0)
                    : ($trx->produk->harga_jual ?? 0);
            }
            $total = (int) $trx->jumlah * (float) $hargaSatuan;

            $trx->setAttribute('harga_satuan', $hargaSatuan);
            $trx->setAttribute('total', $total);
            $trx->setAttribute('harga_total', $total);
        }

        return view('manajer.transaksi.index', compact('transaksi', 'produk'));
    }

    public function create()
    {
        $produk = Produk::all();
        $supplier = Supplier::all();
        return view('manajer.transaksi.create', compact('produk', 'supplier'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'supplier_id' => 'nullable|exists:supplier,id',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
            'status' => 'nullable|in:Pending,Disetujui,Ditolak,Dikeluarkan,Dikirim',
            'tujuan' => 'nullable|string',
            'tanggal_transaksi' => 'nullable|date',
        ]);

        $produk = Produk::findOrFail($validated['produk_id']);

        $hargaSatuan = $validated['jenis_transaksi'] === 'masuk'
            ? $produk->harga_beli
            : $produk->harga_jual;

        $total = (int) $validated['jumlah'] * (float) $hargaSatuan;

        $transaksi = Transaksi::create([
            'produk_id' => $validated['produk_id'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'jenis_transaksi' => $validated['jenis_transaksi'],
            'jumlah' => $validated['jumlah'],
            'harga_satuan' => $hargaSatuan,
            'total' => $total,
            'keterangan' => $validated['keterangan'] ?? null,
            'status' => $validated['status'] ?? 'Pending',
            'tujuan' => $validated['tujuan'] ?? null,
            'user_id' => Auth::id(),
            'tanggal_transaksi' => $validated['tanggal_transaksi'] ?? now(),
        ]);

        // ✅ Tambah log aktivitas
        LogAktivitasHelper::log("Menambahkan transaksi {$transaksi->jenis_transaksi} untuk produk {$produk->nama} sejumlah {$transaksi->jumlah}.");

        return redirect()->route('manajer.transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if (in_array($transaksi->status, ['Disetujui', 'Ditolak', 'Dikirim'])) {
            return redirect()->route('manajer.transaksi.index')
                ->withErrors('Transaksi sudah dikonfirmasi dan tidak bisa diubah.');
        }

        $produk = Produk::all();
        $supplier = Supplier::all();
        return view('manajer.transaksi.edit', compact('transaksi', 'produk', 'supplier'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if (in_array($transaksi->status, ['Disetujui', 'Ditolak', 'Dikirim'])) {
            return redirect()->route('manajer.transaksi.index')
                ->withErrors('Transaksi sudah dikonfirmasi dan tidak bisa diubah.');
        }

        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'supplier_id' => 'nullable|exists:supplier,id',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
            'tujuan' => 'nullable|string',
            'tanggal_transaksi' => 'required|date',
        ]);

        $transaksi->update($request->all());

        // ✅ Tambah log aktivitas
        LogAktivitasHelper::log("Memperbarui transaksi ID {$transaksi->id} menjadi {$transaksi->jenis_transaksi} untuk produk {$transaksi->produk->nama}.");

        return redirect()->route('manajer.transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $produk = Produk::findOrFail($transaksi->produk_id);

        if ($transaksi->status === 'Disetujui') {
            if ($transaksi->jenis_transaksi === 'masuk') {
                $produk->realstok -= $transaksi->jumlah;
            } elseif ($transaksi->jenis_transaksi === 'keluar') {
                $produk->realstok += $transaksi->jumlah;
            }
            $produk->save();
        }

        $transaksi->delete();

        // ✅ Tambah log aktivitas
        LogAktivitasHelper::log("Menghapus transaksi {$transaksi->jenis_transaksi} untuk produk {$produk->nama} sejumlah {$transaksi->jumlah}.");

        return redirect()->back()->with('success', 'Riwayat transaksi berhasil dihapus.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Dikirim',
        ]);

        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->status !== 'Disetujui') {
            return redirect()->back()->withErrors('Status "Dikirim" hanya bisa diubah jika transaksi sudah disetujui oleh manajer.');
        }

        $transaksi->status = 'Dikirim';
        $transaksi->save();

        // ✅ Tambah log aktivitas
        LogAktivitasHelper::log("Mengubah status transaksi ID {$transaksi->id} menjadi Dikirim untuk produk {$transaksi->produk->nama}.");

        return redirect()->back()->with('success', 'Status transaksi berhasil diperbarui menjadi Dikirim.');
    }
}
