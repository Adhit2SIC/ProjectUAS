@extends('Layouts.app')

@section('title', 'Input Transaksi')
@section('page-title', auth()->user()->peran === 'admin' ? 'Input Transaksi Laundry (Kasir)' : 'Buat Pesanan Mandiri')
@section('page-subtitle', 'Tambahkan paket layanan, opsi Express, dokumentasi foto, dan metode pembayaran.')

@section('page-actions')
    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary-cuy d-inline-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali</span>
    </a>
@endsection

@section('content')
<form action="{{ route('transaksi.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <!-- Kolom Kiri -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">Rincian Transaksi &amp; Item Layanan</h5>
                    <span class="badge cuy-pill-blue px-3 py-1 rounded-pill">{{ now()->translatedFormat('d M Y') }}</span>
                </div>

                <div class="card-body pt-2">
                    @if(auth()->user()->peran === 'admin')
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tipe Pelanggan <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipe_pelanggan" id="tipe_member"
                                           value="member" {{ old('tipe_pelanggan', 'member') === 'member' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="tipe_member">Pelanggan Member</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipe_pelanggan" id="tipe_umum"
                                           value="umum" {{ old('tipe_pelanggan') === 'umum' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="tipe_umum">Pelanggan Umum (Walk-In)</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4" id="box_member">
                            <label for="user_id" class="form-label fw-semibold">Pilih Pelanggan Member <span class="text-danger">*</span></label>
                            <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
                                <option value="">-- Pilih Pelanggan Terdaftar --</option>
                                @foreach($pelanggan as $p)
                                    <option value="{{ $p->id }}" {{ old('user_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} ({{ $p->no_hp ?? $p->email }}) — Kuota: {{ number_format($p->sisa_kuota_kg, 2) }} Kg
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4 d-none" id="box_umum">
                            <label for="nama_umum" class="form-label fw-semibold">Nama Pelanggan Umum <span class="text-danger">*</span></label>
                            <input type="text" id="nama_umum" name="nama_umum" value="{{ old('nama_umum') }}"
                                   class="form-control @error('nama_umum') is-invalid @enderror"
                                   placeholder="Masukkan nama pelanggan walk-in">
                            @error('nama_umum') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    @else
                        <div class="p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center"
                             style="background-color: #eff6ff; border: 1px solid #bfdbfe;">
                            <div>
                                <div class="small text-muted">Pemesan</div>
                                <div class="fw-bold text-dark">{{ auth()->user()->name }}</div>
                            </div>
                            <div class="text-end">
                                <div class="small text-muted">Sisa Kuota Anda</div>
                                <div class="fw-bold text-primary">{{ number_format(auth()->user()->sisa_kuota_kg, 2) }} Kg</div>
                            </div>
                        </div>
                    @endif

                    <!-- Tabel Dinamis Detail Transaksi -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold mb-0">Daftar Paket Layanan <span class="text-danger">*</span></label>
                        <button type="button" id="btn-tambah-item" class="btn btn-secondary-cuy btn-sm">
                            <i class="bi bi-plus-circle text-primary me-1"></i> Tambah Layanan
                        </button>
                    </div>

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered align-middle mb-0" id="tabel-items">
                            <thead class="table-light">
                                <tr>
                                    <th>Paket Layanan</th>
                                    <th style="width: 135px;">Berat (Kg)</th>
                                    <th style="width: 155px;" class="text-end">Subtotal</th>
                                    <th style="width: 50px;" class="text-center">#</th>
                                </tr>
                            </thead>
                            <tbody id="container-items">
                                <tr class="item-row">
                                    <td>
                                        <select name="items[0][layanan_id]" class="form-select form-select-sm select-layanan" required>
                                            <option value="" data-harga="0" disabled selected>-- Pilih Layanan --</option>
                                            @foreach($layanan as $lyn)
                                                <option value="{{ $lyn->id }}" data-harga="{{ $lyn->harga_per_kg }}">
                                                    {{ $lyn->nama_layanan }} (Rp {{ number_format($lyn->harga_per_kg, 0, ',', '.') }}/kg)
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[0][berat_kg]" step="0.1" min="0.1" value="1.0"
                                               class="form-control form-control-sm input-berat" required>
                                    </td>
                                    <td class="text-end fw-semibold cell-subtotal">Rp 0</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-outline-danger btn-sm btn-hapus-item" disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Opsi Layanan Express -->
                    <div class="p-3 rounded-3 mb-4 d-flex align-items-center justify-content-between"
                         style="background-color: #fffbeb; border: 1px solid #fde68a;">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_express" name="is_express" value="1"
                                   {{ old('is_express') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-dark ms-1" for="is_express">
                                <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Layanan Express Kilat (Selesai 6 Jam)
                            </label>
                            <div class="small text-muted ms-1">Prioritas pengerjaan cepat dengan tambahan biaya layanan +50%.</div>
                        </div>
                        <span class="badge bg-warning text-dark fw-semibold">+50%</span>
                    </div>

                    <!-- Metode Bayar & Catatan -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="metode_bayar" class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select id="metode_bayar" name="metode_bayar"
                                    class="form-select @error('metode_bayar') is-invalid @enderror" required>
                                <option value="tunai" {{ old('metode_bayar') === 'tunai' ? 'selected' : '' }}>Tunai (Cash)</option>
                                <option value="qris" {{ old('metode_bayar') === 'qris' ? 'selected' : '' }}>Cashless — QRIS</option>
                                <option value="transfer" {{ old('metode_bayar') === 'transfer' ? 'selected' : '' }}>Cashless — Transfer Bank</option>
                                <option value="kuota" {{ old('metode_bayar') === 'kuota' ? 'selected' : '' }}>Potong Sisa Kuota Kiloan (Kg)</option>
                            </select>
                            @error('metode_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="catatan" class="form-label fw-semibold">Catatan Khusus (Opsional)</label>
                            <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}"
                                   class="form-control" placeholder="Contoh: Pisahkan baju putih">
                        </div>
                    </div>

                    <!-- Upload Foto Cucian & Bukti Pembayaran -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="foto_cucian" class="form-label fw-semibold">
                                <i class="bi bi-camera text-primary me-1"></i> Foto Kondisi Cucian (Opsional)
                            </label>
                            <input type="file" id="foto_cucian" name="foto_cucian" accept="image/*"
                                   class="form-control @error('foto_cucian') is-invalid @enderror">
                            <div class="form-text">Dokumentasi pakaian masuk (maks. 3 MB).</div>
                            @error('foto_cucian') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 d-none" id="box-bukti-bayar">
                            <label for="bukti_bayar" class="form-label fw-semibold">
                                <i class="bi bi-receipt-cutoff text-success me-1"></i> Bukti Transfer / QRIS
                                <span id="bukti-bayar-wajib" class="text-danger d-none">*</span>
                            </label>
                            <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/*"
                                   class="form-control @error('bukti_bayar') is-invalid @enderror">
                            <div class="form-text">Wajib untuk QRIS dan transfer (maks. 3 MB).</div>
                            @error('bukti_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4" style="border-color: #e5e7eb;">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary-cuy px-4">Batal</a>
                        <button type="submit" class="btn btn-primary-cuy px-4">
                            <i class="bi bi-check-lg me-1"></i> Simpan Transaksi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan Total Nota -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Ringkasan Tagihan</h5>
                </div>
                <div class="card-body pt-2 d-flex flex-column justify-content-between">
                    <div>
                        <div class="p-3 rounded-3 mb-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Jumlah Item Layanan</span>
                                <span class="fw-semibold text-dark" id="summary-jumlah-item">1 Item</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Total Berat Cucian</span>
                                <span class="fw-semibold text-dark" id="summary-total-berat">1.00 Kg</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Subtotal Layanan</span>
                                <span class="fw-semibold text-dark" id="summary-subtotal">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 small d-none" id="row-biaya-express">
                                <span class="text-warning-emphasis fw-semibold"><i class="bi bi-lightning-charge-fill text-warning"></i> Biaya Express (+50%)</span>
                                <span class="fw-semibold text-dark" id="summary-biaya-express">Rp 0</span>
                            </div>
                            <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark">Total Bayar</span>
                                <span class="fw-bold fs-4 text-cuy-blue" id="summary-total-harga">Rp 0</span>
                            </div>
                        </div>

                        <div id="info-kuota-box" class="p-3 rounded-3 small d-none"
                             style="background-color: #eff6ff; border: 1px solid #bfdbfe; color: #0d6efd;">
                            <i class="bi bi-droplet-half me-1"></i>
                            Pembayaran akan memotong kuota pelanggan sebesar <strong id="summary-potong-kuota">1.00 Kg</strong>.
                        </div>
                    </div>

                    <div class="mt-3 small text-muted">
                        <i class="bi bi-receipt text-primary me-1"></i>
                        Nota transaksi beserta dokumentasi foto dapat langsung dicetak setelah disimpan.
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const containerItems  = document.getElementById('container-items');
    const btnTambahItem   = document.getElementById('btn-tambah-item');
    const metodeSelect    = document.getElementById('metode_bayar');
    const expressCheckbox = document.getElementById('is_express');
    const boxBuktiBayar   = document.getElementById('box-bukti-bayar');
    const buktiBayarInput = document.getElementById('bukti_bayar');
    const buktiBayarWajib = document.getElementById('bukti-bayar-wajib');
    let itemIndex         = 1;

    const opsiLayananHTML = `
        <option value="" data-harga="0" disabled selected>-- Pilih Layanan --</option>
        @foreach($layanan as $lyn)
            <option value="{{ $lyn->id }}" data-harga="{{ $lyn->harga_per_kg }}">
                {{ $lyn->nama_layanan }} (Rp {{ number_format($lyn->harga_per_kg, 0, ',', '.') }}/kg)
            </option>
        @endforeach
    `;

    const radioMember = document.getElementById('tipe_member');
    const radioUmum   = document.getElementById('tipe_umum');
    const boxMember   = document.getElementById('box_member');
    const boxUmum     = document.getElementById('box_umum');

    if (radioMember && radioUmum) {
        function toggleTipePelanggan() {
            if (radioMember.checked) {
                boxMember.classList.remove('d-none');
                boxUmum.classList.add('d-none');
            } else {
                boxMember.classList.add('d-none');
                boxUmum.classList.remove('d-none');
            }
        }
        radioMember.addEventListener('change', toggleTipePelanggan);
        radioUmum.addEventListener('change', toggleTipePelanggan);
        toggleTipePelanggan();
    }

    function hitungSemua() {
        const rows     = containerItems.querySelectorAll('.item-row');
        let totalBerat = 0;
        let subtotalRp = 0;

        rows.forEach((row) => {
            const select = row.querySelector('.select-layanan');
            const input  = row.querySelector('.input-berat');
            const cell   = row.querySelector('.cell-subtotal');
            const btnDel = row.querySelector('.btn-hapus-item');

            const harga    = parseFloat(select.options[select.selectedIndex]?.dataset?.harga || 0);
            const berat    = parseFloat(input.value || 0);
            const subtotal = Math.round(harga * berat);

            cell.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            totalBerat += berat;
            subtotalRp += subtotal;

            btnDel.disabled = rows.length === 1;
        });

        const isExpress    = expressCheckbox.checked;
        const biayaExpress = isExpress ? Math.round(subtotalRp * 0.5) : 0;
        const grandTotal   = subtotalRp + biayaExpress;

        document.getElementById('summary-jumlah-item').textContent = rows.length + ' Item';
        document.getElementById('summary-total-berat').textContent = totalBerat.toFixed(2) + ' Kg';
        document.getElementById('summary-subtotal').textContent    = 'Rp ' + subtotalRp.toLocaleString('id-ID');

        const rowExpress = document.getElementById('row-biaya-express');
        if (isExpress) {
            rowExpress.classList.remove('d-none');
            document.getElementById('summary-biaya-express').textContent = 'Rp ' + biayaExpress.toLocaleString('id-ID');
        } else {
            rowExpress.classList.add('d-none');
        }

        // Tampilkan upload bukti bayar jika QRIS atau Transfer
        if (metodeSelect.value === 'qris' || metodeSelect.value === 'transfer') {
            boxBuktiBayar.classList.remove('d-none');
        } else {
            boxBuktiBayar.classList.add('d-none');
        }
        const buktiBayarDiperlukan = ['qris', 'transfer'].includes(metodeSelect.value);
        buktiBayarInput.required = buktiBayarDiperlukan;
        buktiBayarWajib.classList.toggle('d-none', !buktiBayarDiperlukan);

        const infoKuota = document.getElementById('info-kuota-box');
        if (metodeSelect.value === 'kuota') {
            document.getElementById('summary-total-harga').textContent  = isExpress
                ? 'Kuota + Rp ' + biayaExpress.toLocaleString('id-ID')
                : 'Potong Kuota';
            document.getElementById('summary-potong-kuota').textContent = totalBerat.toFixed(2) + ' Kg';
            infoKuota.classList.remove('d-none');
        } else {
            document.getElementById('summary-total-harga').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
            infoKuota.classList.add('d-none');
        }
    }

    btnTambahItem.addEventListener('click', function () {
        const tr = document.createElement('tr');
        tr.className = 'item-row';
        tr.innerHTML = `
            <td>
                <select name="items[${itemIndex}][layanan_id]" class="form-select form-select-sm select-layanan" required>
                    ${opsiLayananHTML}
                </select>
            </td>
            <td>
                <input type="number" name="items[${itemIndex}][berat_kg]" step="0.1" min="0.1" value="1.0"
                       class="form-control form-control-sm input-berat" required>
            </td>
            <td class="text-end fw-semibold cell-subtotal">Rp 0</td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm btn-hapus-item">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        containerItems.appendChild(tr);
        itemIndex++;
        hitungSemua();
    });

    containerItems.addEventListener('change', (e) => {
        if (e.target.classList.contains('select-layanan')) hitungSemua();
    });
    containerItems.addEventListener('input', (e) => {
        if (e.target.classList.contains('input-berat')) hitungSemua();
    });
    containerItems.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-hapus-item');
        if (btn && !btn.disabled) {
            btn.closest('.item-row').remove();
            hitungSemua();
        }
    });

    metodeSelect.addEventListener('change', hitungSemua);
    expressCheckbox.addEventListener('change', hitungSemua);
    hitungSemua();
</script>
@endpush