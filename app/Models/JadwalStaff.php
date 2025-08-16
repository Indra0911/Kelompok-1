<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalStaff extends Model
{
    use HasFactory;

    protected $table = 'jadwal_staff';

    protected $fillable = [
        'staff_id',
        'kegiatan',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'status',
        'keterangan',
        'laporan',
    ];

    // Relasi ke user (staff)
    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
