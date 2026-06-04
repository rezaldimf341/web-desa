<?php

namespace App\Http\Controllers;

use App\Models\ApbDes;
use Illuminate\Http\Request;

class PublicDanaDesaController extends Controller
{
    public function index()
    {
        // Ambil semua data APBDes 2025
        $apbdes = ApbDes::where('tahun', '2025')->orderBy('kode')->get();
        
        // Hitung total per kategori (hanya yang tipe = 'total')
        $totalPendapatan = ApbDes::where('tahun', '2025')
            ->where('kategori', 'Pendapatan')
            ->where('tipe', 'total')
            ->sum('jumlah') ?? 0;
        
        $totalBelanja = ApbDes::where('tahun', '2025')
            ->where('kategori', 'Belanja')
            ->where('tipe', 'total')
            ->sum('jumlah') ?? 0;
        
        $totalPembiayaan = ApbDes::where('tahun', '2025')
            ->where('kategori', 'Pembiayaan')
            ->where('tipe', 'total')
            ->sum('jumlah') ?? 0;
        
        // Ambil data per bidang untuk belanja (tipe = 'subtotal')
        $bidangBelanja = ApbDes::where('tahun', '2025')
            ->where('tipe', 'subtotal')
            ->where('kategori', 'Belanja')
            ->orderBy('kode')
            ->get();
        
        // Ambil sumber pendapatan (tipe = 'subtotal')
        $sumberPendapatan = ApbDes::where('tahun', '2025')
            ->where('tipe', 'subtotal')
            ->where('kategori', 'Pendapatan')
            ->orderBy('kode')
            ->get();
        
        return view('dana.index', compact(
            'apbdes',
            'totalPendapatan',
            'totalBelanja',
            'totalPembiayaan',
            'bidangBelanja',
            'sumberPendapatan'
        ));
    }
}