<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Tutup Buku</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mengatur font dasar dan memastikan canvas responsive jika digunakan */
        body {
            font-family: 'Inter', sans-serif;
        }
        canvas {
            width: 100%;
            height: auto;
        }
    </style>
    <!-- Font Inter dari Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100 antialiased leading-relaxed text-gray-800">

    <div class="container mx-auto p-4 md:p-8">
        <!-- Main Content Wrapper -->
        <div class="bg-white rounded-lg shadow-xl p-6 md:p-10 border-t-8 border-indigo-500">
            
            <header class="text-center mb-6 md:mb-8">
                <h1 class="text-2xl md:text-3xl font-bold mb-2 text-gray-900">Laporan Tutup Buku Harian</h1>
                <p class="text-sm text-gray-500">
                    Laporan ini menampilkan ringkasan transaksi harian dan rincian penjualan.
                </p>
                <div class="w-20 h-1 bg-gray-200 mx-auto mt-4 rounded-full"></div>
            </header>

            <!-- Ringkasan Laporan -->
            <section class="mb-8">
                <h3 class="text-lg font-semibold text-center mb-4 text-gray-700">Ringkasan Laporan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">User</p>
                        <p class="text-base font-medium text-gray-800">
                            {{ $dailyBook->user->name ?? 'User Tidak Dikenal' }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Tanggal</p>
                        <p class="text-base font-medium text-gray-800">
                            {{ \Carbon\Carbon::parse($dailyBook->start_date)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Total Transaksi</p>
                        <p class="text-base font-medium text-gray-800">{{ count($sales) }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Total Penjualan</p>
                        <p class="text-base font-medium text-right text-gray-800">
                            Rp{{ number_format($dailyBook->end_balance, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Pendapatan Bersih</p>
                        <p class="text-base font-medium text-right text-gray-800">
                            Rp{{ number_format($dailyBook->net_revenue, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </section>

            <!-- Detail Transaksi -->
            <section class="mb-8">
                <h3 class="text-lg font-semibold text-center mb-4 text-gray-700">Detail Transaksi</h3>
                <div class="overflow-x-auto rounded-lg shadow">
                    <table class="w-full text-sm text-left text-gray-600">
                        <thead class="bg-gray-100 text-xs text-gray-700 uppercase">
                            <tr>
                                <th scope="col" class="px-6 py-3">No. Transaksi</th>
                                <th scope="col" class="px-6 py-3">Waktu</th>
                                <th scope="col" class="px-6 py-3">Nama Produk</th>
                                <th scope="col" class="px-6 py-3">Produk Terjual</th>
                                <th scope="col" class="px-6 py-3 text-right">Total Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $sale)
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                                    {{ $sale->id }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $sale->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    @foreach($sale->saleItems as $item)
                                        <div class="text-xs text-gray-500 mb-1">
                                            <span>{{ $item->product->name ?? 'Produk Tidak Dikenal' }}</span> 
                                            <span>(Rp{{ number_format($item->price_at_sale, 0, ',', '.') }})</span> 
                                            <span class="font-semibold text-gray-700">x{{ $item->quantity }}</span>
                                        </div>
                                    @endforeach
                                </td>
                                <td class="px-6 py-4">
                                    {{ $sale->saleItems->sum('quantity') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <?php 
                                        $totalSale = 0;
                                        foreach ($sale->saleItems as $item) {
                                            $totalSale += $item->price_at_sale * $item->quantity;
                                        }
                                    ?>
                                    Rp{{ number_format($totalSale, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <footer class="text-center text-sm text-gray-500 mt-6">
                <p class="italic">Dicetak pada: {{ now()->format('Y-m-d H:i:s') }}</p>
                <p class="text-xs mt-2">Laporan ini dihasilkan secara otomatis oleh sistem.</p>
            </footer>
        </div>
    </div>

    <!-- Script untuk memicu dialog cetak saat halaman dimuat -->
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
