@extends('Layouts.app')

@section('title', 'Nota ' . $transaksi->kode_transaksi)
@section('page-title', 'Detail & Nota Transaksi')
@section('page-subtitle', 'Rincian item layanan, dokumentasi foto, dan status pembayaran.')

@section('page-actions')
    <div class="d-flex gap-2">
        <a href="{{ route('transaksi.pdf', $transaksi->id) }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Unduh PDF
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
                    <div class="d-inline-flex gap-1 mb-2">
                        @if($transaksi->is_express)
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                <i class="bi bi-lightning-charge-fill"></i> EXPRESS
                            </span>
                        @endif
                        <span id="status-cucian" class="badge cuy-pill-blue px-3 py-2 rounded-pill">{{ $transaksi->status_cucian }}</span>
                    </div>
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
                    <div class="small text-muted">Metode &amp; Status Bayar</div>
                    <div class="fw-bold text-dark text-uppercase">
                        {{ $transaksi->metode_bayar }}
                        <span class="badge {{ $transaksi->status_bayar === 'Lunas' ? 'bg-success' : 'bg-warning text-dark' }} ms-1">
                            {{ $transaksi->status_bayar }}
                        </span>
                    </div>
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
                        @if($transaksi->is_express && $transaksi->biaya_express > 0)
                            <tr class="table-warning">
                                <td colspan="3" class="fw-semibold">
                                    <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Biaya Tambahan Layanan Express (+50%)
                                </td>
                                <td class="text-end fw-semibold">Rp {{ number_format($transaksi->biaya_express, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total Tagihan</th>
                            <th class="text-end fs-5 text-cuy-blue">
                                @if($transaksi->metode_bayar === 'kuota')
                                    Potong Kuota {{ number_format($transaksi->total_berat_kg, 2) }} Kg
                                    @if($transaksi->biaya_express > 0)
                                        + Rp {{ number_format($transaksi->biaya_express, 0, ',', '.') }}
                                    @endif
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

            <!-- Dokumentasi Foto Cucian & Bukti Pembayaran -->
            @if($transaksi->foto_cucian || $transaksi->bukti_bayar)
                <div class="row g-3 mb-3 no-print">
                    @if($transaksi->foto_cucian)
                        <div class="col-md-6">
                            <div class="p-2 border rounded-3 text-center">
                                <div class="small fw-semibold text-muted mb-2">Foto Kondisi Cucian</div>
                                <a href="{{ route('transaksi.foto_cucian', $transaksi->id) }}" target="_blank">
                                    <img src="{{ route('transaksi.foto_cucian', $transaksi->id) }}" alt="Foto Cucian"
                                         class="img-fluid rounded" style="max-height: 180px; object-fit: cover;">
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($transaksi->bukti_bayar)
                        <div class="col-md-6">
                            <div class="p-2 border rounded-3 text-center">
                                <div class="small fw-semibold text-muted mb-2">Bukti Pembayaran Cashless</div>
                                <a href="{{ route('transaksi.bukti_bayar', $transaksi->id) }}" target="_blank">
                                    <img src="{{ route('transaksi.bukti_bayar', $transaksi->id) }}" alt="Bukti Bayar"
                                         class="img-fluid rounded" style="max-height: 180px; object-fit: cover;">
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            @if(auth()->user()->peran === 'admin' && $transaksi->status_bayar !== 'Lunas')
                <div class="alert alert-warning d-flex justify-content-between align-items-center no-print">
                    <span class="small fw-semibold">Pembayaran cashless ini belum dikonfirmasi Lunas.</span>
                    <form action="{{ route('transaksi.verifikasi_bayar', $transaksi->id) }}" method="POST" class="m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="bi bi-check-circle me-1"></i> Verifikasi Lunas
                        </button>
                    </form>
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
        .sidebar-wrapper, .navbar-custom, .page-header, .footer-custom, .ambient-glow-dashboard, .no-print {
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

@push('scripts')
<script>
    const statusUrl = @json(route('transaksi.status.json', $transaksi->id));
    const statusElement = document.getElementById('status-cucian');

    window.setInterval(async () => {
        try {
            const response = await fetch(statusUrl, {
                headers: { 'Accept': 'application/json' },
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            statusElement.textContent = data.status_cucian;
        } catch (error) {
            // Keep the last rendered status when the polling request fails.
        }
    }, 15000);
</script>
@endpush