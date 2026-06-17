<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route Tampilan Dashboard Utama
Route::get('/dashboard', [ProductController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Semua rute di dalam grup ini wajib login (Middleware Auth)
Route::middleware('auth')->group(function () {
    
    // ==========================================
    // FITUR PRODUK / OBAT (Halaman Terpisah)
    // ==========================================
    
    // 1. Tampilan Halaman Form Tambah Produk (Baru)
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    
    // 2. Proses Simpan Data Produk Baru ke Database
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

    // ==========================================
    // FITUR PROFILE & DOKTER
    // ==========================================
    
    // Route Profile bawaan Laravel Starter Kit
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Route Update Foto Dokter
    Route::post('/profile/update-doctor-photo', [ProfileController::class, 'updateDoctorPhoto'])->name('doctor.photo.update');
});

require __DIR__.'/auth.php';