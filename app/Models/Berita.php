<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'berita'; // 🔥 Wajib

    protected $fillable = [
        'judul',
        'slug',
        'isi',
        'gambar',
        'status',
        'user_id',
    ];

    public function setJudulAttribute($value)
    {
        $this->attributes['judul'] = $value;
        if (empty($this->attributes['slug'])) {
            $this->attributes['slug'] = \Illuminate\Support\Str::slug($value);
        }
    }
}