<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class PublicArtikelController extends Controller
{
    public function index()
    {
        return view('artikel.index', [
            'artikel' => Artikel::latest()->get(),
        ]);
    }

    public function show($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('artikel.show', compact('artikel'));
    }
}