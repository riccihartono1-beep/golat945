<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id(); // Kolom ID otomatis (Primary Key)
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade'); // Kunci asing ke tabel 'purchases'
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); // Kunci asing ke tabel 'products'
            $table->integer('quantity'); // Jumlah produk yang dibeli
            $table->decimal('purchase_price_at_time', 10, 2); // Harga beli produk saat transaksi terjadi
            $table->decimal('selling_price_at_time', 10, 2); // Harga jual produk saat transaksi terjadi
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
