<?php

namespace App\Http\Controllers;

use App\Models\TopupKuota;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Auth::user()->peran !== 'admin', 403);

        $bulan = $request->input('bulan', now()->format('Y-m'));
        [$tahun, $bln] = explode('-', $bulan);

        $transaksi = Transaksi::with(['user', 'details.layanan'])
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bln)
            ->orderBy('id', 'desc')
            ->get();

        $topups = TopupKuota::with('user')
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bln)
            ->orderBy('id', 'desc')
            ->get();

        $omsetLaundry = $transaksi->sum('total_harga');
        $omsetTopup   = $topups->where('status', 'Berhasil')->sum('total_bayar');
        $totalOmset   = $omsetLaundry + $omsetTopup;
        $totalBerat   = $transaksi->sum('total_berat_kg');

        return view('laporan.index', compact(
            'bulan',
            'transaksi',
            'topups',
            'omsetLaundry',
            'omsetTopup',
            'totalOmset',
            'totalBerat'
        ));
    }

    public function exportPdf(Request $request)
    {
        abort_if(Auth::user()->peran !== 'admin', 403);

        $bulan = $request->input('bulan', now()->format('Y-m'));
        [$tahun, $bln] = explode('-', $bulan);

        $transaksi = Transaksi::with(['user', 'details.layanan'])
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bln)
            ->orderBy('id', 'desc')
            ->get();

        $topups = TopupKuota::with('user')
            ->whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bln)
            ->orderBy('id', 'desc')
            ->get();

        $omsetLaundry = $transaksi->sum('total_harga');
        $omsetTopup   = $topups->where('status', 'Berhasil')->sum('total_bayar');
        $totalOmset   = $omsetLaundry + $omsetTopup;

        $pdf = Pdf::loadView('pdf.laporan', compact(
            'bulan',
            'transaksi',
            'topups',
            'omsetLaundry',
            'omsetTopup',
            'totalOmset'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("Laporan-Bulanan-CuciinCuy-{$bulan}.pdf");
    }

    public function notaPdf(Transaksi $transaksi)
    {
        $user = Auth::user();
        if ($user->peran !== 'admin' && $transaksi->user_id !== $user->id) {
            abort(403);
        }

        $transaksi->load(['details.layanan', 'user']);
        $pdf = Pdf::loadView('pdf.nota', compact('transaksi'))->setPaper('a5', 'portrait');

        return $pdf->download("Nota-{$transaksi->kode_transaksi}.pdf");
    }

    public function notaTerakhirPdf()
    {
        $transaksi = Transaksi::where('user_id', Auth::id())->orderBy('id', 'desc')->first();

        if (!$transaksi) {
            return redirect()->route('transaksi.index')->with('error', 'Belum ada transaksi untuk diunduh.');
        }

        return $this->notaPdf($transaksi);
    }
}