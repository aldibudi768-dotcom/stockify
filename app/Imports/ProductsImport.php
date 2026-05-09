<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;

class ProductsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $category = Category::firstOrCreate(
            ['name' => $row['kategori'] ?? 'Umum'],
            ['name' => $row['kategori'] ?? 'Umum']
        );

        $sku = $row['sku'] ?? strtoupper(substr($row['nama_produk'], 0, 3)) . '-' . rand(100, 999);

        return new Product([
            'name'        => $row['nama_produk'],
            'sku'         => $sku,
            'category_id' => $category->id,
            'stock'       => $row['stok'] ?? 0,
            'buy_price'   => $row['harga_beli'] ?? 0,
            'sell_price'  => $row['harga_jual'] ?? 0,
        ]);
    }
}