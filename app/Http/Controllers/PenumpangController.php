<?php

namespace App\Http\Controllers;

use App\Models\Penumpang;
use Illuminate\Http\Request;
use PDF;

class PenumpangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penumpang = Penumpang::all();
        return view('kelolapenumpang.index', compact('penumpang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kelolapenumpang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $penumpang = new Penumpang;
        $penumpang->nama_bus = $request->nama_bus;
        $penumpang->jumlah_penumpang = $request->jumlah_penumpang;
        $penumpang->jurusan = $request->jurusan;
        $penumpang->save();

        return redirect()->route('datapenumpang.index')->with('message', 'Data Berhasil Ditambahkan');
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
        $penumpang = Penumpang::find($id);
        return view('kelolapenumpang.edit', ['penumpang' => $penumpang]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $penumpang = Penumpang::find($id);
        $penumpang->nama_bus = $request->nama_bus;
        $penumpang->jumlah_penumpang = $request->jumlah_penumpang;
        $penumpang->jurusan = $request->jurusan;
        $penumpang->save();

        return redirect()->route('datapenumpang.index')->with('message', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $penumpang = Penumpang::findOrFail($id);
        $penumpang->delete();

        return redirect()->route('datapenumpang.index')->with('message', 'Data berhasil dihapus!');
    }

    public function cetak_pdf()
    {
        $penumpang = Penumpang::all();
        $pdf = PDF::loadview('kelolapenumpang.cetak_pdf', ['penumpang' => $penumpang],)->setpaper('A4','potrait');
        return $pdf->stream('Laporan_Data_Penumpang');
    }

    
}
