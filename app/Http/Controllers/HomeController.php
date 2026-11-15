<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      
        $hasilResi = null;

        $layanan = collect([
            (object) [
                'nama_layanan' => 'Cuci Komplit Reguler',
                'estimasi_hari' => '2',
                'deskripsi' => 'Cuci bersih, kering, setrika uap, dan parfum eksklusif.',
                'harga_per_kg' => 7000,
            ],
            (object) [
                'nama_layanan' => 'Cuci Kilat Express',
                'estimasi_hari' => '1',
                'deskripsi' => 'Layanan prioritas selesai dalam 24 jam, bersih dan wangi.',
                'harga_per_kg' => 12000,
            ],
            (object) [
                'nama_layanan' => 'Setrika Saja',
                'estimasi_hari' => 2,
                'deskripsi' => 'Setrika uap rapi dan lipat siap masuk lemari.',
                'harga_per_kg' => 5000,
            ],
    
        ]);
        return view('home', compact('layanan', 'hasilResi'));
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
