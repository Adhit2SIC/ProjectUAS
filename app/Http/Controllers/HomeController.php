<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $layanan = Schema::hasTable('layanan')
              ? Layanan::orderBy('id', 'asc')->get()
              : collect();
        $paketKuota = TopupController::daftarPaket();

        $kodeResi = trim((string) ($request->input('kode_resi') ?? $request->input('kode_transaksi') ?? $request->input('resi')));
        $hasilResi = null;

        if ($kodeResi !== '' && Schema::hasTable('transaksi')) {
            $hasilResi = Transaksi::with('details.layanan')
                ->where('kode_transaksi', $kodeResi)
                ->first();
        }

        return view('home', compact('layanan', 'paketKuota', 'hasilResi', 'kodeResi'));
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
