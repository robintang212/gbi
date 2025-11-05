<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page (public) → HomeController@index
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman publik sederhana (sementara pakai view statis)
Route::view('/profil', 'pages.profil')->name('profil');
Route::view('/kegiatan', 'pages.kegiatan')->name('kegiatan');
Route::view('/renungan', 'pages.renungan')->name('renungan');
Route::view('/pelayanan', 'pages.pelayanan')->name('pelayanan');
Route::view('/donasi', 'pages.donasi')->name('donasi');

// Dashboard (bawaan Breeze) — tetap
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile (bawaan Breeze) — tetap
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
