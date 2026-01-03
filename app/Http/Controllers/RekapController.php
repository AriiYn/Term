<?php

namespace App\Http\Controllers;

use App\Models\Rekap;
use Illuminate\Http\Request;
use PDF;

class RekapController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rekap = Rekap::all();
        return view('rekap.index', compact('rekap'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('rekap.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rekap = new Rekap;
        $rekap->nama_bus = $request->nama_bus;
        $rekap->bulan = $request->bulan;
        $rekap->jumlah = $request->jumlah;
        $rekap->save();

        return redirect()->route('rekap.index')->with('message', 'Data berhasil ditambahkan!');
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
    public function edit(string $id)
    {
        $rekap = Rekap::find($id);
        return view('rekap.edit', ['rekap' => $rekap]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $rekap = Rekap::find($id);
        $rekap->nama_bus = $request->nama_bus;
        $rekap->bulan = $request->bulan;
        $rekap->jumlah = $request->jumlah;
        $rekap->save();

        return redirect()->route('rekap.index')->with('message', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $rekap = Rekap::findOrFail($id);
        $rekap->delete();

        return redirect()->route('rekap.index')->with('message', 'Data berhasil dihapus!');
    }
    
    public function cetak_pdf()
    {
        $rekap = Rekap::all();
        $pdf = PDF::loadview('rekap.cetak_pdf', ['rekap' => $rekap],)->setpaper('A4','potrait');
        return $pdf->stream('Laporan_Data_Rekap');
    }
}
