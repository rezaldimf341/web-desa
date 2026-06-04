<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Realisasi extends Model
{
    use HasFactory;

    // 🔥 TAMBAHKAN BARIS INI
    protected $table = 'realisasi'; // atau 'data_realisasi', sesuai nama tabel di database Anda

    protected $fillable = [
        'anggaran_id',
        'uraian',
        'jumlah',
        'tanggal_realisasi',
        'bukti',
        'keterangan',
    ];

    // Relasi ke Anggaran (jika ada)
    public function anggaran()
    {
        return $this->belongsTo(Anggaran::class);
    }
}