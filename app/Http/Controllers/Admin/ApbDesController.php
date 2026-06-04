<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\ApbDesImport;
use App\Models\ApbDes;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ApbDesController extends Controller
{
    public function index()
{
    $apbdes = ApbDes::where('tahun', '2025')
        ->orderBy('kode')
        ->get()
        ->groupBy('kategori');
    
    // Debug: Lihat semua data
    // dd(ApbDes::all()->toArray());
    
    $totalPendapatan = ApbDes::where('kategori', 'Pendapatan')
        ->where('tahun', '2025')
        ->sum('jumlah');
    
    $totalBelanja = ApbDes::where('kategori', 'Belanja')
        ->where('tahun', '2025')
        ->sum('jumlah');
    
    $totalPembiayaan = ApbDes::where('kategori', 'Pembiayaan')
        ->where('tahun', '2025')
        ->sum('jumlah');

    return view('admin.apbdes.index', compact(
        'apbdes',
        'totalPendapatan',
        'totalBelanja',
        'totalPembiayaan'
    ));
}

public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv|max:10240',
    ], [
        'file.required' => 'File Excel wajib dipilih',
        'file.mimes' => 'Format file harus .xlsx, .xls, atau .csv',
        'file.max' => 'Ukuran file maksimal 10MB',
    ]);

    try {
        // Hapus data lama SEBELUM import
        $deleted = ApbDes::where('tahun', '2025')->delete();
        \Log::info("Data lama dihapus: {$deleted} records");
        
        // Import file Excel
        Excel::import(new ApbDesImport('2025'), $request->file('file'));
        
        // Verifikasi hasil import
        $count = ApbDes::where('tahun', '2025')->count();
        $totalPendapatan = ApbDes::where('tahun', '2025')->where('kategori', 'Pendapatan')->where('tipe', 'total')->sum('jumlah');
        $totalBelanja = ApbDes::where('tahun', '2025')->where('kategori', 'Belanja')->where('tipe', 'total')->sum('jumlah');
        
        \Log::info("Import berhasil: {$count} records");
        \Log::info("Total Pendapatan: Rp {$totalPendapatan}");
        \Log::info("Total Belanja: Rp {$totalBelanja}");
        
        return redirect()
            ->route('admin.apbdes.index')
            ->with('success', "✅ Berhasil import {$count} data! Total Pendapatan: Rp " . number_format($totalPendapatan, 0, ',', '.'));
            
    } catch (\Exception $e) {
        \Log::error("Error import APBDes: " . $e->getMessage());
        return redirect()
            ->back()
            ->with('error', '❌ Gagal import: ' . $e->getMessage());
    }
}

    public function destroy($id)
    {
        $apbdes = ApbDes::findOrFail($id);
        $apbdes->delete();

        return redirect()
            ->route('admin.apbdes.index')
            ->with('success', 'Data berhasil dihapus!');
    }

    public function clear()
    {
        ApbDes::where('tahun', '2025')->delete();
        
        return redirect()
            ->route('admin.apbdes.index')
            ->with('success', 'Semua data APBDes 2025 berhasil dihapus!');
    }
}