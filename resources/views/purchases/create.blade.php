<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transaksi Pembelian Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Formulir Pembelian Baru</h3>

                    {{-- Pesan Error Validasi (dari Laravel) --}}
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <strong class="font-bold">Ada masalah!</strong>
                            <span class="block sm:inline">Mohon periksa input Anda.</span>
                            <ul class="mt-3 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.style.display='none';">
                                <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none';">
                                    <title>Close</title>
                                    <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                                </svg>
                            </span>
                        </div>
                    @endif

                    {{-- Form Pembelian Utama dengan Alpine.js --}}
                    <form method="POST" action="{{ route('purchases.store') }}" x-data="purchaseForm()" id="purchaseForm">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Kolom Kiri: Detail Pembelian & Input Produk --}}
                            <div class="space-y-6">
                                <div class="mb-4">
                                    <x-input-label for="purchase_date" :value="__('Tanggal Pembelian')" />
                                    <x-text-input id="purchase_date" name="purchase_date" x-model="purchaseDate" type="date" class="block mt-1 w-full" required />
                                    <x-input-error :messages="$errors->get('purchase_date')" class="mt-2" />
                                </div>

                                <div class="mb-4">
                                    <x-input-label for="supplier_name" :value="__('Nama Pemasok (Opsional)')" />
                                    <x-text-input id="supplier_name" name="supplier_name" x-model="supplierName" type="text" class="block mt-1 w-full" />
                                    <x-input-error :messages="$errors->get('supplier_name')" class="mt-2" />
                                </div>

                                <div class="mb-4">
                                    <x-input-label for="sku" :value="__('Scan/Input SKU/Barcode Produk')" />
                                    <x-text-input id="sku" x-model="sku" @keydown.enter.prevent="addProduct" class="block mt-1 w-full" type="text" placeholder="Scan atau ketik SKU/Barcode produk" autofocus />
                                    <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                                    <p x-show="productMessage" x-text="productMessage" :class="productMessage.includes('tidak ditemukan') ? 'text-red-500' : 'text-green-500'" class="mt-2 text-sm"></p>
                                </div>

                                {{-- Tabel Item Pembelian --}}
                                <h4 class="text-xl font-semibold mb-3">Daftar Produk yang Dibeli</h4>
                                <div class="overflow-x-auto rounded-lg shadow-md border border-gray-200">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Beli</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Jual</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <template x-for="(item, index) in cartItems" :key="item.product_id">
                                                <tr class="odd:bg-white even:bg-gray-50">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="item.name"></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <input type="number" x-model.number="item.purchase_price_at_time" @change="updatePrice(index)" min="0" step="0.01" class="w-24 form-input rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        <input type="number" x-model.number="item.selling_price_at_time" @change="updatePrice(index)" min="0" step="0.01" class="w-24 form-input rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <input type="number" x-model.number="item.quantity" @change="updateQuantity(index)" min="1" class="w-20 form-input rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="formatCurrency(item.quantity * item.purchase_price_at_time)"></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                        <button type="button" @click="removeItem(index)" class="text-red-600 hover:text-red-900">Hapus</button>
                                                    </td>
                                                </tr>
                                            </template>
                                            <tr x-show="cartItems.length === 0">
                                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">Keranjang pembelian kosong.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Kolom Kanan: Ringkasan Pembelian --}}
                            <div class="space-y-6">
                                <h4 class="text-xl font-semibold mb-3">Ringkasan Pembelian</h4>
                                <div class="bg-gray-50 p-4 rounded-lg shadow-md space-y-3">
                                    <div class="flex justify-between items-center text-lg font-medium">
                                        <span>Total Biaya:</span>
                                        <span class="text-indigo-600 font-bold" x-text="formatCurrency(totalAmount)"></span>
                                    </div>
                                </div>

                                {{-- Hidden input untuk mengirim data keranjang ke backend --}}
                                <input type="hidden" name="cart_items_json" x-model="cartItemsJson" id="cartItemsJsonInput">

                                <div class="flex items-center justify-end mt-6">
                                    <a href="{{ route('purchases.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 focus:bg-gray-600 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 mr-2">
                                        {{ __('Batal') }}
                                    </a>
                                    <x-primary-button type="button" @click="prepareForSubmission" x-bind:disabled="formSubmitting || cartItems.length === 0">
                                        <span x-show="!formSubmitting">{{ __('Simpan Pembelian') }}</span>
                                        <span x-show="formSubmitting">{{ __('Memproses...') }}</span>
                                    </x-primary-button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
