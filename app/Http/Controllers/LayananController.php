<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
     $search = $request->input('search');

        $layanan = Layanan::query()
            ->when($search, function ($query, $search) {
                return $query->where('nama_layanan', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('layanan.index', compact('layanan', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('layanan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:100',
            'harga_per_kg' => 'required|numeric|min:0',
            'estimasi_hari' => 'required|integer|min:1',
        ], [
            'nama_layanan.required'  => 'Nama layanan wajib diisi.',
            'harga_per_kg.required'  => 'Harga per Kg wajib diisi.',
            'harga_per_kg.numeric'   => 'Harga per Kg harus berupa angka.',
            'estimasi_hari.required' => 'Estimasi hari wajib diisi.',
            'estimasi_hari.min'      => 'Estimasi pengerjaan minimal 1 hari.',
        ]);

        Layanan::create($validated);
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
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
    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_layanan'  => 'required|string|max:100',
            'harga_per_kg'  => 'required|numeric|min:0',
            'estimasi_hari' => 'required|integer|min:1',
        ], [
            'nama_layanan.required'  => 'Nama layanan wajib diisi.',
            'harga_per_kg.required'  => 'Harga per Kg wajib diisi.',
            'estimasi_hari.required' => 'Estimasi hari wajib diisi.',
        ]);

        $layanan->update($validated);

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus!');
    }
}
