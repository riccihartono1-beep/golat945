<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'price_at_sale',
    ];

    // Relasi: Item penjualan milik satu penjualan
    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // Relasi: Item penjualan merujuk ke satu produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

