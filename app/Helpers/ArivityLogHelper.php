<?php

namespace App\Helpers;

use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class ActivityLogHelper
{
    public static function log($aktivitas)
    {
        if (Auth::check()) {
            LogAktivitas::create([
                'user_id' => Auth::id(),
                'aktivitas' => $aktivitas,
                'waktu' => now(),
                'role' => Auth::user()->role ?? null,
            ]);
        }
    }
}
