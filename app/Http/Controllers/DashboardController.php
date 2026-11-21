<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $peran = $user->peran ?? 'admin';
        $stats = [
            'total_pesanan' => 0,
            'dalam_proses' => 0,
            'siap_diambil' => 0,
            'total_pendapatan' => 0,
            'total_pelanggan' => Schema::hasTable('users') ? DB::table('users')->where('peran', 'pelanggan')->count() : 0,
            'sisa_kouta_kg' => $user->sisa_kouta_kg ?? 0,
        ];

        $transaksiBaru = collect();

        if(Schema::hasTable('transaksi')){
            $query = DB::table('transaksi')
            ->leftJoin('users', 'transaksi.user_id', '=', 'users.id')
            ->select('transaksi.*', 'users.name as pelanggan_name');

            if ($peran !== 'admin'){
                $query->where('transaksi.user_id', $user->id);
            }
             
            $semuaTransaksi = $query->orderByDesc('transaksi.created_at')->get();

            $stats['total_pesanan'] = $semuaTransaksi->count();
            $stats['dalam_proses'] = $semuaTransaksi->where('status_cucian', ['Diterima', 'Dicuci', 'Dikerinkan', 'Distrika'])->count();
            $stats['siap_diambil'] = $semuaTransaksi->where('status_cucian', 'Selesai')->count();
            $stats['total_pendapatan'] = $semuaTransaksi->sum('total_bayar');

            $transaksiBaru = $semuaTransaksi->take(6);

            return view('dashboard.index', compact('user', 'peran', 'stats', 'transaksiBaru'));
        }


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
