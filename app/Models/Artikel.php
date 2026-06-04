<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HasFactory;

    protected $table = 'artikel';

    protected $fillable = [
        'judul', 'slug', 'isi', 'gambar', 'status', 'user_id'
    ];

    // 🔥 TAMBAHKAN METHOD INI
    public function galeri()
    {
        return $this->hasMany(Galeri::class, 'artikel_id');
    }

    // (Opsional) Relasi ke user pembuat
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}