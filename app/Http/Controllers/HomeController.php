<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Berita;
use App\Models\DanaDesa;
use App\Models\ApbDes;
use App\Models\ProfilDesa;
use App\Models\File; // ✅ TAMBAHKAN IMPORT INI

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'artikel' => Artikel::latest()->get(),
            'berita'  => Berita::latest()->get(),
            'dana'    => DanaDesa::all(),
            
            // ✅ Data Profil Desa
            'profil'  => ProfilDesa::first(),
            
            // ✅ Data APBDes
            'apbdes' => ApbDes::where('tahun', '2025')->orderBy('kode')->get(),
            'totalPendapatan' => ApbDes::where('tahun', '2025')
                ->where('kategori', 'Pendapatan')
                ->where('tipe', 'total')
                ->sum('jumlah'),
            'totalBelanja' => ApbDes::where('tahun', '2025')
                ->where('kategori', 'Belanja')
                ->where('tipe', 'total')
                ->sum('jumlah'),
            'totalPembiayaan' => ApbDes::where('tahun', '2025')
                ->where('kategori', 'Pembiayaan')
                ->where('tipe', 'total')
                ->sum('jumlah'),
            'bidangBelanja' => ApbDes::where('tahun', '2025')
                ->where('tipe', 'subtotal')
                ->where('kategori', 'Belanja')
                ->get(),
            
            // ✅ BARU: Data File/Dokumen untuk halaman publik
            'files' => File::latest()->get(),
        ]);
    }
}