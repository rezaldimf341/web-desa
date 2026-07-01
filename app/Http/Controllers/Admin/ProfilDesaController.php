<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilDesa;
use Illuminate\Http\Request;

class ProfilDesaController extends Controller
{
    public function edit()
    {
        $profil = ProfilDesa::first();
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'tentang_desa' => 'required',
            'visi' => 'required',
            'misi' => 'required|array|min:1',
            'misi.*' => 'required|string',
            'nilai_nama' => 'required|array',
            'nilai_icon' => 'required|array',
            'nilai_deskripsi' => 'required|array',
        ]);

        $profil = ProfilDesa::first();
        
        // Format nilai-nilai menjadi array
        $nilaiNilai = [];
        foreach ($request->nilai_nama as $index => $nama) {
            if (!empty($nama)) {
                $nilaiNilai[] = [
                    'nama' => $nama,
                    'icon' => $request->nilai_icon[$index] ?? '✨',
                    'deskripsi' => $request->nilai_deskripsi[$index] ?? '',
                ];
            }
        }

        $profil->update([
            'tentang_desa' => $request->tentang_desa,
            'visi' => $request->visi,
            'misi' => $request->misi,
            'nilai_nilai' => $nilaiNilai,
        ]);

        return redirect()->route('admin.profil.edit')->with('success', 'Profil desa berhasil diperbarui!');
    }
}