<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Layanan;
use App\Models\Notifikasi;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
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
            ->paginate(10)
            ->withQueryString();

        return view('transaksi.index', compact('transaksi', 'search', 'status'));
    }

    public function create()
    {
        $user = Auth::user();
        $layanan = Layanan::orderBy('nama_layanan', 'asc')->get();
        $pelanggan = $user->peran === 'admin'
            ? User::where('peran', 'pelanggan')->orderBy('name', 'asc')->get()
            : collect([$user]);

        return view('transaksi.create', compact('layanan', 'pelanggan'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'items' => 'required|array|min:1',
            'items.*.layanan_id' => 'required|exists:layanan,id',
            'items.*.berat_kg' => 'required|numeric|min:0.1',
            'metode_bayar' => 'required|in:tunai,qris,transfer,kuota',
            'is_express' => 'nullable|boolean',
            'catatan' => 'nullable|string|max:255',
            'foto_cucian' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'bukti_bayar' => 'required_if:metode_bayar,qris,transfer|image|mimes:jpg,jpeg,png,webp|max:3072',
        ];

        if ($user->peran === 'admin') {
            $rules['tipe_pelanggan'] = 'required|in:member,umum';
            $rules['user_id'] = 'required_if:tipe_pelanggan,member|nullable|exists:users,id';
            $rules['nama_umum'] = 'required_if:tipe_pelanggan,umum|nullable|string|max:100';
        }

        $validated = $request->validate($rules, [
            'items.required' => 'Minimal pilih 1 paket layanan.',
            'items.*.layanan_id.required' => 'Paket layanan wajib dipilih.',
            'items.*.berat_kg.required' => 'Berat cucian (Kg) wajib diisi.',
            'items.*.berat_kg.min' => 'Berat cucian minimal 0.1 Kg.',
            'user_id.required_if' => 'Silakan pilih pelanggan member.',
            'nama_umum.required_if' => 'Nama pelanggan umum wajib diisi.',
            'foto_cucian.image' => 'Foto cucian harus berupa file gambar (JPG/PNG/WEBP).',
            'foto_cucian.max' => 'Ukuran foto cucian maksimal 3 MB.',
            'bukti_bayar.required_if' => 'Bukti pembayaran wajib diunggah untuk pembayaran QRIS atau transfer.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa file gambar (JPG/PNG/WEBP).',
            'bukti_bayar.max' => 'Ukuran bukti pembayaran maksimal 3 MB.',
        ]);

        // Tentukan pelanggan member atau walk-in
        $member = null;
        $catatan = trim($validated['catatan'] ?? '');

        if ($user->peran === 'admin') {
            if ($validated['tipe_pelanggan'] === 'member') {
                $member = User::findOrFail($validated['user_id']);
            } else {
                $catatan = $validated['nama_umum'].($catatan !== '' ? ' | '.$catatan : '');
            }
        } else {
            $member = $user;
        }

        // Hitung rincian setiap item untuk detail_transaksi
        $totalBeratKg = 0;
        $subtotalItem = 0;
        $detailRows = [];

        foreach ($validated['items'] as $item) {
            $layanan = Layanan::findOrFail($item['layanan_id']);
            $berat = (float) $item['berat_kg'];
            $harga = (int) $layanan->harga_per_kg;
            $subtotal = (int) round($berat * $harga);

            $totalBeratKg += $berat;
            $subtotalItem += $subtotal;

            $detailRows[] = [
                'layanan_id' => $layanan->id,
                'berat_kg' => $berat,
                'harga_satuan' => $harga,
                'subtotal' => $subtotal,
            ];
        }

        // Hitung biaya layanan Express (+50% dari subtotal)
        $isExpress = $request->boolean('is_express');
        $biayaExpress = $isExpress ? (int) round($subtotalItem * 0.5) : 0;
        $totalTagihan = $subtotalItem + $biayaExpress;

        // Cek saldo kuota jika metode bayar = kuota
        if ($validated['metode_bayar'] === 'kuota') {
            if (! $member) {
                return back()->withInput()->withErrors([
                    'metode_bayar' => 'Pembayaran potong kuota hanya berlaku untuk pelanggan member terdaftar.',
                ]);
            }

            if ((float) $member->sisa_kuota_kg < $totalBeratKg) {
                return back()->withInput()->withErrors([
                    'metode_bayar' => "Kuota {$member->name} tidak cukup (Sisa: ".number_format($member->sisa_kuota_kg, 2).' Kg, Butuh: '.number_format($totalBeratKg, 2).' Kg).',
                ]);
            }
        }

        // Upload foto cucian & bukti bayar (jika ada)
        $pathFotoCucian = $request->hasFile('foto_cucian')
            ? $request->file('foto_cucian')->store('cucian', 'local')
            : null;

        $pathBuktiBayar = $request->hasFile('bukti_bayar')
            ? $request->file('bukti_bayar')->store('bukti_bayar', 'local')
            : null;

        // Tentukan status pembayaran otomatis
        $metodeBayar = $validated['metode_bayar'];
        if (in_array($metodeBayar, ['qris', 'transfer']) && $user->peran !== 'admin') {
            $statusBayar = $pathBuktiBayar ? 'Menunggu Verifikasi' : 'Belum Dibayar';
        } else {
            $statusBayar = 'Lunas';
        }

        // Generate kode nota unik: TRX-YYYYMMDD-001
        $tanggalKode = now()->format('Ymd');
        $urutanHariIni = Transaksi::whereDate('created_at', today())->count() + 1;
        $kodeTransaksi = 'TRX-'.$tanggalKode.'-'.str_pad($urutanHariIni, 3, '0', STR_PAD_LEFT);

        $transaksi = DB::transaction(function () use (
            $member, $metodeBayar, $isExpress, $biayaExpress,
            $kodeTransaksi, $totalBeratKg, $totalTagihan,
            $catatan, $pathFotoCucian, $pathBuktiBayar, $statusBayar, $detailRows
        ) {
            if ($metodeBayar === 'kuota' && $member) {
                $member->decrement('sisa_kuota_kg', $totalBeratKg);
            }

            $trx = Transaksi::create([
                'kode_transaksi' => $kodeTransaksi,
                'user_id' => $member?->id,
                'metode_bayar' => $metodeBayar,
                'is_express' => $isExpress,
                'biaya_express' => $biayaExpress,
                'total_berat_kg' => $totalBeratKg,
                'total_harga' => $metodeBayar === 'kuota' ? $biayaExpress : $totalTagihan,
                'status_cucian' => 'Diterima',
                'catatan' => $catatan !== '' ? $catatan : null,
                'foto_cucian' => $pathFotoCucian,
                'bukti_bayar' => $pathBuktiBayar,
                'status_bayar' => $statusBayar,
            ]);

            foreach ($detailRows as $row) {
                DetailTransaksi::create([
                    'transaksi_id' => $trx->id,
                    'layanan_id' => $row['layanan_id'],
                    'berat_kg' => $row['berat_kg'],
                    'harga_satuan' => $row['harga_satuan'],
                    'subtotal' => $row['subtotal'],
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

    public function statusJson(Transaksi $transaksi)
    {
        $user = Auth::user();
        if ($user->peran !== 'admin' && $transaksi->user_id !== $user->id) {
            abort(403);
        }

        return response()->json([
            'status_cucian' => $transaksi->status_cucian,
            'status_bayar' => $transaksi->status_bayar,
        ]);
    }

    public function fotoCucian(Transaksi $transaksi)
    {
        $this->authorizeAttachment($transaksi);

        abort_unless($transaksi->foto_cucian, 404);

        return $this->privateFileResponse('local', $transaksi->foto_cucian);
    }

    public function buktiBayar(Transaksi $transaksi)
    {
        $this->authorizeAttachment($transaksi);

        abort_unless($transaksi->bukti_bayar, 404);

        return $this->privateFileResponse('local', $transaksi->bukti_bayar);
    }

    private function authorizeAttachment(Transaksi $transaksi): void
    {
        $user = Auth::user();
        if ($user->peran !== 'admin' && $transaksi->user_id !== $user->id) {
            abort(403);
        }
    }

    private function privateFileResponse(string $disk, string $path)
    {
        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->response($path);
        }

        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'status_cucian' => 'required|in:Diterima,Dicuci,Dikeringkan,Selesai',
        ]);

        $transaksi->update([
            'status_cucian' => $validated['status_cucian'],
        ]);

        if ($transaksi->user_id) {
            Notifikasi::create([
                'user_id' => $transaksi->user_id,
                'judul' => 'Status Cucian Diperbarui',
                'pesan' => "Pesanan {$transaksi->kode_transaksi} saat ini berstatus: {$validated['status_cucian']}.",
            ]);
        }

        return back()->with('success', "Status nota {$transaksi->kode_transaksi} diubah menjadi {$validated['status_cucian']}.");
    }

    public function verifikasiBayar(Transaksi $transaksi)
    {
        $transaksi->update([
            'status_bayar' => 'Lunas',
        ]);

        if ($transaksi->user_id) {
            Notifikasi::create([
                'user_id' => $transaksi->user_id,
                'judul' => 'Pembayaran Diverifikasi',
                'pesan' => "Pembayaran untuk nota {$transaksi->kode_transaksi} telah diverifikasi Lunas.",
            ]);
        }

        return back()->with('success', "Pembayaran nota {$transaksi->kode_transaksi} berhasil diverifikasi Lunas!");
    }

    public function destroy(Transaksi $transaksi)
    {
        DB::transaction(function () use ($transaksi) {
            if ($transaksi->metode_bayar === 'kuota' && $transaksi->user) {
                $transaksi->user->increment('sisa_kuota_kg', $transaksi->total_berat_kg);
            }

            if ($transaksi->foto_cucian) {
                Storage::disk('local')->delete($transaksi->foto_cucian);
                Storage::disk('public')->delete($transaksi->foto_cucian);
            }
            if ($transaksi->bukti_bayar) {
                Storage::disk('local')->delete($transaksi->bukti_bayar);
                Storage::disk('public')->delete($transaksi->bukti_bayar);
            }

            $transaksi->delete();
        });

        return redirect()->route('transaksi.index')
            ->with('success', "Transaksi {$transaksi->kode_transaksi} berhasil dihapus.");
    }
}
