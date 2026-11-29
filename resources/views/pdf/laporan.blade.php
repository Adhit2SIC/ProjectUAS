<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan {{ $bulan }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { border-bottom: 2px solid #0d6efd; padding-bottom: 10px; margin-bottom: 16px; }
        .title { font-size: 16px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; }
        th { background: #f1f5f9; text-align: left; }
        .text-right { text-align: right; }
        .box { background: #eff6ff; border: 1px solid #bfdbfe; padding: 10px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Laporan Keuangan Bulanan Cuciin.Cuy</div>
        <div>Periode: <strong>{{ \Carbon\Carbon::parse($bulan . '-01')->translatedFormat('F Y') }}</strong></div>
    </div>

    <div class="box">
        <strong>Omset Laundry:</strong> Rp {{ number_format($omsetLaundry, 0, ',', '.') }}<br>
        <strong>Omset Top-Up Kuota:</strong> Rp {{ number_format($omsetTopup, 0, ',', '.') }}<br>
        <strong>Total Pendapatan:</strong> Rp {{ number_format($totalOmset, 0, ',', '.') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode Nota</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Berat</th>
                <th>Metode</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $trx)
                <tr>
                    <td>{{ $trx->kode_transaksi }}</td>
                    <td>{{ $trx->created_at->format('d/m/Y') }}</td>
                    <td>{{ $trx->user->name ?? 'Pelanggan Umum' }}</td>
                    <td>{{ number_format($trx->total_berat_kg, 2) }} Kg</td>
                    <td>{{ strtoupper($trx->metode_bayar) }}</td>
                    <td class="text-right">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>