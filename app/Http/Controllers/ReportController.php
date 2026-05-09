<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Export laporan transaksi ke PDF
public function transactionPdf(Request $request)
{
    $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
    $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));
    
    $transactions = StockTransaction::with(['product', 'creator'])
        ->whereBetween('created_at', [$startDate, $endDate])
        ->latest()
        ->get();
    
    $totalIn = $transactions->where('type', 'in')->sum('quantity');
    $totalOut = $transactions->where('type', 'out')->sum('quantity');
    
    $pdf = Pdf::loadView('reports.transaction_pdf', compact('transactions', 'totalIn', 'totalOut', 'startDate', 'endDate'));
    return $pdf->download('laporan_transaksi_' . date('Y-m-d') . '.pdf');
}

    public function stockPdf()
    {
        $products = Product::with('category')->orderBy('name')->get();

        $pdf = Pdf::loadView('reports.stock_pdf', compact('products'));
        return $pdf->download('laporan_stok_' . date('Y-m-d') . '.pdf');
    }

    public function index()
    {
        // Data untuk laporan stok
        $products = Product::with('category')->orderBy('name')->get();

        // Data untuk laporan transaksi (bulan ini default)
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();

        $transactionsIn = StockTransaction::where('type', 'in')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('quantity');

        $transactionsOut = StockTransaction::where('type', 'out')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('quantity');

        $transactionsDetail = StockTransaction::with(['product', 'creator'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        return view('reports.index', compact('products', 'transactionsIn', 'transactionsOut', 'transactionsDetail', 'startDate', 'endDate'));
    }

    public function filter(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $products = Product::with('category')->orderBy('name')->get();

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $transactionsIn = StockTransaction::where('type', 'in')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('quantity');

        $transactionsOut = StockTransaction::where('type', 'out')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('quantity');

        $transactionsDetail = StockTransaction::with(['product', 'creator'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        return view('reports.index', compact('products', 'transactionsIn', 'transactionsOut', 'transactionsDetail', 'startDate', 'endDate'));
    }
}