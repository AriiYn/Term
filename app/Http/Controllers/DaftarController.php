<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Rekap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DaftarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $bus = Bus::where('nama_bus', 'LIKE', "%$search%")->get();

        $title = 'Daftar Bus';
        return view('bus.index', compact('bus','title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $bus = Bus::findOrFail($id);
        $penumpang = DB::table('penumpang')
            ->where('nama_bus', $bus->nama_bus)
            ->orderByDesc('jumlah_penumpang')
            ->get();

    $rekap = Rekap::where('nama_bus', $bus->nama_bus)->get();
    $labels = [];
    $data = [];

    foreach ($rekap as $item) {
        $labels[] = $item->bulan;
        $data[] = $item->jumlah;
    }

    $title = "DAFTAR BUS";
    return view('bus.keterangan.index', compact('bus', 'title', 'rekap', 'penumpang'))->with('labels', json_encode($labels))->with('data', json_encode($data));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
