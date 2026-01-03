<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use PDF;

class KelolaeventController extends Controller
{
    public function index()
    {
        $event = Event::all();
        return view('kelolaevent.index', compact('event'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kelolaevent.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $event = new Event;
        $event->nama_event = $request->nama_event;
        $event->jurusan = $request->jurusan;
        $event->jumlah_penumpang = $request->jumlah_penumpang;
        $event->save();

        return redirect()->route('kelolaevent.index')->with('message', 'Data berhasil ditambahkan!');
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
        $event = Event::find($id);
        return view('kelolaevent.edit', ['event' => $event]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $event = Event::find($id);
        $event->nama_event = $request->nama_event;
        $event->jurusan = $request->jurusan;
        $event->jumlah_penumpang = $request->jumlah_penumpang;
        $event->save();

        return redirect()->route('kelolaevent.index')->with('message', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return redirect()->route('kelolaevent.index')->with('message', 'Data berhasil dihapus!');
    }

    public function cetak_pdf()
    {
        $event = Event::all();
        $pdf = PDF::loadview('kelolaevent.cetak_pdf', ['event' => $event],)->setpaper('A4','potrait');
        return $pdf->stream('Laporan_Data_Event');
    }
}
