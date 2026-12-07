@extends('Layouts.app')

@section('title', 'Top-Up Saldo Kuota')
@section('page-title', 'Top-Up Saldo Kuota Kiloan')
@section('page-subtitle', 'Isi ulang saldo kuota Kg untuk pembayaran laundry yang lebih praktis.')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4 h-100">
            <h5 class="card-title mb-3 text-cuy-blue">
                <i class="bi bi-droplet-half me-1"></i>
                {{ auth()->user()->peran === 'admin' ? 'Input Top-Up Kuota Member' : 'Beli Paket Kuota Kiloan' }}
            </h5>

            @if(auth()->user()->peran !== 'admin')
                <div class="p-3 rounded-3 mb-3 d-flex justify-content-between align-items-center"
                     style="background-color: #eff6ff; border: 1px solid #bfdbfe;">
                    <span class="small fw-semibold text-dark">Sisa Kuota Anda</span>
                    <span class="fw-bold fs-5 text-primary">{{ number_format(auth()->user()->sisa_kuota_kg, 2) }} Kg</span>
                </div>
            @endif

            <form action="{{ route('topup.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(auth()->user()->peran === 'admin')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Pelanggan Member <span class="text-danger">*</span></label>
                        <select name="user_id" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            @foreach($pelanggan as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} (Sisa: {{ number_format($p->sisa_kuota_kg, 2) }} Kg)</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Paket Kuota <span class="text-danger">*</span></label>
                    @foreach($pakets as $pkt)
                        <div class="form-check p-3 border rounded-3 mb-2">
                            <input class="form-check-input ms-0 me-2" type="radio" name="paket_kg"
                                   id="pkt_{{ $pkt['kg'] }}" value="{{ $pkt['kg'] }}" {{ $loop->first ? 'checked' : '' }}>
                            <label class="form-check-label d-flex justify-content-between w-100 fw-semibold" for="pkt_{{ $pkt['kg'] }}">
                                <span>{{ $pkt['label'] }}</span>
                                <span class="text-primary">Rp {{ number_format($pkt['harga'], 0, ',', '.') }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Metode Pembayaran <span class="text-danger">*</span></label>
                    <select name="metode_bayar" id="metode_bayar" class="form-select" required>
                        <option value="tunai" {{ old('metode_bayar', 'tunai') === 'tunai' ? 'selected' : '' }}>Tunai (Cash)</option>
                        <option value="qris" {{ old('metode_bayar') === 'qris' ? 'selected' : '' }}>QRIS</option>
                        <option value="transfer" {{ old('metode_bayar') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="bukti_bayar" class="form-label fw-semibold">
                        Bukti Pembayaran <span id="bukti-bayar-wajib" class="text-danger d-none">*</span>
                    </label>
                    <input type="file" name="bukti_bayar" id="bukti_bayar" accept="image/*" class="form-control">
                    <div class="form-text">Wajib untuk QRIS atau transfer, opsional untuk tunai.</div>
                    @error('bukti_bayar')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary-cuy w-100 py-2">
                    <i class="bi bi-plus-circle me-1"></i> Proses Top-Up Kuota
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4 h-100">
            <h5 class="card-title mb-3">Riwayat Top-Up Kuota</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            @if(auth()->user()->peran === 'admin') <th>Member</th> @endif
                            <th>Kuota</th>
                            <th>Total</th>
                            <th>Status</th>
                            @if(auth()->user()->peran === 'admin') <th class="text-end">Aksi</th> @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $rw)
                            <tr>
                                <td>
                                    <div class="fw-bold text-cuy-blue">{{ $rw->kode_topup }}</div>
                                    <div class="small text-muted">{{ $rw->created_at->format('d M Y, H:i') }}</div>
                                </td>
                                @if(auth()->user()->peran === 'admin') <td class="fw-semibold">{{ $rw->user->name ?? '-' }}</td> @endif
                                <td class="fw-bold text-success">+{{ number_format($rw->jumlah_kg, 2) }} Kg</td>
                                <td>
                                    <div>Rp {{ number_format($rw->total_bayar, 0, ',', '.') }}</div>
                                    <div class="small text-muted text-uppercase">{{ $rw->metode_bayar }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ $rw->status === 'Berhasil' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $rw->status }}</span>
                                    @if($rw->bukti_bayar)
                                        <a href="{{ asset('storage/' . $rw->bukti_bayar) }}" target="_blank" class="d-block small mt-1">Bukti</a>
                                    @endif
                                </td>
                                @if(auth()->user()->peran === 'admin')
                                    <td class="text-end">
                                        @if($rw->status !== 'Berhasil')
                                            <form action="{{ route('topup.verifikasi', $rw->id) }}" method="POST" class="m-0">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="btn btn-success btn-sm">Verifikasi</button>
                                            </form>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat top-up.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const metodeBayarTopup = document.getElementById('metode_bayar');
    const buktiBayarTopup = document.getElementById('bukti_bayar');
    const buktiBayarWajibTopup = document.getElementById('bukti-bayar-wajib');

    function perbaruiKewajibanBuktiTopup() {
        const wajib = ['qris', 'transfer'].includes(metodeBayarTopup.value);
        buktiBayarTopup.required = wajib;
        buktiBayarWajibTopup.classList.toggle('d-none', !wajib);
    }

    metodeBayarTopup.addEventListener('change', perbaruiKewajibanBuktiTopup);
    perbaruiKewajibanBuktiTopup();
</script>
@endpush