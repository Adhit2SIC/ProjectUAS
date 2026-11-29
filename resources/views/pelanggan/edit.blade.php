@extends('Layouts.app')

@section('title', 'Edit Pelanggan')
@section('page-title', 'Edit Data & Saldo Pelanggan')
@section('page-subtitle', 'Perbarui profil member atau sesuaikan sisa kuota kiloan secara manual.')

@section('page-actions')
    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary-cuy">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card p-4">
            <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $pelanggan->name) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $pelanggan->email) }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}" class="form-control">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Sisa Saldo Kuota (Kg) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="0" name="sisa_kuota_kg"
                           value="{{ old('sisa_kuota_kg', $pelanggan->sisa_kuota_kg) }}" class="form-control" required>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary-cuy px-4">Batal</a>
                    <button type="submit" class="btn btn-primary-cuy px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection