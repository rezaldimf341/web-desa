<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DanaDesa extends Model
{
    use HasFactory;

    protected $table = 'dana_desas'; // ← ini yang penting

    protected $fillable = [
        'judul',
        'jumlah',
        'keterangan',
        'kategori',
        'tahun',
    ];

    protected $casts = [
        'jumlah'  => 'decimal:2',
        'tahun'   => 'integer',
    ];
}