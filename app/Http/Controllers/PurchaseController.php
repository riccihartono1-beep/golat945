<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan daftar semua transaksi pembelian dengan paginasi dan pencarian.
     */
    public function index(Request $request)
    {
        // Get 'per_page' value from request, default to 5 if not valid
        $perPage = $request->input('per_page', 5);
        if (!in_array($perPage, [5, 10, 100])) {
            $perPage = 5;
        }

        // Get 'search' value from request
        $search = $request->input('search');

        // Start purchase query with eager loading 'user' and 'purchaseItems'
        $query = Purchase::with(['user', 'purchaseItems']);

        // Add search filter if 'search' parameter exists
        if ($search) {
            $query->where('id', 'like', '%' . $search . '%')
                ->orWhere('supplier_name', 'like', '%' . $search . '%')
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%');
                });
        }

        $purchases = $query->latest()->paginate($perPage);

        return view('purchases.index', compact('purchases', 'perPage', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan formulir untuk membuat transaksi pembelian baru.
     */
    public function create()
    {
        return view('purchases.create');
    }

    /**
     * Store a newly created resource in storage.
     * Menyimpan transaksi pembelian baru ke database, termasuk item-itemnya
     * dan memperbarui stok produk serta harga jual produk.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cart_items_json' => 'required|json',
            'supplier_name' => 'nullable|string|max:255',
        ]);

        $cartItems = json_decode($request->cart_items_json, true);

        if (empty($cartItems)) {
            return response()->json(['success' => false, 'message' => 'Keranjang pembelian tidak boleh kosong.'], 422);
        }

        DB::beginTransaction();

        try {
            $totalAmount = 0;
            $itemsToSave = [];
            $productUpdates = [];

            // Loop 1: Validasi, hitung total, dan siapkan data item & update produk
            foreach ($cartItems as $item) {
                if (!isset($item['product_id']) || !isset($item['quantity']) || !isset($item['purchase_price_at_time']) || !isset($item['selling_price_at_time'])) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Format item keranjang tidak valid.'], 422);
                }

                $productId = $item['product_id'];
                $quantity = $item['quantity'];
                $purchasePriceAtTime = $item['purchase_price_at_time'];
                
                // --- PERBAIKAN DI SINI ---
                // Ambil harga jual langsung dari data input, tanpa perhitungan
                $sellingPriceAtTime = $item['selling_price_at_time'];
                // --- AKHIR PERBAIKAN ---
                
                $product = Product::find($productId);

                if (!$product) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'Produk dengan ID ' . $productId . ' tidak ditemukan.'], 422);
                }

                $totalAmount += ($quantity * $purchasePriceAtTime);

                // Siapkan data untuk tabel purchase_items
                $itemsToSave[] = [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'purchase_price_at_time' => $purchasePriceAtTime,
                    'selling_price_at_time' => $sellingPriceAtTime,
                ];

                // Siapkan update untuk tabel products
                if (!isset($productUpdates[$productId])) {
                    $productUpdates[$productId] = [
                        'stock_increment' => 0,
                        'purchase_price' => $purchasePriceAtTime,
                        'sell_price' => $sellingPriceAtTime,
                    ];
                }
                $productUpdates[$productId]['stock_increment'] += $quantity;
                $productUpdates[$productId]['purchase_price'] = $purchasePriceAtTime;
                $productUpdates[$productId]['sell_price'] = $sellingPriceAtTime;
            }

            // Tambahkan log untuk melihat data yang akan disimpan
            Log::info('Items to Save:', $itemsToSave);
            Log::info('Product Updates:', $productUpdates);

            // Loop 2: Simpan transaksi pembelian utama
            $purchase = Purchase::create([
                'purchase_date' => now(),
                'total_amount' => $totalAmount,
                'user_id' => \Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::user()->id : null,
                'supplier_name' => $request->supplier_name,
            ]);

            // Loop 3: Simpan item pembelian
            foreach ($itemsToSave as $item) {
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'purchase_price_at_time' => $item['purchase_price_at_time'],
                    'selling_price_at_time' => $item['selling_price_at_time'],
                ]);
            }

            // Loop 4: Perbarui stok dan harga produk menggunakan DB::raw
            foreach ($productUpdates as $productId => $updateData) {
                Product::where('id', $productId)->update([
                    'stock' => DB::raw('stock + ' . $updateData['stock_increment']),
                    'purchase_price' => $updateData['purchase_price'],
                    'sell_price' => $updateData['sell_price'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi pembelian berhasil ditambahkan!',
                'purchase_id' => $purchase->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to save purchase transaction: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan saat menyimpan transaksi pembelian. Silakan coba lagi.'], 500);
        }
    }

    /**
     * Display the specified resource.
     * Menampilkan detail transaksi pembelian tertentu.
     */
    public function show(Purchase $purchase)
    {
        $purchase->load('user', 'purchaseItems.product');
        return view('purchases.show', compact('purchase'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan formulir untuk mengedit transaksi pembelian tertentu.
     * (Untuk saat ini, edit pembelian tidak didukung secara penuh).
     */
    public function edit(Purchase $purchase)
    {
        return redirect()->route('purchases.index')->with('error', 'Edit transaksi pembelian belum didukung secara penuh untuk saat ini.');
    }

    /**
     * Update the specified resource in storage.
     * Memperbarui transaksi pembelian tertentu di database.
     * (Untuk saat ini, update pembelian tidak didukung secara penuh).
     */
    public function update(Request $request, Purchase $purchase)
    {
        return redirect()->route('purchases.index')->with('error', 'Update transaksi pembelian belum didukung secara penuh untuk saat ini.');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus transaksi pembelian tertentu dari database dan mengembalikan stok produk.
     */
    public function destroy(Purchase $purchase)
    {
        DB::beginTransaction();
        try {
            $purchaseItems = $purchase->purchaseItems;

            $productQuantities = $purchaseItems->groupBy('product_id')
                ->map(function ($items) {
                    return $items->sum('quantity');
                });
            
            foreach ($productQuantities as $productId => $totalQuantity) {
                $product = Product::find($productId);

                if ($product) {
                    if ($product->stock < $totalQuantity) {
                        DB::rollBack();
                        return redirect()->back()->with('error', 'Gagal menghapus transaksi. Stok produk "' . $product->name . '" tidak mencukupi untuk dikembalikan.');
                    }
                    
                    $lastValidPurchaseItem = PurchaseItem::where('product_id', $productId)
                        ->where('purchase_id', '!=', $purchase->id)
                        ->orderBy('purchase_id', 'desc')
                        ->first();

                    if ($lastValidPurchaseItem) {
                        $product->update([
                            'purchase_price' => $lastValidPurchaseItem->purchase_price_at_time ?? 0,
                            'sell_price' => $lastValidPurchaseItem->selling_price_at_time ?? 0
                        ]);
                    } else {
                        $product->update([
                            'purchase_price' => 0,
                            'sell_price' => 0
                        ]);
                    }

                    $product->decrement('stock', $totalQuantity);
                }
            }

            $purchase->delete();
            
            DB::commit();
            return redirect()->route('purchases.index')->with('success', 'Transaksi pembelian berhasil dihapus, stok dan harga produk telah dikembalikan!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete purchase transaction: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus transaksi. Stok dan harga mungkin belum dikembalikan. Detail: ' . $e->getMessage());
        }
    }

    /**
     * Search for a product by SKU/Barcode.
     * Used by AJAX from the frontend for purchase forms.
     */
    public function searchProductBySku(Request $request)
    {
        $sku = $request->input('sku');
        $product = Product::where('sku', $sku)->first();

        if ($product) {
            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'sku' => $product->sku,
                    'purchase_price' => $product->purchase_price,
                    'selling_price' => $product->sell_price,
                    'stock' => $product->stock,
                ]
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.'
            ], 404);
        }
    }

    /**
     * Download the specified purchase as a PDF.
     * Mengunduh transaksi pembelian tertentu sebagai file PDF.
     */
    public function downloadPdf(Purchase $purchase)
    {
        $purchase->load('user', 'purchaseItems.product');
        $pdf = Pdf::loadView('purchases.pdf', compact('purchase'));
        return $pdf->stream('purchase_' . $purchase->id . '.pdf');
    }
}
