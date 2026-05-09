<?php
use App\Models\StockOpname; // di bagian atas use

// Tampilkan form opname

class StockTransactionController extends Controller
{
    public function createOpname()
    {
        $products = Product::orderBy('name')->get();
        return view('stock.opname', compact('products'));
    }

// Proses simpan opname
public function storeOpname(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'physical_stock' => 'required|integer|min:0',
        'note' => 'nullable|string',
    ]);

    $product = Product::findOrFail($request->product_id);
    $systemStock = $product->stock;
    $physicalStock = $request->physical_stock;
    $difference = $physicalStock - $systemStock; // selisih (bisa positif/negatif)

    // Simpan ke tabel stock_opnames
    StockOpname::create([
        'product_id' => $product->id,
        'system_stock' => $systemStock,
        'physical_stock' => $physicalStock,
        'difference' => $difference,
        'note' => $request->note,
        'created_by' => auth()->id(),
    ]);

    // Jika ada selisih, sesuaikan stok produk dan buat transaksi adjustment
    if ($difference != 0) {
        // Update stok produk
        $product->stock = $physicalStock;
        $product->save();

        // Catat transaksi stok sebagai adjustment (type = 'adjust')
        \App\Models\StockTransaction::create([
            'product_id' => $product->id,
            'type' => 'adjust',
            'quantity' => abs($difference),
            'note' => 'Penyesuaian stock opname: ' . ($difference > 0 ? 'Kelebihan' : 'Kekurangan') . ' ' . abs($difference) . ' unit. ' . $request->note,
            'created_by' => auth()->id(),
        ]);
    }

    return redirect()->route('stock.opname.history')->with('success', 'Stock opname berhasil dicatat');
}

// Menampilkan riwayat opname
public function opnameHistory()
{
    $opnames = StockOpname::with(['product', 'creator'])->latest()->paginate(15);
    return view('stock.history', compact('opnames'));
}
}