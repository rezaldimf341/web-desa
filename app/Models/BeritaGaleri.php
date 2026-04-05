<?php

namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class BeritaGaleri extends Model
{
    protected $table = 'berita_galeri';
 
    protected $fillable = [
        'berita_id',
        'path',
    ];
 
    public function berita()
    {
        return $this->belongsTo(Berita::class);
    }
}