<?php

namespace App\Helpers;

use App\Models\activity_log;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;

class ActivityLogHelpers
{
    public static function log($aktivitas): void
    {
        if (Auth::check()) {
            activity_log::create([
                'user_id' => Auth::id(),
                'aktivitas' => $aktivitas,
                'waktu' => now(),
                'role' => Auth::user()->role ?? null,
            ]);
        }
    }
}
