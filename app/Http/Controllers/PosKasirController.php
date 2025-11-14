<?php

namespace App\Http\Controllers;

use App\Models\Product; // Pastikan Anda mengimpor model Product
use App\Models\Category; // Impor model Category
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // Impor kelas Pdf
use Illuminate\Support\Facades\Log;

class PosKasirController extends Controller
{
    /**
     * Tampilkan halaman utama POS Kasir.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // BARU: Ambil semua kategori beserta produk yang stoknya > 0
        $categories = Category::with(['products' => function ($query) {
            $query->where('stock', '>', 0)
                  ->orderBy('name', 'asc'); // Urutkan produk berdasarkan nama
        }])
        ->orderBy('name', 'asc') // Urutkan kategori berdasarkan nama
        ->get();

        // Mengirim data kategori dan produk ke view
        return view('poskasir.index', compact('categories'));
    }

   /**
     * Cari produk berdasarkan SKU atau nama produk.
     * End-point ini akan digunakan oleh AJAX di halaman POS.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    /**
     * Cari produk berdasarkan SKU/Barcode.
     * Digunakan oleh AJAX dari frontend.
     */
    public function searchProductBySku(Request $request)
    {
        $sku = $request->input('sku');
        $product = Product::where('sku', $sku)->where('stock', '>', 0)->first();

        if ($product) {
            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'sell_price' => $product->sell_price,
                    'stock' => $product->stock,
                    'image' => $product->image ?? 'placeholder.png', // Tambahkan image
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Produk dengan SKU ' . $sku . ' tidak ditemukan atau stok habis.'
        ], 404);
    }
    /**
     * Simpan transaksi penjualan.
     * Dipanggil saat tombol "Bayar Tunai" atau "Bayar QRIS" diklik.
     */
    public function store(Request $request)
    {
        // Validasi data input
        $request->validate([
            'total_amount' => 'required|numeric|min:1',
            'paid_amount' => 'required|numeric',
            'change_amount' => 'required|numeric',
            'payment_method' => 'required|string|in:Cash,QRIS',
            'cart_items' => 'required|array|min:1', // Pastikan keranjang tidak kosong
            'cart_items.*.product_id' => 'required|exists:products,id',
            'cart_items.*.quantity' => 'required|integer|min:1',
            'cart_items.*.price_at_sale' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // 1. Buat record Penjualan (Sale)
            $sale = Sale::create([
                'total_amount' => $request->total_amount,
                'paid_amount' => $request->paid_amount,
                'change_amount' => $request->change_amount,
                'payment_method' => $request->payment_method,
                'user_id' => \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::user()->id : null,
            ]);

            // Array untuk menyimpan SaleItem
            $saleItems = [];
            $productUpdates = [];

            // 2. Iterasi item keranjang, buat SaleItem dan update stok
            foreach ($request->cart_items as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']); // Lock baris produk

                if (!$product || $product->stock < $item['quantity']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Stok produk ' . ($product ? $product->name : $item['product_id']) . ' tidak mencukupi.'
                    ], 400);
                }

                // Buat data SaleItem
                $saleItems[] = new SaleItem([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price_at_sale' => $item['price_at_sale'],
                ]);

                // Hitung stok baru
                $newStock = $product->stock - $item['quantity'];

                // Siapkan untuk update batch
                $productUpdates[$product->id] = $newStock;

                // Cek untuk stok negatif (seharusnya dicegah di if di atas, tapi ini adalah safety net)
                if ($newStock < 0) {
                     DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Kesalahan sistem: Stok produk ' . $product->name . ' menjadi negatif.'
                    ], 500);
                }
            }

            // Simpan semua item penjualan
            $sale->saleItems()->saveMany($saleItems);

            // Update stok produk secara massal
            foreach ($productUpdates as $productId => $newStock) {
                Product::where('id', $productId)->update(['stock' => $newStock]);
            }

            DB::commit();

            // Berhasil, kembalikan detail penjualan
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan!',
                'sale_id' => $sale->id,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menyimpan transaksi: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan transaksi. Silakan coba lagi. ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Mensimulasikan pembuatan QRIS.
     * Dalam implementasi nyata, ini akan berinteraksi dengan API penyedia pembayaran.
     */
    public function generateQris(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $amount = $request->amount;

        // Simulasi pembuatan QRIS
        // Dalam dunia nyata, Anda akan memanggil API penyedia QRIS di sini
        // dan mendapatkan URL gambar QR atau data QR yang bisa di-render.
        // Untuk simulasi, kita akan menggunakan placeholder image dari placehold.co
        $qrisImageUrl = "https://placehold.co/200x200/000000/FFFFFF?text=QRIS%20Rp%20" . number_format($amount, 0, ',', '.');

        return response()->json([
            'success' => true,
            'qris_image_url' => $qrisImageUrl,
            'message' => 'QRIS berhasil dibuat. Mohon scan untuk pembayaran.'
        ]);
    }

    /**
     * Tampilkan struk termal untuk penjualan tertentu.
     */
    public function printThermal(Sale $sale)
    {
        // Muat relasi yang diperlukan untuk struk
        $sale->load('user', 'saleItems.product');
        return view('sales.print_thermal_receipt', compact('sale'));
    }

    /**
     * Unduh detail penjualan sebagai file PDF.
     */
    public function downloadPdf(Sale $sale)
    {
        // Mendapatkan data penjualan
        $sale = $sale->load('saleItems.product');

        // Memuat view untuk PDF. Anda perlu membuat view ini.
        // Contoh: resources/views/sales/pdf_template.blade.php
        $pdf = Pdf::loadView('sales.pdf_template', compact('sale'));

        // Mengunduh file PDF dengan nama unik
        return $pdf->download('invoice-' . $sale->id . '.pdf');
    }
}