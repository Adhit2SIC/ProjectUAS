@extends('Layouts.app')

@section('title', 'Manage Pelanggan')
@section('page-title', 'Manage Pelanggan Member')
@section('page-subtitle', 'Kelola data member, cek sisa kuota kiloan, atau sesuaikan saldo pelanggan.')

@section('page-actions')
    <a href="{{ route('topup.index') }}" class="btn btn-primary-cuy d-inline-flex align-items-center gap-2">
        <i class="bi bi-droplet-half"></i>
        <span>Top-Up Kuota Member</span>
    </a>
@endsection

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="card-title mb-0">Daftar Pelanggan Terdaftar ({{ $pelanggan->count() }})</h5>
        <form action="{{ route('pelanggan.index') }}" method="GET" class="d-flex gap-2" style="max-width: 300px;">
            <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama / email / HP...">
            <button type="submit" class="btn btn-primary-cuy btn-sm px-3"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Member</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Sisa Saldo Kuota</th>
                    <th>Bergabung</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggan as $plg)
                    <tr>
                        <td class="fw-bold text-dark">{{ $plg->name }}</td>
                        <td>{{ $plg->email }}</td>
                        <td>{{ $plg->no_hp ?? '-' }}</td>
                        <td>
                            <span class="badge cuy-pill-blue px-3 py-2">
                                {{ number_format($plg->sisa_kuota_kg, 2) }} Kg
                            </span>
                        </td>
                        <td class="small text-muted">{{ $plg->created_at->format('d M Y') }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-2">
                                <a href="{{ route('pelanggan.edit', $plg->id) }}" class="btn btn-secondary-cuy btn-sm px-3">
                                    <i class="bi bi-pencil-square text-primary me-1"></i> Edit
                                </a>
                                <form action="{{ route('pelanggan.destroy', $plg->id) }}" method="POST" class="m-0"
                                      onsubmit="return confirm('Hapus pelanggan {{ $plg->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-2">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada data pelanggan member.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection