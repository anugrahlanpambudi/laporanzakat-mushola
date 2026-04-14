<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf; 
use Illuminate\Http\Request;
use App\Models\Muzakki;

class MuzakkiController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function laporan()
    {
        $data = Muzakki::where('user_id', Auth::id())->get();

        $totalJiwa  = $data->sum('jumlah_jiwa');
        $totalBeras = $data->where('jenis_zakat', 'beras')->sum('jumlah_beras');
        $totalUang  = $data->where('jenis_zakat', 'uang')->sum('jumlah_uang');

        $pdf = Pdf::loadView('laporan.muzakki', compact('data', 'totalJiwa', 'totalBeras', 'totalUang'));
        return $pdf->download('laporan-muzakki.pdf');
    }


    public function index()
    {
        $data = Muzakki::where('user_id', Auth::id())->latest()->get();
        return view('muzakki.index', compact('data'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('muzakki.create');
    }


    /**
     * Store a newly created resource in storage.
     */


    public function store(Request $request)
    {
        $data = $request->all();
         $data['user_id'] = Auth::id();

        if ($data['jenis_zakat'] == 'uang') {

            $uang = str_replace(['Rp', '.', ' '], '', $data['jumlah_uang']);

            $data['jumlah_uang'] = $data['jumlah_jiwa'] * (int)$uang;
            $data['jumlah_beras'] = null;
        }

        if ($data['jenis_zakat'] == 'beras') {
            $data['jumlah_beras'] = $data['jumlah_jiwa'] * 2.5;
            $data['jumlah_uang'] = null;
        }

        Muzakki::create($data);

        return redirect()->route('muzakki.index');
    }




    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $muzakki = Muzakki::where('user_id', Auth::id())->findOrFail($id);
        return view('muzakki.edit', compact('muzakki'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $muzakki = Muzakki::where('user_id', Auth::id())->findOrFail($id);
        $data = $request->all();

        if ($data['jenis_zakat'] == 'uang') {

            $uang = str_replace(['Rp', '.', ' '], '', $data['jumlah_uang']);

            $data['jumlah_uang'] = $data['jumlah_jiwa'] * (int)$uang;
            $data['jumlah_beras'] = null;
        }

        if ($data['jenis_zakat'] == 'beras') {
            $data['jumlah_beras'] = $data['jumlah_jiwa'] * 2.5;
            $data['jumlah_uang'] = null;
        }

        $muzakki->update($data);

        return redirect()->route('muzakki.index');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $muzakki = Muzakki::where('user_id', Auth::id())->findOrFail($id);
        $muzakki->delete();

        return redirect()->route('muzakki.index');
    }
}
