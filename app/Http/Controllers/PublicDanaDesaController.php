<?php

namespace App\Http\Controllers;

use App\Models\ApbDes;
use Illuminate\Http\Request;

class PublicDanaDesaController extends Controller
{
    public function index(Request $request)
    {
        // ══════ ✅ DROPDOWN TAHUN ══════
        // Tahun aktif dari URL (default 2025 untuk backward compatibility)
        $tahunAktif = $request->get('tahun', '2025');
        
        // Daftar tahun yang tersedia di database
        $tahunTersedia = ApbDes::select('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun')
            ->toArray();
        
        // Pastikan tahun aktif ada di list
        if (!in_array($tahunAktif, $tahunTersedia)) {
            $tahunTersedia[] = $tahunAktif;
            rsort($tahunTersedia); // Sort descending (tahun terbaru di atas)
        }
        // ══════ AKHIR DROPDOWN TAHUN ══════

        // ══════ DATA APBDES PER TAHUN ══════
        // Ambil semua data APBDes untuk tahun yang dipilih
        $apbdes = ApbDes::where('tahun', $tahunAktif)
            ->orderBy('kode')
            ->get();
        
        // Hitung total per kategori (hanya yang tipe = 'total')
        $totalPendapatan = ApbDes::where('tahun', $tahunAktif)
            ->where('kategori', 'Pendapatan')
            ->where('tipe', 'total')
            ->sum('jumlah') ?? 0;
        
        $totalBelanja = ApbDes::where('tahun', $tahunAktif)
            ->where('kategori', 'Belanja')
            ->where('tipe', 'total')
            ->sum('jumlah') ?? 0;
        
        $totalPembiayaan = ApbDes::where('tahun', $tahunAktif)
            ->where('kategori', 'Pembiayaan')
            ->where('tipe', 'total')
            ->sum('jumlah') ?? 0;
        
        // Ambil data per bidang untuk belanja (tipe = 'subtotal')
        $bidangBelanja = ApbDes::where('tahun', $tahunAktif)
            ->where('tipe', 'subtotal')
            ->where('kategori', 'Belanja')
            ->orderBy('kode')
            ->get();
        
        // Ambil sumber pendapatan (tipe = 'subtotal')
        $sumberPendapatan = ApbDes::where('tahun', $tahunAktif)
            ->where('tipe', 'subtotal')
            ->where('kategori', 'Pendapatan')
            ->orderBy('kode')
            ->get();
        // ══════ AKHIR DATA APBDES ══════

        return view('dana.index', compact(
            'apbdes',
            'totalPendapatan',
            'totalBelanja',
            'totalPembiayaan',
            'bidangBelanja',
            'sumberPendapatan',
            'tahunAktif',      // ✅ BARU
            'tahunTersedia'    // ✅ BARU
        ));
    }
}