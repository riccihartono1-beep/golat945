<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PosKasirController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DailyBookController; // Tambahkan ini
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini Anda dapat mendaftarkan rute web untuk aplikasi Anda. Rute-rute ini
| dimuat oleh RouteServiceProvider dan semuanya akan ditetapkan ke grup middleware "web".
| Buat sesuatu yang hebat!
|
*/

// Rute utama untuk halaman selamat datang
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rute untuk dashboard, sekarang menggunakan DashboardController
// Ini akan memastikan semua variabel, termasuk data grafik, tersedia di view
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified', 'role:admin,cashier'])->name('dashboard');


// Grup rute yang memerlukan otentikasi pengguna
Route::middleware('auth')->group(function () {
    // Rute untuk manajemen profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Rute yang hanya dapat diakses oleh Admin ---
    Route::middleware(['role:admin'])->group(function () {
        // Rute sumber daya untuk Manajemen Produk (CRUD)
        Route::resource('products', ProductController::class);

        // Rute baru untuk mengekspor produk ke XLSX
        Route::get('/products/export/{filter}', [ProductController::class, 'export'])->name('products.export');
        
        // Rute untuk mengunduh semua barcode produk sebagai PDF
        Route::get('/products/barcodes/export', [ProductController::class, 'exportAllBarcodes'])->name('products.barcodes.export');

        // Rute untuk mengunduh barcode produk tunggal sebagai PDF
        Route::get('/products/{product}/barcode', [ProductController::class, 'showBarcode'])->name('products.barcode.show');

        // Rute sumber daya untuk Manajemen Kategori (CRUD)
        Route::resource('categories', CategoryController::class);

        // Rute untuk Penjualan (Hanya Admin)
        Route::get('/sales/search-product', [SaleController::class, 'searchProductBySku'])->name('sales.searchProductBySku');
        Route::get('/sales/generate-qris', [SaleController::class, 'generateQris'])->name('sales.generateQris');
        Route::get('/sales/{sale}/download-pdf', [SaleController::class, 'downloadPdf'])->name('sales.download_pdf');
        Route::resource('sales', SaleController::class);

        // Rute untuk Pembelian
        Route::get('/purchases/search-product', [PurchaseController::class, 'searchProductBySku'])->name('purchases.searchProductBySku');
        Route::get('/purchases/{purchase}/download-pdf', [PurchaseController::class, 'downloadPdf'])->name('purchases.download_pdf');
        Route::resource('purchases', PurchaseController::class)->except(['edit', 'update']);

        // Rute untuk Laporan Penjualan
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
            Route::get('/sales/export-excel', [ReportController::class, 'exportSalesExcel'])->name('exportSalesExcel');
        });

        // Rute untuk Manajemen Pengguna (User Management)
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
    // --- Akhir Rute Admin ---

    // --- Rute yang dapat diakses oleh Admin dan Kasir ---
    Route::middleware(['role:admin,cashier'])->group(function () {
        
        // Rute untuk POS Kasir
        Route::get('/pos-kasir', [PosKasirController::class, 'index'])->name('poskasir.index');
        // Rute untuk pencarian produk, diarahkan ke PosKasirController
        Route::get('/pos-kasir/search-product', [PosKasirController::class, 'searchProductBySku'])->name('poskasir.searchProductBySku');
        // Rute untuk menyimpan transaksi penjualan (diperlukan untuk tombol "Tunai")
        Route::post('/pos-kasir', [PosKasirController::class, 'store'])->name('poskasir.store');
        Route::get('/sales/{sale}/print-thermal', [SaleController::class, 'printThermal'])->name('sales.printThermal');
        // Rute Baru untuk Tutup Buku
        Route::post('/daily-book/close', [DailyBookController::class, 'close'])->name('daily-book.close');
        Route::get('/daily-book/{id}/print-report', [DailyBookController::class, 'printReport'])->name('daily-book.print-report');
    });
    // --- Akhir Rute Admin dan Kasir ---
});

// Memuat rute otentikasi Laravel Breeze
require __DIR__.'/auth.php';
