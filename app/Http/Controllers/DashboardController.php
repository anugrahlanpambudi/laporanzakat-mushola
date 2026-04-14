<?php

namespace App\Http\Controllers;

use App\Models\Muzakki;
use App\Models\ZakatMal;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Pindahkan semua logic perhitungan ke sini
        $totalZakatMal = ZakatMal::sum('jumlah_zakat') ?? 0;
        $totalUang = Muzakki::where('jenis_zakat', 'uang')->sum('jumlah_uang') ?? 0;
        $totalBeras = Muzakki::where('jenis_zakat', 'beras')->sum('jumlah_beras') ?? 0;
        $totalJiwa = Muzakki::sum('jumlah_jiwa') ?? 0;

        // Kirim data ke view dashboard
        return view('dashboard', compact(
            'totalZakatMal', 
            'totalUang', 
            'totalBeras', 
            'totalJiwa'
        ));
    }
}