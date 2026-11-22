@extends('Layouts.app')

@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Jenis Layanan')
@section('page-subtitle', 'Tambahkan paket layanan pencucian baru beserta tarif per kilogram dan estimasi hari.')

@section('page-actions')
    <a href="{{ route('layanan.index') }}" class="btn btn-secondary-cuy d-inline-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Form Utama -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Informasi Paket Layanan</h5>
                <span class="badge cuy-pill-blue px-3 py-1 rounded-pill">Master Data</span>
            </div>

            <div class="card-body pt-2">
                <form action="{{ route('layanan.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="preset_paket" class="form-label fw-semibold">Pilih Jenis Paket <span class="text-danger">*</span></label>
                        <select id="preset_paket" class="form-select form-select-lg fs-6 mb-2">
                            <option value="" disabled selected>-- Pilih Paket Layanan --</option>
                            <option value="Cuci Komplit Reguler" data-harga="7000" data-hari="2">Cuci Komplit Reguler</option>
                            <option value="Cuci Kilat Express" data-harga="12000" data-hari="1">Cuci Kilat Express</option>
                            <option value="Cuci Kering Lipat" data-harga="5500" data-hari="2">Cuci Kering Lipat</option>
                            <option value="Setrika Saja" data-harga="5000" data-hari="1">Setrika Saja</option>
                            <option value="Cuci Bedcover & Selimut" data-harga="15000" data-hari="3">Cuci Bedcover &amp; Selimut</option>
                            <option value="custom">+ Ketik Nama Paket Lainnya...</option>
                        </select>

                        <input type="text" id="nama_layanan" name="nama_layanan"
                               class="form-control form-control-lg fs-6 {{ old('nama_layanan') ? '' : 'd-none' }} @error('nama_layanan') is-invalid @enderror"
                               value="{{ old('nama_layanan') }}"
                               placeholder="Masukkan nama paket layanan custom..." required>
                        @error('nama_layanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Pilih paket dari daftar atau pilih opsi paling bawah untuk menulis nama paket baru.</div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="harga_per_kg" class="form-label fw-semibold">Tarif per Kilogram (Rp) <span class="text-danger">*</span></label>
                            <input type="number" id="harga_per_kg" name="harga_per_kg" step="500" min="0"
                                   class="form-control form-control-lg fs-6 @error('harga_per_kg') is-invalid @enderror"
                                   value="{{ old('harga_per_kg') }}"
                                   placeholder="Contoh: 7000" required>
                            @error('harga_per_kg')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="estimasi_hari" class="form-label fw-semibold">Estimasi Pengerjaan (Hari) <span class="text-danger">*</span></label>
                            <input type="number" id="estimasi_hari" name="estimasi_hari" min="1"
                                   class="form-control form-control-lg fs-6 @error('estimasi_hari') is-invalid @enderror"
                                   value="{{ old('estimasi_hari', 2) }}"
                                   placeholder="Contoh: 2" required>
                            @error('estimasi_hari')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="my-4" style="border-color: #e5e7eb;">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('layanan.index') }}" class="btn btn-secondary-cuy px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-cuy px-4">
                            <i class="bi bi-check-lg me-1"></i> Simpan Layanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Kartu Pratinjau & Panduan -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Pratinjau di Homepage</h5>
            </div>
            <div class="card-body pt-2 d-flex flex-column justify-content-between">
                <div class="p-3 rounded-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="cuy-icon-box">
                            <i class="bi bi-droplet-fill fs-5"></i>
                        </span>
                        <span class="badge cuy-pill-blue rounded-pill px-3 py-1" id="preview-hari">2 Hari</span>
                    </div>
                    <h6 class="fw-bold text-dark mb-1" id="preview-nama">Cuci Komplit Reguler</h6>
                    <p class="small text-muted mb-3">Cuci bersih, wangi, dan rapi siap pakai.</p>
                    <div class="pt-2 border-top d-flex align-items-baseline gap-1">
                        <span class="fw-bold fs-5 text-cuy-blue" id="preview-harga">Rp 7.000</span>
                        <span class="small text-muted">/ kg</span>
                    </div>
                </div>

                <div class="mt-3 small text-muted">
                    <i class="bi bi-info-circle text-primary me-1"></i>
                    Perubahan tarif berlaku untuk transaksi baru tanpa mengubah riwayat nota sebelumnya.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const presetPaket = document.getElementById('preset_paket');
    const inputNama   = document.getElementById('nama_layanan');
    const inputHarga  = document.getElementById('harga_per_kg');
    const inputHari   = document.getElementById('estimasi_hari');

    function updatePreview() {
        document.getElementById('preview-nama').textContent = inputNama.value || 'Cuci Komplit Reguler';
        const val = parseInt(inputHarga.value || 0, 10);
        document.getElementById('preview-harga').textContent = 'Rp ' + val.toLocaleString('id-ID');
        document.getElementById('preview-hari').textContent = (inputHari.value || 1) + ' Hari';
    }

    presetPaket.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];

        if (this.value === 'custom') {
            inputNama.classList.remove('d-none');
            inputNama.value = '';
            inputNama.focus();
        } else {
            inputNama.classList.add('d-none');
            inputNama.value  = this.value;
            inputHarga.value = selected.dataset.harga || '';
            inputHari.value  = selected.dataset.hari || 1;
        }
        updatePreview();
    });

    inputNama.addEventListener('input', updatePreview);
    inputHarga.addEventListener('input', updatePreview);
    inputHari.addEventListener('input', updatePreview);
</script>
@endpush