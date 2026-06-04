<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Keuangan;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    public function index()
    {
        $keuangan = Keuangan::latest()->paginate(10);
        return view('admin.keuangan.index', compact('keuangan'));
    }

    public function create()
    {
        return view('admin.keuangan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_anggaran' => 'required|digits:4',
            'total_anggaran' => 'required|numeric|min:0',
            'total_realisasi' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        Keuangan::create($validated);

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Data keuangan berhasil ditambahkan.');
    }

    public function show(Keuangan $keuangan)
    {
        return view('admin.keuangan.show', compact('keuangan'));
    }

    public function edit(Keuangan $keuangan)
    {
        return view('admin.keuangan.edit', compact('keuangan'));
    }

    public function update(Request $request, Keuangan $keuangan)
    {
        $validated = $request->validate([
            'tahun_anggaran' => 'required|digits:4',
            'total_anggaran' => 'required|numeric|min:0',
            'total_realisasi' => 'nullable|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $keuangan->update($validated);

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Data keuangan berhasil diupdate.');
    }

    public function destroy(Keuangan $keuangan)
    {
        $keuangan->delete();

        return redirect()->route('admin.keuangan.index')
            ->with('success', 'Data keuangan berhasil dihapus.');
    }
}