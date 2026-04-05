<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicArtikelController;
use App\Http\Controllers\PublicBeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DanaDesaController;
use App\Models\Artikel;
use App\Models\Berita;
use App\Models\DanaDesa;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::get('/', function () {
    return view('welcome', [
        'artikel' => Artikel::latest()->take(6)->get(),
        'berita'  => Berita::latest()->take(4)->get(),
        'dana'    => DanaDesa::latest()->get(),
    ]);
})->name('home');

// Halaman Detail Artikel (Publik)
Route::get('/artikel/{id}', [PublicArtikelController::class, 'show'])->name('artikel.show');

// Halaman Detail Berita (Publik)
Route::get('/berita/{id}', [PublicBeritaController::class, 'show'])->name('berita.show');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Breeze)
|--------------------------------------------------------------------------
*/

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
| ADMIN ROUTES (butuh login)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth', 'verified'])
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Artikel (CRUD)
        Route::resource('artikel', ArtikelController::class);

        // Berita (CRUD)
        Route::resource('berita', BeritaController::class);

        // Dana Desa (CRUD)
        Route::resource('dana', DanaDesaController::class);

        // Hapus foto galeri artikel (AJAX)
        Route::delete('artikel-galeri/{id}', [ArtikelController::class, 'destroyGaleri'])
            ->name('artikel.galeri.destroy');

        // Hapus foto galeri berita (AJAX)
        Route::delete('berita-galeri/{id}', [BeritaController::class, 'destroyGaleri'])
            ->name('berita.galeri.destroy');
    });

require __DIR__ . '/auth.php';