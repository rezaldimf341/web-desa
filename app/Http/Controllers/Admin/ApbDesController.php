<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\ApbDesImport;
use App\Models\ApbDes;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ApbDesController extends Controller
{
    /**
     * Display APBDes with year filter (dropdown tahun)
     */
    public function index(Request $request)
    {
        // ══════ ✅ DROPDOWN TAHUN ══════
        // Tahun aktif dari request (default 2025 untuk backward compatibility)
        $tahunAktif = $request->get('tahun', '2025');
        
        // Daftar tahun yang tersedia di database + tahun aktif
        $tahunTersedia = ApbDes::select('tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun')
            ->toArray();
        
        // Tambahkan tahun aktif jika belum ada di list
        if (!in_array($tahunAktif, $tahunTersedia)) {
            array_unshift($tahunTersedia, $tahunAktif);
            sort($tahunTersedia);
            $tahunTersedia = array_reverse($tahunTersedia);
        }
        
        // Tambahkan tahun-tahun berikutnya untuk opsi baru (2025 → 2030)
        $tahunSekarang = (int) date('Y');
        for ($t = $tahunSekarang; $t <= $tahunSekarang + 5; $t++) {
            if (!in_array((string) $t, $tahunTersedia)) {
                $tahunTersedia[] = (string) $t;
            }
        }
        // Sort descending (tahun terbaru di atas)
        rsort($tahunTersedia);
        // ══════ AKHIR DROPDOWN TAHUN ══════

        // Data APBDes untuk tahun yang dipilih
        $apbdes = ApbDes::where('tahun', $tahunAktif)
            ->orderBy('kode')
            ->get()
            ->groupBy('kategori');
        
        // Total per kategori untuk tahun aktif
        $totalPendapatan = ApbDes::where('kategori', 'Pendapatan')
            ->where('tahun', $tahunAktif)
            ->sum('jumlah');
        
        $totalBelanja = ApbDes::where('kategori', 'Belanja')
            ->where('tahun', $tahunAktif)
            ->sum('jumlah');
        
        $totalPembiayaan = ApbDes::where('kategori', 'Pembiayaan')
            ->where('tahun', $tahunAktif)
            ->sum('jumlah');

        // Total semua item tahun aktif
        $totalItems = ApbDes::where('tahun', $tahunAktif)->count();

        return view('admin.apbdes.index', compact(
            'apbdes',
            'totalPendapatan',
            'totalBelanja',
            'totalPembiayaan',
            'totalItems',
            'tahunAktif',
            'tahunTersedia'
        ));
    }

    /**
     * Import Excel dengan tahun dinamis
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
            'tahun' => 'required|integer|min:2020|max:2100',
        ], [
            'file.required' => 'File Excel wajib dipilih',
            'file.mimes' => 'Format file harus .xlsx, .xls, atau .csv',
            'file.max' => 'Ukuran file maksimal 10MB',
            'tahun.required' => 'Tahun anggaran wajib dipilih',
        ]);

        $tahun = $request->input('tahun');

        try {
            // Hapus data lama untuk tahun yang dipilih SAJA
            $deleted = ApbDes::where('tahun', $tahun)->delete();
            \Log::info("Data tahun {$tahun} dihapus: {$deleted} records");
            
            // Import file Excel untuk tahun yang dipilih
            Excel::import(new ApbDesImport($tahun), $request->file('file'));
            
            // Verifikasi hasil import
            $count = ApbDes::where('tahun', $tahun)->count();
            $totalPendapatan = ApbDes::where('tahun', $tahun)
                ->where('kategori', 'Pendapatan')
                ->where('tipe', 'total')
                ->sum('jumlah');
            $totalBelanja = ApbDes::where('tahun', $tahun)
                ->where('kategori', 'Belanja')
                ->where('tipe', 'total')
                ->sum('jumlah');
            
            \Log::info("Import tahun {$tahun} berhasil: {$count} records");
            \Log::info("Total Pendapatan: Rp {$totalPendapatan}");
            \Log::info("Total Belanja: Rp {$totalBelanja}");
            
            return redirect()
                ->route('admin.apbdes.index', ['tahun' => $tahun])
                ->with('success', "✅ Berhasil import {$count} data untuk tahun {$tahun}! Total Pendapatan: Rp " . number_format($totalPendapatan, 0, ',', '.'));
                
        } catch (\Exception $e) {
            \Log::error("Error import APBDes tahun {$tahun}: " . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', '❌ Gagal import: ' . $e->getMessage());
        }
    }

    /**
     * Hapus satu item APBDes
     */
    public function destroy($id)
    {
        $apbdes = ApbDes::findOrFail($id);
        $tahun = $apbdes->tahun; // Simpan tahun sebelum dihapus
        $apbdes->delete();

        return redirect()
            ->route('admin.apbdes.index', ['tahun' => $tahun])
            ->with('success', 'Data berhasil dihapus!');
    }

    /**
     * Hapus semua data APBDes untuk tahun tertentu
     */
    public function clear(Request $request)
    {
        $tahun = $request->input('tahun', '2025');
        
        ApbDes::where('tahun', $tahun)->delete();
        
        return redirect()
            ->route('admin.apbdes.index', ['tahun' => $tahun])
            ->with('success', "Semua data APBDes tahun {$tahun} berhasil dihapus!");
    }

    /**
     * Duplikat data APBDes dari tahun lama ke tahun baru
     */
    public function duplicate(Request $request)
    {
        $request->validate([
            'tahun_asal' => 'required|integer',
            'tahun_tujuan' => 'required|integer|different:tahun_asal',
        ]);

        $tahunAsal = $request->input('tahun_asal');
        $tahunTujuan = $request->input('tahun_tujuan');

        try {
            // Cek apakah tahun tujuan sudah ada data
            $existingCount = ApbDes::where('tahun', $tahunTujuan)->count();
            if ($existingCount > 0) {
                return redirect()
                    ->back()
                    ->with('error', "Tahun {$tahunTujuan} sudah memiliki {$existingCount} data. Hapus dulu atau pilih tahun lain.");
            }

            // Ambil data tahun asal
            $dataAsal = ApbDes::where('tahun', $tahunAsal)->get();
            
            if ($dataAsal->isEmpty()) {
                return redirect()
                    ->back()
                    ->with('error', "Tidak ada data di tahun {$tahunAsal} untuk diduplikat.");
            }

            // Duplikat ke tahun baru
            $count = 0;
            foreach ($dataAsal as $item) {
                ApbDes::create([
                    'tahun' => $tahunTujuan,
                    'kategori' => $item->kategori,
                    'tipe' => $item->tipe,
                    'kode' => $item->kode,
                    'bidang' => $item->bidang,
                    'jumlah' => $item->jumlah,
                    'keterangan' => $item->keterangan,
                ]);
                $count++;
            }

            return redirect()
                ->route('admin.apbdes.index', ['tahun' => $tahunTujuan])
                ->with('success', "✅ Berhasil duplikat {$count} data dari tahun {$tahunAsal} ke {$tahunTujuan}!");

        } catch (\Exception $e) {
            \Log::error("Error duplikat APBDes: " . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', '❌ Gagal duplikat: ' . $e->getMessage());
        }
    }
}