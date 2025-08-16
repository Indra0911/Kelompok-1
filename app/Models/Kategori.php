<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori'; // ← WAJIB kalau nama tabel tidak pakai 's'

    protected $fillable = ['nama', 'deskripsi']; // ← WAJIB agar mass assignment bisa dilakukan

    public function produk()
{
    return $this->hasMany(Produk::class);
}
}
