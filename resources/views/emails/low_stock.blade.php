<!DOCTYPE html>
<html>
<head>
    <title>Peringatan Stok Menipis</title>
</head>
<body>
    <h2>⚠️ Peringatan Stok Menipis</h2>
    <p>Berikut adalah produk yang stoknya mencapai atau di bawah batas minimal:</p>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>SKU</th>
                <th>Stok Saat Ini</th>
                <th>Stok Minimal</th>
                <th>Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->sku }}</td>
                <td style="color: red; font-weight: bold;">{{ $product->stock }}</td>
                <td>{{ $product->min_stock }}</td>
                <td>{{ $product->category->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p>Segera lakukan pengadaan barang untuk menghindari kekosongan stok.</p>
    <hr>
    <p><small>Dikirim oleh sistem Stockify - Manajemen Stok Otomatis</small></p>
</body>
</html>