<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Berita;
use App\Models\DanaDesa;
use App\Models\Anggaran;
use App\Models\Realisasi;
use App\Models\Aspirasi;
use App\Models\Pengaduan;
use App\Models\ApbDes;
use App\Models\File; // ✅ TAMBAHKAN IMPORT INI
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function index()
    {
        // ── Statistik Keuangan ──
        $totalAnggaran = Anggaran::sum('jumlah') ?? 0;
        $totalRealisasi = Realisasi::sum('jumlah') ?? 0;
        $sisaDana = $totalAnggaran - $totalRealisasi;
        $persentaseRealisasi = $totalAnggaran > 0 ? ($totalRealisasi / $totalAnggaran) * 100 : 0;

        // ── Statistik Aspirasi & Pengaduan ──
        $totalAspirasi = Aspirasi::count();
        $pendingAspirasi = Aspirasi::where('status', 'pending')->get();
        $aspirasiPending = Aspirasi::where('status', 'pending')->count();

        $totalPengaduan = Pengaduan::count();
        $pendingPengaduan = Pengaduan::where('status', 'pending')->get();
        $pengaduanPending = Pengaduan::where('status', 'pending')->count();

        // ── Statistik Konten ──
        $totalArtikel = Artikel::count();
        $totalBerita = Berita::count();
        $totalDana = DanaDesa::count();

        // ── Aktivitas Terbaru ──
        $recentActivities = collect();
        
        // Ambil 5 anggaran terbaru
        $recentAnggaran = Anggaran::latest()->take(3)->get()->map(function($item) {
            return [
                'description' => 'Anggaran: ' . \Illuminate\Support\Str::limit($item->nama_kegiatan, 40),
                'created_at' => $item->created_at,
            ];
        });

        $recentAspirasi = Aspirasi::latest()->take(2)->get()->map(function($item) {
            return [
                'description' => 'Aspirasi: ' . \Illuminate\Support\Str::limit($item->subjek, 40),
                'created_at' => $item->created_at,
            ];
        });

        // Gabung & urutkan
        $recentActivities = collect($recentAnggaran->merge($recentAspirasi))
            ->sortByDesc('created_at')
            ->values()
            ->take(5);

        // ══════ ✅ RINGKASAN APBDES PER TAHUN ══════
        $ringkasanApbdes = [];
        $apbdesAll = ApbDes::all();
        
        if ($apbdesAll->isNotEmpty()) {
            foreach ($apbdesAll->groupBy('tahun') as $tahun => $items) {
                $ringkasanApbdes[$tahun] = [
                    'pendapatan' => $items->where('kategori', 'Pendapatan')
                        ->where('tipe', 'total')
                        ->sum('jumlah'),
                    'belanja' => $items->where('kategori', 'Belanja')
                        ->where('tipe', 'total')
                        ->sum('jumlah'),
                    'pembiayaan' => $items->where('kategori', 'Pembiayaan')
                        ->where('tipe', 'total')
                        ->sum('jumlah'),
                    'jumlah' => $items->count(),
                ];
            }
            // Sort descending (tahun terbaru di atas)
            krsort($ringkasanApbdes);
        }
        // ══════ AKHIR RINGKASAN APBDES ══════

        // ══════ ✅ BARU: AMBIL DATA FILES ══════
        $files = File::latest()->get();
        // ══════ AKHIR DATA FILES ══════

        // ── Data untuk View ──
        return view('admin.dashboard', compact(
            'totalAnggaran',
            'totalRealisasi',
            'sisaDana',
            'persentaseRealisasi',
            'totalAspirasi',
            'totalPengaduan',
            'pendingAspirasi',
            'pendingPengaduan',
            'aspirasiPending',
            'pengaduanPending',
            'totalArtikel',
            'totalBerita',
            'totalDana',
            'recentActivities',
            'ringkasanApbdes',
            'files' // ✅ TAMBAHKAN INI
        ));
    }
}