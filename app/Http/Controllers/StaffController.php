<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class StaffController extends Controller
{
    public function index()
    {
        // Ambil semua transaksi yang status-nya Pending untuk dikonfirmasi
        $transaksiPending = Transaksi::with('produk')
            ->where('status', 'Pending')
            ->latest()
            ->get();

        // Ambil transaksi terbaru (untuk ringkasan mungkin)
        $transaksiTerbaru = Transaksi::latest()->first();

        return view('staff.dashboard', compact('transaksiPending', 'transaksiTerbaru'));
    }
}

