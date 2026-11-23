@extends('Layouts.app')

@section('title', 'Nota ' . $transaksi->kode_transaksi)
@section('page-title', 'Detail & Nota Transaksi')
@section('page-subtitle', 'Rincian item layanan dari tabel transaksi & detail transaksi.')

@section('page-actions')
    <div class="d-flex gap-2">
        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary-cuy">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <button onclick="window.print()" class="btn btn-primary-cuy">
            <i class="bi bi-printer me-1"></i> Cetak Nota
        </button>
    </div>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 p-md-5" id="area-nota">
            <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="cuy-icon-box"><i class="bi bi-droplet-half fs-5"></i></span>
                        <h4 class="fw-bold mb-0 text-dark">Cuciin<span class="text-primary">.Cuy</span></h4>
                    </div>
                    <div class="small text-muted">Bukti Transaksi Resmi Laundry Kiloan</div>
                </div>
                <div class="text-end">
                    <span class="badge cuy-pill-blue px-3 py-2 rounded-pill mb-2">{{ $transaksi->status_cucian }}</span>
                    <div class="fw-bold fs-5 text-cuy-blue">{{ $transaksi->kode_transaksi }}</div>
                    <div class="small text-muted">{{ $transaksi->created_at->format('d M Y, H:i') }} WIB</div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="small text-muted">Pelanggan</div>
                    <div class="fw-bold text-dark">{{ $transaksi->user->name ?? 'Pelanggan Umum' }}</div>
                    <div class="small text-muted">{{ $transaksi->user->no_hp ?? '-' }}</div>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <div class="small text-muted">Metode Pembayaran</div>
                    <div class="fw-bold text-dark text-capitalize">{{ $transaksi->metode_bayar }}</div>
                    <div class="small text-muted">Total Berat: <strong>{{ number_format($transaksi->total_berat_kg, 2) }} Kg</strong></div>
                </div>
            </div>

            <div class="table-responsive mb-4">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Paket Layanan</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-center">Berat</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->details as $detail)
                            <tr>
                                <td class="fw-semibold">{{ $detail->layanan->nama_layanan ?? '-' }}</td>
                                <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}/kg</td>
                                <td class="text-center">{{ number_format($detail->berat_kg, 2) }} Kg</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total Tagihan</th>
                            <th class="text-end fs-5 text-cuy-blue">
                                @if($transaksi->metode_bayar === 'kuota')
                                    Lunas (Potong Kuota {{ number_format($transaksi->total_berat_kg, 2) }} Kg)
                                @else
                                    Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                                @endif
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($transaksi->catatan)
                <div class="p-3 rounded-3 mb-3 small" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                    <strong>Catatan:</strong> {{ $transaksi->catatan }}
                </div>
            @endif

            <div class="text-center small text-muted pt-3 border-top">
                Gunakan kode nota <strong>{{ $transaksi->kode_transaksi }}</strong> untuk memantau status pengerjaan cucian Anda.
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        .sidebar-wrapper, .navbar-custom, .page-header, .footer-custom, .ambient-glow-dashboard {
            display: none !important;
        }
        .main-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
        }
        #area-nota {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush
