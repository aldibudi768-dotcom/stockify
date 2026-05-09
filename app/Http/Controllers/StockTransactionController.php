<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StockTransactionController extends Controller
{
    // Daftar semua transaksi stok
    public function index()
    {
        $transactions = StockTransaction::with(['product', 'creator'])->latest()->paginate(20);
        return view('stock.index', compact('transactions'));
    }

    // Form barang masuk
    public function createIn()
    {
        $products = Product::orderBy('name')->get();
        return view('stock.in', compact('products'));
    }

    // Proses simpan barang masuk
    public function storeIn(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string'
        ]);

        $product = Product::findOrFail($request->product_id);
        $product->stock += $request->quantity;
        $product->save();

        StockTransaction::create([
            'product_id' => $request->product_id,
            'type' => 'in',
            'quantity' => $request->quantity,
            'note' => $request->note,
            'created_by' => Auth::id()
        ]);

        return redirect()->route('stock.index')->with('success', 'Barang masuk berhasil dicatat');
    }

    // Form barang keluar
    public function createOut()
    {
        $products = Product::orderBy('name')->get();
        return view('stock.out', compact('products'));
    }

    // Proses simpan barang keluar
    public function storeOut(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'note' => 'nullable|string'
        ]);

        $product = Product::findOrFail($request->product_id);
        if ($product->stock < $request->quantity) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi!']);
        }

        $product->stock -= $request->quantity;
        $product->save();

        StockTransaction::create([
            'product_id' => $request->product_id,
            'type' => 'out',
            'quantity' => $request->quantity,
            'note' => $request->note,
            'created_by' => Auth::id()
        ]);

        return redirect()->route('stock.index')->with('success', 'Barang keluar berhasil dicatat');
    }

    // ==================== TAMBAHKAN 3 METHOD INI DI SINI ====================

    // Tampilkan form opname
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
        $difference = $physicalStock - $systemStock;

        // Simpan ke tabel stock_opnames
        StockOpname::create([
            'product_id' => $product->id,
            'system_stock' => $systemStock,
            'physical_stock' => $physicalStock,
            'difference' => $difference,
            'note' => $request->note,
            'created_by' => auth()->id(),
        ]);

        // Jika ada selisih, sesuaikan stok produk
        if ($difference != 0) {
            $product->stock = $physicalStock;
            $product->save();

            // Catat transaksi stok
            StockTransaction::create([
                'product_id' => $product->id,
                'type' => $difference > 0 ? 'in' : 'out',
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

    // ==================== SAMPAI SINI ====================
}