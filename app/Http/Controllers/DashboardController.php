<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Data untuk card
        $totalProducts = Product::count();
        $stockInThisMonth = StockTransaction::where('type', 'in')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('quantity');
        $stockOutThisMonth = StockTransaction::where('type', 'out')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('quantity');
        $lowStockCount = Product::whereRaw('stock <= min_stock')->count();

        // Data untuk chart stok per kategori (bar chart)
        $categories = Category::with('products')->get();
        $categoryNames = [];
        $categoryStocks = [];
        foreach ($categories as $category) {
            $categoryNames[] = $category->name;
            $categoryStocks[] = $category->products->sum('stock');
        }

        // Data untuk chart transaksi per bulan (6 bulan terakhir)
        $months = [];
        $inData = [];
        $outData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $months[] = $month->format('M Y');
            
            $inData[] = StockTransaction::where('type', 'in')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('quantity');
                
            $outData[] = StockTransaction::where('type', 'out')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('quantity');
        }

        // Aktivitas terbaru
        $recentActivities = StockTransaction::with(['product', 'creator'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalProducts', 'stockInThisMonth', 'stockOutThisMonth', 'lowStockCount',
            'categoryNames', 'categoryStocks', 'months', 'inData', 'outData',
            'recentActivities'
        ));
    }
}