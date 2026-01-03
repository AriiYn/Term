<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Penumpang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "DATA PENUMPANG LIBUR LEBARAN";

        // 1. Ambil data Lebaran
        $lebaranEvents = Event::where('nama_event', 'Lebaran')->get();
        $labels = $lebaranEvents->pluck('jurusan')->toArray();
        $data = $lebaranEvents->pluck('jumlah_penumpang')->toArray();

        // 2. Ambil data Nataru
        $nataruEvents = Event::where('nama_event', 'Nataru')->get();
        $labelsNataru = $nataruEvents->pluck('jurusan')->toArray();
        $dataNataru = $nataruEvents->pluck('jumlah_penumpang')->toArray();

        // 3. Ambil Jurusan Terbanyak (Gunakan Eloquent agar lebih konsisten)
        // Kita beri nilai default (object kosong) agar tidak error "Attempt to read property on null"
        $result = Event::select('jurusan', DB::raw('SUM(jumlah_penumpang) as total_penumpang'))
            ->groupBy('jurusan')
            ->orderBy('total_penumpang', 'desc')
            ->first() ?? (object) ['jurusan' => 'Belum ada data', 'total_penumpang' => 0];

        // 4. Ambil Bus Terbanyak
        $busTerbanyak = Penumpang::select('nama_bus')
            ->groupBy('nama_bus')
            ->orderByRaw('COUNT(*) DESC')
            ->first() ?? (object) ['nama_bus' => 'Belum ada data'];
        
        // 5. Hitung Total Penumpang
        $totalPenumpangLebaran = Event::where('nama_event', 'Lebaran')->sum('jumlah_penumpang');
        $totalPenumpangNataru = Event::where('nama_event', 'Nataru')->sum('jumlah_penumpang');

        return view('event.index', compact(
            'title', 
            'result', 
            'busTerbanyak', 
            'totalPenumpangLebaran', 
            'totalPenumpangNataru'
        ))
        ->with('labels', json_encode($labels))
        ->with('data', json_encode($data))
        ->with('labelsNataru', json_encode($labelsNataru))
        ->with('dataNataru', json_encode($dataNataru));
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
        //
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
