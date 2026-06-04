<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class PublicBeritaController extends Controller
{
    public function index()
    {
        return view('berita.index', [
            'berita' => Berita::latest()->get(),
        ]);
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita.show', compact('berita'));
    }
}