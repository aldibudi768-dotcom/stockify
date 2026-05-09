<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Stok</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { text-align: center; margin-bottom: 20px; }
        .summary { margin: 15px 0; padding: 10px; background: #f5f5f5; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { text-align: center; margin-top: 25px; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <h1>LAPORAN TRANSAKSI STOK</h1>
    <p>Periode: {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}</p>
    
    <div class="summary">
        <strong>Ringkasan:</strong><br>
        ✅ Total Barang Masuk: {{ number_format($totalIn) }} unit<br>
        ❌ Total Barang Keluar: {{ number_format($totalOut) }} unit<br>
        📊 Selisih: {{ number_format($totalIn - $totalOut) }} unit
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>User</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $index => $trx)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ date('d/m/Y H:i', strtotime($trx->created_at)) }}</td>
                <td>{{ $trx->product->name }}</td>
                <td>{{ $trx->type == 'in' ? '✅ Masuk' : '❌ Keluar' }}</td>
                <td>{{ $trx->quantity }}</td>
                <td>{{ $trx->creator->name }}</td>
                <td>{{ $trx->note ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak oleh: {{ auth()->user()->name }} | Aplikasi Stockify</p>
    </div>
</body>
</html>