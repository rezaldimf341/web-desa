<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\ArtikelGaleri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtikelController extends Controller
{
    /**
     * Tampilkan daftar semua artikel di admin.
     */
    public function index()
    {
        $artikel = Artikel::latest()->paginate(10);

        return view('admin.artikel.index', compact('artikel'));
    }

    /**
     * Tampilkan form tambah artikel baru.
     */
    public function create()
    {
        return view('admin.artikel.create');
    }

    /**
     * Simpan artikel baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'          => 'required|string|max:200',
            'isi'            => 'required|string',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keterangan_foto'=> 'nullable|string|max:255',
            'galeri.*'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'         => 'in:published,draft',
        ]);

        // Upload foto utama
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('artikel/foto', 'public');
        }

        // Simpan artikel
        $artikel = Artikel::create([
            'judul'           => $request->judul,
            'isi'             => $request->isi,
            'foto'            => $fotoPath,
            'keterangan_foto' => $request->keterangan_foto,
            'status'          => $request->status ?? 'published',
        ]);

        // Upload galeri foto
        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $foto) {
                $path = $foto->store('artikel/galeri', 'public');
                ArtikelGaleri::create([
                    'artikel_id' => $artikel->id,
                    'path'       => $path,
                ]);
            }
        }

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ' . ($artikel->status === 'published' ? 'diterbitkan' : 'disimpan sebagai draft') . '!');
    }

    /**
     * Tampilkan form edit artikel.
     */
    public function edit(Artikel $artikel)
    {
        $artikel->load('galeri');

        return view('admin.artikel.create', compact('artikel'));
    }

    /**
     * Update artikel yang sudah ada.
     */
    public function update(Request $request, Artikel $artikel)
    {
        $request->validate([
            'judul'          => 'required|string|max:200',
            'isi'            => 'required|string',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keterangan_foto'=> 'nullable|string|max:255',
            'galeri.*'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'         => 'in:published,draft',
        ]);

        // Hapus foto utama jika diminta
        if ($request->hapus_foto == '1' && $artikel->foto) {
            Storage::disk('public')->delete($artikel->foto);
            $artikel->foto = null;
        }

        // Ganti foto utama jika ada upload baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama dulu
            if ($artikel->foto) {
                Storage::disk('public')->delete($artikel->foto);
            }
            $artikel->foto = $request->file('foto')->store('artikel/foto', 'public');
        }

        // Hapus foto galeri yang ditandai
        if ($request->hapus_galeri) {
            foreach ($request->hapus_galeri as $galeriId) {
                $galeri = ArtikelGaleri::find($galeriId);
                if ($galeri && $galeri->artikel_id === $artikel->id) {
                    Storage::disk('public')->delete($galeri->path);
                    $galeri->delete();
                }
            }
        }

        // Upload galeri foto baru
        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $foto) {
                $path = $foto->store('artikel/galeri', 'public');
                ArtikelGaleri::create([
                    'artikel_id' => $artikel->id,
                    'path'       => $path,
                ]);
            }
        }

        // Update data artikel
        $artikel->update([
            'judul'           => $request->judul,
            'isi'             => $request->isi,
            'keterangan_foto' => $request->keterangan_foto,
            'status'          => $request->status ?? $artikel->status,
            'foto'            => $artikel->foto,
        ]);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    /**
     * Hapus artikel beserta semua foto terkait.
     */
    public function destroy(Artikel $artikel)
    {
        // Hapus foto utama
        if ($artikel->foto) {
            Storage::disk('public')->delete($artikel->foto);
        }

        // Hapus semua foto galeri
        foreach ($artikel->galeri as $galeri) {
            Storage::disk('public')->delete($galeri->path);
            $galeri->delete();
        }

        $artikel->delete();

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }

    /**
     * Hapus satu foto galeri secara individual (via AJAX/route terpisah).
     */
    public function destroyGaleri($id)
    {
        $galeri = ArtikelGaleri::findOrFail($id);

        Storage::disk('public')->delete($galeri->path);
        $galeri->delete();

        return response()->json(['message' => 'Foto galeri berhasil dihapus.']);
    }
}