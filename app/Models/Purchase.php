<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'purchase_date',
        'total_amount',
        'user_id',
        'supplier_name',
    ];

    // Menentukan kolom yang harus di-cast ke tipe data tertentu
    protected $casts = [
        'purchase_date' => 'datetime', // Mengonversi purchase_date menjadi objek Carbon/Date
    ];

    /**
     * Relasi: Pembelian dilakukan oleh satu pengguna.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Satu pembelian memiliki banyak item pembelian.
     */
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }
}