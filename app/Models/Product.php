<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'purchase_price',
        'sell_price',
        'stock',
        'category_id',
        'description',
        'image', // BARU: Field untuk menyimpan nama file gambar
    ];

    // Relasi: Produk milik satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Satu produk bisa ada di banyak item penjualan
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}
