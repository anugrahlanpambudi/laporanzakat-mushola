<?php

namespace App\Http\Controllers;

use PDF;
use Illuminate\Http\Request;
use App\Models\ZakatMal;

class ZakatMalController extends Controller
{

    public function laporan()
    {
        $data = ZakatMal::all();

        $totalOrang = $data->sum('jumlah_muzakki');
        $totalHarta = $data->sum('jumlah_harta');
        $totalZakat = $data->sum('jumlah_zakat');

        $pdf = PDF::loadView('laporan.zakatmal', compact('data', 'totalOrang', 'totalHarta', 'totalZakat'));
        return $pdf->download('laporan-zakatmal.pdf');
    }




    public function index()
    {
        $data = ZakatMal::latest()->get();
        return view('zakatmal.index', compact('data'));
    }

    public function create()
    {
        return view('zakatmal.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jumlah_harta' => 'required',
            'harga_emas' => 'required',
            'catatan' => 'nullable|string',
        ]);

        $harta = preg_replace('/[^0-9]/', '', $request->jumlah_harta);
        $harta = (float) $harta;

        $hargaEmas = preg_replace('/[^0-9]/', '', $request->harga_emas);
        $hargaEmas = (float) $hargaEmas;

        $nisab = 85 * $hargaEmas;

        if ($harta < $nisab) {
            return redirect()->back()->with('alert', 'Harta belum mencapai nisab, belum wajib zakat.');
        }

        ZakatMal::create([
            'nama'         => $request->nama,
            'jumlah_harta' => $harta,
            'jumlah_zakat' => $harta * 0.025,
            'catatan'      => $request->catatan,
            'harga_emas'   => $hargaEmas,
        ]);

        return redirect()->route('zakatmal.index')->with('success', 'Data zakat mal berhasil dicatat.');
    }

    public function edit($id)
    {
        $zakatmal = ZakatMal::findOrFail($id);
        return view('zakatmal.edit', compact('zakatmal'));
    }

    public function update(Request $request, $id)
    {
        $zakatmal = ZakatMal::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'jumlah_harta' => 'required',
            'harga_emas' => 'required',
            'catatan' => 'nullable|string',
        ]);

        $harta = preg_replace('/[^0-9]/', '', $request->jumlah_harta);
        $harta = (float) $harta;

        $hargaEmas = preg_replace('/[^0-9]/', '', $request->harga_emas);
        $hargaEmas = (float) $hargaEmas;

        $nisab = 85 * $hargaEmas;

        if ($harta < $nisab) {
            return redirect()->back()->with('alert', 'Harta belum mencapai nisab, belum wajib zakat.');
        }

        $zakatmal->update([
            'nama'         => $request->nama,
            'jumlah_harta' => $harta,
            'jumlah_zakat' => $harta * 0.025,
            'catatan'      => $request->catatan,
            'harga_emas'   => $hargaEmas,
        ]);

        return redirect()->route('zakatmal.index')->with('success', 'Data zakat mal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $zakatmal = ZakatMal::findOrFail($id);
        $zakatmal->delete();

        return redirect()->route('zakatmal.index')->with('success', 'Data zakat mal berhasil dihapus.');
    }
}
