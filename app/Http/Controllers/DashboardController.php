<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = Auth::user();
        $peran = $user->peran ?? 'pelanggan';

        // Deteksi otomatis nama kolom status & total pada tabel transaksi
        $kolomStatus = collect(['status', 'status_cucian', 'status_pesanan', 'status_transaksi'])
            ->first(fn ($col) => Schema::hasColumn('transaksi', $col));

        $kolomTotal = collect(['total_harga', 'total_tagihan', 'total_bayar'])
            ->first(fn ($col) => Schema::hasColumn('transaksi', $col));

        if ($peran === 'admin') {
            $totalPesanan = Transaksi::count();
            $dalamProses  = $kolomStatus
                ? Transaksi::whereNotIn($kolomStatus, ['Selesai', 'Siap Diambil', 'Diambil', 'Batal'])->count()
                : 0;
            $siapDiambil  = $kolomStatus
                ? Transaksi::where($kolomStatus, 'Siap Diambil')->count()
                : 0;
            $selesai      = $kolomStatus
                ? Transaksi::where($kolomStatus, 'Selesai')->count()
                : 0;
            $totalMember  = User::where('peran', 'pelanggan')->count();

            $statsData = [
                'total_pendapatan' => $kolomTotal
                    ? Transaksi::whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->sum($kolomTotal)
                    : 0,
                'total_pesanan'    => $totalPesanan,
                'total_transaksi'  => $totalPesanan,
                'dalam_proses'     => $dalamProses,
                'pesanan_aktif'    => $dalamProses,
                'siap_diambil'     => $siapDiambil,
                'selesai'          => $selesai,
                'cucian_selesai'   => $selesai,
                'total_pelanggan'  => $totalMember,
                'pelanggan_aktif'  => $totalMember,
            ];

            $transaksiTerbaru = Transaksi::with(['user', 'details.layanan'])
                ->latest()
                ->take(10)
                ->get();
        } else {
            $totalPesanan = Transaksi::where('user_id', $user->id)->count();
            $dalamProses  = $kolomStatus
                ? Transaksi::where('user_id', $user->id)
                    ->whereNotIn($kolomStatus, ['Selesai', 'Siap Diambil', 'Diambil', 'Batal'])
                    ->count()
                : 0;
            $siapDiambil  = $kolomStatus
                ? Transaksi::where('user_id', $user->id)
                    ->where($kolomStatus, 'Siap Diambil')
                    ->count()
                : 0;
            $selesai      = $kolomStatus
                ? Transaksi::where('user_id', $user->id)
                    ->where($kolomStatus, 'Selesai')
                    ->count()
                : 0;

            $statsData = [
                'sisa_kuota_kg'   => (float) ($user->sisa_kuota_kg ?? 0),
                'total_pesanan'   => $totalPesanan,
                'total_transaksi' => $totalPesanan,
                'dalam_proses'    => $dalamProses,
                'pesanan_aktif'   => $dalamProses,
                'siap_diambil'    => $siapDiambil,
                'selesai'         => $selesai,
                'cucian_selesai'  => $selesai,
            ];

            $transaksiTerbaru = Transaksi::with(['details.layanan'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(10)
                ->get();
        }

        // Pengaman otomatis: mengembalikan 0 jika ada key lain di kartu statistik bawah
        $stats = new class($statsData) extends \ArrayObject {
            public function offsetGet(mixed $key): mixed
            {
                return $this->offsetExists($key) ? parent::offsetGet($key) : 0;
            }
        };

       $transaksiBaru = $transaksiTerbaru;

        return view('dashboard.index', compact('user', 'peran', 'stats', 'transaksiBaru'));
    }
}