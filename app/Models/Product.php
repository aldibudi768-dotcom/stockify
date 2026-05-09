<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Product extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'name',
        'sku',
        'category_id',
        'supplier_id',
        'stock',
        'min_stock',
        'buy_price',
        'sell_price',
        'description',
        'size',
        'color',
        'weight',
        'image',
    ];

    // Relasi ke kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke supplier (opsional)
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Fungsi untuk menghasilkan QR Code
    public function generateQrCode()
    {
        return QrCode::size(100)->generate($this->sku);
    }
    public function getBarcodeAttribute()
    {
        return QrCode::size(100)->generate($this->sku);
    }

    public function getBarcodeBase64Attribute()
    {
        return base64_encode(QrCode::size(200)->format('png')->generate($this->sku));
    }
     public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/no-image.png');
    }
}
