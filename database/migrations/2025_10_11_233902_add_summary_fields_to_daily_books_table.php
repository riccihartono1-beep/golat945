<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('daily_books', function (Blueprint $table) {
            // Total Penjualan Kotor (Semua metode pembayaran)
            $table->decimal('total_sales', 15, 2)->default(0)->after('net_revenue')->comment('Total Penjualan Kotor hari itu.');
            
            // Total Penjualan Tunai
            $table->decimal('total_cash_sales', 15, 2)->default(0)->after('total_sales')->comment('Total Penjualan dengan metode Tunai.');
            
            // Jumlah Transaksi
            $table->unsignedInteger('total_transactions')->default(0)->after('total_cash_sales')->comment('Jumlah total transaksi penjualan.');
            
            // Ringkasan Produk Terjual (JSON)
            $table->json('product_summary')->nullable()->after('total_transactions')->comment('Ringkasan produk yang terjual dan kuantitasnya (JSON).');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('daily_books', function (Blueprint $table) {
            $table->dropColumn([
                'total_sales',
                'total_cash_sales',
                'total_transactions',
                'product_summary',
            ]);
        });
    }
};
