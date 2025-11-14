<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Kasir</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
        /* Style untuk modal */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1000; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0,0,0,0.6); /* Black w/ more opacity */
            justify-content: center;
            align-items: center;
            padding: 1rem; /* Added padding for smaller screens */
        }
        .modal-content {
            background-color: #fff;
            padding: 2rem;
            border-radius: 0.75rem; /* rounded-xl */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); /* shadow-xl */
            max-width: 90%; /* Responsive max width */
            width: 500px;
        }
        /* BARU: Style untuk card produk dan accordion */
        .product-grid {
            /* Grid dinamis untuk card produk */
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1rem;
            padding: 1rem 0;
        }
        .product-card {
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body class="min-h-screen">

    <!-- Kontainer Utama: Split 3/5 untuk Produk, 2/5 untuk Keranjang -->
    <div class="p-4 md:p-8 flex flex-col lg:flex-row gap-8 min-h-screen">
        
        <!-- Kolom Kiri: Produk Grid (Lebih besar di layar besar) -->
        <div class="lg:w-3/5 space-y-6">
            <h1 class="text-3xl font-bold text-gray-800">Pilih Produk</h1>
            
            <!-- Area Pencarian SKU -->
            <div class="bg-white p-4 rounded-xl shadow-lg">
                <div class="flex items-center space-x-3">
                    <i data-lucide="scan" class="text-gray-500 w-6 h-6"></i>
                    <input type="text" id="sku-search" placeholder="Scan Barcode atau Masukkan SKU"
                           class="flex-1 p-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 transition duration-150">
                </div>
                <div id="product-message" class="mt-2 text-sm font-medium hidden"></div>
            </div>

            <!-- BARU: Produk Grid yang Dikelompokkan oleh Kategori -->
            <!-- max-height diatur agar container bisa discroll -->
            <div id="product-list-container" class="bg-white p-4 rounded-xl shadow-lg h-full overflow-y-auto" style="max-height: calc(100vh - 220px);">
                @forelse ($categories as $category)
                    @if($category->products->count() > 0)
                        <div class="category-accordion mb-4 last:mb-0 border-b border-gray-200">
                            <!-- Header Kategori -->
                            <button class="category-header w-full flex justify-between items-center py-3 px-1 text-lg font-semibold text-gray-700 bg-gray-50 hover:bg-gray-100 rounded-lg transition duration-150 ease-in-out" 
                                    data-category-id="{{ $category->id }}"
                                    aria-expanded="true">
                                <span>{{ $category->name }} ({{ $category->products->count() }})</span>
                                <!-- Icon akan diubah oleh JS -->
                                <i data-lucide="chevron-up" class="w-5 h-5 transition-transform duration-300"></i>
                            </button>

                            <!-- Konten Produk -->
                            <div class="category-content p-4 bg-white" id="content-{{ $category->id }}" style="display: block;">
                                <div class="product-grid">
                                    @foreach ($category->products as $product)
                                        <!-- Card Produk -->
                                        <div class="product-card bg-white border border-gray-200 rounded-xl p-3 shadow-sm hover:shadow-md flex flex-col justify-between" 
                                             data-product-id="{{ $product->id }}"
                                             data-product-name="{{ $product->name }}"
                                             data-product-sku="{{ $product->sku }}"
                                             data-product-price="{{ $product->sell_price }}"
                                             data-product-stock="{{ $product->stock }}">
                                            
                                            <div class="text-center mb-3">
                                                <!-- Gambar Produk -->
                                                 <img src="{{ asset('storage/' . $product->image) }}" 
                                                    alt="{{ $product->name }}" 
                                                     class="w-full h-28 object-cover rounded-lg mb-2" 
                                                     onerror="this.onerror=null;this.src='https://placehold.co/150x150/d1d5db/000000?text=Produk'">
                                                
                                                <h3 class="text-sm font-bold text-gray-900 mb-1 line-clamp-2">{{ $product->name }}</h3>
                                                <p class="text-xs text-gray-600">
                                                    Stok: <span class="font-semibold text-blue-600">{{ $product->stock }}</span>
                                                </p>
                                            </div>

                                            <div>
                                                <p class="text-lg font-extrabold text-green-600 mb-2 text-center">
                                                    Rp {{ number_format($product->sell_price, 0, ',', '.') }}
                                                </p>
                                                <!-- Input Jumlah Beli -->
                                                <div class="flex items-center justify-center space-x-2">
                                                    <button class="qty-btn-minus p-1 bg-red-500 text-white rounded-full hover:bg-red-600 transition duration-150" data-id="{{ $product->id }}">
                                                        <i data-lucide="minus" class="w-4 h-4"></i>
                                                    </button>
                                                    <input type="number" 
                                                           id="qty-{{ $product->id }}"
                                                           data-product-id="{{ $product->id }}" 
                                                           data-max-stock="{{ $product->stock }}"
                                                           value="0" 
                                                           min="0"
                                                           max="{{ $product->stock }}"
                                                           class="product-qty-input w-12 text-center border border-gray-300 rounded-md p-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                                    <button class="qty-btn-plus p-1 bg-blue-500 text-white rounded-full hover:bg-blue-600 transition duration-150" data-id="{{ $product->id }}">
                                                        <i data-lucide="plus" class="w-4 h-4"></i>
                                                    </button>
                                                </div>
                                            </div>

                                        </div>
                                        <!-- Akhir Card Produk -->
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <p class="text-center text-gray-500 py-10">Tidak ada produk yang tersedia saat ini.</p>
                @endforelse
            </div>
            <!-- Akhir Produk Grid -->
        </div>
        <!-- Akhir Kolom Kiri -->

        <!-- Kolom Kanan: Keranjang dan Pembayaran -->
        <div class="lg:w-2/5 space-y-6">
            <h2 class="text-3xl font-bold text-gray-800">Keranjang Belanja</h2>

            <!-- Area Keranjang -->
            <div class="bg-white p-4 rounded-xl shadow-lg overflow-y-auto" style="max-height: calc(100vh - 400px);">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/2">Item</th>
                            <th class="px-3 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Qty</th>
                            <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-1/4">Total</th>
                            <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider w-12"></th>
                        </tr>
                    </thead>
                    <tbody id="cart-items" class="bg-white divide-y divide-gray-200">
                        <!-- Item keranjang akan dimasukkan di sini oleh JavaScript -->
                    </tbody>
                </table>
                <p id="empty-cart-message" class="text-center text-gray-500 py-4 hidden">Keranjang kosong. Tambahkan produk!</p>
            </div>

            <!-- Area Total dan Pembayaran -->
            <div class="bg-white p-4 rounded-xl shadow-lg space-y-4">
                <div class="flex justify-between items-center text-2xl font-bold text-gray-800 border-b pb-2">
                    <span>Total:</span>
                    <span id="total-amount" class="text-blue-600">Rp 0</span>
                </div>

                <div class="space-y-3">
                    <label for="paid-amount" class="block text-sm font-medium text-gray-700">Jumlah Bayar (Tunai):</label>
                    <input type="number" id="paid-amount" placeholder="0" min="0"
                           class="w-full p-3 border border-gray-300 rounded-lg text-lg focus:ring-green-500 focus:border-green-500 transition duration-150">
                </div>

                <div class="flex justify-between items-center text-xl font-semibold text-gray-800 pt-2">
                    <span>Kembalian:</span>
                    <span id="change-amount" class="text-green-600">Rp 0</span>
                </div>
            </div>
            
            <!-- Area Tombol Aksi -->
            <div class="flex space-x-3 mt-4">
                <button id="pay-cash-button" disabled
                        class="flex-1 py-3 bg-green-500 text-white font-semibold rounded-xl shadow-lg hover:bg-green-600 disabled:bg-gray-400 transition duration-150 ease-in-out">
                    <i data-lucide="wallet" class="inline-block w-5 h-5 mr-2"></i> Bayar Tunai
                </button>
            
                <button id="pay-qris-button" disabled
                        class="flex-1 py-3 bg-blue-500 text-white font-semibold rounded-xl shadow-lg hover:bg-blue-600 disabled:bg-gray-400 transition duration-150 ease-in-out">
                    <i data-lucide="scan-line" class="inline-block w-5 h-5 mr-2"></i> Bayar QRIS
                </button>
            </div>

            <div class="flex space-x-3">
                <button id="reset-cart-button"
                        class="flex-1 py-3 bg-red-500 text-white font-semibold rounded-xl shadow-lg hover:bg-red-600 transition duration-150 ease-in-out">
                    <i data-lucide="x" class="inline-block w-5 h-5 mr-2"></i> Reset
                </button>
                <a href="{{ route('dashboard') }}" id="dashboard-button"
                    class="flex-1 text-center py-3 bg-gray-500 text-white font-semibold rounded-xl shadow-lg hover:bg-gray-600 transition duration-150 ease-in-out">
                    <i data-lucide="layout-dashboard" class="inline-block w-5 h-5 mr-2"></i> Dashboard
                </a>
                <button id="close-book-button"
                        class="flex-1 py-3 bg-yellow-500 text-white font-semibold rounded-xl shadow-lg hover:bg-yellow-600 transition duration-150 ease-in-out">
                    <i data-lucide="book-open" class="inline-block w-5 h-5 mr-2"></i> Tutup Buku
                </button>
            </div>
        </div>
        <!-- Akhir Kolom Kanan -->
    </div>

    <!-- Modal Konfirmasi/Pesan (Pekerjaan yang sudah ada, saya pertahankan) -->
    <div id="message-modal" class="modal">
        <div class="modal-content">
            <h3 id="message-modal-title" class="text-xl font-bold mb-4 text-gray-800">Pesan</h3>
            <p id="message-modal-body" class="mb-6 text-gray-700"></p>
            <div class="flex justify-end">
                <button id="close-message-modal" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-150">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Aksi (Pekerjaan yang sudah ada) -->
    <div id="confirmation-modal" class="modal">
        <div class="modal-content">
            <h3 id="confirmation-modal-title" class="text-xl font-bold mb-4 text-gray-800">Konfirmasi</h3>
            <p id="confirmation-modal-body" class="mb-6 text-gray-700"></p>
            <div class="flex justify-end space-x-3">
                <button id="confirm-cancel" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition duration-150">Batal</button>
                <button id="confirm-ok" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition duration-150">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <!-- Modal QRIS (Pekerjaan yang sudah ada) -->
    <div id="qris-modal" class="modal">
        <div class="modal-content text-center">
            <h3 class="text-xl font-bold mb-4 text-gray-800">Pembayaran QRIS</h3>
            <p id="qris-amount-display" class="mb-4 text-2xl font-bold text-green-600">Total: Rp 0</p>
            <img id="qris-image" src="" alt="Kode QRIS" class="w-48 h-48 mx-auto mb-4 rounded-lg shadow-md">
            <p id="qris-message" class="mb-6 text-gray-700">Silakan scan kode QR di atas untuk menyelesaikan pembayaran.</p>
            <button id="close-qris-modal" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-150">Selesai / Tutup</button>
        </div>
    </div>

    <!-- Modal Laporan Harian -->
    <div id="report-modal" class="modal">
        <div class="modal-content">
            <span class="close-button" id="close-report-modal">&times;</span>
            <h3 class="text-2xl font-bold mb-6 text-center text-gray-800">Laporan Harian</h3>
            <div id="report-details" class="space-y-4">
                <p><strong>Tanggal:</strong> <span id="report-date"></span></p>
                <p><strong>Total Penjualan:</strong> <span id="report-total-sales"></span></p>
                <p><strong>Total Transaksi:</strong> <span id="report-total-transactions"></span></p>
                <p><strong>Pendapatan Bersih:</strong> <span id="report-net-revenue"></span></p>
                <h4 class="text-xl font-bold mt-6 mb-2">Ringkasan Produk Terjual</h4>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 shadow rounded-lg overflow-hidden">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah Terjual</th>
                            </tr>
                        </thead>
                        <tbody id="report-product-summary" class="bg-white divide-y divide-gray-200">
                            <!-- Ringkasan produk akan diisi oleh JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="flex justify-center mt-8 space-x-4">
                <button id="save-print-report-button"
                        class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-200 ease-in-out shadow-md">
                    Simpan dan Cetak Laporan
                </button>
            </div>
        </div>
    </div>
<script>
          
      // Inisialisasi variabel global
        let cart = []; // Array untuk menyimpan item di keranjang
        // Menggunakan Blade directive untuk mendapatkan CSRF token dari Laravel
        const csrfToken = '{{ csrf_token() }}';

        // Mendapatkan elemen-elemen DOM
        const skuSearchInput = document.getElementById('sku-search');
        const productMessageDiv = document.getElementById('product-message'); // Untuk pesan status produk
        const cartItemsTableBody = document.getElementById('cart-items');
        const emptyCartMessage = document.getElementById('empty-cart-message');
        const totalAmountSpan = document.getElementById('total-amount');
        const paidAmountInput = document.getElementById('paid-amount');
        const changeAmountSpan = document.getElementById('change-amount');
        const payCashButton = document.getElementById('pay-cash-button');
        const payQrisButton = document.getElementById('pay-qris-button'); // Get the QRIS button
        const resetCartButton = document.getElementById('reset-cart-button');
        const dashboardButton = document.getElementById('dashboard-button'); // Mengubah dari logoutButton
        const closeBookButton = document.getElementById('close-book-button'); // Tombol Tutup Buku Harian

        const qrisModal = document.getElementById('qris-modal');
        const closeQrisModalButton = document.getElementById('close-qris-modal');
        const qrisImage = document.getElementById('qris-image');
        const qrisAmountDisplay = document.getElementById('qris-amount-display');
        const qrisMessage = document.getElementById('qris-message');

        const messageModal = document.getElementById('message-modal');
        const messageModalTitle = document.getElementById('message-modal-title');
        const messageModalBody = document.getElementById('message-modal-body');
        const closeMessageModalButton = document.getElementById('close-message-modal');

        const confirmationModal = document.getElementById('confirmation-modal');
        const confirmationModalTitle = document.getElementById('confirmation-modal-title');
        const confirmationModalBody = document.getElementById('confirmation-modal-body');
        const confirmOkButton = document.getElementById('confirm-ok');
        const confirmCancelButton = document.getElementById('confirm-cancel');

        const reportCashSales = document.getElementById('report-cash-sales');
        const reportQrisSales = document.getElementById('report-qris-sales');
        //salah kasih nama aja bikin repot satu hari :) pengen dikasih SPAN namanya
        const reportTotalSalesSpan = document.getElementById('report-total-sales');
        const reportTransactionCount = document.getElementById('report-transaction-count');
        const reportOperatorName = document.getElementById('report-operator-name');
        const reportTimestamp = document.getElementById('report-timestamp');
        const reportProductSummary = document.getElementById('report-product-summary');

        // Elemen-elemen untuk modal laporan baru
        const reportModal = document.getElementById('report-modal');
        const closeReportModalButton = document.getElementById('close-report-modal');
        const reportDateSpan = document.getElementById('report-date');
        const reportTotalTransactionsSpan = document.getElementById('report-total-transactions');
        const reportNetRevenueSpan = document.getElementById('report-net-revenue');
        const savePrintReportButton = document.getElementById('save-print-report-button');

        // --- Fungsi Utilitas ---

        /**
         * Menampilkan modal pesan kustom (menggantikan alert()).
         * @param {string} title - Judul pesan.
         * @param {string} body - Isi pesan.
         */
        function showMessageModal(title, body) {
            messageModalTitle.textContent = title;
            messageModalBody.textContent = body;
            messageModal.style.display = 'flex';
        }

        /**
         * Menampilkan modal konfirmasi kustom.
         * @param {string} title - Judul konfirmasi.
         * @param {string} body - Isi konfirmasi.
         * @param {function} onConfirm - Callback saat OK diklik.
         * @param {function} onCancel - Callback saat Batal diklik.
         */
        function showConfirmationModal(title, body, onConfirm, onCancel) {
            confirmationModalTitle.textContent = title;
            confirmationModalBody.textContent = body;
            
            // Hapus listener lama
            confirmOkButton.replaceWith(confirmOkButton.cloneNode(true));
            confirmCancelButton.replaceWith(confirmCancelButton.cloneNode(true));

            const newConfirmOkButton = document.getElementById('confirm-ok');
            const newConfirmCancelButton = document.getElementById('confirm-cancel');

            newConfirmOkButton.addEventListener('click', () => {
                confirmationModal.style.display = 'none';
                if (onConfirm) onConfirm();
            }, { once: true });

            newConfirmCancelButton.addEventListener('click', () => {
                confirmationModal.style.display = 'none';
                if (onCancel) onCancel();
            }, { once: true });

            confirmationModal.style.display = 'flex';
        }

        /**
         * Mengubah angka menjadi format mata uang Rupiah.
         * @param {number} amount - Jumlah uang.
         * @returns {string} - Format Rupiah.
         */
        function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(amount);
        }

        // --- Logika Keranjang dan Pembayaran ---

        /**
         * Menyesuaikan tampilan visual kartu produk (border/ring) berdasarkan kuantitas di keranjang.
         * @param {number} productId 
         * @param {number} quantity 
         */
        function updateProductCardVisual(productId, quantity) {
            const card = document.querySelector(`.product-card[data-product-id="${productId}"]`);
            if (card) {
                if (quantity > 0) {
                    // Highlight card jika ada di keranjang
                    card.classList.add('border-blue-500', 'ring-2', 'ring-blue-200');
                    card.classList.remove('border-gray-200');
                } else {
                    // Hapus highlight jika tidak ada di keranjang
                    card.classList.remove('border-blue-500', 'ring-2', 'ring-blue-200');
                    card.classList.add('border-gray-200');
                }
            }
        }

        /**
         * Mengupdate tampilan keranjang di tabel.
         */
        function updateCartDisplay() {
            cartItemsTableBody.innerHTML = '';
            let totalAmount = 0;

            if (cart.length === 0) {
                emptyCartMessage.classList.remove('hidden');
                payCashButton.disabled = true;
                payQrisButton.disabled = true;
                // BARU: Reset semua input quantity produk di grid
                document.querySelectorAll('.product-qty-input').forEach(input => {
                    input.value = 0;
                    updateProductCardVisual(input.dataset.productId, 0);
                });

            } else {
                emptyCartMessage.classList.add('hidden');
                payCashButton.disabled = false;
                payQrisButton.disabled = false;
            }

            cart.forEach(item => {
                const subtotal = item.quantity * item.sell_price;
                totalAmount += subtotal;

                const row = document.createElement('tr');
                row.classList.add('hover:bg-gray-50');
                row.innerHTML = `
                    <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-gray-900">${item.name}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-center text-sm text-gray-500">${item.quantity} x ${formatRupiah(item.sell_price)}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-right text-sm font-bold text-gray-900">${formatRupiah(subtotal)}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-right text-sm">
                        <button class="remove-item-button p-1 text-red-600 hover:text-red-900" data-id="${item.id}">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </td>
                `;
                cartItemsTableBody.appendChild(row);

                // BARU: Update input quantity produk di grid agar sesuai dengan keranjang
                const qtyInput = document.getElementById(`qty-${item.id}`);
                if (qtyInput) {
                    qtyInput.value = item.quantity;
                    updateProductCardVisual(item.id, item.quantity);
                }
            });

            // Re-initialize lucide icons for the new trash buttons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            totalAmountSpan.textContent = formatRupiah(totalAmount);
            totalAmountSpan.dataset.amount = totalAmount; // Simpan nilai numerik

            // Hitung kembalian
            calculateChange();

            // Tambahkan event listener untuk tombol hapus
            document.querySelectorAll('.remove-item-button').forEach(button => {
                button.addEventListener('click', (e) => {
                    const productId = parseInt(e.currentTarget.dataset.id);
                    // Hapus item dari cart
                    cart = cart.filter(item => item.id !== productId);
                    // BARU: Reset input quantity di grid menjadi 0
                    const qtyInput = document.getElementById(`qty-${productId}`);
                    if (qtyInput) {
                        qtyInput.value = 0;
                        updateProductCardVisual(productId, 0);
                    }
                    updateCartDisplay();
                });
            });
        }
        
        /**
         * Menghitung kembalian dan mengaktifkan/menonaktifkan tombol bayar.
         */
        function calculateChange() {
            const totalAmount = parseFloat(totalAmountSpan.dataset.amount) || 0;
            const paidAmount = parseFloat(paidAmountInput.value) || 0;
            const changeAmount = paidAmount - totalAmount;

            changeAmountSpan.textContent = formatRupiah(changeAmount);

            // Aktifkan/nonaktifkan tombol bayar tunai
            payCashButton.disabled = cart.length === 0 || changeAmount < 0;
            // Tombol QRIS hanya perlu keranjang terisi
            payQrisButton.disabled = cart.length === 0;

            if (changeAmount < 0) {
                changeAmountSpan.classList.remove('text-green-600');
                changeAmountSpan.classList.add('text-red-600');
            } else {
                changeAmountSpan.classList.remove('text-red-600');
                changeAmountSpan.classList.add('text-green-600');
            }
        }

        /**
         * Menambahkan atau mengupdate produk di keranjang.
         * @param {object} product - Objek produk.
         * @param {number} quantity - Jumlah produk.
         */
        function addProductToCart(product, quantity) {
            if (quantity <= 0) {
                 // Jika quantity 0 atau kurang, hapus dari keranjang
                 cart = cart.filter(item => item.id !== product.id);
                 updateCartDisplay();
                 return;
            }
            
            // Pastikan quantity tidak melebihi stok
            if (quantity > product.stock) {
                showMessageModal('Stok Habis!', `Stok produk ${product.name} hanya tersisa ${product.stock}.`);
                // Kembalikan input quantity ke nilai maksimum atau nilai keranjang saat ini
                const currentCartItem = cart.find(item => item.id === product.id);
                const currentQty = currentCartItem ? currentCartItem.quantity : 0;
                
                const qtyInput = document.getElementById(`qty-${product.id}`);
                // Set quantity kembali ke nilai yang valid (maksimal stok atau current cart qty)
                const safeQuantity = Math.min(product.stock, currentQty);
                if (qtyInput) {
                    qtyInput.value = safeQuantity;
                }
                
                // Gunakan safeQuantity untuk update cart jika diperlukan
                if (safeQuantity > 0) {
                     // Jika masih ada di keranjang tapi stok lebih kecil dari yang diinput sebelumnya
                     if (currentCartItem && currentCartItem.quantity > product.stock) {
                         currentCartItem.quantity = product.stock;
                     }
                } else {
                    // Jika stok benar-benar 0 dan ada di keranjang, hapus
                     cart = cart.filter(item => item.id !== product.id);
                }

                updateCartDisplay();
                return;
            }

            const existingItem = cart.find(item => item.id === product.id);

            if (existingItem) {
                // Update quantity item yang sudah ada
                existingItem.quantity = quantity;
            } else {
                // Tambahkan item baru ke keranjang
                cart.push({
                    id: product.id,
                    name: product.name,
                    sku: product.sku,
                    sell_price: product.sell_price,
                    stock: product.stock,
                    quantity: quantity
                });
            }

            updateCartDisplay();
        }


        // --- Logika Input dari SKU Search (Tetap sama) ---

        skuSearchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                const sku = skuSearchInput.value.trim();
                if (sku) {
                    searchProductBySku(sku);
                }
            }
        });

        async function searchProductBySku(sku) {
            productMessageDiv.textContent = '';
            productMessageDiv.classList.add('hidden');

            try {
                const response = await fetch('/pos-kasir/search-product?sku=' + encodeURIComponent(sku), {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    const product = data.product;
                    
                    // Cek apakah produk sudah ada di keranjang
                    const existingItem = cart.find(item => item.id === product.id);
                    let newQuantity = 1;

                    if (existingItem) {
                        newQuantity = existingItem.quantity + 1;
                    }

                    // Tambahkan produk ke keranjang dengan kuantitas baru
                    addProductToCart(product, newQuantity);

                    productMessageDiv.textContent = `Produk ${product.name} berhasil ditambahkan.`;
                    productMessageDiv.classList.remove('hidden', 'text-red-500');
                    productMessageDiv.classList.add('text-green-500');

                } else {
                    productMessageDiv.textContent = data.message || 'Produk tidak ditemukan.';
                    productMessageDiv.classList.remove('hidden', 'text-green-500');
                    productMessageDiv.classList.add('text-red-500');
                }
                
                // Reset input SKU setelah pemrosesan
                skuSearchInput.value = '';
                skuSearchInput.focus();

            } catch (error) {
                console.error('Error fetching product:', error);
                productMessageDiv.textContent = 'Terjadi kesalahan jaringan atau server.';
                productMessageDiv.classList.remove('hidden', 'text-green-500');
                productMessageDiv.classList.add('text-red-500');
            }
        }


        // --- Logika Input dari Product Grid (BARU) ---

        /**
         * Mengambil detail produk dari DOM card.
         * @param {number} productId 
         * @returns {object|null}
         */
        function getProductDetailsFromCard(productId) {
            const card = document.querySelector(`.product-card[data-product-id="${productId}"]`);
            if (!card) return null;

            return {
                id: productId,
                name: card.dataset.productName,
                sku: card.dataset.productSku,
                sell_price: parseFloat(card.dataset.productPrice),
                stock: parseInt(card.dataset.productStock)
            };
        }

        /**
         * Event listener untuk input quantity di Product Grid (Input manual).
         */
        document.querySelectorAll('.product-qty-input').forEach(input => {
            input.addEventListener('change', (e) => {
                const productId = parseInt(e.target.dataset.productId);
                let quantity = parseInt(e.target.value) || 0;
                const maxStock = parseInt(e.target.dataset.maxStock);

                // Batasi input agar tidak melebihi stok
                if (quantity > maxStock) {
                    quantity = maxStock;
                    e.target.value = maxStock;
                    showMessageModal('Batas Stok', `Jumlah yang Anda masukkan melebihi stok yang tersedia (${maxStock}).`);
                }
                if (quantity < 0) {
                    quantity = 0;
                    e.target.value = 0;
                }
                
                const product = getProductDetailsFromCard(productId);
                if (product) {
                    // Update cart
                    addProductToCart(product, quantity);
                }
            });
        });

        /**
         * Event listener untuk tombol Plus (+).
         */
        document.querySelectorAll('.qty-btn-plus').forEach(button => {
            button.addEventListener('click', (e) => {
                const productId = parseInt(e.currentTarget.dataset.id);
                const qtyInput = document.getElementById(`qty-${productId}`);
                if (qtyInput) {
                    let quantity = parseInt(qtyInput.value) || 0;
                    const maxStock = parseInt(qtyInput.dataset.maxStock);
                    
                    if (quantity < maxStock) {
                        quantity++;
                        qtyInput.value = quantity;
                        const product = getProductDetailsFromCard(productId);
                        if (product) {
                            addProductToCart(product, quantity);
                        }
                    } else {
                        showMessageModal('Batas Stok', `Tidak dapat menambahkan lagi. Stok maksimal adalah ${maxStock}.`);
                    }
                }
            });
        });

        /**
         * Event listener untuk tombol Minus (-).
         */
        document.querySelectorAll('.qty-btn-minus').forEach(button => {
            button.addEventListener('click', (e) => {
                const productId = parseInt(e.currentTarget.dataset.id);
                const qtyInput = document.getElementById(`qty-${productId}`);
                if (qtyInput) {
                    let quantity = parseInt(qtyInput.value) || 0;
                    
                    if (quantity > 0) {
                        quantity--;
                        qtyInput.value = quantity;
                        const product = getProductDetailsFromCard(productId);
                        if (product) {
                            addProductToCart(product, quantity);
                        }
                    }
                }
            });
        });
        
        /**
         * Event listener untuk toggle kategori accordion.
         */
        document.querySelectorAll('.category-header').forEach(header => {
            header.addEventListener('click', () => {
                const categoryId = header.dataset.categoryId;
                const content = document.getElementById(`content-${categoryId}`);
                const icon = header.querySelector('i[data-lucide]');
                
                // Toggle display style
                if (content.style.display === 'block' || content.style.display === '') {
                    content.style.display = 'none';
                    header.setAttribute('aria-expanded', 'false');
                    icon.setAttribute('data-lucide', 'chevron-down');
                } else {
                    content.style.display = 'block';
                    header.setAttribute('aria-expanded', 'true');
                    icon.setAttribute('data-lucide', 'chevron-up');
                }
                // Re-initialize lucide icons
                if (typeof lucide !== 'undefined') {
                    lucide.createIcons();
                }
            });
        });


        // --- Logika Tombol Aksi (Sisanya tetap sama) ---

        // Event listener untuk input jumlah bayar
        paidAmountInput.addEventListener('input', calculateChange);

        // Event listener untuk tombol bayar tunai
        payCashButton.addEventListener('click', () => {
            const totalAmount = parseFloat(totalAmountSpan.dataset.amount) || 0;
            const paidAmount = parseFloat(paidAmountInput.value) || 0;
            const changeAmount = paidAmount - totalAmount;

            if (cart.length === 0) {
                showMessageModal('Keranjang Kosong', 'Silakan tambahkan produk ke keranjang sebelum membayar.');
                return;
            }
            if (changeAmount < 0) {
                showMessageModal('Pembayaran Kurang', `Jumlah yang dibayarkan kurang dari total belanja. Kurang ${formatRupiah(-changeAmount)}.`);
                return;
            }

            // Panggil fungsi untuk memproses transaksi
            processTransaction('Cash', paidAmount, changeAmount);
        });

        // Event listener untuk tombol bayar QRIS
        payQrisButton.addEventListener('click', () => {
            const totalAmount = parseFloat(totalAmountSpan.dataset.amount) || 0;
            if (cart.length === 0) {
                showMessageModal('Keranjang Kosong', 'Silakan tambahkan produk ke keranjang sebelum membayar.');
                return;
            }
            
            // Tampilkan modal QRIS
            showQrisModal(totalAmount);
        });

        // Event listener untuk menutup modal QRIS
        closeQrisModalButton.addEventListener('click', () => {
            qrisModal.style.display = 'none';
            // Setelah QRIS di-scan (simulasi sukses), langsung proses transaksi
            // Dalam implementasi nyata, akan ada polling status pembayaran
            showConfirmationModal(
                'Konfirmasi Pembayaran',
                'Apakah pembayaran QRIS sudah berhasil diterima?',
                () => {
                    // Asumsi sukses
                    processTransaction('QRIS', totalAmountSpan.dataset.amount, 0); // Paid amount = total amount, change = 0
                },
                () => {
                    showMessageModal('Pembayaran Dibatalkan', 'Pembayaran QRIS dibatalkan atau belum selesai.');
                }
            );
        });

        /**
         * Menampilkan modal QRIS (Simulasi).
         * @param {number} amount - Jumlah yang harus dibayar.
         */
        async function showQrisModal(amount) {
            qrisMessage.textContent = 'Membuat kode QRIS...';
            qrisAmountDisplay.textContent = `Total: ${formatRupiah(amount)}`;
            qrisImage.src = 'https://placehold.co/200x200/cccccc/000000?text=Loading';
            qrisModal.style.display = 'flex';

            try {
                const response = await fetch('/pos-kasir/create-qris', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ amount: amount })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    qrisImage.src = data.qris_image_url;
                    qrisMessage.textContent = 'Silakan scan kode QR di atas untuk menyelesaikan pembayaran.';
                } else {
                    qrisMessage.textContent = data.message || 'Gagal membuat kode QRIS.';
                    qrisImage.src = 'https://placehold.co/200x200/ff0000/ffffff?text=ERROR';
                }

            } catch (error) {
                console.error('Error creating QRIS:', error);
                qrisMessage.textContent = 'Terjadi kesalahan jaringan saat membuat QRIS.';
                qrisImage.src = 'https://placehold.co/200x200/ff0000/ffffff?text=ERROR';
            }
        }


        /**
         * Memproses transaksi penjualan.
         * @param {string} paymentMethod - Metode pembayaran ('Cash' atau 'QRIS').
         * @param {number} paidAmount - Jumlah yang dibayarkan.
         * @param {number} changeAmount - Jumlah kembalian.
         */
        async function processTransaction(paymentMethod, paidAmount, changeAmount) {
            const totalAmount = parseFloat(totalAmountSpan.dataset.amount);

            const transactionData = {
                total_amount: totalAmount,
                paid_amount: paidAmount,
                change_amount: changeAmount,
                payment_method: paymentMethod,
                cart_items: cart.map(item => ({
                    product_id: item.id,
                    quantity: item.quantity,
                    price_at_sale: item.sell_price
                }))
            };
            
            // Konfirmasi
            const confirmationTitle = 'Selesaikan Transaksi';
            const confirmationBody = `Konfirmasi pembayaran ${paymentMethod} sebesar ${formatRupiah(totalAmount)}?`;

            showConfirmationModal(
                confirmationTitle, 
                confirmationBody,
                async () => {
                    // Lakukan POST ke server
                    try {
                        const response = await fetch('/pos-kasir', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify(transactionData)
                        });
            
                        const data = await response.json();
            
                        if (response.ok && data.success) {
                            showMessageModal('Transaksi Berhasil!', 
                                `Transaksi telah selesai. Kembalian: ${formatRupiah(data.payment_method === 'Cash' ? changeAmount : 0)}.`);
                            
                            // Tampilkan opsi cetak struk
                            showConfirmationModal(
                                'Cetak Struk',
                                'Apakah Anda ingin mencetak struk thermal untuk transaksi ini?',
                                () => {
                                    // Panggil fungsi cetak
                                    printThermalReceipt(data.sale_id);
                                    // Reset keranjang setelah cetak/konfirmasi
                                    resetCart();
                                },
                                () => {
                                    // Reset keranjang jika tidak cetak
                                    resetCart();
                                }
                            );

                        } else {
                            showMessageModal('Transaksi Gagal!', data.message || 'Gagal memproses transaksi.');
                        }
            
                    } catch (error) {
                        console.error('Error processing transaction:', error);
                        showMessageModal('Error', 'Terjadi kesalahan saat memproses transaksi. Silakan coba lagi.');
                    }
                },
                () => {
                    showMessageModal('Transaksi Dibatalkan', 'Proses transaksi dibatalkan.');
                }
            );
        }

                    /**
                     * Mencetak struk thermal.
                     * @param {number} saleId - ID Penjualan.
                     */
                    function printThermalReceipt(saleId) {
                        const url = `/sales/${saleId}/print-thermal`; // Menggunakan rute yang sudah didefinisikan
                        
                        // Dimensi jendela pop-up
                        const width = 400;
                        const height = 600;

                        // Menghitung posisi tengah
                        // Menggunakan screen.width dan screen.height untuk mendapatkan dimensi layar
                        const left = (screen.width / 2) - (width / 2);
                        const top = (screen.height / 2) - (height / 2);

                        // Membuka jendela di posisi tengah layar dan menyimpan referensinya
                        const printWindow = window.open(
                            url, 
                            '_blank', 
                            `width=${width},height=${height},left=${left},top=${top},scrollbars=yes,resizable=yes`
                        );

                        // Memantau penutupan jendela pop-up untuk me-reload halaman utama
                        if (printWindow) {
                            const checkWindowClosed = setInterval(function() {
                                // Memeriksa jika jendela telah ditutup
                                if (printWindow.closed) {
                                    clearInterval(checkWindowClosed); // Menghentikan pemantauan
                                    
                                    // Melakukan reload pada halaman utama
                                    window.location.reload(); 
                                }
                            }, 500); // Cek setiap 500ms (0.5 detik)
                        }
                    }

        /**
         * Mereset keranjang dan input pembayaran.
         */
        function resetCart() {
            cart = [];
            paidAmountInput.value = '';
            calculateChange();
            updateCartDisplay();
            skuSearchInput.focus();
        }

        // Event listener untuk tombol reset
        resetCartButton.addEventListener('click', () => {
            showConfirmationModal(
                'Reset Keranjang',
                'Anda yakin ingin mengosongkan keranjang belanja?',
                resetCart,
                () => {
                    showMessageModal('Reset Dibatalkan', 'Keranjang tidak direset.');
                }
            );
        });

        // Event listener untuk menutup modal pesan
        closeMessageModalButton.addEventListener('click', () => {
            messageModal.style.display = 'none';
        });

        // --- Logika Tutup Buku Harian ---
        
        // Event listener untuk tombol Tutup Buku
        closeBookButton.addEventListener('click', () => {
            showConfirmationModal(
            'Konfirmasi Tutup Buku Harian',
            'Apakah Anda yakin ingin melakukan tutup buku harian? Tindakan ini tidak dapat dibatalkan.',
            async () => {
                try {
                const response = await fetch('{{ route('daily-book.close') }}', {
                    method: 'POST',
                    headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    // Tampilkan data laporan di modal laporan
                    reportDateSpan.textContent = data.report.date;
                    reportTotalSalesSpan.textContent = formatRupiah(data.report.total_sales);
                    reportTotalTransactionsSpan.textContent = data.report.total_transactions;
                    reportNetRevenueSpan.textContent = formatRupiah(data.report.net_revenue);
                    const reportProductSummaryTableBody = document.getElementById('report-product-summary');
                    reportProductSummaryTableBody.innerHTML = ''; // Kosongkan tabel
                    data.report.product_summary.forEach(item => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.product_name}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.total_sold}</td>
                    `;
                    reportProductSummaryTableBody.appendChild(row);
                    });

                    // Simpan ID laporan di data attribute untuk tombol cetak
                    savePrintReportButton.dataset.reportId = data.report.id;

                    // Tampilkan modal laporan
                    reportModal.style.display = 'flex';
                    showMessageModal('Tutup Buku Berhasil!', 'Laporan harian berhasil dibuat.');
                } else {
                    showMessageModal('Tutup Buku Gagal!', data.message);
                }
                } catch (error) {
                console.error('Error closing daily book:', error);
                showMessageModal('Error', 'Terjadi kesalahan saat memproses tutup buku. Silakan coba lagi.');
                }
            },
            () => {
                showMessageModal('Tutup Buku Dibatalkan', 'Proses tutup buku harian dibatalkan.');
            }
            );
        });

        // Event listener untuk menutup modal laporan
        closeReportModalButton.addEventListener('click', () => {
            reportModal.style.display = 'none';
        });

        // Event listener untuk tombol "Simpan dan Cetak Laporan"
        savePrintReportButton.addEventListener('click', (e) => {
            const reportId = e.target.dataset.reportId;
            if (reportId) {
                const url = `{{ url('/daily-book') }}/${reportId}/print-report`;
                window.open(url, '_blank', 'width=800,height=600');
            }
        });

        // Inisialisasi tampilan keranjang saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            updateCartDisplay();
            skuSearchInput.focus(); // Fokuskan input SKU saat halaman dimuat
        });

    lucide.createIcons();
</script>
</body>
</html>
