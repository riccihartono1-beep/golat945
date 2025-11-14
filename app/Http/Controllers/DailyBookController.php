<?php

namespace App\Http\Controllers;

use App\Models\DailyBook;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DailyBookController extends Controller
{
    /**
     * Handle the daily closing process.
     * Menangani proses penutupan buku harian.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function close(Request $request)
    {
        // Pastikan pengguna terautentikasi sebelum melanjutkan.
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'User not authenticated.'], 401);
        }

        try {
            // Dapatkan tanggal hari ini
            $today = Carbon::today()->toDateString();

            // Cek apakah sudah ada laporan tutup buku untuk hari ini
            $existingReport = DailyBook::where('start_date', $today)->first();
            if ($existingReport) {
                return response()->json(['success' => false, 'message' => 'Tutup buku harian untuk hari ini sudah dilakukan.']);
            }

            // Ambil semua transaksi penjualan untuk hari ini, dengan relasi produk
            $sales = Sale::with('saleItems.product')
                ->whereDate('created_at', $today)
                ->get();

            // Hitung total penjualan, total HPP, dan ringkasan produk
            $totalSales = 0;
            $totalCostOfGoodsSold = 0; // Tambahkan variabel untuk total HPP (Harga Pokok Penjualan)
            $productSummary = [];

            if (!$sales->isEmpty()) {
                foreach ($sales as $sale) {
                    foreach ($sale->saleItems as $item) {
                        // Perhitungan total penjualan
                        $itemTotalSales = $item->price_at_sale * $item->quantity;
                        $totalSales += $itemTotalSales;

                        // Perhitungan HPP (Harga Pokok Penjualan)
                        // Ambil harga beli dari produk yang berelasi dengan item penjualan
                        $itemCost = $item->product->purchase_price * $item->quantity;
                        $totalCostOfGoodsSold += $itemCost; // Akumulasikan HPP
                        
                        // Buat ringkasan produk
                        $productName = $item->product->name ?? 'Produk Tidak Dikenal';
                        if (!isset($productSummary[$productName])) {
                            $productSummary[$productName] = 0;
                        }
                        $productSummary[$productName] += $item->quantity;
                    }
                }
            }


            // Format ringkasan produk menjadi array yang dapat dikirim ke frontend
            $formattedProductSummary = [];
            foreach ($productSummary as $name => $sold) {
                $formattedProductSummary[] = [
                    'product_name' => $name,
                    'total_sold' => $sold,
                ];
            }

            // Hitung total transaksi
            $totalTransactions = $sales->count();

            // Hitung pendapatan bersih
            $netRevenue = $totalSales - $totalCostOfGoodsSold; // Pendapatan Bersih = Total Penjualan - Total HPP

            // Buat laporan harian baru
            $dailyBook = DailyBook::create([
                'user_id' => Auth::id(),
                'start_date' => $today,
                'end_date' => $today,
                'start_balance' => 0,
                'end_balance' => $totalSales,
                'cash_in' => $totalSales,
                'cash_out' => 0,
                'net_revenue' => $netRevenue, // Tambahkan kolom pendapatan bersih
                'note' => 'Laporan harian otomatis.',
                'is_closed' => true,
            ]);

            // Siapkan data laporan untuk respons
            $reportData = [
                'id' => $dailyBook->id,
                'date' => Carbon::parse($today)->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                'total_sales' => $totalSales,
                'total_transactions' => $totalTransactions,
                'net_revenue' => $netRevenue,
                'product_summary' => $formattedProductSummary,
            ];

            return response()->json([
                'success' => true,
                'message' => 'Tutup buku harian berhasil.',
                'report' => $reportData,
            ]);
        } catch (\Exception $e) {
            // Log the error for debugging purposes
            return response()->json([
                'success' => false,
                'message' => 'Gagal menutup buku harian: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display a printable report for a given DailyBook ID.
     * Menampilkan laporan yang dapat dicetak untuk ID DailyBook yang diberikan.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function printReport($id)
    {
        // Cari laporan harian berdasarkan ID
        $dailyBook = DailyBook::findOrFail($id);
        
        // Asumsikan ada relasi dari DailyBook ke Sale
        // Ambil semua transaksi penjualan pada hari yang sama
        $sales = Sale::with('saleItems.product')
            ->whereDate('created_at', $dailyBook->start_date)
            ->get();
        
        // Kirim data ke view untuk ditampilkan atau dicetak
        return view('reports.daily_book_report', compact('dailyBook', 'sales'));
    }
}
