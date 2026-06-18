<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HewanController;
use App\Http\Controllers\KategoriHewanController;
use App\Http\Controllers\TipeKandangController;
use App\Http\Controllers\PostController; 

// --- PERUBAHAN DI SINI ---
// Mengubah dari redirect ke view('welcome') agar landing page muncul
Route::get('/', [PostController::class,
    'index'])->name('filamentblog.home');
// -------------------------

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ROUTE UNTUK PET HOTEL
    Route::resource('hewan', HewanController::class);
    Route::resource('kategori', KategoriHewanController::class);
    Route::resource('tipe-kandang', TipeKandangController::class);
});