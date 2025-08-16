<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;
 // Tambahkan ini di bagian atas class
    const JENIS_MASUK = 'masuk';
    const JENIS_KELUAR = 'keluar';
    const STATUS_DIKONFIRMASI = 'Disetujui';
    protected $table = 'transaksi';

    protected $fillable = [
        'produk_id',
        'jenis_transaksi',
        'jumlah',
        'keterangan',
        'tanggal_transaksi',
        'supplier_id',
        'tujuan',
        'status',
        'total',
        'harga_satuan',
        'user_id',
    ];

    /**
     * Casting otomatis untuk tanggal
     */
    protected $casts = [
        'tanggal_transaksi' => 'datetime',
    ];

    /**
     * Relasi ke User (yang mencatat transaksi)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Produk
     */
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    /**
     * Relasi ke Supplier
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * Accessor untuk format waktu transaksi
     */
    public function getFormattedWaktuAttribute()
    {
        // Pastikan field sudah Carbon instance karena casting
        $tanggal = $this->tanggal_transaksi ?? $this->created_at;
        return $tanggal ? $tanggal->format('d-m-Y H:i') : null;
    }
}
