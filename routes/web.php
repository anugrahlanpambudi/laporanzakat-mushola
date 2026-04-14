<?php

use App\Http\Controllers\FidyahController;
use App\Http\Controllers\MuzakkiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ZakatMalController;
use App\Models\Muzakki;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
    // Logika perhitungan dipusatkan di sini
    $totalUang = Muzakki::where('jenis_zakat', 'uang')->sum('jumlah_uang') ?? 0;
    $totalBeras = Muzakki::where('jenis_zakat', 'beras')->sum('jumlah_beras') ?? 0;
    $totalJiwa = Muzakki::sum('jumlah_jiwa') ?? 0;
    $totalZakatMal = \App\Models\ZakatMal::sum('jumlah_zakat') ?? 0; // Tambahkan ini

    return view('dashboard', compact(
        'totalUang',
        'totalBeras',
        'totalJiwa',
        'totalZakatMal'
    ));
})->name('dashboard');

    Route::resource('muzakki', MuzakkiController::class);
    Route::resource('zakatmal', ZakatMalController::class)->middleware('auth');
    Route::resource('fidyah', FidyahController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fidyah
    Route::get('/laporan/fidyah', [FidyahController::class, 'laporan'])->name('fidyah.laporan');

    // Muzakki
    Route::get('/laporan/muzakki', [MuzakkiController::class, 'laporan'])->name('muzakki.laporan');

    // Zakat Mal
    Route::get('/laporan/zakatmal', [ZakatMalController::class, 'laporan'])->name('zakatmal.laporan');
});

require __DIR__ . '/auth.php';
