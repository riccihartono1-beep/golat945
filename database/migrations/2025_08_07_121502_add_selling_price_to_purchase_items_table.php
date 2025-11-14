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
        Schema::table('purchase_items', function (Blueprint $table) {
            // Menambahkan kolom 'selling_price_at_time' setelah 'purchase_price_at_time'
            $table->decimal('selling_price_at_time', 10, 2)->after('purchase_price_at_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_items', function (Blueprint $table) {
            // Menghapus kolom 'selling_price_at_time' jika migrasi di-rollback
            $table->dropColumn('selling_price_at_time');
        });
    }
};
