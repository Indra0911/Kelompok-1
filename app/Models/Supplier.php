<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'supplier'; // Pastikan sesuai nama tabel di DB

    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'alamat'
    ];
}
