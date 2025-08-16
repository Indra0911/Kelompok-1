<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::set('app_name', 'Stockify');
        Setting::set('company_name', 'DevTrinity');
        Setting::set('contact_email', 'devtrinity@gmail.com');
        Setting::set('app_logo', 'default-logo.png'); // disimpan di public/default-logo.png

    }
}
