<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf; // Impor kelas Pdf

class SaleController extends Controller
{
    /**
     * Tampilkan daftar sumber daya.
     */
    public function index(Request $request) // Tambahkan Request $request
    {
        // Ambil nilai 'per_page' dari request, default ke 5 jika tidak ada atau tidak valid
        $perPage = $request->input('per_page', 5);

        // Pastikan nilai perPage adalah salah satu dari yang diizinkan (5, 10, 100)
        // Jika tidak, gunakan default 5
        if (!in_array($perPage, [5, 10, 100])) {
            $perPage = 5;
        }

        // Ambil nilai 'search' dari request
        $search = $request->input('search');

        // Mulai query penjualan dengan eager loading relasi 'user'
        $query = Sale::with('user');

        // Jika ada parameter pencarian, tambahkan filter
        if ($search) {
            $query->where('id', 'like', '%' . $search . '%') // Cari berdasarkan ID Transaksi
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%'); // Cari berdasarkan nama pengguna
                  });
        }

        // Mengambil semua data penjualan dari database, urutkan berdasarkan tanggal transaksi terbaru
        // dan memaginasi hasilnya sesuai dengan nilai $perPage.
        $sales = $query->orderBy('transaction_date', 'desc')->paginate($perPage);
        
        // Kirim data penjualan, perPage, dan search ke view 'sales.index'
        return view('sales.index', compact('sales', 'perPage', 'search'));
    }

    /**
     * Tampilkan formulir untuk membuat sumber daya baru.
     */
    public function create()
    {
        return view('sales.create');
    }

    /**
     * Simpan sumber daya yang baru dibuat di penyimpanan.
     */
    public function store(Request $request)
    {
        // Validasi input utama untuk penjualan
        $request->validate([
            'paid_amount' => 'required|numeric|min:0',
            'cart_items_json' => 'required|string',
            'payment_method' => 'required|string|in:cash,qris', // Tambahkan validasi untuk payment_method
        ]);

        // Decode JSON string menjadi array
        $cartItems = json_decode($request->cart_items_json, true);

        // Validasi tambahan untuk memastikan array tidak kosong dan strukturnya benar
        if (empty($cartItems)) {
            return response()->json(['success' => false, 'message' => 'Keranjang belanja tidak boleh kosong.'], 422);
        }

        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $quantity = $item['quantity'] ?? 0;
            $priceAtSale = $item['price_at_sale'] ?? 0;
            $totalAmount += ($quantity * $priceAtSale);
        }

        $changeAmount = $request->paid_amount - $totalAmount;

        // Jika metode pembayaran adalah QRIS, kembalian harus 0
        if ($request->payment_method === 'qris' && $changeAmount !== 0.0) {
            return response()->json(['success' => false, 'message' => 'Untuk pembayaran QRIS, jumlah dibayar harus sama dengan total belanja (kembalian 0).'], 422);
        }

        DB::beginTransaction();

        try {
            // Buat transaksi penjualan baru
            $sale = Sale::create([
                'total_amount' => $totalAmount,
                'paid_amount' => $request->paid_amount,
                'change_amount' => $changeAmount,
                'user_id' => \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::user()->id : null,
                'transaction_date' => now(),
                'payment_method' => $request->payment_method, // Simpan metode pembayaran
            ]);

            foreach ($cartItems as $item) {
                $productId = $item['product_id'] ?? null;
                $quantity = $item['quantity'] ?? 0;
                $priceAtSale = $item['price_at_sale'] ?? 0;

                $product = Product::find($productId);

                if (!$product || $product->stock < $quantity) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Stok produk ' . ($product->name ?? 'tidak dikenal') . ' tidak mencukupi atau produk tidak valid.'], 422);
                }

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price_at_sale' => $priceAtSale,
                ]);

                $product->stock -= $quantity;
                $product->save();
            }

            DB::commit();

            // Mengembalikan respons JSON untuk frontend
            return response()->json([
                'success' => true,
                'message' => 'Transaksi penjualan berhasil ditambahkan!',
                'sale_id' => $sale->id // Mengirim ID penjualan untuk keperluan cetak
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menyimpan transaksi penjualan: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan transaksi. Silakan coba lagi.'], 500);
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan.
     */
    public function show(Sale $sale)
    {
        $sale->load('user', 'saleItems.product');
        return view('sales.show', compact('sale'));
    }

    /**
     * Tampilkan formulir untuk mengedit sumber daya yang ditentukan.
     */
    public function edit(Sale $sale)
    {
        return redirect()->route('sales.index')->with('error', 'Edit transaksi penjualan belum didukung secara penuh untuk saat ini.');
    }

    /**
     * Perbarui sumber daya yang ditentukan di penyimpanan.
     */
    public function update(Request $request, Sale $sale)
    {
        return redirect()->route('sales.index')->with('error', 'Update transaksi penjualan belum didukung secara penuh untuk saat ini.');
    }

    /**
     * Hapus sumber daya yang ditentukan dari penyimpanan.
     */
    public function destroy(Sale $sale)
    {
        DB::beginTransaction();
        try {
            foreach ($sale->saleItems as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->stock += $item->quantity;
                    $product->save();
                }
            }
            $sale->delete();
            DB::commit();
            return redirect()->route('sales.index')->with('success', 'Transaksi penjualan berhasil dihapus dan stok dikembalikan!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menghapus transaksi penjualan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus transaksi. Stok mungkin belum dikembalikan.');
        }
    }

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
                ]
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan atau stok habis.'
            ], 404);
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
