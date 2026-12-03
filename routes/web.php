<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\KontakController as AdminKontakController;
use App\Http\Controllers\Admin\ProyekController as AdminProyekController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\UlasanController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/proyek', [ProyekController::class, 'index'])->name('proyek');
Route::get('/proyek/{portofolio}', [ProyekController::class, 'show'])->name('proyek.show');
Route::post('/proyek/{portofolio}/ulasan', [UlasanController::class, 'store'])->name('proyek.ulasan.store');
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');
Route::post('/kontak', [ContactController::class, 'store'])->name('kontak.store');

// Autentikasi Admin
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Panel Admin (dilindungi middleware auth + prefix /admin)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('kategori', AdminKategoriController::class)
        ->parameters(['kategori' => 'kategori'])
        ->except('show');
    Route::resource('proyek', AdminProyekController::class)
        ->parameters(['proyek' => 'portofolio'])
        ->except('show');
    Route::get('/kontak', [AdminKontakController::class, 'index'])->name('kontak.index');
    Route::delete('/kontak/{kontak}', [AdminKontakController::class, 'destroy'])->name('kontak.destroy');
});
