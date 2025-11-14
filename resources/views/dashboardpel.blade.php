<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- CONTAINER FLEX UNTUK KOTAK-KOTAK --}}
                    <div class="flex flex-row justify-between items-center gap-6 overflow-x-auto">
                        {{-- KOTAK 1: TOTAL PRODUK --}}
                        <div class="flex-shrink-0 w-64 bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-3 rounded shadow-md">
                            <div class="flex items-center justify-between">
                                <h3 class="text-base font-bold">Total Produk</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                                </svg>
                            </div>
                            <p class="text-2xl font-extrabold mt-1">{{ $totalProducts }}</p>
                            <p class="text-xs">Produk tersedia di inventaris</p>
                        </div>

                        {{-- KOTAK 2: STOK BARANG HABIS --}}
                        <div class="flex-shrink-0 w-64 bg-red-100 border-l-4 border-red-500 text-red-700 p-3 rounded shadow-md">
                            <div class="flex items-center justify-between">
                                <h3 class="text-base font-bold">Stok Barang Habis</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <p class="text-2xl font-extrabold mt-1">{{ $outOfStockProducts }}</p>
                            <p class="text-xs">Produk dengan stok &lt;=5</p>
                        </div>

                        {{-- KOTAK 3: TOTAL KATEGORI --}}
                        <div class="flex-shrink-0 w-64 bg-green-100 border-l-4 border-green-500 text-green-700 p-3 rounded shadow-md">
                            <div class="flex items-center justify-between">
                                <h3 class="text-base font-bold">Total Kategori</h3>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V7m-9 4h4m-4 0v4m4-4v4"/>
                                </svg>
                            </div>
                            <p class="text-2xl font-extrabold mt-1">{{ $totalCategories ?? '0' }}</p>
                            <p class="text-xs">Jumlah kategori produk</p>
                        </div>
                    </div> {{-- Akhir dari flex container --}}

                    {{-- Form Filter --}}
                    <div class="mt-8 mb-4">
                        <form action="{{ route('dashboard') }}" method="GET">
                            <div class="flex items-end space-x-4">
                                <div>
                                    <label for="filter_year" class="block text-sm font-medium text-gray-700">Tahun:</label>
                                    <select id="filter_year" name="filter_year" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        @foreach(range(date('Y'), 2020) as $year)
                                            <option value="{{ $year }}" {{ request('filter_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="filter_month" class="block text-sm font-medium text-gray-700">Bulan:</label>
                                    <select id="filter_month" name="filter_month" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="">Semua Bulan</option>
                                        @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $month => $name)
                                            <option value="{{ $month + 1 }}" {{ request('filter_month') == ($month + 1) ? 'selected' : '' }}>{{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <button type="submit" class="inline-flex items-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Filter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- Container Grafik --}}
                    <div class="mt-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                {{-- Judul grafik dinamis dari controller --}}
                                <h2 class="text-xl font-semibold text-gray-800" id="salesChartTitle">{{ $salesChartTitle }}</h2>
                                <canvas id="salesChart"></canvas>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800">Penjualan Tahunan</h2>
                                <canvas id="yearlySalesChart"></canvas>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data dari Controller
        const salesChartLabels = @json($salesChartLabels);
        const salesChartData = @json($salesChartData);
        const yearlySalesData = @json($yearlySalesData);
        const yearlySalesLabels = Object.keys(yearlySalesData);
        const yearlySalesValues = Object.values(yearlySalesData);

        // Grafik Penjualan (Bulanan atau Harian)
        const salesChartCanvas = document.getElementById('salesChart');
        if (salesChartCanvas) {
            new Chart(salesChartCanvas, {
                type: 'bar',
                data: {
                    labels: salesChartLabels,
                    datasets: [{
                        label: 'Total Penjualan',
                        data: salesChartData,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Grafik Penjualan Tahunan
        const yearlySalesChartCanvas = document.getElementById('yearlySalesChart');
        if (yearlySalesChartCanvas) {
            new Chart(yearlySalesChartCanvas, {
                type: 'bar',
                data: {
                    labels: yearlySalesLabels,
                    datasets: [{
                        label: 'Total Penjualan',
                        data: yearlySalesValues,
                        backgroundColor: 'rgba(255, 99, 132, 0.5)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    </script>
</x-app-layout>
