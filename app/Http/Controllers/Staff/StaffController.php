<?php

namespace App\Http\Controllers\Staff;

use App\Models\Transaksi;
use App\Models\Produk;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\LogAktivitasHelper; // ⬅️ Tambahkan ini
use Carbon\Carbon;

class StaffController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['produk', 'supplier'])
            ->orderByDesc('created_at')
            ->get();
        $produk = Produk::all();

        // 🔔 Hitung jumlah transaksi pending
        $pendingCount = Transaksi::where('status', 'Pending')->count();

        return view('staff.konfirmasi', compact('transaksi', 'produk', 'pendingCount'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Disetujui,Ditolak,Dikeluarkan,Dikirim',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $produk = Produk::findOrFail($transaksi->produk_id);

        if ($transaksi->status !== 'Pending') {
            return redirect()->back()->with('error', 'Status hanya bisa diupdate dari pending.');
        }

        $statusLama = $transaksi->status; // Simpan status lama
        $transaksi->status = $request->status;
        $transaksi->save();

        // ===== LOGIKA REALSTOK =====
        if ($request->status === 'Disetujui') {
            if ($transaksi->jenis_transaksi === 'masuk') {
                $produk->realstok += $transaksi->jumlah;
            } elseif ($transaksi->jenis_transaksi === 'keluar') {
                $produk->realstok -= $transaksi->jumlah;
            }
            $produk->save();
        }
        
        // ===== LOG AKTIVITAS =====
        LogAktivitasHelper::log(
            "Transaksi: Staff mengubah status transaksi #{$transaksi->id} dari '{$statusLama}' menjadi '{$request->status}' pada produk '{$produk->nama_produk}' (Jumlah: {$transaksi->jumlah})"
        );

        return redirect()->back()->with('success', 'Status transaksi berhasil diupdate.');
    }
}
