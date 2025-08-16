<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\LogAktivitas;

class CleanLogAktivitas
{
    public function handle($request, Closure $next)
    {
        $totalLogs = LogAktivitas::count();

        if ($totalLogs > 100) {
            $hapusJumlah = $totalLogs - 100;

            LogAktivitas::orderBy('created_at', 'asc')
                ->limit($hapusJumlah)
                ->delete();
        }

        return $next($request);
    }
}
