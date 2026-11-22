@extends('Layouts.app')

@section('title', 'Manage Pelayanan')
@section('page-title', 'Manage Pelayanan')
@section('page-subtitle', 'Kelola daftar paket layanan laundry, tarif per kilogram, dan estimasi waktu pengerjaan.')

@section('page-actions')
    <a href="{{ route('layanan.create') }}" class="btn btn-primary-cuy d-inline-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        <span>Tambah Layanan</span>
    </a>
@endsection

@section('content')
<div class="card p-4">
    <!-- Baris Pencarian & Jumlah Data -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="card-title mb-1">Daftar Paket Layanan</h5>
            <span class="text-muted small">Total {{ $layanan->count() }} jenis layanan tersedia</span>
        </div>

        <form action="{{ route('layanan.index') }}" method="GET" class="d-flex gap-2" style="max-width: 340px; width: 100%;">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama layanan...">
            <button type="submit" class="btn btn-primary-cuy btn-sm px-3">
                <i class="bi bi-search"></i>
            </button>
            @if(!empty($search))
                <a href="{{ route('layanan.index') }}" class="btn btn-secondary-cuy btn-sm px-2" title="Reset Pencarian">
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Layanan -->
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Layanan</th>
                    <th>Tarif per Kg</th>
                    <th>Estimasi Pengerjaan</th>
                    <th class="text-end" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($layanan as $index => $item)
                    <tr>
                        <td class="fw-semibold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="cuy-icon-box" style="width: 34px; height: 34px;">
                                    <i class="bi bi-droplet-fill"></i>
                                </span>
                                <span class="fw-bold text-dark">{{ $item->nama_layanan }}</span>
                            </div>
                        </td>
                        <td class="fw-bold text-cuy-blue">
                            Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }} <span class="text-muted fw-normal small">/ kg</span>
                        </td>
                        <td>
                            <span class="badge cuy-pill-blue px-3 py-2 rounded-pill">
                                <i class="bi bi-clock me-1"></i> {{ $item->estimasi_hari }} Hari
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('layanan.edit', $item->id) }}" class="btn btn-secondary-cuy btn-sm px-3" title="Edit Layanan">
                                    <i class="bi bi-pencil-square text-primary me-1"></i> Edit
                                </a>

                                <form action="{{ route('layanan.destroy', $item->id) }}" method="POST" class="m-0"
                                      onsubmit="return confirm('Yakin ingin menghapus layanan {{ $item->nama_layanan }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3" style="border-radius: 8px;" title="Hapus Layanan">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-tags fs-2 d-block mb-2 text-cuy-blue"></i>
                            <div class="fw-semibold mb-1">Belum ada data jenis layanan</div>
                            <div class="small mb-3">Tambahkan paket seperti Cuci Komplit Reguler, Cuci Kilat Express, atau Setrika Saja.</div>
                            <a href="{{ route('layanan.create') }}" class="btn btn-primary-cuy btn-sm">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Layanan Pertama
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection