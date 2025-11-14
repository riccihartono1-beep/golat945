<?php

namespace App\Http\Controllers;

use App\Models\Sale; // Import model Sale
use App\Models\SaleItem; // Import model SaleItem
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Untuk query database
use Illuminate\Support\Facades\Log; // Untuk logging
use Carbon\Carbon; // Import Carbon untuk manipulasi tanggal
// use Symfony\Component\HttpFoundation\StreamedResponse; // Hapus atau komentari ini jika tidak lagi menggunakan CSV streaming

// Pastikan untuk mengimpor Maatwebsite/Excel
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesExport; // Asumsi Anda memiliki SalesExport class

class ReportController extends Controller
{
    /**
     * Menampilkan laporan penjualan dengan total penjualan dan total keuntungan,
     * serta filter berdasarkan tanggal dan pencarian.
     */
    public function sales(Request $request)
    {
        // Ambil nilai 'per_page' dari request, default ke 10 jika tidak ada atau tidak valid
        $perPage = $request->input('per_page', 10);
        if (!in_array($perPage, [5, 10, 25, 50, 100])) {
            $perPage = 10;
        }

        // Ambil nilai filter tanggal dan pencarian dari request
        // Jika tidak ada tanggal yang diset, gunakan tanggal hari ini sebagai default
        $startDate = $request->input('start_date', Carbon::today()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());
        $search = $request->input('search');

        // --- Query untuk Laporan Penjualan (Tabel Detail) ---
        // Mulai query penjualan dengan eager loading 'user' dan 'saleItems.product'
        $querySales = Sale::with('user', 'saleItems.product');

        // Terapkan filter tanggal jika ada pada query utama laporan
        if ($startDate) {
            $querySales->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $querySales->whereDate('created_at', '<=', $endDate);
        }

        // Terapkan filter pencarian jika ada pada query utama laporan
        if ($search) {
            $querySales->where('id', 'like', '%' . $search . '%') // Cari berdasarkan ID Transaksi
                       ->orWhereHas('user', function ($q) use ($search) {
                           $q->where('name', 'like', '%' . $search . '%'); // Cari berdasarkan nama pengguna
                       });
        }

        // Urutkan berdasarkan tanggal transaksi terbaru dan paginasi hasilnya
        $sales = $querySales->latest()->paginate($perPage);

        // --- Perhitungan Total Penjualan (Total Sales) ---
        // Buat query dasar untuk total penjualan, terapkan filter tanggal
        $queryTotalSales = Sale::query();
        if ($startDate) {
            $queryTotalSales->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $queryTotalSales->whereDate('created_at', '<=', $endDate);
        }
        $totalSales = $queryTotalSales->sum('total_amount');

        // --- Perhitungan Total Keuntungan (Total Profit) ---
        // Buat query dasar untuk total keuntungan, terapkan filter tanggal
        $queryTotalProfit = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id');

        if ($startDate) {
            $queryTotalProfit->whereDate('sales.created_at', '>=', $startDate);
        }
        if ($endDate) {
            $queryTotalProfit->whereDate('sales.created_at', '<=', $endDate);
        }

        $totalProfit = $queryTotalProfit->select(DB::raw('SUM((sale_items.price_at_sale - products.purchase_price) * sale_items.quantity) as total_profit'))
            ->value('total_profit');

        // Jika tidak ada penjualan, total keuntungan bisa null
        $totalProfit = $totalProfit ?? 0;

        // Kirim semua data ke view
        return view('reports.sales', compact('sales', 'perPage', 'startDate', 'endDate', 'search', 'totalSales', 'totalProfit'));
    }

    /**
     * Mengekspor laporan penjualan ke file Excel (XLSX).
     * Data yang diekspor akan difilter berdasarkan tanggal dan pencarian.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportSalesExcel(Request $request)
    {
        // Ambil nilai filter tanggal dan pencarian dari request
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $search = $request->input('search');

        // Nama file untuk ekspor
        $fileName = 'laporan_penjualan';
        if ($startDate && $endDate) {
            $fileName .= '_' . $startDate . '_to_' . $endDate;
        } elseif ($startDate) {
            $fileName .= '_from_' . $startDate;
        } elseif ($endDate) {
            $fileName .= '_to_' . $endDate;
        }
        $fileName .= '.xlsx'; // PERUBAHAN DI SINI: Ubah ekstensi menjadi .xlsx

        // Menggunakan kelas SalesExport Anda
        // Pastikan SalesExport mengimplementasikan FromCollection atau FromView
        // dan memiliki constructor yang menerima $startDate, $endDate, dan $search
        return Excel::download(new SalesExport($startDate, $endDate, $search), $fileName);
    }
}
