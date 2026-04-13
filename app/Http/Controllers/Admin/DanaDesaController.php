<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DanaDesa;
use Illuminate\Http\Request;

class DanaDesaController extends Controller
{
    public function index()
    {
        $dana = DanaDesa::latest()->paginate(10);

        // Hitung keuangan
        $totalMasuk = DanaDesa::where('kategori', 'pemasukan')->sum('jumlah');
        $totalKeluar = DanaDesa::where('kategori', 'pengeluaran')->sum('jumlah');
        $saldo = $totalMasuk - $totalKeluar;

        return view('admin.dana.index', compact(
            'dana',
            'saldo',
            'totalMasuk',
            'totalKeluar'
        ));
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
            'kategori'   => 'required|in:pemasukan,pengeluaran',
            'tahun'      => 'required|digits:4|integer|min:2000|max:2100',
        ]);

        // Hitung saldo saat ini
        $totalMasuk = DanaDesa::where('kategori', 'pemasukan')->sum('jumlah');
        $totalKeluar = DanaDesa::where('kategori', 'pengeluaran')->sum('jumlah');
        $saldo = $totalMasuk - $totalKeluar;

        // ❗ CEK SALDO (agar tidak minus)
        if ($request->kategori == 'pengeluaran' && $request->jumlah > $saldo) {
            return back()->with('error', 'Saldo tidak mencukupi!');
        }

        DanaDesa::create([
            'judul'      => $request->judul,
            'jumlah'     => $request->jumlah,
            'keterangan' => $request->keterangan,
            'kategori'   => $request->kategori,
            'tahun'      => $request->tahun,
        ]);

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
            'kategori'   => 'required|in:pemasukan,pengeluaran',
            'tahun'      => 'required|digits:4|integer|min:2000|max:2100',
        ]);

        // Hitung saldo TANPA data yang sedang di-edit
        $totalMasuk = DanaDesa::where('kategori', 'pemasukan')
            ->where('id', '!=', $dana->id)
            ->sum('jumlah');

        $totalKeluar = DanaDesa::where('kategori', 'pengeluaran')
            ->where('id', '!=', $dana->id)
            ->sum('jumlah');

        $saldo = $totalMasuk - $totalKeluar;

        // ❗ CEK SALDO saat update
        if ($request->kategori == 'pengeluaran' && $request->jumlah > $saldo) {
            return back()->with('error', 'Saldo tidak mencukupi untuk update!');
        }

        $dana->update([
            'judul'      => $request->judul,
            'jumlah'     => $request->jumlah,
            'keterangan' => $request->keterangan,
            'kategori'   => $request->kategori,
            'tahun'      => $request->tahun,
        ]);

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
