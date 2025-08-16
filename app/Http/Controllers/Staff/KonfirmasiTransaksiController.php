<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class KonfirmasiTransaksiController extends Controller
{
    public function konfirmasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Diterima,Ditolak,Dikeluarkan',
        ]);

        $trx = Transaksi::findOrFail($id);
        $trx->status = $request->status;
        $trx->save();

        return back()->with('success', 'Transaksi berhasil dikonfirmasi.');
    }
}
