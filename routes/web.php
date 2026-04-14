<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FidyahController;
use App\Http\Controllers\MuzakkiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ZakatMalController;
use Illuminate\Support\Facades\Route;

// Halaman awal sebelum login
Route::get('/', function () {
    return view('welcome');
});

// Semua halaman yang butuh login dibungkus di sini
Route::middleware(['auth'])->group(function () {

    // DASHBOARD - Memanggil index() di DashboardController
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD (Create, Read, Update, Delete) Otomatis
    Route::resource('muzakki', MuzakkiController::class);
    Route::resource('zakatmal', ZakatMalController::class);
    Route::resource('fidyah', FidyahController::class);

    // LAPORAN PDF
    Route::get('/laporan/muzakki', [MuzakkiController::class, 'laporan'])->name('muzakki.laporan');
    Route::get('/laporan/zakatmal', [ZakatMalController::class, 'laporan'])->name('zakatmal.laporan');
    Route::get('/laporan/fidyah', [FidyahController::class, 'laporan'])->name('fidyah.laporan');

    // SETTING PROFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';