<?php

namespace App\Http\Controllers;

use PDF; // alias dari Barryvdh\DomPDF\Facade\Pdf
use App\Models\Fidyah;
use Illuminate\Http\Request;

class FidyahController extends Controller
{


    public function laporan()
    {
        $data = Fidyah::all();

        // Hitung total orang
        $totalOrang = $data->sum('jumlah_orang');

        // Hitung total beras dan uang
        $totalBeras = $data->where('jenis_bayar', 'beras')->sum('jumlah_beras');
        $totalUang  = $data->where('jenis_bayar', 'uang')->sum('jumlah_uang');

        // Kirim semua variabel ke view
        $pdf = PDF::loadView('laporan.fidyah', compact('data', 'totalOrang', 'totalBeras', 'totalUang'));
        return $pdf->download('laporan-fidyah.pdf');
    }



    public function index()
    {
        $data = Fidyah::all();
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
            'nama' => $request->nama,
            'jenis_bayar' => $request->jenis_bayar,
            'jumlah_hari' => $request->jumlah_hari,
            'catatan' => $request->catatan,
        ];

        if ($request->jenis_bayar === 'beras') {
            // total beras = jumlah_hari × 1 kg
            $data['jumlah_beras'] = $request->jumlah_hari * 1;
            $data['jumlah_uang'] = null;
        } else {
            // bersihkan input Rp → angka
            $nominalPerHari = preg_replace('/[^0-9]/', '', $request->jumlah_uang);
            // total uang = nominal per hari × jumlah_hari
            $data['jumlah_uang'] = $nominalPerHari * $request->jumlah_hari;
            $data['jumlah_beras'] = null;
        }

        Fidyah::create($data);
        return redirect()->route('fidyah.index')->with('success', 'Data Fidyah berhasil ditambahkan');
    }

    public function edit(Fidyah $fidyah)
    {
        return view('fidyah.edit', compact('fidyah'));
    }

    public function update(Request $request, Fidyah $fidyah)
    {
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

    public function destroy(Fidyah $fidyah)
    {
        $fidyah->delete();
        return redirect()->route('fidyah.index')->with('success', 'Data Fidyah berhasil dihapus');
    }
}
