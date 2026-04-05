<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class PublicBeritaController extends Controller
{
    public function show($id)
    {
        $berita = Berita::with('galeri')->findOrFail($id);

        return view('berita.show', compact('berita'));
    }
}