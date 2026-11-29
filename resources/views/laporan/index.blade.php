@extends('Layouts.app')

@section('title', 'Laporan Bulanan')
@section('page-title', 'Laporan Keuangan Bulanan')
@section('page-subtitle', 'Rekap transaksi laundry, pendapatan top-up kuota, dan ekspor laporan PDF.')

@section('page-actions')
    <a href="{{ route('laporan.pdf', ['bulan' => $bulan]) }}" class="btn btn-primary-cuy d-inline-flex align-items-center gap-2">
        <i class="bi bi-file-earmark-pdf"></i>
        <span>Unduh Laporan PDF</span>
    </a>
@endsection

@section('content')
<div class="card p-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <form action="{{ route('laporan.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <label class="fw-semibold small text-nowrap">Pilih Bulan:</label>
            <input type="month" name="bulan" value="{{ $bulan }}" class="form-control form-control-sm">
            <button type="submit" class="btn btn-primary-cuy btn-sm px-3">Filter</button>
        </form>

        <div class="d-flex flex-wrap gap-3">
            <div class="px-3 py-2 rounded-3 bg-light border">
                <div class="small text-muted">Omset Laundry</div>
                <div class="fw-bold text-dark">Rp {{ number_format($omsetLaundry, 0, ',', '.') }}</div>
            </div>
            <div class="px-3 py-2 rounded-3 bg-light border">
                <div class="small text-muted">Omset Top-Up</div>
                <div class="fw-bold text-dark">Rp {{ number_format($omsetTopup, 0, ',', '.') }}</div>
            </div>
            <div class="px-3 py-2 rounded-3" style="background-color: #eff6ff; border: 1px solid #bfdbfe;">
                <div class="small text-primary">Total Pendapatan</div>
                <div class="fw-bold text-primary">Rp {{ number_format($totalOmset, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Nota</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Berat</th>
                    <th>Metode Bayar</th>
                    <th class="text-end">Total Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $trx)
                    <tr>
                        <td class="fw-bold text-cuy-blue">{{ $trx->kode_transaksi }}</td>
                        <td class="small">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                        <td>{{ $trx->user->name ?? 'Pelanggan Umum' }}</td>
                        <td>{{ number_format($trx->total_berat_kg, 2) }} Kg</td>
                        <td class="text-uppercase">{{ $trx->metode_bayar }}</td>
                        <td class="text-end fw-semibold">
                            @if($trx->metode_bayar === 'kuota')
                                Potong Kuota
                            @else
                                Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi pada bulan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection