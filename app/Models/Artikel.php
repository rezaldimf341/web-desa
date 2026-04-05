<?php
// =========================================================
// File: app/Models/Artikel.php
// =========================================================
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class Artikel extends Model
{
    use HasFactory;
 
    protected $fillable = [
        'judul',
        'isi',
        'foto',
        'keterangan_foto',
        'status', // 'published' | 'draft'
    ];
 
    /**
     * Relasi ke galeri foto artikel.
     */
    public function galeri()
    {
        return $this->hasMany(ArtikelGaleri::class);
    }
 
    /**
     * Scope: hanya artikel yang sudah dipublish.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}