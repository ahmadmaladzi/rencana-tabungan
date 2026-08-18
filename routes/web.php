<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenabungController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TabunganController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Halaman awal (landing), redirect ke home kalau sudah login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('home')
        : Inertia::render('Welcome');
});

Route::middleware('auth')->group(function () {
    // Home: menampilkan semua tabungan milik user
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // CRUD Tabungan
    Route::resource('tabungan', TabunganController::class)->except(['show']);

    // Menabung
    Route::get('/menabung', [MenabungController::class, 'create'])->name('menabung.create');
    Route::post('/menabung', [MenabungController::class, 'store'])->name('menabung.store');

    // Profile bawaan Breeze (boleh dihapus kalau tidak dipakai)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
