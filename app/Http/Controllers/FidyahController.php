<?php

namespace App\Http\Controllers;

use App\Models\Fidyah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Barryvdh\DomPDF\Facade\Pdf;      

class FidyahController extends Controller
{
    public function laporan()
    {
        // Hanya ambil data milik user yang sedang login
        $data = Fidyah::where('user_id', Auth::id())->get();

        $totalOrang = $data->sum('jumlah_orang');
        $totalBeras = $data->where('jenis_bayar', 'beras')->sum('jumlah_beras');
        $totalUang  = $data->where('jenis_bayar', 'uang')->sum('jumlah_uang');

        
        $pdf = Pdf::loadView('laporan.fidyah', compact('data', 'totalOrang', 'totalBeras', 'totalUang'));
        return $pdf->download('laporan-fidyah.pdf');
    }

    public function index()
    {
        $data = Fidyah::where('user_id', Auth::id())->latest()->get();
        return view('fidyah.index', compact('data'));
    }

    public function create()
    {
        return view('fidyah.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jenis_bayar' => 'required|in:beras,uang',
            'jumlah_hari' => 'required|integer|min:1',
        ]);

        $data = [
            'user_id' => Auth::id(), 
            'nama' => $request->nama,
            'jenis_bayar' => $request->jenis_bayar,
            'jumlah_hari' => $request->jumlah_hari,
            'catatan' => $request->catatan,
        ];

        if ($request->jenis_bayar === 'beras') {
            $data['jumlah_beras'] = $request->jumlah_hari * 1;
            $data['jumlah_uang'] = null;
        } else {
            $nominalPerHari = preg_replace('/[^0-9]/', '', $request->jumlah_uang);
            $data['jumlah_uang'] = $nominalPerHari * $request->jumlah_hari;
            $data['jumlah_beras'] = null;
        }

        Fidyah::create($data);
        return redirect()->route('fidyah.index')->with('success', 'Data Fidyah berhasil ditambahkan');
    }

    
    public function edit($id)
    {
        $fidyah = Fidyah::where('user_id', Auth::id())->findOrFail($id);
        return view('fidyah.edit', compact('fidyah'));
    }

    public function update(Request $request, $id)
    {
        $fidyah = Fidyah::where('user_id', Auth::id())->findOrFail($id);
        
        $request->validate([
            'nama' => 'required',
            'jenis_bayar' => 'required|in:beras,uang',
            'jumlah_hari' => 'required|integer|min:1',
        ]);

        $data = [
            'nama' => $request->nama,
            'jenis_bayar' => $request->jenis_bayar,
            'jumlah_hari' => $request->jumlah_hari,
            'catatan' => $request->catatan,
        ];

        if ($request->jenis_bayar === 'beras') {
            $data['jumlah_beras'] = $request->jumlah_hari * 1;
            $data['jumlah_uang'] = null;
        } else {
            $nominalPerHari = preg_replace('/[^0-9]/', '', $request->jumlah_uang);
            $data['jumlah_uang'] = $nominalPerHari * $request->jumlah_hari;
            $data['jumlah_beras'] = null;
        }

        $fidyah->update($data);
        return redirect()->route('fidyah.index')->with('success', 'Data Fidyah berhasil diupdate');
    }

    public function destroy($id)
    {
        $fidyah = Fidyah::where('user_id', Auth::id())->findOrFail($id);
        $fidyah->delete();
        return redirect()->route('fidyah.index')->with('success', 'Data Fidyah berhasil dihapus');
    }
}