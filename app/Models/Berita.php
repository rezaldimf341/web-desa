<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class Berita extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'judul',
        'isi',
        'foto',
        'keterangan_foto',
        'status', // 'published' | 'draft'
    ];
 
    public function galeri()
    {
        return $this->hasMany(BeritaGaleri::class);
    }
 
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
 