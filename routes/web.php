<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // ===== ROUTE PRODUK (CRUD) =====
Route::resource('products', ProductController::class)->except(['show']);    // Import/Export Produk (CSV)
    Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
    Route::get('/products/import', [ProductController::class, 'importForm'])->name('products.import.form');
    Route::post('/products/import', [ProductController::class, 'import'])->name('products.import.store');

    // ===== ROUTE PDF LAPORAN =====
    Route::get('/reports/stock/pdf', [ReportController::class, 'stockPdf'])->name('reports.stock.pdf');
    Route::get('/reports/transaction/pdf', [ReportController::class, 'transactionPdf'])->name('reports.transaction.pdf');

    // ===== ROUTE AKTIVITAS =====
    Route::get('/activities', [ActivityLogController::class, 'index'])->name('activities.index');
    Route::delete('/activities/{id}', [ActivityLogController::class, 'destroy'])->name('activities.destroy');
    Route::delete('/activities/clear', [ActivityLogController::class, 'clearAll'])->name('activities.clear');

    // ===== ROUTE KATEGORI (CRUD) =====
    Route::resource('categories', CategoryController::class);

    // ===== ROUTE SETTINGS =====
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.updatePassword');

    // ===== ROUTE LAPORAN =====
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/filter', [ReportController::class, 'filter'])->name('reports.filter');

    // ===== ROUTE STOK =====
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/opname', [StockTransactionController::class, 'createOpname'])->name('opname');
        Route::post('/opname', [StockTransactionController::class, 'storeOpname'])->name('storeOpname');
        Route::get('/opname/history', [StockTransactionController::class, 'opnameHistory'])->name('opname.history');

        Route::get('/', [StockTransactionController::class, 'index'])->name('index');
        Route::get('/in', [StockTransactionController::class, 'createIn'])->name('in');
        Route::post('/in', [StockTransactionController::class, 'storeIn'])->name('storeIn');
        Route::get('/out', [StockTransactionController::class, 'createOut'])->name('out');
        Route::post('/out', [StockTransactionController::class, 'storeOut'])->name('storeOut');
    });

    // ===== ROUTE SUPPLIER (CRUD) =====
    Route::resource('suppliers', SupplierController::class);

    // ===== ROUTE USER (CRUD) – khusus admin =====
    Route::resource('users', UserController::class)->except(['show']);
});

require __DIR__ . '/auth.php';