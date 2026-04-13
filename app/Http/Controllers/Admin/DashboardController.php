<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Berita;
use App\Models\DanaDesa;

class DashboardController extends Controller
{
   public function index()
{
    $artikel = Artikel::latest()->get();
    $berita  = Berita::latest()->get();
    $dana    = DanaDesa::latest()->get();

    $totalArtikel = $artikel->count();
    $totalBerita  = $berita->count();
    $totalDana    = $dana->count();
    $totalNominalDana = $dana->sum('jumlah');

    return view('admin.dashboard', compact(
        'artikel',
        'berita',
        'dana',
        'totalArtikel',
        'totalBerita',
        'totalDana',
        'totalNominalDana'
    ));
}

}