<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApbDes extends Model
{
    use HasFactory;

    protected $table = 'apbdes';

    protected $fillable = [
        'tahun',
        'kode',
        'kategori',
        'bidang',
        'uraian',
        'jumlah',
        'keterangan',
        'tipe',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];
}