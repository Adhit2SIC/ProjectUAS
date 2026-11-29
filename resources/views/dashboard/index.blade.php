@extends('Layouts.app')

@section('title', 'Dashboard')
@section('page-title', $peran === 'admin' ? 'Admin Dashboard' : 'Dashboard Pelanggan')
@section('page-subtitle', $peran === 'admin'
    ? 'Ringkasan operasional, transaksi kasir, dan status pengerjaan laundry.'
    : 'Pantau sisa saldo kuota kiloan dan progres cucian Anda secara real-time.')

@section('page-actions')
    <span class="badge cuy-pill-blue px-3 py-2 rounded-pill">
        <i class="bi bi-calendar3 text-primary me-1"></i> {{ now()->translatedFormat('d F Y') }}
    </span>
@endsection

@section('content')
<div class="row g-4">

    <!-- BARIS 1: Tiga Kartu Statistik -->
    <div class="col-md-4">
        <div class="card card-stat h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="card-header">
                    <span class="stat-label">{{ $peran === 'admin' ? 'Total Pendapatan' : 'Sisa Saldo Kuota' }}</span>
                    <span class="cuy-icon-box">
                        <i class="bi {{ $peran === 'admin' ? 'bi-wallet2' : 'bi-droplet-half' }} fs-5"></i>
                    </span>
                </div>

                @if($peran === 'admin')
                    <div class="stat-value">Rp {{ number_format($stats['total_pendapatan'] ?? 0, 0, ',', '.') }}</div>
                @else
                    <div class="stat-value">{{ number_format($stats['sisa_kuota_kg'] ?? (auth()->user()->sisa_kuota_kg ?? 0), 2) }} <span class="fs-6 fw-normal text-muted">Kg</span></div>
                @endif

                <div class="mt-2 small fw-semibold">
                    <a href="{{ $peran === 'admin' ? route('laporan.index') : route('topup.index') }}" class="text-primary text-decoration-none">
                        <span>{{ $peran === 'admin' ? 'Lihat Laporan Bulanan' : '+ Top-Up Saldo Kuota' }}</span>
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-stat h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="card-header">
                    <span class="stat-label">{{ $peran === 'admin' ? 'Total Pesanan' : 'Pesanan Saya' }}</span>
                    <span class="cuy-icon-box"><i class="bi bi-basket2-fill fs-5"></i></span>
                </div>
                <div class="stat-value">{{ $stats['total_pesanan'] }} <span class="fs-6 fw-normal text-muted">Nota</span></div>
                <div class="mt-2 small text-primary fw-semibold">
                    <i class="bi bi-water me-1"></i>
                    <span>{{ $stats['dalam_proses'] }} cucian sedang diproses</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-stat h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="card-header">
                    <span class="stat-label">{{ $peran === 'admin' ? 'Siap Diambil' : 'Cucian Selesai' }}</span>
                    <span class="cuy-icon-box"><i class="bi bi-stars fs-5"></i></span>
                </div>
                <div class="stat-value">{{ $stats['siap_diambil'] }} <span class="fs-6 fw-normal text-muted">Nota</span></div>
                <div class="mt-2 small text-primary fw-semibold">
                    <i class="bi bi-people-fill me-1"></i>
                    <span>{{ $peran === 'admin' ? $stats['total_pelanggan'] . ' Pelanggan terdaftar' : 'Siap diambil di gerai' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- BARIS 2: Menu Utama -->
    <div class="col-12">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0 text-cuy-blue">Menu Utama</h5>
                <span class="small text-muted">Akses cepat modul layanan</span>
            </div>

            <div class="row g-3">
                @if($peran === 'admin')
                    <div class="col-md-3">
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary-cuy w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-plus-circle fs-5"></i>
                            <span>Input Pesanan</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary-cuy w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-sliders fs-5 text-primary"></i>
                            <span>Manage Pesanan</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary-cuy w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-people fs-5 text-primary"></i>
                            <span>Manage Pelanggan</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('laporan.index') }}" class="btn btn-secondary-cuy w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-file-earmark-bar-graph fs-5 text-primary"></i>
                            <span>Laporan Bulanan</span>
                        </a>
                    </div>
                @else
                    <div class="col-md-3">
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary-cuy w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-basket2-fill fs-5"></i>
                            <span>Buat Pesanan</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('topup.index') }}" class="btn btn-secondary-cuy w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-droplet-half fs-5 text-primary"></i>
                            <span>Top-Up Saldo</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary-cuy w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-arrow-repeat fs-5 text-primary"></i>
                            <span>Status Cucian</span>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('transaksi.pdf_terakhir') }}" class="btn btn-secondary-cuy w-100 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-file-earmark-pdf fs-5 text-primary"></i>
                            <span>Unduh Nota (PDF)</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- BARIS 3: Tabel Status & Riwayat Pesanan Terbaru -->
    <div class="col-12" id="riwayat-pesanan">
        <div class="card p-4">
            <div class="card-header mb-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    {{ $peran === 'admin' ? 'Daftar Transaksi Masuk Terbaru' : 'Riwayat & Status Pesanan Saya' }}
                </h5>
                <a href="{{ route('transaksi.index') }}" class="small fw-semibold text-primary text-decoration-none">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Nota</th>
                            @if($peran === 'admin')
                                <th>Pelanggan</th>
                            @endif
                            <th>Berat (Kg)</th>
                            <th>Metode Bayar</th>
                            <th>Total Bayar</th>
                            <th>Status Cucian</th>
                            <th class="text-end">Nota PDF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiBaru as $trx)
                            <tr>
                                <td>
                                    <a href="{{ route('transaksi.show', $trx->id) }}" class="fw-bold text-cuy-blue text-decoration-none">
                                        {{ $trx->kode_transaksi }}
                                    </a>
                                </td>
                                @if($peran === 'admin')
                                    <td>{{ $trx->user->name ?? 'Pelanggan Umum' }}</td>
                                @endif
                                <td>{{ number_format($trx->total_berat_kg ?? 0, 2) }} Kg</td>
                                <td class="text-uppercase">{{ $trx->metode_bayar ?? '-' }}</td>
                                <td>
                                    @if($trx->metode_bayar === 'kuota')
                                        <span class="text-primary fw-semibold">Potong Kuota</span>
                                    @else
                                        Rp {{ number_format($trx->total_harga ?? 0, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td>
                                    <span class="badge cuy-pill-blue px-3 py-2">{{ $trx->status_cucian }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('transaksi.pdf', $trx->id) }}" class="btn btn-secondary-cuy btn-sm">
                                        <i class="bi bi-file-earmark-pdf text-danger"></i> PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $peran === 'admin' ? 7 : 6 }}" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-3 d-block mb-2 text-cuy-blue"></i>
                                    Belum ada data transaksi cucian. Silakan buat transaksi pertama!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection