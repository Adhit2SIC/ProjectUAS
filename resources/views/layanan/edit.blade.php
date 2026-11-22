@extends('Layouts.app')

@section('title', 'Edit Layanan')
@section('page-title', 'Edit Jenis Layanan')
@section('page-subtitle', 'Perbarui informasi nama paket, tarif per kilogram, atau estimasi pengerjaan.')

@section('page-actions')
    <a href="{{ route('layanan.index') }}" class="btn btn-secondary-cuy d-inline-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card p-4">
            <h5 class="card-title mb-4 text-cuy-blue">Edit Layanan: {{ $layanan->nama_layanan }}</h5>

            <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_layanan" class="form-label fw-semibold">Nama Layanan <span class="text-danger">*</span></label>
                    <input type="text" id="nama_layanan" name="nama_layanan"
                           class="form-control @error('nama_layanan') is-invalid @enderror"
                           value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required>
                    @error('nama_layanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="harga_per_kg" class="form-label fw-semibold">Harga per Kg (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">Rp</span>
                            <input type="number" id="harga_per_kg" name="harga_per_kg" step="500" min="0"
                                   class="form-control @error('harga_per_kg') is-invalid @enderror"
                                   value="{{ old('harga_per_kg', (int) $layanan->harga_per_kg) }}" required>
                            @error('harga_per_kg')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="estimasi_hari" class="form-label fw-semibold">Estimasi Pengerjaan (Hari) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" id="estimasi_hari" name="estimasi_hari" min="1"
                                   class="form-control @error('estimasi_hari') is-invalid @enderror"
                                   value="{{ old('estimasi_hari', $layanan->estimasi_hari) }}" required>
                            <span class="input-group-text bg-light">Hari</span>
                            @error('estimasi_hari')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-cuy px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('layanan.index') }}" class="btn btn-secondary-cuy px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection