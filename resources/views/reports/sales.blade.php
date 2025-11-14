<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Penjualan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Ringkasan Laporan Penjualan</h3>

                    {{-- Kartu Total Penjualan dan Keuntungan --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Kartu Total Penjualan -->
                        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-800 p-4 rounded-lg shadow-md" role="alert">
                            <div class="flex items-center">
                                <div class="py-1"><svg class="fill-current h-6 w-6 text-blue-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zm0 14a6 6 0 110-12 6 6 0 010 12zm-1-7h2v4h-2V9zm0-3h2v2h-2V6z"/></svg></div>
                                <div>
                                    <p class="font-bold text-lg">Total Penjualan (Periode Ini)</p>
                                    <p class="text-3xl font-extrabold">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Kartu Total Keuntungan -->
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 rounded-lg shadow-md" role="alert">
                            <div class="flex items-center">
                                <div class="py-1"><svg class="fill-current h-6 w-6 text-green-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zm0 14a6 6 0 110-12 6 6 0 010 12zm-1-7h2v4h-2V9zm0-3h2v2h-2V6z"/></svg></div>
                                <div>
                                    <p class="font-bold text-lg">Total Keuntungan (Periode Ini)</p>
                                    <p class="text-3xl font-extrabold">Rp {{ number_format($totalProfit, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Filter Section --}}
                    <div class="mb-6 bg-gray-50 p-4 rounded-lg shadow-sm">
                        <form id="filterForm" action="{{ route('reports.sales') }}" method="GET" class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-4">
                            <div class="flex-grow w-full sm:w-auto">
                                <label for="start_date" class="block text-sm font-medium text-gray-700">Dari Tanggal:</label>
                                <input type="date" id="start_date" name="start_date"
                                       value="{{ request('start_date') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            </div>
                            <div class="flex-grow w-full sm:w-auto">
                                <label for="end_date" class="block text-sm font-medium text-gray-700">Sampai Tanggal:</label>
                                <input type="date" id="end_date" name="end_date"
                                       value="{{ request('end_date') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            </div>
                            <div class="flex-grow w-full sm:w-auto">
                                <label for="search" class="block text-sm font-medium text-gray-700">Cari:</label>
                                <input type="text" id="search" name="search" placeholder="ID Transaksi atau Nama Kasir"
                                       value="{{ request('search') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            </div>
                            <div class="flex-grow w-full sm:w-auto">
                                <label for="perPage" class="block text-sm font-medium text-gray-700">Tampilkan:</label>
                                <select id="perPage" name="per_page" onchange="this.form.submit()"
                                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-amber-300 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm bg-amber-100 text-gray-800">
                                    <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5</option>
                                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                                </select>
                            </div>
                            <div class="w-full sm:w-auto mt-4 sm:mt-0 flex space-x-2"> {{-- Added flex and space-x-2 for buttons --}}
                                <button type="submit" class="w-full sm:w-auto inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Filter
                                </button>
                                {{-- Tombol Ekspor Excel --}}
                                <a href="#" id="exportExcelButton" class="w-full sm:w-auto inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    Ekspor ke Excel (.xlsx) {{-- PERUBAHAN DI SINI --}}
                                </a>
                            </div>
                        </form>
                    </div>

                    <h4 class="text-xl font-bold text-gray-900 mb-4 mt-8">Detail Transaksi Penjualan</h4>

                    {{-- Sales Report Table --}}
                    <div class="overflow-x-auto relative shadow-md sm:rounded-lg">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3 px-6">
                                        ID Transaksi
                                    </th>
                                    <th scope="col" class="py-3 px-6">
                                        Tanggal
                                    </th>
                                    <th scope="col" class="py-3 px-6">
                                        Total
                                    </th>
                                    <th scope="col" class="py-3 px-6">
                                        Dibayar
                                    </th>
                                    <th scope="col" class="py-3 px-6">
                                        Kembalian
                                    </th>
                                    <th scope="col" class="py-3 px-6">
                                        Metode Pembayaran
                                    </th>
                                    <th scope="col" class="py-3 px-6">
                                        Kasir
                                    </th>
                                    <th scope="col" class="py-3 px-6 text-center">
                                        Detail Produk
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($sales as $sale)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="py-4 px-6 font-medium text-gray-900 whitespace-nowrap">
                                            {{ $sale->id }}
                                        </td>
                                        <td class="py-4 px-6">
                                            {{ $sale->transaction_date->format('d M Y, H:i') }}
                                        </td>
                                        <td class="py-4 px-6">
                                            Rp{{ number_format($sale->total_amount, 0, ',', '.') }}
                                        </td>
                                        <td class="py-4 px-6">
                                            Rp{{ number_format($sale->paid_amount, 0, ',', '.') }}
                                        </td>
                                        <td class="py-4 px-6">
                                            Rp{{ number_format($sale->change_amount, 0, ',', '.') }}
                                        </td>
                                        <td class="py-4 px-6">
                                            {{ $sale->payment_method }}
                                        </td>
                                        <td class="py-4 px-6">
                                            {{ $sale->user->name ?? 'N/A' }}
                                        </td>
                                        <td class="py-4 px-6">
                                            <ul class="list-disc list-inside text-xs text-gray-600">
                                                @foreach ($sale->saleItems as $item)
                                                    <li>{{ $item->product->name ?? 'Produk Dihapus' }} ({{ $item->quantity }}x) - Rp{{ number_format($item->price_at_sale, 0, ',', '.') }}</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">Tidak ada laporan penjualan yang ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination Links --}}
                    <div class="mt-4">
                        {{-- Memastikan parameter query dipertahankan saat navigasi paginasi, termasuk filter tanggal dan pencarian --}}
                        {{ $sales->appends(request()->query())->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('exportExcelButton').addEventListener('click', function(e) {
                e.preventDefault(); // Mencegah aksi default link

                const form = document.getElementById('filterForm');
                const startDate = form.querySelector('#start_date').value;
                const endDate = form.querySelector('#end_date').value;
                const search = form.querySelector('#search').value;

                let url = "{{ route('reports.exportSalesExcel') }}";
                const params = new URLSearchParams();

                if (startDate) {
                    params.append('start_date', startDate);
                }
                if (endDate) {
                    params.append('end_date', endDate);
                }
                if (search) {
                    params.append('search', search);
                }

                if (params.toString()) {
                    url += '?' + params.toString();
                }

                window.location.href = url;
            });
        </script>
    @endpush
</x-app-layout>
