<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        if (!DB::table('users')->where('email', 'admin@stockify.com')->exists()) {
            DB::table('users')->insert([
                'name' => 'Admin',
                'email' => 'admin@stockify.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin'
            ]);
        }

        // Manajer
        if (!DB::table('users')->where('email', 'manajer@stockify.com')->exists()) {
            DB::table('users')->insert([
                'name' => 'Manajer',
                'email' => 'manajer@stockify.com',
                'password' => Hash::make('manajer123'),
                'role' => 'manajer'
            ]);
        }

        // Staff
        if (!DB::table('users')->where('email', 'staff@stockify.com')->exists()) {
            DB::table('users')->insert([
                'name' => 'Staff',
                'email' => 'staff@stockify.com',
                'password' => Hash::make('staff123'),
                'role' => 'staff'
            ]);
        }

        // Panggil seeder Setting
        $this->call(SettingSeeder::class);
    }
}
