<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanaDesa;
use Illuminate\Http\Request;

class DanaDesaController extends Controller
{
    public function index()
    {
        $dana      = DanaDesa::latest()->paginate(10);
        $totalDana = DanaDesa::sum('jumlah');

        return view('admin.dana.index', compact('dana', 'totalDana'));
    }

    public function create()
    {
        return view('admin.dana.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required|string|max:200',
            'jumlah'     => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'kategori'   => 'nullable|in:pemasukan,pengeluaran',
            'tahun'      => 'required|digits:4|integer|min:2000|max:2100',
        ]);

        DanaDesa::create($request->only(['judul', 'jumlah', 'keterangan', 'kategori', 'tahun']));

        return redirect()
            ->route('admin.dana.index')
            ->with('success', 'Data Dana Desa berhasil ditambahkan!');
    }

    public function edit(DanaDesa $dana)
    {
        return view('admin.dana.create', compact('dana'));
    }

    public function update(Request $request, DanaDesa $dana)
    {
        $request->validate([
            'judul'      => 'required|string|max:200',
            'jumlah'     => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'kategori'   => 'nullable|in:pemasukan,pengeluaran',
            'tahun'      => 'required|digits:4|integer|min:2000|max:2100',
        ]);

        $dana->update($request->only(['judul', 'jumlah', 'keterangan', 'kategori', 'tahun']));

        return redirect()
            ->route('admin.dana.index')
            ->with('success', 'Data Dana Desa berhasil diperbarui!');
    }

    public function destroy(DanaDesa $dana)
    {
        $dana->delete();

        return redirect()
            ->route('admin.dana.index')
            ->with('success', 'Data Dana Desa berhasil dihapus!');
    }
}