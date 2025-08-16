<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\Produk; // ✅ Import yang benar

class HapusGambarTakTerpakai extends Command
{
    protected $signature = 'hapus:gambar-takterpakai';
    protected $description = 'Menghapus gambar di storage yang tidak terpakai di database produk';

    public function handle()
    {
        $used = Produk::pluck('gambar')->map(function ($path) {
            return basename($path);
        })->toArray();

        $files = Storage::files('public/produk');

        $deleted = 0;
        foreach ($files as $file) {
            if (!in_array(basename($file), $used)) {
                Storage::delete($file);
                $this->info("Deleted: " . $file);
                $deleted++;
            }
        }

        $this->info("Selesai. Total file dihapus: $deleted");
    }
}
