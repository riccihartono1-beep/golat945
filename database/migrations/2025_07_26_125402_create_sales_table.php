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
        // Membuat tabel 'sales' untuk menyimpan data transaksi penjualan
        Schema::create('sales', function (Blueprint $table) {
            $table->id(); // Kolom ID utama, auto-increment
            $table->decimal('total_amount', 10, 2); // Total jumlah penjualan (misal: 123456.78)
            $table->decimal('paid_amount', 10, 2); // Jumlah uang yang dibayarkan oleh pelanggan
            $table->decimal('change_amount', 10, 2); // Jumlah kembalian
            $table->timestamp('transaction_date')->useCurrent(); // Tanggal dan waktu transaksi, default waktu saat ini
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // ID pengguna yang melakukan penjualan (nullable, jika tidak ada pengguna login)
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Kembalikan migrasi.
     */
    public function down(): void
    {
        // Menghapus tabel 'sales' jika migrasi di-rollback
        Schema::dropIfExists('sales');
    }
};

