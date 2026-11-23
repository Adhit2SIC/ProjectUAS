<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Layanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $user   = Auth::user();
        $search = $request->input('search');
        $status = $request->input('status');

        $transaksi = Transaksi::with(['details.layanan', 'user'])
            ->when($user->peran !== 'admin', function ($q) use ($user) {
                return $q->where('user_id', $user->id);
            })
            ->when($search, function ($q, $search) {
                return $q->where(function ($sub) use ($search) {
                    $sub->where('kode_transaksi', 'like', "%{$search}%")
                        ->orWhere('catatan', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($u) use ($search) {
                            $u->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status, function ($q, $status) {
                return $q->where('status_cucian', $status);
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('transaksi.index', compact('transaksi', 'search', 'status'));
    }

    public function create()
    {
        $user      = Auth::user();
        $layanan   = Layanan::orderBy('nama_layanan', 'asc')->get();
        $pelanggan = $user->peran === 'admin'
            ? User::where('peran', 'pelanggan')->orderBy('name', 'asc')->get()
            : collect([$user]);

        return view('transaksi.create', compact('layanan', 'pelanggan'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'items'              => 'required|array|min:1',
            'items.*.layanan_id' => 'required|exists:layanan,id',
            'items.*.berat_kg'   => 'required|numeric|min:0.1',
            'metode_bayar'       => 'required|in:tunai,kuota',
            'catatan'            => 'nullable|string|max:255',
        ];

        if ($user->peran === 'admin') {
            $rules['tipe_pelanggan'] = 'required|in:member,umum';
            $rules['user_id']        = 'required_if:tipe_pelanggan,member|nullable|exists:users,id';
            $rules['nama_umum']      = 'required_if:tipe_pelanggan,umum|nullable|string|max:100';
        }

        $validated = $request->validate($rules, [
            'items.required'              => 'Minimal pilih 1 paket layanan.',
            'items.*.layanan_id.required' => 'Paket layanan wajib dipilih.',
            'items.*.berat_kg.required'   => 'Berat cucian (Kg) wajib diisi.',
            'items.*.berat_kg.min'        => 'Berat cucian minimal 0.1 Kg.',
            'user_id.required_if'         => 'Silakan pilih pelanggan member.',
            'nama_umum.required_if'       => 'Nama pelanggan umum wajib diisi.',
        ]);

        // Tentukan pelanggan member atau walk-in
        $member  = null;
        $catatan = trim($validated['catatan'] ?? '');

        if ($user->peran === 'admin') {
            if ($validated['tipe_pelanggan'] === 'member') {
                $member = User::findOrFail($validated['user_id']);
            } else {
                $catatan = 'Pelanggan Umum: ' . $validated['nama_umum'] . ($catatan !== '' ? ' | ' . $catatan : '');
            }
        } else {
            $member = $user;
        }

        // Hitung rincian setiap item untuk detail_transaksi
        $totalBeratKg = 0;
        $totalTagihan = 0;
        $detailRows   = [];

        foreach ($validated['items'] as $item) {
            $layanan  = Layanan::findOrFail($item['layanan_id']);
            $berat    = (float) $item['berat_kg'];
            $harga    = (int) $layanan->harga_per_kg;
            $subtotal = (int) round($berat * $harga);

            $totalBeratKg += $berat;
            $totalTagihan += $subtotal;

            $detailRows[] = [
                'layanan_id'   => $layanan->id,
                'berat_kg'     => $berat,
                'harga_satuan' => $harga,
                'subtotal'     => $subtotal,
            ];
        }

        // Cek saldo kuota jika metode bayar = kuota
        if ($validated['metode_bayar'] === 'kuota') {
            if (!$member) {
                return back()->withInput()->withErrors([
                    'metode_bayar' => 'Pembayaran potong kuota hanya berlaku untuk pelanggan member terdaftar.',
                ]);
            }

            if ((float) $member->sisa_kuota_kg < $totalBeratKg) {
                return back()->withInput()->withErrors([
                    'metode_bayar' => "Kuota {$member->name} tidak cukup (Sisa: " . number_format($member->sisa_kuota_kg, 2) . " Kg, Butuh: " . number_format($totalBeratKg, 2) . " Kg).",
                ]);
            }
        }

        // Generate kode nota unik: TRX-YYYYMMDD-001
        $tanggalKode   = now()->format('Ymd');
        $urutanHariIni = Transaksi::whereDate('created_at', today())->count() + 1;
        $kodeTransaksi = 'TRX-' . $tanggalKode . '-' . str_pad($urutanHariIni, 3, '0', STR_PAD_LEFT);

        $transaksi = DB::transaction(function () use ($member, $validated, $kodeTransaksi, $totalBeratKg, $totalTagihan, $catatan, $detailRows) {
            if ($validated['metode_bayar'] === 'kuota' && $member) {
                $member->decrement('sisa_kuota_kg', $totalBeratKg);
            }

            $trx = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'user_id'        => $member?->id,
                'metode_bayar'   => $validated['metode_bayar'],
                'total_berat_kg' => $totalBeratKg,
                'total_harga'    => $validated['metode_bayar'] === 'kuota' ? 0 : $totalTagihan,
                'status_cucian'  => 'Diterima',
                'catatan'        => $catatan !== '' ? $catatan : null,
            ]);

            foreach ($detailRows as $row) {
                DetailTransaksi::create([
                    'transaksi_id' => $trx->id,
                    'layanan_id'   => $row['layanan_id'],
                    'berat_kg'     => $row['berat_kg'],
                    'harga_satuan' => $row['harga_satuan'],
                    'subtotal'     => $row['subtotal'],
                ]);
            }

            return $trx;
        });

        return redirect()->route('transaksi.show', $transaksi->id)
            ->with('success', "Transaksi {$transaksi->kode_transaksi} berhasil disimpan!");
    }

    public function show(Transaksi $transaksi)
    {
        $user = Auth::user();
        if ($user->peran !== 'admin' && $transaksi->user_id !== $user->id) {
            abort(403);
        }

        $transaksi->load(['details.layanan', 'user']);

        return view('transaksi.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        abort_if(Auth::user()->peran !== 'admin', 403);

        $validated = $request->validate([
            'status_cucian' => 'required|in:Diterima,Dicuci,Disetrika,Siap Diambil,Selesai',
        ]);

        $transaksi->update([
            'status_cucian' => $validated['status_cucian'],
        ]);

        return back()->with('success', "Status nota {$transaksi->kode_transaksi} diubah menjadi {$validated['status_cucian']}.");
    }

    public function destroy(Transaksi $transaksi)
    {
        abort_if(Auth::user()->peran !== 'admin', 403);

        DB::transaction(function () use ($transaksi) {
            // Kembalikan kuota pelanggan jika transaksi dibatalkan/dihapus
            if ($transaksi->metode_bayar === 'kuota' && $transaksi->user) {
                $transaksi->user->increment('sisa_kuota_kg', $transaksi->total_berat_kg);
            }

            $transaksi->delete();
        });

        return redirect()->route('transaksi.index')
            ->with('success', "Transaksi {$transaksi->kode_transaksi} berhasil dihapus.");
    }
}
