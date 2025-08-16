<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\Transaksi;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            // === Setting Aplikasi ===
            $appName = Setting::get('app_name', 'Stockify');
            $appLogoPath = Setting::get('app_logo', null);
            $appLogoUrl = $appLogoPath ? Storage::url($appLogoPath) : asset('images/default-logo.png');

            // === Hitung Pending Transaksi ===
            $pendingCount = Transaksi::where('status', 'pending')->count();

            $view->with([
                'global_app_name' => $appName,
                'global_app_logo' => $appLogoUrl,
                'global_pending_count' => $pendingCount, // <- variabel global notifikasi
            ]);
        });
    }
}
