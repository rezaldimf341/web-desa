<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilDesa extends Model
{
    protected $table = 'profil_desa';
    
    protected $fillable = [
        'tentang_desa',
        'visi',
        'misi',
        'nilai_nilai',
    ];

    protected $casts = [
        'misi' => 'array',
        'nilai_nilai' => 'array',
    ];
}