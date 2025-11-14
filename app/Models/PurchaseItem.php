<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * Kolom-kolom yang diizinkan untuk diisi secara massal (mass assignment).
     * Pastikan `selling_price_at_time` ada di sini agar dapat disimpan!
     */
    protected $fillable = [
        'purchase_id',
        'product_id',
        'quantity',
        'purchase_price_at_time',
        'selling_price_at_time', // <--- Pastikan baris ini ada
    ];

    /**
     * Get the purchase that owns the purchase item.
     * Mendefinisikan relasi ke model Purchase.
     */
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    /**
     * Get the product associated with the purchase item.
     * Mendefinisikan relasi ke model Product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
