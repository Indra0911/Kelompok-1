<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\LogAktivitas;
use Carbon\Carbon;

class LogUserActivity
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $deskripsi = match ($request->path()) {

                // Logout
                'logout' => 'Logout dari sistem',

                // Admin
                'admin/dashboard' => 'Admin membuka halaman dashboard',
                'admin/produk' => 'Admin membuka halaman produk',
                'admin/pengguna'=> 'Admin membuka halaman kelola pengguna',
                'admin/kategori'=> 'Admin membuka halaman Kategori',
                'admin/atribut'=> 'Admin membuka halaman Atribut',
                'admin/supplier'=> 'Admin membuka halaman Supplier',
                'admin/laporan/transaksi'=> 'Admin membuka halaman Laporan Transaksi',
                'admin/laporan/stok'=> 'Admin membuka halaman Laporan Stok',
                'admin/aktivitas'=> 'Admin membuka halaman Aktivitas',

                // Manajer
                'manajer/dashboard' => 'Manajer membuka halaman dashboard',

                // Staff
                'staff/dashboard' => 'Staff membuka halaman dashboard',

                default => null
            };

            if ($deskripsi) {
                LogAktivitas::create([
                    'user_id' => Auth::id(),
                    'aktivitas' => $deskripsi,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->header('User-Agent'),
                ]);
            }
        }

        return $next($request);
    }


}

