<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'name', 'contact_person', 'phone', 'email', 'address'
    ];

    // Relasi ke produk (satu supplier punya banyak produk)
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}