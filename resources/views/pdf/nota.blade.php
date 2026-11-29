<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota {{ $transaksi->kode_transaksi }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { border-bottom: 2px solid #0d6efd; padding-bottom: 10px; margin-bottom: 15px; }
        .brand { font-size: 18px; font-weight: bold; }
        .brand span { color: #0d6efd; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.items th, table.items td { border: 1px solid #cbd5e1; padding: 7px; }
        table.items th { background: #f1f5f9; text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">Cuciin<span>.Cuy</span></div>
        <div>Nota Transaksi Resmi — <strong>{{ $transaksi->kode_transaksi }}</strong></div>
    </div>

    <p>
        <strong>Pelanggan:</strong> {{ $transaksi->user->name ?? 'Pelanggan Umum' }}<br>
        <strong>Tanggal:</strong> {{ $transaksi->created_at->format('d M Y, H:i') }} WIB<br>
        <strong>Metode Bayar:</strong> {{ strtoupper($transaksi->metode_bayar) }} | <strong>Status:</strong> {{ $transaksi->status_cucian }}
    </p>

    <table class="items">
        <thead>
            <tr>
                <th>Paket Layanan</th>
                <th class="text-right">Harga/Kg</th>
                <th class="text-center">Berat</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->details as $det)
                <tr>
                    <td>{{ $det->layanan->nama_layanan ?? '-' }}</td>
                    <td class="text-right">Rp {{ number_format($det->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-center">{{ number_format($det->berat_kg, 2) }} Kg</td>
                    <td class="text-right">Rp {{ number_format($det->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">TOTAL</th>
                <th class="text-right">
                    @if($transaksi->metode_bayar === 'kuota')
                        Potong Kuota {{ number_format($transaksi->total_berat_kg, 2) }} Kg
                    @else
                        Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                    @endif
                </th>
            </tr>
        </tfoot>
    </table>
</body>
</html>