<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KategoriBukuController;
use App\Http\Controllers\KoleksiPribadiController;
use App\Http\Controllers\UlasanBukuController;

Route::get('/', function () {
    return redirect('/login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Middleware Auth (Berlaku untuk semua yang sudah login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Akses Katalog Buku & Detail (Semua Role Bisa Mengakses)
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/detail/{id}', [BukuController::class, 'show'])->name('buku.show');

    // Fitur Peminjaman Dasar
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    
    // Fitur Ulasan Buku
    Route::post('/ulasan', [UlasanBukuController::class, 'store'])->name('ulasan.store');

    // Fitur Koleksi Pribadi (Khusus Peminjam)
    Route::get('/koleksi', [KoleksiPribadiController::class, 'index'])->name('koleksi.index');
    Route::post('/koleksi', [KoleksiPribadiController::class, 'store'])->name('koleksi.store');
    Route::delete('/koleksi/{id}', [KoleksiPribadiController::class, 'destroy'])->name('koleksi.destroy');
    
    // Fitur Khusus Administrator & Petugas
    Route::middleware(['role:administrator,petugas'])->group(function () {
        // CRUD Kategori Buku
        Route::get('/kategori', [KategoriBukuController::class, 'index'])->name('kategori.index');
        Route::post('/kategori', [KategoriBukuController::class, 'store'])->name('kategori.store');
        Route::put('/kategori/{id}', [KategoriBukuController::class, 'update'])->name('kategori.update');
        Route::delete('/kategori/{id}', [KategoriBukuController::class, 'destroy'])->name('kategori.destroy');

        // CRUD Buku (Hanya Aksi Tulis/Ubah/Hapus yang dibatasi)
        Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
        Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
        Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');
        
        // Peminjaman (Aksi Mengembalikan Buku) & Laporan
        Route::put('/peminjaman/kembalikan/{id}', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });
});