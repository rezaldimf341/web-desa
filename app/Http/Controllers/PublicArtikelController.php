<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class PublicArtikelController extends Controller
{
    public function show($id)
    {
        $artikel = Artikel::with('galeri')->findOrFail($id);

        return view('artikel.show', compact('artikel'));
    }
}