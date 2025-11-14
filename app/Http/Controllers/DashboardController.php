<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Hitung Total Produk
        $totalProducts = Product::count();

        // 2. Hitung Stok Barang yang Habis (atau di bawah batas minimum)
        $outOfStockProducts = Product::where('stock', '<=', 5)->count();

        // 3. Hitung Total Kategori
        $totalCategories = \App\Models\Category::count() ?? 0;

        // 4. Ambil nilai filter dari request
        $filterYear = $request->input('filter_year', date('Y'));
        $filterMonth = $request->input('filter_month'); // Ambil filter bulan

        // Data untuk grafik penjualan dinamis (bulanan atau harian)
        $salesChartData = [];
        $salesChartLabels = [];
        $salesChartTitle = ''; // Variabel ini sekarang didefinisikan!

        if ($filterMonth) {
            // Jika bulan dipilih, ambil data penjualan harian
            $monthlySalesQuery = Sale::select(
                DB::raw('DAY(created_at) as day'),
                DB::raw('SUM(total_amount) as total')
            )
            ->whereYear('created_at', $filterYear)
            ->whereMonth('created_at', $filterMonth)
            ->groupBy('day')
            ->orderBy('day');

            $monthlySales = $monthlySalesQuery->pluck('total', 'day')->toArray();

            // Buat label untuk hari-hari dalam sebulan
            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $filterMonth, $filterYear);
            $salesChartLabels = collect(range(1, $daysInMonth))->map(function($day) {
                return 'Hari ' . $day;
            })->toArray();
            
            // Isi data dengan 0 untuk hari yang tidak ada penjualan
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $salesChartData[] = $monthlySales[$i] ?? 0;
            }

            // Tentukan judul grafik
            $monthName = date("F", mktime(0, 0, 0, $filterMonth, 10));
            $salesChartTitle = "Penjualan Harian Bulan " . $monthName . " " . $filterYear;

        } else {
            // Jika bulan tidak dipilih, ambil data penjualan bulanan
            $monthlySalesQuery = Sale::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_amount) as total')
            )
            ->whereYear('created_at', $filterYear)
            ->groupBy('month')
            ->orderBy('month');
            
            $monthlySales = $monthlySalesQuery->pluck('total', 'month')->toArray();

            // Labels dan data untuk grafik bulanan
            $salesChartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            for ($i = 1; $i <= 12; $i++) {
                $salesChartData[] = $monthlySales[$i] ?? 0;
            }
            $salesChartTitle = "Penjualan Bulanan Tahun " . $filterYear;
        }

        // Ambil data penjualan tahunan (tidak berubah)
        $yearlySalesData = Sale::select(DB::raw('YEAR(created_at) as year'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('year')
            ->orderBy('year')
            ->pluck('total', 'year')
            ->toArray();

        return view('dashboard', compact(
            'totalProducts',
            'outOfStockProducts',
            'totalCategories',
            'salesChartData', // Data grafik dinamis
            'salesChartLabels', // Label grafik dinamis
            'salesChartTitle', // Judul grafik dinamis
            'yearlySalesData',
            'filterYear',
            'filterMonth' // Tambahkan filter bulan ke view
        ));
    }
}
