<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::with('category')->get();
    }

    public function headings(): array
    {
        return ['ID', 'Nama Produk', 'SKU', 'Kategori', 'Stok', 'Harga Beli', 'Harga Jual'];
    }
}