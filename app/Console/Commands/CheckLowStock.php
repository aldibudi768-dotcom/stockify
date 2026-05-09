<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\User;
use App\Mail\LowStockNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Console\Command;

class CheckLowStock extends Command
{
    protected $signature = 'stock:check-low';
    protected $description = 'Cek produk dengan stok menipis dan kirim notifikasi email';

    public function handle()
    {
        $lowStockProducts = Product::with('category')
            ->whereRaw('stock <= min_stock')
            ->get();

        if ($lowStockProducts->isEmpty()) {
            $this->info('Tidak ada produk dengan stok menipis.');
            return;
        }

        // Kirim email ke semua user dengan role admin atau manager
        $recipients = User::whereIn('role', ['admin', 'manager'])->get();

        foreach ($recipients as $user) {
            Mail::to($user->email)->send(new LowStockNotification($lowStockProducts));
        }

        $this->info('Notifikasi stok menipis telah dikirim ke ' . $recipients->count() . ' penerima.');
    }
}