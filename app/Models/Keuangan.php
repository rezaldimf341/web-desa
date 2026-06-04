<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    use HasFactory;

    protected $table = 'keuangan'; // Override nama tabel

    protected $fillable = [
        'tahun_anggaran',
        'total_anggaran',
        'total_realisasi',
        'status',
    ];

    protected $casts = [
        'total_anggaran' => 'decimal:2',
        'total_realisasi' => 'decimal:2',
    ];
}