<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $fillable = [
        'kategori_id',
        'supplier_id',
        'nama',
        'sku',
        'deskripsi',
        'harga_beli',
        'harga_jual',
        'realstok', //Dipakai Menjadi Stok Saat ini
        'gambar',
        'stok', //Diapaki Menjadi Stok minimum
    ];

    // Relasi
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function atribut()
    {
        return $this->hasMany(Atribut::class);
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'produk_id');
    }

    // === Accessor ===

    /**
     * Stok sistem (ambil dari kolom stok)
     */
    public function getStokSistemAttribute()
    {
        return $this->stok;
    }

    /**
     * Perubahan terakhir → mengembalikan tanggal transaksi terakhir
     */
    public function getPerubahanTerakhirAttribute()
    {
        $lastTransaksi = $this->transaksi()->latest('tanggal_transaksi')->first();

        if (!$lastTransaksi) {
            return '-';
        }

        // Pastikan tanggal_transaksi dalam format yang aman
        try {
            return \Carbon\Carbon::parse($lastTransaksi->tanggal_transaksi)->format('d-m-Y H:i');
        } catch (\Exception $e) {
            return $lastTransaksi->tanggal_transaksi; // fallback kalau format tidak sesuai
        }
    }
}
