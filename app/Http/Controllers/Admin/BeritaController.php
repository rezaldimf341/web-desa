<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\BeritaGaleri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::latest()->paginate(10);

        return view('admin.berita.index', compact('berita'));
    }

    public function create()
    {
        return view('admin.berita.create');
    }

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

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('berita/foto', 'public');
        }

        $berita = Berita::create([
            'judul'           => $request->judul,
            'isi'             => $request->isi,
            'foto'            => $fotoPath,
            'keterangan_foto' => $request->keterangan_foto,
            'status'          => $request->status ?? 'published',
        ]);

        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $foto) {
                $path = $foto->store('berita/galeri', 'public');
                BeritaGaleri::create([
                    'berita_id' => $berita->id,
                    'path'      => $path,
                ]);
            }
        }

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil ' . ($berita->status === 'published' ? 'diterbitkan' : 'disimpan sebagai draft') . '!');
    }

    public function edit(Berita $berita)
    {
        $berita->load('galeri');

        return view('admin.berita.create', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $request->validate([
            'judul'          => 'required|string|max:200',
            'isi'            => 'required|string',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'keterangan_foto'=> 'nullable|string|max:255',
            'galeri.*'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'         => 'in:published,draft',
        ]);

        if ($request->hapus_foto == '1' && $berita->foto) {
            Storage::disk('public')->delete($berita->foto);
            $berita->foto = null;
        }

        if ($request->hasFile('foto')) {
            if ($berita->foto) {
                Storage::disk('public')->delete($berita->foto);
            }
            $berita->foto = $request->file('foto')->store('berita/foto', 'public');
        }

        if ($request->hapus_galeri) {
            foreach ($request->hapus_galeri as $galeriId) {
                $galeri = BeritaGaleri::find($galeriId);
                if ($galeri && $galeri->berita_id === $berita->id) {
                    Storage::disk('public')->delete($galeri->path);
                    $galeri->delete();
                }
            }
        }

        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $foto) {
                $path = $foto->store('berita/galeri', 'public');
                BeritaGaleri::create([
                    'berita_id' => $berita->id,
                    'path'      => $path,
                ]);
            }
        }

        $berita->update([
            'judul'           => $request->judul,
            'isi'             => $request->isi,
            'keterangan_foto' => $request->keterangan_foto,
            'status'          => $request->status ?? $berita->status,
            'foto'            => $berita->foto,
        ]);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->foto) {
            Storage::disk('public')->delete($berita->foto);
        }

        foreach ($berita->galeri as $galeri) {
            Storage::disk('public')->delete($galeri->path);
            $galeri->delete();
        }

        $berita->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita berhasil dihapus!');
    }

    public function destroyGaleri($id)
    {
        $galeri = BeritaGaleri::findOrFail($id);
        Storage::disk('public')->delete($galeri->path);
        $galeri->delete();

        return response()->json(['message' => 'Foto galeri berhasil dihapus.']);
    }
}