<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HewanController; // Pastikan ini di-import
use App\Http\Controllers\KategoriHewanController; // Untuk kategori
use App\Http\Controllers\TipeKandangController;   // Untuk tipe kandang

Route::get('/', function () {
    return view('welcome');
});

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

// require __DIR__.'/auth.php';