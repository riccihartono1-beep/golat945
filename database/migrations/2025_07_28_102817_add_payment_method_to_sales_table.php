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
        Schema::table('sales', function (Blueprint $table) {
            // Menambahkan kolom payment_method setelah kolom change_amount
            // Default 'cash' jika tidak ditentukan, dan bisa diubah menjadi 'qris' atau lainnya
            $table->string('payment_method')->default('cash')->after('change_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Menghapus kolom payment_method jika migrasi di-rollback
            $table->dropColumn('payment_method');
        });
    }
};

