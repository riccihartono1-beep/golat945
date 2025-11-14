<?php

namespace App\Http\Controllers;

use App\Models\Product; // Impor model Product
use App\Models\Category; // Impor model Category jika produk memiliki kategori
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // Untuk logging
use Maatwebsite\Excel\Facades\Excel; // Tambahkan ini
use App\Exports\ProductsExport; // Tambahkan ini
use Milon\Barcode\DNS1D; // Import class untuk barcode
use Dompdf\Dompdf; // Import class Dompdf
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage; // BARU: Tambahkan impor Storage untuk manajemen file

class ProductController extends Controller
{
    /**
     * Helper function untuk memformat nominal mata uang Rupiah.
     *
     * @param float $number
     * @return string
     */
    protected function formatRupiah($number)
    {
        return 'Rp ' . number_format($number, 0, ',', '.');
    }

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

        // Mulai query produk dengan eager loading kategori
        $query = Product::with('category');

        // Jika ada parameter pencarian, tambahkan filter
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
        }

        // Memaginasi hasilnya sesuai dengan nilai $perPage.
        $products = $query->paginate($perPage);

        // Tambahkan perPage dan search ke data yang dikirim ke view
        return view('products.index', compact('products', 'perPage', 'search'));
    }

    /**
     * Tampilkan formulir untuk membuat sumber daya baru.
     */
    public function create()
    {
        $categories = Category::all(); // Ambil semua kategori untuk dropdown
        return view('products.create', compact('categories'));
    }

    /**
     * Simpan sumber daya yang baru dibuat di penyimpanan.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'purchase_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            // BARU: Validasi untuk file gambar
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // maks 2MB
        ]);

        try {
            // Inisialisasi variabel untuk nama file gambar
            $imageName = null;

            // Proses Upload Gambar
            if ($request->hasFile('image')) {
                // Simpan gambar di folder products di disk 'public'
                $imageName = $request->file('image')->store('products', 'public');
                // Catatan: Anda perlu menjalankan `php artisan storage:link` jika belum
            }

            // Gabungkan data request dengan nama file gambar (jika ada)
            $productData = array_merge($validatedData, [
                'image' => $imageName,
            ]);

            Product::create($productData);
            return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan produk: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan produk. Silakan coba lagi.');
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan.
     */
    public function show(Product $product)
    {
        // Dengan eager loading relasi 'category'
        $product->load('category');
        return view('products.show', compact('product'));
    }

    /**
     * Tampilkan formulir untuk mengedit sumber daya yang ditentukan.
     */
    public function edit(Product $product)
    {
        $categories = Category::all(); // Ambil semua kategori untuk dropdown
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Perbarui sumber daya yang ditentukan di penyimpanan.
     */
    public function update(Request $request, Product $product)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id, // Abaikan SKU produk saat ini
            'purchase_price' => 'required|numeric|min:0',
            'sell_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            // Validasi untuk file gambar (nullable karena tidak wajib di-upload ulang)
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // maks 2MB
        ]);

        try {
            $productData = $validatedData;
            
            // Logika Proses Upload Gambar pada Update
            if ($request->hasFile('image')) {
                // 1. Hapus gambar lama (jika ada)
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                    Log::info('Gambar lama produk ID ' . $product->id . ' dihapus: ' . $product->image);
                }
                
                // 2. Simpan gambar baru
                $imageName = $request->file('image')->store('products', 'public');
                $productData['image'] = $imageName;
                Log::info('Gambar baru produk ID ' . $product->id . ' disimpan: ' . $imageName);
            }

            $product->update($productData);
            return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui produk: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui produk. Silakan coba lagi.');
        }
    }

    /**
     * Hapus sumber daya yang ditentukan dari penyimpanan.
     */
    public function destroy(Product $product)
    {
        try {
            // Logika Hapus file gambar terkait sebelum menghapus record produk
            if ($product->image) {
                Storage::disk('public')->delete($product->image); // Gunakan alias Storage
                Log::info('Gambar produk ID ' . $product->id . ' dihapus saat destroy: ' . $product->image);
            }
            
            $product->delete();
            return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus produk: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus produk.');
        }
    }

    /**
     * Ekspor daftar produk ke file XLSX berdasarkan filter.
     */
    public function export(string $filter)
    {
        $products = collect();

        switch ($filter) {
            case 'most_sold':
                // Ambil produk dengan penjualan terbanyak.
                // Logika ini mengasumsikan ada relasi dan tabel 'sale_items' yang mencatat jumlah penjualan.
                $products = Product::select('products.*')
                    ->join('sale_items', 'products.id', '=', 'sale_items.product_id')
                    ->selectRaw('products.*, SUM(sale_items.quantity) as total_sold')
                    ->groupBy('products.id')
                    ->orderByDesc('total_sold')
                    ->get();
                $fileName = 'produk_terlaris.xlsx';
                break;
            case 'low_stock':
                // Ambil produk dengan stok di bawah ambang batas (misalnya, di bawah 10).
                $products = Product::where('stock', '<', 10)->orderBy('stock')->get();
                $fileName = 'produk_stok_menipis.xlsx';
                break;
            case 'least_sold':
                // Ambil produk dengan penjualan paling sedikit atau yang belum pernah terjual.
                // Logika ini mengasumsikan ada relasi dan tabel 'sale_items' yang mencatat jumlah penjualan.
                $products = Product::select('products.*')
                    ->leftJoin('sale_items', 'products.id', '=', 'sale_items.product_id')
                    ->selectRaw('products.*, IFNULL(SUM(sale_items.quantity), 0) as total_sold')
                    ->groupBy('products.id')
                    ->orderBy('total_sold')
                    ->get();
                $fileName = 'produk_kurang_laku.xlsx';
                break;
            default:
                // Jika filter tidak valid, ambil semua produk.
                $products = Product::all();
                $fileName = 'semua_produk.xlsx';
                break;
        }

        // Gunakan ProductsExport untuk mengekspor data
        return Excel::download(new ProductsExport($products), $fileName);
    }
    
    /**
     * Tampilkan barcode produk tunggal dan unduh sebagai PDF.
     *
     * @param Product $product
     * @return \Illuminate\Http\Response
     */
    public function showBarcode(Product $product)
    {
        // Buat HTML untuk satu barcode dengan tampilan yang lebih baik
        $html = '
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <title>Barcode ' . $product->name . '</title>
                <style>
                    body {
                        font-family: sans-serif;
                        text-align: left;
                        padding-top: 50px;
                    }
                    .barcode-container {
                        margin: 0 0 0 20px;
                        width: 200px;
                        border: 1px solid #ddd;
                        padding: 20px;
                        border-radius: 8px;
                        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                        text-align: center; /* Mengubah posisi teks di dalam container menjadi di tengah */
                    }
                    .product-name {
                        font-size: 14px;
                        font-weight: bold;
                        margin-bottom: 10px;
                    }
                    .product-price {
                        font-size: 12px;
                        color: #555;
                        margin-top: 10px;
                    }
                </style>
            </head>
            <body>
                <div class="barcode-container">
                    <p class="product-name">' . $product->name . '</p>
                    <img src="data:image/png;base64,' . (new DNS1D())->getBarcodePNG($product->sku, 'C39', 1.5, 60, array(0, 0, 0), true) . '" alt="barcode" />
                    <p class="product-price">' . $this->formatRupiah($product->sell_price) . '</p>
                </div>
            </body>
            </html>
        ';

        // Buat objek Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Unduh PDF
        return $dompdf->stream('barcode_' . $product->sku . '.pdf');
    }

    /**
     * Unduh semua barcode produk sebagai satu file PDF.
     *
     * @return \Illuminate\Http\Response
     */
    public function exportAllBarcodes()
    {
        $products = Product::all();
        $d = new DNS1D();

        // Buat HTML untuk semua barcode dalam tabel
        $html = '<table style="width:100%; border-collapse: collapse;"><tr>';
        $counter = 0;
        foreach ($products as $product) {
            if ($counter % 3 == 0 && $counter != 0) {
                $html .= '</tr><tr>'; // Baris baru setiap 3 item
            }
            $html .= '
                <td style="text-align: center; padding: 10px; border: 1px solid #ddd;">
                    <p style="font-family: sans-serif; font-size: 12px; font-weight: bold;">' . $product->name . '</p>
                    <img src="data:image/png;base64,' . $d->getBarcodePNG($product->sku, 'C39', 1, 40, array(0, 0, 0), true) . '" alt="barcode" />
                    <p style="font-family: sans-serif; font-size: 10px;">' . $this->formatRupiah($product->sell_price) . '</p>
                </td>
            ';
            $counter++;
        }
        $html .= '</tr></table>';

        // Buat objek Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Unduh PDF
        return $dompdf->stream('all_product_barcodes.pdf');
    }
}
