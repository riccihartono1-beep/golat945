<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Transaksi Penjualan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Kasir Penjualan</h3>

                    {{-- Pesan Sukses/Error --}}
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <strong class="font-bold">Sukses!</strong>
                            <span class="block sm:inline">{{ session('success') }}</span>
                            <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                                <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none';">
                                    <title>Close</title>
                                    <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                                </svg>
                            </span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                            <strong class="font-bold">Ada masalah!</strong>
                            <span class="block sm:inline">Mohon periksa input Anda.</span>
                            <ul class="mt-3 list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                                <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none';">
                                    <title>Close</title>
                                    <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                                </svg>
                            </span>
                        </div>
                    @endif

                    {{-- Form Penjualan Utama dengan Alpine.js --}}
                    <form method="POST" action="{{ route('sales.store') }}" x-data="saleForm()" id="saleForm">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Kolom Kiri: Input Produk & Keranjang --}}
                            <div class="space-y-6">
                                <div class="mb-4">
                                    <x-input-label for="sku" :value="__('Scan/Input SKU/Barcode')" />
                                    <x-text-input id="sku" x-model="sku" @keydown.enter.prevent="addProduct" class="block mt-1 w-full" type="text" placeholder="Scan atau ketik SKU/Barcode" autofocus />
                                    <x-input-error :messages="$errors->get('sku')" class="mt-2" />
                                    <p x-show="productMessage" x-text="productMessage" :class="productMessage.includes('tidak ditemukan') ? 'text-red-500' : 'text-green-500'" class="mt-2 text-sm"></p>
                                </div>

                                {{-- Tabel Keranjang Belanja --}}
                                <h4 class="text-xl font-semibold mb-3">Keranjang Belanja</h4>
                                <div class="overflow-x-auto rounded-lg shadow-md border border-gray-200">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <template x-for="(item, index) in cartItems" :key="item.product_id">
                                                <tr class="odd:bg-white even:bg-gray-50">
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="item.name"></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="formatCurrency(item.price_at_sale)"></td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <input type="number" x-model.number="item.quantity" @change="updateQuantity(index)" min="1" :max="item.original_stock" class="w-20 form-input rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm">
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="formatCurrency(item.quantity * item.price_at_sale)"></td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                        <button type="button" @click="removeItem(index)" class="text-red-600 hover:text-red-900">Hapus</button>
                                                    </td>
                                                </tr>
                                            </template>
                                            <tr x-show="cartItems.length === 0">
                                                <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">Keranjang kosong.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {{-- Kolom Kanan: Ringkasan Pembayaran --}}
                            <div class="space-y-6">
                                <h4 class="text-xl font-semibold mb-3">Ringkasan Pembayaran</h4>
                                <div class="bg-gray-50 p-4 rounded-lg shadow-md space-y-3">
                                    <div class="flex justify-between items-center text-lg font-medium">
                                        <span>Total Belanja:</span>
                                        <span class="text-indigo-600 font-bold" x-text="formatCurrency(totalAmount)"></span>
                                    </div>

                                    <div class="mb-4">
                                        <x-input-label for="paid_amount" :value="__('Jumlah Dibayar')" />
                                        {{-- Input paid_amount tidak lagi disabled karena QRIS dihapus --}}
                                        <x-text-input id="paid_amount" name="paid_amount" x-model.number="paidAmount" @input="calculateChange" class="block mt-1 w-full text-xl font-bold text-green-700" type="number" step="0.01" required />
                                        <x-input-error :messages="$errors->get('paid_amount')" class="mt-2" />
                                    </div>

                                    <div class="flex justify-between items-center text-xl font-bold">
                                        <span>Kembalian:</span>
                                        <span :class="changeAmount < 0 ? 'text-red-600' : 'text-green-600'" x-text="formatCurrency(changeAmount)"></span>
                                    </div>
                                </div>

                                {{-- Pilihan Metode Pembayaran (Hanya Tunai) --}}
                                <div class="mb-4">
                                    <x-input-label :value="__('Metode Pembayaran')" />
                                    <div class="mt-2 flex items-center space-x-4">
                                        <label class="inline-flex items-center">
                                            {{-- Hanya ada opsi tunai, QRIS dihapus --}}
                                            <input type="radio" x-model="paymentMethod" name="payment_method" value="cash" class="form-radio text-indigo-600" checked>
                                            <span class="ml-2 text-gray-700">Tunai</span>
                                        </label>
                                    </div>
                                    <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                                </div>

                                {{-- Area QRIS (Dihapus sepenuhnya) --}}
                                {{-- <div x-show="paymentMethod === 'qris'" class="bg-blue-50 p-4 rounded-lg shadow-md space-y-3 text-center">
                                    <h5 class="text-lg font-semibold text-blue-800">Pembayaran QRIS</h5>
                                    <button type="button" @click="generateQris" :disabled="formSubmitting || totalAmount <= 0" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        <span x-show="!qrisGenerating">Generate QRIS</span>
                                        <span x-show="qrisGenerating">Generating...</span>
                                    </button>

                                    <div x-show="qrisImageUrl" class="mt-4">
                                        <img :src="qrisImageUrl" alt="QRIS Code" class="mx-auto border border-gray-300 rounded-md shadow-sm" style="max-width: 200px;">
                                        <p class="mt-2 text-sm text-gray-600" x-text="qrisMessage"></p>
                                    </div>
                                    <p x-show="qrisError" x-text="qrisError" class="text-red-500 text-sm mt-2"></p>
                                </div> --}}

                                {{-- Hidden input untuk mengirim data keranjang ke backend --}}
                                <input type="hidden" name="cart_items_json" id="cartItemsJsonInput">

                                <div class="flex items-center justify-end mt-6">
                                    <a href="{{ route('sales.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 focus:bg-gray-600 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 mr-2">
                                        {{ __('Batal') }}
                                    </a>
                                    {{-- Ubah type menjadi "button" dan panggil prepareForSubmission secara eksplisit
                                         Kondisi disabled disederhanakan karena tidak ada QRIS --}}
                                    <x-primary-button type="button" @click="prepareForSubmission" x-bind:disabled="formSubmitting || cartItems.length === 0 || paidAmount < totalAmount">
                                        <span x-show="!formSubmitting">{{ __('Simpan Transaksi') }}</span>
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
