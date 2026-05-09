<?php

namespace App\Http\Controllers;


use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    public function show(Product $product)
    {
        // Bisa redirect ke halaman edit atau tampilkan detail
        return view('products.show', compact('product'));
    }
    // ==================== EXPORT CSV ====================
    public function export()
    {
        $products = Product::with('category')->get();

        $filename = 'produk_' . date('Y-m-d') . '.csv';

        $handle = fopen('php://temp', 'w');

        // Header CSV
        fputcsv($handle, ['ID', 'Nama Produk', 'SKU', 'Kategori', 'Stok', 'Stok Minimal', 'Harga Beli', 'Harga Jual', 'Ukuran', 'Warna', 'Berat', 'Deskripsi']);

        // Data produk
        foreach ($products as $product) {
            fputcsv($handle, [
                $product->id,
                $product->name,
                $product->sku,
                $product->category->name ?? '-',
                $product->stock,
                $product->min_stock,
                $product->buy_price,
                $product->sell_price,
                $product->size ?? '-',
                $product->color ?? '-',
                $product->weight ?? '-',
                $product->description ?? '-',
            ]);
        }

        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        return Response::make($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    // ==================== IMPORT CSV ====================
    public function importForm()
    {
        return view('products.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');

        // Lewati header (baris pertama)
        fgetcsv($handle);

        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $name = $row[1] ?? null;

            if (!$name) {
                continue;
            }

            // Bersihkan nilai weight (kolom index 10)
            $weight = isset($row[10]) ? trim($row[10]) : null;
            if ($weight === '' || $weight === '-' || !is_numeric($weight)) {
                $weight = null;
            }

            // Bersihkan nilai kolom numerik lainnya
            $stock = isset($row[4]) && is_numeric($row[4]) ? (int)$row[4] : null;
            $minStock = isset($row[5]) && is_numeric($row[5]) ? (int)$row[5] : null;
            $buyPrice = isset($row[6]) && is_numeric($row[6]) ? (float)$row[6] : null;
            $sellPrice = isset($row[7]) && is_numeric($row[7]) ? (float)$row[7] : null;

            // Cari atau buat kategori
            $categoryName = $row[3] ?? 'Umum';
            $category = Category::firstOrCreate(['name' => $categoryName], ['name' => $categoryName]);

            // Generate SKU jika kosong
            $sku = $row[2] ?? strtoupper(substr($name, 0, 3)) . '-' . rand(100, 999);

            // Cek apakah produk sudah ada berdasarkan SKU
            $product = Product::where('sku', $sku)->first();

            if ($product) {
                // Update produk yang sudah ada
                $product->update([
                    'name' => $name,
                    'sku' => $sku,
                    'category_id' => $category->id,
                    'stock' => $stock ?? $product->stock,
                    'min_stock' => $minStock ?? $product->min_stock,
                    'buy_price' => $buyPrice ?? $product->buy_price,
                    'sell_price' => $sellPrice ?? $product->sell_price,
                    'size' => $row[8] ?? $product->size,
                    'color' => $row[9] ?? $product->color,
                    'weight' => $weight ?? $product->weight,
                    'description' => $row[11] ?? $product->description,
                ]);
            } else {
                // Buat produk baru
                Product::create([
                    'name' => $name,
                    'sku' => $sku,
                    'category_id' => $category->id,
                    'stock' => $stock ?? 0,
                    'min_stock' => $minStock ?? 5,
                    'buy_price' => $buyPrice ?? 0,
                    'sell_price' => $sellPrice ?? 0,
                    'size' => $row[8] ?? null,
                    'color' => $row[9] ?? null,
                    'weight' => $weight ?? null,
                    'description' => $row[11] ?? null,
                ]);
            }

            $imported++;
        }

        fclose($handle);

        return redirect()->route('products.index')->with('success', "Berhasil mengimport {$imported} produk!");
    }
    // ==================== CRUD PRODUK ====================
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'buy_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        $sku = strtoupper(substr($request->name, 0, 3)) . '-' . rand(100, 999);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $request->name,
            'sku' => $sku,
            'category_id' => $request->category_id,
            'buy_price' => $request->buy_price,
            'sell_price' => $request->sell_price,
            'stock' => $request->stock,
            'min_stock' => $request->min_stock,
            'description' => $request->description,
            'size' => $request->size,
            'color' => $request->color,
            'weight' => $request->weight,
            'image' => $imagePath,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'buy_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath;
        }

        $product->update($request->except('image'));

        return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }
}
