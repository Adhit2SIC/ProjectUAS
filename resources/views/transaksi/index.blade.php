@extends('Layouts.app')

@section('title', 'Daftar Transaksi')
@section('page-title', auth()->user()->peran === 'admin' ? 'Transaksi & Status Cucian' : 'Pesanan Laundry Saya')
@section('page-subtitle', auth()->user()->peran === 'admin'
    ? 'Kelola pesanan masuk, rincian layanan, dan progres status pencucian.'
    : 'Pantau status pengerjaan cucian Anda secara real-time.')

@section('page-actions')
    <a href="{{ route('transaksi.create') }}" class="btn btn-primary-cuy d-inline-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        <span>{{ auth()->user()->peran === 'admin' ? 'Input Transaksi Baru' : 'Buat Pesanan Mandiri' }}</span>
    </a>
@endsection

@section('content')
<div class="card p-4">
    <!-- Filter Status & Pencarian -->
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div class="d-flex flex-wrap gap-2">
            @php
                $daftarStatus = ['', 'Diterima', 'Dicuci', 'Disetrika', 'Siap Diambil', 'Selesai'];
            @endphp
            @foreach($daftarStatus as $st)
                <a href="{{ route('transaksi.index', array_filter(['status' => $st, 'search' => $search])) }}"
                   class="btn btn-sm {{ ($status ?? '') === $st ? 'btn-primary-cuy' : 'btn-secondary-cuy' }}">
                    {{ $st === '' ? 'Semua' : $st }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('transaksi.index') }}" method="GET" class="d-flex gap-2" style="max-width: 320px; width: 100%;">
            @if(!empty($status))
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Cari kode nota / pelanggan...">
            <button type="submit" class="btn btn-primary-cuy btn-sm px-3">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Nota</th>
                    <th>Pelanggan</th>
                    <th>Rincian Layanan</th>
                    <th>Total Berat</th>
                    <th>Pembayaran</th>
                    <th>Status Cucian</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $trx)
                    <tr>
                        <td>
                            <div class="fw-bold text-cuy-blue">{{ $trx->kode_transaksi }}</div>
                            <div class="small text-muted">{{ $trx->created_at->format('d M Y, H:i') }}</div>
                        </td>
                        <td>
        @php
        $namaTampil    = $trx->user->name ?? 'Pelanggan Umum';
        $catatanTampil = $trx->catatan;

        if (!$trx->user && $catatanTampil) {
            $bersih = preg_replace('/^Pelanggan Umum:\s*/i', '', $catatanTampil);
            if (str_contains($bersih, '|')) {
                [$namaTamu, $sisaCatatan] = array_map('trim', explode('|', $bersih, 2));
                $namaTampil    = $namaTamu !== '' ? $namaTamu : 'Pelanggan Umum';
                $catatanTampil = $sisaCatatan !== '' ? $sisaCatatan : null;
            } elseif (trim($bersih) !== '') {
                $namaTampil    = trim($bersih);
                $catatanTampil = null;
            }
        }
        @endphp

    <div class="fw-semibold text-dark">{{ $namaTampil }}</div>
    @if($catatanTampil)
        <div class="small text-muted">{{ $catatanTampil }}</div>
    @endif
</td>
                        <td>
                            @foreach($trx->details as $det)
                                <div class="small">
                                    <span class="fw-semibold text-dark">{{ $det->layanan->nama_layanan ?? '-' }}</span>
                                    <span class="text-muted">({{ number_format($det->berat_kg, 2) }} Kg)</span>
                                </div>
                            @endforeach
                        </td>
                        <td class="fw-semibold">{{ number_format($trx->total_berat_kg, 2) }} Kg</td>
                        <td>
                            @if($trx->metode_bayar === 'kuota')
                                <div class="fw-bold text-primary">Potong Kuota</div>
                                <div class="small text-muted">-{{ number_format($trx->total_berat_kg, 2) }} Kg</div>
                            @else
                                <div class="fw-bold text-dark">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</div>
                                <div class="small text-muted text-capitalize">{{ $trx->metode_bayar }}</div>
                            @endif
                        </td>
                        <td>
                            @if(auth()->user()->peran === 'admin')
                                <form action="{{ route('transaksi.status', $trx->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_cucian" onchange="this.form.submit()"
                                            class="form-select form-select-sm fw-semibold"
                                            style="min-width: 145px; border-color: #bfdbfe; background-color: #eff6ff; color: #0d6efd;">
                                        @foreach(['Diterima', 'Dicuci', 'Disetrika', 'Siap Diambil', 'Selesai'] as $opsiStatus)
                                            <option value="{{ $opsiStatus }}" {{ $trx->status_cucian === $opsiStatus ? 'selected' : '' }}>
                                                {{ $opsiStatus }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            @else
                                <span class="badge cuy-pill-blue px-3 py-2 rounded-pill">{{ $trx->status_cucian }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('transaksi.show', $trx->id) }}" class="btn btn-secondary-cuy btn-sm px-3">
                                    <i class="bi bi-receipt text-primary me-1"></i> Nota
                                </a>

                                @if(auth()->user()->peran === 'admin')
                                    <form action="{{ route('transaksi.destroy', $trx->id) }}" method="POST" class="m-0"
                                          onsubmit="return confirm('Hapus transaksi {{ $trx->kode_transaksi }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm px-2" style="border-radius: 8px;" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-basket2 fs-2 d-block mb-2 text-cuy-blue"></i>
                            <div class="fw-semibold mb-1">Belum ada data transaksi cucian</div>
                            <a href="{{ route('transaksi.create') }}" class="btn btn-primary-cuy btn-sm mt-2">
                                <i class="bi bi-plus-lg me-1"></i> Buat Transaksi Pertama
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="small text-muted">
                Menampilkan {{ $transaksi->firstItem() ?? 0 }}–{{ $transaksi->lastItem() ?? 0 }} dari {{ $transaksi->total() }} data
            </div>
            <div>
                {{ $transaksi->links() }}
            </div>
        </div>

    </div> {{-- Penutup card-body --}}
</div> {{-- Penutup card --}}
@endsection
