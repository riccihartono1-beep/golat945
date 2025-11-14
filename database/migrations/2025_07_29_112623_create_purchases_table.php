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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id(); // Kolom ID otomatis (Primary Key)
            $table->date('purchase_date'); // Tanggal pembelian
            $table->decimal('total_amount', 10, 2); // Total biaya pembelian
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // ID pengguna (kasir/admin) yang melakukan pembelian
            $table->string('supplier_name')->nullable(); // Nama pemasok (opsional)
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};

