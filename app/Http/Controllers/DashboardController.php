<?php

namespace App\Http\Controllers;

use App\Models\Muzakki;
use App\Models\ZakatMal;
use App\Models\Fidyah; // Tambahkan ini
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // 1. Logika Zakat Fitrah
        $totalUang = Muzakki::where('user_id', $userId)->where('jenis_zakat', 'uang')->sum('jumlah_uang') ?? 0;
        $totalBeras = Muzakki::where('user_id', $userId)->where('jenis_zakat', 'beras')->sum('jumlah_beras') ?? 0;
        $totalJiwa = Muzakki::where('user_id', $userId)->sum('jumlah_jiwa') ?? 0;

        // 2. Logika Zakat Mal
        $totalZakatMal = ZakatMal::where('user_id', $userId)->sum('jumlah_zakat') ?? 0;

        // 3. Logika Fidyah
        $totalFidyahUang = Fidyah::where('user_id', $userId)->where('jenis_bayar', 'uang')->sum('jumlah_uang') ?? 0;
        $totalFidyahBeras = Fidyah::where('user_id', $userId)->where('jenis_bayar', 'beras')->sum('jumlah_beras') ?? 0;

        return view('dashboard', compact(
            'totalZakatMal', 
            'totalUang', 
            'totalBeras', 
            'totalJiwa',
            'totalFidyahUang',
            'totalFidyahBeras'
        ));
    }
}