<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokOpname extends Model
{
    use HasFactory;

    protected $table = 'stok_opname';

    protected $fillable = [
        'produk_id',
        'stok_sistem',
        'perubahan_terakhir',
        'stok_fisik',
        'selisih',
        'tanggal_dibuat',
        'kode_opname',
        'petugas_id',
        'keterangan',
        'status',
        'catatan',
    ];

    /**
     * Relasi ke produk
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    /**
     * Relasi ke petugas (user)
     */
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

}
