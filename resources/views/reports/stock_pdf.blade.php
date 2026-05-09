<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Produk</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { text-align: center; margin-top: 25px; font-size: 10px; color: #666; }
        .low-stock { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>LAPORAN STOK PRODUK</h1>
    <p>Tanggal Cetak: {{ date('d/m/Y H:i:s') }}</p>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>SKU</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Stok Minimal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $product)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td>{{ $product->stock }}</td>
                <td>{{ $product->min_stock }}</td>
                <td class="{{ $product->stock <= $product->min_stock ? 'low-stock' : '' }}">
                    {{ $product->stock <= $product->min_stock ? '⚠️ Menipis' : 'Aman' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak oleh: {{ auth()->user()->name }} | Aplikasi Stockify</p>
    </div>
</body>
</html>