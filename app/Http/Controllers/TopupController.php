<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\TopupKuota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TopupController extends Controller
{
    public static function daftarPaket(): array
    {
        return [
            ['kg' => 5,  'harga' => 30000,  'label' => 'Paket Hemat 5 Kg (Rp 6.000/kg)'],
            ['kg' => 10, 'harga' => 55000,  'label' => 'Paket Reguler 10 Kg (Rp 5.500/kg)'],
            ['kg' => 25, 'harga' => 125000, 'label' => 'Paket Keluarga 25 Kg (Rp 5.000/kg)'],
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $pakets = self::daftarPaket();

        $riwayat = TopupKuota::with('user')
            ->when($user->peran !== 'admin', fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('id', 'desc')
            ->paginate(10);

        $pelanggan = $user->peran === 'admin'
            ? User::where('peran', 'pelanggan')->orderBy('name', 'asc')->get()
            : collect([$user]);

        return view('topup.index', compact('pakets', 'riwayat', 'pelanggan'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $pakets = collect(self::daftarPaket());

        $rules = [
            'paket_kg' => 'required|in:5,10,25',
            'metode_bayar' => 'required|in:tunai,qris,transfer',
            'bukti_bayar' => 'required_if:metode_bayar,qris,transfer|image|mimes:jpg,jpeg,png,webp|max:3072',
        ];

        if ($user->peran === 'admin') {
            $rules['user_id'] = 'required|exists:users,id';
        }

        $validated = $request->validate($rules, [
            'bukti_bayar.required_if' => 'Bukti pembayaran wajib diunggah untuk pembayaran QRIS atau transfer.',
            'bukti_bayar.image' => 'Bukti pembayaran harus berupa file gambar (JPG/PNG/WEBP).',
            'bukti_bayar.max' => 'Ukuran bukti pembayaran maksimal 3 MB.',
        ]);
        $paketDipilih = $pakets->firstWhere('kg', (int) $validated['paket_kg']);
        $targetMember = $user->peran === 'admin' ? User::findOrFail($validated['user_id']) : $user;

        $pathBukti = $request->hasFile('bukti_bayar')
            ? $request->file('bukti_bayar')->store('bukti_topup', 'local')
            : null;

        $status = ($user->peran === 'admin' || $validated['metode_bayar'] === 'tunai') ? 'Berhasil' : 'Menunggu Verifikasi';
        $kodeTopup = 'TOP-'.now()->format('Ymd').'-'.str_pad(TopupKuota::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);

        DB::transaction(function () use ($kodeTopup, $targetMember, $paketDipilih, $validated, $pathBukti, $status) {
            TopupKuota::create([
                'kode_topup' => $kodeTopup,
                'user_id' => $targetMember->id,
                'jumlah_kg' => $paketDipilih['kg'],
                'total_bayar' => $paketDipilih['harga'],
                'metode_bayar' => $validated['metode_bayar'],
                'bukti_bayar' => $pathBukti,
                'status' => $status,
            ]);

            if ($status === 'Berhasil') {
                $targetMember->increment('sisa_kuota_kg', $paketDipilih['kg']);
            }
        });

        return back()->with('success', $status === 'Berhasil'
            ? "Top-up {$paketDipilih['kg']} Kg berhasil ditambahkan!"
            : "Pengajuan top-up {$paketDipilih['kg']} Kg terkirim, menunggu konfirmasi admin.");
    }

    public function verifikasi(TopupKuota $topup)
    {
        if (in_array($topup->metode_bayar, ['qris', 'transfer'], true) && ! $topup->bukti_bayar) {
            return back()->withErrors([
                'bukti_bayar' => 'Bukti pembayaran wajib diunggah untuk pembayaran QRIS atau transfer.',
            ]);
        }

        DB::transaction(function () use ($topup) {
            $lockedTopup = TopupKuota::whereKey($topup->id)->lockForUpdate()->firstOrFail();

            if ($lockedTopup->status !== 'Berhasil') {
                $lockedTopup->update(['status' => 'Berhasil']);
                $lockedTopup->user->increment('sisa_kuota_kg', $lockedTopup->jumlah_kg);

                Notifikasi::create([
                    'user_id' => $lockedTopup->user_id,
                    'judul' => 'Top Up Saldo Kuota Berhasil',
                    'pesan' => "Top-up {$lockedTopup->kode_topup} sebesar {$lockedTopup->jumlah_kg} Kg telah diverifikasi dan ditambahkan ke saldo Anda.",
                ]);
            }
        });

        return back()->with('success', "Top-up {$topup->kode_topup} diverifikasi & saldo {$topup->jumlah_kg} Kg masuk!");
    }

    public function buktiBayar(TopupKuota $topup)
    {
        $user = Auth::user();
        if ($user->peran !== 'admin' && $topup->user_id !== $user->id) {
            abort(403);
        }

        abort_unless($topup->bukti_bayar, 404);

        if (Storage::disk('local')->exists($topup->bukti_bayar)) {
            return Storage::disk('local')->response($topup->bukti_bayar);
        }

        abort_unless(Storage::disk('public')->exists($topup->bukti_bayar), 404);

        return Storage::disk('public')->response($topup->bukti_bayar);
    }
}
