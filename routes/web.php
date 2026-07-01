<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicArtikelController;
use App\Http\Controllers\PublicBeritaController;
use App\Http\Controllers\PublicDanaDesaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DanaDesaController as AdminDanaDesaController;
use App\Http\Controllers\Admin\KeuanganController;
use App\Http\Controllers\Admin\AnggaranController;
use App\Http\Controllers\Admin\RealisasiController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\AspirasiController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfilDesaController;
use App\Http\Controllers\Admin\ApbDesController;
use App\Http\Controllers\Admin\FileController; // ✅ TAMBAHKAN IMPORT INI
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Tanpa Login)
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Publik - Artikel, Berita, Dana Desa
Route::get('/artikel', [PublicArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{id}', [PublicArtikelController::class, 'show'])->name('artikel.show');

Route::get('/berita', [PublicBeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [PublicBeritaController::class, 'show'])->name('berita.show');

Route::get('/dana-desa', [PublicDanaDesaController::class, 'index'])->name('dana.index');

// ✅ TAMBAHAN: Route Publik untuk Download Dokumen (Tanpa Login)
Route::get('/files/{id}/download', [FileController::class, 'download'])->name('public.files.download');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Butuh Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ══════ ✅ FILE MANAGEMENT (BARU) ══════
    Route::get('files', [FileController::class, 'index'])->name('files.index');
    Route::post('files', [FileController::class, 'store'])->name('files.store');
    Route::get('files/{id}/download', [FileController::class, 'download'])->name('files.download');
    Route::delete('files/{id}', [FileController::class, 'destroy'])->name('files.destroy');

    // ══════ ✅ PROFIL DESA ══════
    Route::get('/profil', [ProfilDesaController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilDesaController::class, 'update'])->name('profil.update');
    
    // Keuangan
    Route::resource('keuangan', KeuanganController::class);
    
    // Anggaran
    Route::resource('anggaran', AnggaranController::class);
    
    // Realisasi
    Route::resource('realisasi', RealisasiController::class);
    
    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('laporan/generate', [LaporanController::class, 'generate'])->name('laporan.generate');
    
    // Aspirasi
    Route::resource('aspirasi', AspirasiController::class);
    
    // Pengaduan
    Route::resource('pengaduan', PengaduanController::class);
    
    // Dana Desa (Admin)
    Route::resource('dana', AdminDanaDesaController::class);
    
    // Artikel & Berita (Admin)
    Route::resource('artikel', AdminArtikelController::class);
    Route::resource('berita', AdminBeritaController::class);
    
    // ══════ ✅ APBDES MULTI-TAHUN ══════
    Route::get('apbdes', [ApbDesController::class, 'index'])->name('apbdes.index');
    Route::post('apbdes/import', [ApbDesController::class, 'import'])->name('apbdes.import');
    Route::post('apbdes/clear', [ApbDesController::class, 'clear'])->name('apbdes.clear');
    Route::post('apbdes/duplicate', [ApbDesController::class, 'duplicate'])->name('apbdes.duplicate');
    Route::delete('apbdes/{id}', [ApbDesController::class, 'destroy'])->name('apbdes.destroy');
    
    // Users
    Route::resource('users', UserController::class);
});