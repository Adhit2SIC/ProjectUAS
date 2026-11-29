<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Auth::user()->peran !== 'admin', 403);

        $search = $request->input('search');

        $pelanggan = User::where('peran', 'pelanggan')
            ->when($search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->orderBy('name', 'asc')
            ->get();

        return view('pelanggan.index', compact('pelanggan', 'search'));
    }

    public function edit(User $pelanggan)
    {
        abort_if(Auth::user()->peran !== 'admin', 403);

        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, User $pelanggan)
    {
        abort_if(Auth::user()->peran !== 'admin', 403);

        $validated = $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email,' . $pelanggan->id,
            'no_hp'         => 'nullable|string|max:20',
            'sisa_kuota_kg' => 'required|numeric|min:0',
        ]);

        $pelanggan->update($validated);

        return redirect()->route('pelanggan.index')
            ->with('success', "Data pelanggan {$pelanggan->name} berhasil diperbarui!");
    }

    public function destroy(User $pelanggan)
    {
        abort_if(Auth::user()->peran !== 'admin', 403);

        $nama = $pelanggan->name;
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', "Akun pelanggan {$nama} berhasil dihapus.");
    }
}