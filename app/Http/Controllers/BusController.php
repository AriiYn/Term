<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Rekap;
use Illuminate\Http\Request;
use PDF;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $bus = Bus::all();
        return view('kelolabus.index', compact('bus'));
    }

    // public function daftar()
    // {
    //     $rekap = Rekap::all();
    //     $labels = [];
    //     $data = [];

    // foreach ($rekap as $item) {

    //     $labels[] = $item->bulan;
    //     $data[] = $item->jumlah;
    // }
    //     $bus = Bus::all();
    //     $title = "DAFTAR BUS";
    //     return view('bus.index', compact('title', 'bus', 'rekap'))->with('labels', json_encode($labels))->with('data', json_encode($data));
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kelolabus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $bus = new Bus;
        $bus->nama_bus = $request->nama_bus;
        $bus->kelas = $request->kelas;
        $bus->jurusan = $request->jurusan;
        $bus->foto = $request->foto;
        if($request->hasFile('foto')){
            $request->file('foto')->move('img/', $request->file('foto')->getClientOriginalName());
            $bus->foto = $request->file('foto')->getClientOriginalName();
        }
        $bus->save();
        return redirect()->route('databus.index')->with('message', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
    
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $bus = Bus::find($id);
        return view('kelolabus.edit', ['bus' => $bus]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $bus = Bus::find($id);
        $bus->nama_bus = $request->nama_bus;
        $bus->kelas = $request->kelas;
        $bus->jurusan = $request->jurusan;
        
        // Periksa apakah ada file gambar yang diunggah
        if ($request->hasFile('foto')) {
        // Validasi file gambar (misalnya, jenis file, ukuran, dll.) jika diperlukan
        // Jika validasi sukses, maka Anda dapat menggantinya
        $request->validate([
            'foto' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Gantilah sesuai kebutuhan
        ]);

        // Pindahkan file gambar baru dan simpan nama file yang baru
        $newFileName = $request->file('foto')->getClientOriginalName();
        $request->file('foto')->move('img/', $newFileName);
        $bus->foto = $newFileName;
         }
        
        $bus->save();
        return redirect()->route('databus.index')->with('message', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bus = Bus::findOrFail($id);
        $bus->delete();

        return redirect()->route('databus.index')->with('message', 'Data berhasil dihapus!');
    }

    public function cetak_pdf()
    {
        $bus = Bus::all();
        $pdf = PDF::loadview('kelolabus.cetak_pdf', ['bus' => $bus],)->setpaper('A4','potrait');
        return $pdf->stream('Laporan_Data_Bus');
    }
}
