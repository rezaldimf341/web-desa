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
        $stats = [
            'total_artikel' => Artikel::count(),
            'total_berita'  => Berita::count(),
            'total_dana'    => DanaDesa::sum('jumlah'),
            'artikel_baru'  => Artikel::whereMonth('created_at', now()->month)->count(),
        ];

        $artikel_terbaru = Artikel::latest()->take(5)->get();
        $berita_terbaru  = Berita::latest()->take(5)->get();
        $dana_list       = DanaDesa::latest()->get();

        return view('admin.dashboard', compact('stats', 'artikel_terbaru', 'berita_terbaru', 'dana_list'));
    }
}