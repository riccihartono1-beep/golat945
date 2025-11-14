{{-- Mengimpor layout utama (asumsi x-app-layout ada) --}}
<x-app-layout>
{{-- Header halaman --}}
<x-slot name="header">
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
{{ __('Manajemen Produk') }}
</h2>
</x-slot>

{{-- Konten utama --}}
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <!-- Pesan Sukses/Error -->
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Sukses!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Error!</strong>
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                <div class="mb-6 flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <h3 class="text-2xl font-bold text-gray-900">Daftar Produk</h3>
                    <div class="flex items-center space-x-4"> {{-- Container untuk tombol, dropdown, dan export --}}
                        {{-- Dropdown untuk memilih jumlah item per halaman --}}
                        <label for="perPage" class="text-sm font-medium text-gray-700">Tampilkan:</label>
                        <select id="perPage" onchange="window.location.href = this.value"
                            class="block w-auto rounded-md border-gray-300 shadow-sm focus:border-amber-300 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm bg-amber-100 text-gray-800">
                            <option value="{{ route('products.index', array_merge(request()->query(), ['per_page' => 5])) }}" @if($perPage == 5) selected @endif>5</option>
                            <option value="{{ route('products.index', array_merge(request()->query(), ['per_page' => 10])) }}" @if($perPage == 10) selected @endif>10</option>
                            <option value="{{ route('products.index', array_merge(request()->query(), ['per_page' => 100])) }}" @if($perPage == 100) selected @endif>100</option>
                        </select>

                        {{-- Dropdown untuk Export XLSX dan PDF Barcode --}}
                        <div class="relative inline-block text-left">
                            <select id="exportFilter" onchange="window.location.href = this.value"
                                class="inline-flex items-center px-4 py-2 bg-amber-400 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-amber-500 focus:bg-amber-500 active:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                                <option value="" disabled selected>Unduh Laporan XLSX</option>
                                <option value="{{ route('products.export', ['filter' => 'all']) }}">Semua Produk</option>
                                <option value="{{ route('products.export', ['filter' => 'most_sold']) }}">Penjualan Terbanyak</option>
                                <option value="{{ route('products.export', ['filter' => 'low_stock']) }}">Stok Menipis</option>
                                <option value="{{ route('products.export', ['filter' => 'least_sold']) }}">Penjualan Sedikit</option>
                            </select>
                        </div>

                        {{-- Tombol Unduh Semua Barcode --}}
                        <a href="{{ route('products.barcodes.export') }}" class="inline-flex items-center px-4 py-2 bg-amber-400 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-amber-500 focus:bg-amber-500 active:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                            Unduh Semua Barcode
                        </a>
                        
                        {{-- Tombol Tambah Produk Baru --}}
                        <a href="{{ route('products.create') }}" class="inline-flex items-center px-4 py-2 bg-amber-400 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-amber-500 focus:bg-amber-500 active:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                            Tambah Produk Baru
                        </a>
                    </div>
                </div>

                {{-- Form Pencarian --}}
                <div class="mb-4">
                    <form action="{{ route('products.index') }}" method="GET" class="flex flex-col md:flex-row items-center space-y-2 md:space-y-0 md:space-x-2">
                        <input type="text" name="search" placeholder="Cari produk berdasarkan nama atau SKU..."
                                value="{{ $search ?? '' }}" {{-- Mempertahankan nilai pencarian --}}
                                class="block w-full md:w-1/3 rounded-md border-gray-300 shadow-sm focus:border-amber-300 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm">
                        <input type="hidden" name="per_page" value="{{ $perPage }}"> {{-- Mempertahankan per_page --}}
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-amber-400 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-amber-500 focus:bg-amber-500 active:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                            Cari
                        </button>
                        @if ($search) {{-- Tombol reset pencarian --}}
                            <a href="{{ route('products.index', ['per_page' => $perPage]) }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-200 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                {{-- Wrapper untuk tabel agar responsif (scroll horizontal) --}}
                <div class="overflow-x-auto rounded-lg shadow-md border border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-amber-200"> {{-- Warna kepala tabel diubah menjadi cokelat muda --}}
                            <tr>
                                {{-- BARU: Kolom Gambar --}}
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Gambar</th> 

                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider rounded-tl-lg">Nama Produk</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">SKU/Barcode</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Harga Beli</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Harga Jual</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Stok</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Kategori</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Keterangan</th> 
                                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($products as $product)
                                <tr class="odd:bg-white even:bg-gray-50 hover:bg-gray-100">
                                    {{-- BARU: Sel Gambar --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if ($product->image)
                                            {{-- Asumsi gambar disimpan di storage yang bisa diakses via asset() atau Storage::url() --}}
                                            <img src="{{ asset('storage/' . $product->image) }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="h-12 w-12 object-cover rounded-md border border-gray-200 shadow-sm"
                                                 onerror="this.onerror=null; this.src='https://placehold.co/48x48/CCCCCC/333333?text=No+Img';">
                                        @else
                                            <img src="https://placehold.co/48x48/CCCCCC/333333?text=No+Img" 
                                                 alt="Tidak Ada Gambar"
                                                 class="h-12 w-12 object-cover rounded-md border border-gray-200 shadow-sm">
                                        @endif
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $product->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $product->sku }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($product->sell_price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $product->stock }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $product->category->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900"> {{-- Sel Keterangan --}}
                                        @if ($product->description)
                                            <span class="cursor-pointer text-blue-600 hover:underline"
                                                onclick="showDescriptionModal('{{ addslashes($product->name) }}', '{{ addslashes(nl2br($product->description)) }}')">
                                                {{ Str::limit($product->description, 10, '...') }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center space-x-2">
                                            {{-- Tombol unduh barcode per produk --}}
                                            <a href="{{ route('products.barcode.show', $product->id) }}" class="inline-flex items-center px-3 py-1 bg-amber-400 text-gray-800 rounded-md hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 transform hover:scale-105 shadow-sm">Barcode</a>

                                            {{-- Tombol Edit yang Ditingkatkan --}}
                                            <a href="{{ route('products.edit', $product->id) }}" class="inline-flex items-center px-3 py-1 bg-amber-400 text-gray-800 rounded-md hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 transform hover:scale-105 shadow-sm">Edit</a>
                                            {{-- Tombol Hapus yang Ditingkatkan --}}
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center px-3 py-1 bg-amber-400 text-gray-800 rounded-md hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 transform hover:scale-105 shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">Tidak ada produk yang ditemukan.</td> {{-- colspan diperbarui (dari 8 menjadi 9) --}}
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div> {{-- Akhir dari wrapper tabel --}}

                {{-- Pagination Links --}}
                <div class="mt-4">
                    {{-- Memastikan parameter query dipertahankan saat navigasi paginasi, termasuk 'search' --}}
                    {{ $products->appends(request()->query())->links() }}
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal untuk menampilkan deskripsi lengkap -->
<div id="descriptionModal" class="fixed inset-0 flex items-center justify-center z-50 hidden bg-black bg-opacity-50">
    <div class="bg-white rounded-lg shadow-xl p-6 max-w-lg w-full mx-4 transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
        <div class="flex justify-between items-center border-b pb-3 mb-4">
            <h3 id="modalTitle" class="text-xl font-semibold text-gray-800"></h3>
            <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeDescriptionModal()">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div id="modalDescription" class="text-gray-700 leading-relaxed overflow-y-auto max-h-96">
            <!-- Deskripsi lengkap akan dimuat di sini -->
        </div>
        <div class="mt-6 text-right">
            <button type="button" class="bg-amber-400 text-gray-800 px-4 py-2 rounded-md hover:bg-amber-500 transition duration-300 shadow-sm" onclick="closeDescriptionModal()">Tutup</button>
        </div>
    </div>
</div>

<script src="{{ asset('js/produkindex.js') }}"></script>

</x-app-layout>
