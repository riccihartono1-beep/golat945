<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Membuat tabel 'sale_items' untuk menyimpan detail setiap produk dalam sebuah penjualan
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id(); // Kolom ID utama, auto-increment
            $table->foreignId('sale_id')->constrained()->onDelete('cascade'); // Kunci asing ke tabel 'sales', jika penjualan dihapus, item juga dihapus
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Kunci asing ke tabel 'products', jika produk dihapus, item juga dihapus
            $table->integer('quantity'); // Jumlah produk yang terjual
            $table->decimal('price_at_sale', 10, 2); // Harga produk saat transaksi terjadi (penting untuk histori)
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Menghapus tabel 'sale_items' jika migrasi di-rollback
        Schema::dropIfExists('sale_items');
    }
};