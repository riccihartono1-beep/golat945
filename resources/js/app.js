console.log('--- app.js loaded and executing ---'); // LOG UNTUK MEMASTIKAN FILE INI DIMUAT

import './bootstrap';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';

Alpine.plugin(collapse);
window.Alpine = Alpine;

// Mendefinisikan dan mendaftarkan komponen Alpine.js 'saleForm'.
Alpine.data('saleForm', () => ({
    sku: '',
    cartItems: [],
    totalAmount: 0,
    paidAmount: 0,
    changeAmount: 0,
    productMessage: '', // Pesan untuk feedback pencarian produk
    cartItemsJson: '', // Properti untuk menyimpan cartItems sebagai JSON string
    formSubmitting: false, // Properti baru untuk mengelola status pengiriman form

    // Properti baru untuk notifikasi sukses
    successNotificationMessage: '',
    showSuccessNotification: false,

    // Properti terkait QRIS dihapus
    paymentMethod: 'cash', // Default metode pembayaran selalu tunai

    init() {
        // Pastikan sku diinisialisasi sebagai string kosong
        this.sku = '';
        this.showSuccessNotification = false; // Explicitly set to false on init
        this.successNotificationMessage = ''; // Explicitly clear message on init
        // Watcher untuk cartItems: setiap kali cartItems berubah,
        // hitung ulang total dan kembalian.
        this.$watch('cartItems', () => {
            this.calculateTotal();
            // Panggil calculateChange setelah totalAmount diperbarui
            this.calculateChange();
        });
        // Watcher untuk paidAmount: setiap kali paidAmount berubah, hitung ulang kembalian.
        this.$watch('paidAmount', () => {
            this.calculateChange();
        });
        console.log('Alpine.js saleForm initialized from app.js (direct registration).'); // Log inisialisasi
        console.log('Initial saleForm showSuccessNotification:', this.showSuccessNotification);
    },

    async addProduct() {
        console.log('addProduct (Sale) function called.'); // Log pemanggilan fungsi
        console.log('Current SKU (Sale):', this.sku); // Log nilai SKU

        if (this.sku.trim() === '') {
            this.productMessage = 'SKU tidak boleh kosong.';
            console.log('SKU is empty.');
            return;
        }

        // Reset pesan dan notifikasi
        this.productMessage = '';
        this.showSuccessNotification = false;
        this.successNotificationMessage = '';

        // Cek apakah produk sudah ada di keranjang
        const existingItem = this.cartItems.find(item => item.sku === this.sku);

        if (existingItem) {
            // Jika produk sudah ada, tambahkan kuantitas
            // Periksa stok sebelum menambah
            if (existingItem.quantity < existingItem.original_stock) {
                existingItem.quantity++;
                this.sku = ''; // Bersihkan input SKU
                this.productMessage = 'Kuantitas produk ditambahkan.';
                console.log('Product already in cart, quantity increased.');
            } else {
                this.productMessage = 'Stok produk ini sudah mencapai batas maksimal di keranjang.';
                console.log('Product stock limit reached in cart.');
            }
            this.calculateTotal();
            this.calculateChange();
            return;
        }

        // Jika produk belum ada, cari via AJAX
        try {
            const response = await fetch(`${window.location.origin}/sales/search-product?sku=${this.sku}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                }
            });

            console.log('Fetch response (Sale):', response); // Log respons dari fetch

            if (!response.ok) {
                const errorData = await response.json();
                console.error('Fetch error data (Sale):', errorData); // Log data error dari server
                throw new Error(errorData.message || 'Produk tidak ditemukan atau stok habis.');
            }

            const data = await response.json();
            console.log('Product data received (Sale):', data); // Log data produk yang diterima
            const product = data.product;

            // Tambahkan produk ke keranjang
            this.cartItems.push({
                product_id: product.id,
                name: product.name,
                sku: product.sku,
                price_at_sale: parseFloat(product.sell_price),
                quantity: 1,
                original_stock: product.stock // Simpan stok asli untuk validasi frontend
            });
            this.sku = ''; // Bersihkan input SKU
            this.productMessage = 'Produk berhasil ditambahkan.';
            this.calculateTotal();
            this.calculateChange();
            console.log('Product added to cart (Sale):', this.cartItems);

        } catch (error) {
            this.productMessage = error.message;
            console.error('Error fetching product (Sale):', error); // Log error lengkap
        }
    },

    updateQuantity(index) {
        console.log('updateQuantity (Sale) called for index:', index);
        // Pastikan kuantitas tidak kurang dari 1
        if (this.cartItems[index].quantity < 1) {
            this.cartItems[index].quantity = 1;
        }
        // Pastikan kuantitas tidak melebihi stok asli
        if (this.cartItems[index].quantity > this.cartItems[index].original_stock) {
            this.cartItems[index].quantity = this.cartItems[index].original_stock;
            this.productMessage = `Kuantitas ${this.cartItems[index].name} melebihi stok tersedia (${this.cartItems[index].original_stock}).`;
        } else {
            this.productMessage = ''; // Hapus pesan jika kuantitas valid
        }
        this.calculateTotal();
        this.calculateChange();
    },

    removeItem(index) {
        console.log('removeItem (Sale) called for index:', index);
        this.cartItems.splice(index, 1);
        this.calculateTotal();
        this.calculateChange();
    },

    calculateTotal() {
        this.totalAmount = this.cartItems.reduce((sum, item) => sum + (item.quantity * item.price_at_sale), 0);
        console.log('Total Amount (Sale):', this.totalAmount);
    },

    calculateChange() {
        this.changeAmount = this.paidAmount - this.totalAmount;
        console.log('Change Amount (Sale):', this.changeAmount);
    },

    formatCurrency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0, // Mengatur agar tidak ada desimal jika nilainya bulat
            maximumFractionDigits: 2, // Maksimal 2 desimal
        }).format(value);
    },

    // Fungsi untuk mempersiapkan data sebelum submit form
    async prepareForSubmission() {
        console.log('prepareForSubmission (Sale) called.');
        
        if (this.cartItems.length === 0) {
            this.productMessage = 'Keranjang belanja tidak boleh kosong.';
            console.error('Frontend Validation (Sale): Cart is empty.');
            return;
        }

        if (this.paidAmount < this.totalAmount) {
            this.productMessage = 'Jumlah dibayar kurang dari total belanja.';
            console.error('Frontend Validation (Sale): Paid amount is less than total for cash.');
            return;
        }

        this.formSubmitting = true;
        this.productMessage = 'Memproses transaksi...';
        this.showSuccessNotification = false; // Pastikan notifikasi sukses disembunyikan saat memproses
        this.successNotificationMessage = ''; // Clear success message

        this.cartItemsJson = JSON.stringify(this.cartItems);
        const cartItemsJsonInput = document.getElementById('cartItemsJsonInput');
        if (cartItemsJsonInput) {
            cartItemsJsonInput.value = this.cartItemsJson;
        } else {
            console.error('Error (Sale): Hidden input with ID "cartItemsJsonInput" not found.');
            this.productMessage = 'Terjadi kesalahan internal. Mohon refresh halaman.';
            this.formSubmitting = false;
            return;
        }

        const form = document.getElementById('saleForm');
        if (!form) {
            console.error('Error (Sale): Form with ID "saleForm" not found.');
            this.productMessage = 'Terjadi kesalahan internal. Mohon refresh halaman.';
            this.formSubmitting = false;
            return;
        }

        const formData = new FormData(form);
        formData.append('payment_method', this.paymentMethod);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();

            if (response.ok && data.success) {
                this.successNotificationMessage = data.message; // Set pesan sukses
                this.showSuccessNotification = true; // Tampilkan notifikasi sukses
                this.productMessage = ''; // Bersihkan pesan produk
                console.log('Transaction successful (Sale):', data);

                const printWindow = window.open(`${window.location.origin}/sales/${data.sale_id}/print-thermal`, '_blank', 'width=400,height=600');
                if (printWindow) {
                    printWindow.focus();
                } else {
                    // Menggunakan pesan di UI daripada alert()
                    this.productMessage = 'Pop-up blocker mungkin mencegah jendela cetak. Mohon izinkan pop-up untuk situs ini.';
                }

                // Reset form dan keranjang setelah berhasil submit
                this.sku = '';
                this.cartItems = [];
                this.totalAmount = 0;
                this.paidAmount = 0;
                this.changeAmount = 0;
                this.cartItemsJson = '';
                this.paymentMethod = 'cash';
                
                setTimeout(() => {
                    window.location.href = `${window.location.origin}/sales`;
                }, 2000);
            } else {
                this.productMessage = data.message || 'Transaksi gagal.';
                this.showSuccessNotification = false; // Pastikan notifikasi sukses tidak muncul
                this.successNotificationMessage = ''; // Clear success message
                console.error('Transaction failed (Sale):', data);
                if (data.errors) {
                    Object.values(data.errors).forEach(errorArray => {
                        errorArray.forEach(error => console.error(error));
                    });
                }
            }
        } catch (error) {
            this.productMessage = 'Terjadi kesalahan selama transaksi. Silakan coba lagi.';
            this.showSuccessNotification = false; // Pastikan notifikasi sukses tidak muncul
            this.successNotificationMessage = ''; // Clear success message
            console.error('AJAX submission error (Sale):', error);
        } finally {
            this.formSubmitting = false;
        }
    }
}));


// Mendefinisikan dan mendaftarkan komponen Alpine.js 'purchaseForm' di sini.
Alpine.data('purchaseForm', () => ({
    purchaseDate: new Date().toISOString().slice(0, 10), // Tanggal hari ini dalam format YYYY-MM-DD
    supplierName: '',
    sku: '',
    cartItems: [],
    totalAmount: 0,
    productMessage: '', // Pesan untuk feedback pencarian produk
    cartItemsJson: '', // Properti untuk menyimpan cartItems sebagai JSON string
    formSubmitting: false, // Properti untuk mengelola status pengiriman form

    // Properti baru untuk notifikasi sukses pembelian
    successNotificationMessage: '',
    showSuccessNotification: false,

    init() {
        this.sku = '';
        this.showSuccessNotification = false; // Explicitly set to false on init
        this.successNotificationMessage = ''; // Explicitly clear message on init
        this.productMessage = ''; // Clear product feedback on init
        this.$watch('cartItems', () => {
            this.calculateTotal();
        });
        console.log('Alpine.js purchaseForm initialized from app.js.'); // Log inisialisasi
        console.log('Initial purchaseForm showSuccessNotification:', this.showSuccessNotification);
    },

    async addProduct() {
        console.log('addProduct (Purchase) function called.');
        console.log('Current SKU (Purchase):', this.sku);

        if (this.sku.trim() === '') {
            this.productMessage = 'SKU tidak boleh kosong.';
            this.showSuccessNotification = false; // Clear any success notification
            this.successNotificationMessage = ''; // Clear any success message
            return;
        }

        this.productMessage = '';
        this.showSuccessNotification = false; // Bersihkan notifikasi sukses saat menambah produk
        this.successNotificationMessage = '';

        const existingItem = this.cartItems.find(item => item.sku === this.sku);

        if (existingItem) {
            existingItem.quantity++;
            this.sku = '';
            this.productMessage = 'Kuantitas produk ditambahkan.';
            this.calculateTotal();
            return;
        }

        try {
            const response = await fetch(`${window.location.origin}/purchases/search-product?sku=${this.sku}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                }
            });

            console.log('Fetch response (Purchase):', response);

            if (!response.ok) {
                const errorData = await response.json();
                console.error('Fetch error data (Purchase):', errorData);
                throw new Error(errorData.message || 'Produk tidak ditemukan.');
            }

            const data = await response.json();
            console.log('Product data received (Purchase):', data);
            const product = data.product;

            this.cartItems.push({
                product_id: product.id,
                name: product.name,
                sku: product.sku,
                purchase_price_at_time: parseFloat(product.purchase_price), // Harga beli
                selling_price_at_time: parseFloat(product.selling_price), // Tambahkan harga jual
                quantity: 1,
            });
            this.sku = '';
            this.productMessage = 'Produk berhasil ditambahkan.';
            this.calculateTotal();
            console.log('Product added to cart (Purchase):', this.cartItems);

        } catch (error) {
            this.productMessage = error.message;
            console.error('Error fetching product (Purchase):', error);
        }
    },

    updateQuantity(index) {
        console.log('updateQuantity (Purchase) called for index:', index);
        // Clear messages when quantity is updated manually
        this.productMessage = '';
        this.showSuccessNotification = false; // Clear any success notification
        this.successNotificationMessage = ''; // Clear any success message

        if (this.cartItems[index].quantity < 1) {
            this.cartItems[index].quantity = 1;
        }
        this.calculateTotal();
    },

    updatePrice(index) {
        console.log('updatePrice (Purchase) called for index:', index);
        // Clear messages when price is updated manually
        this.productMessage = '';
        this.showSuccessNotification = false; // Clear any success notification
        this.successNotificationMessage = ''; // Clear any success message

        if (this.cartItems[index].purchase_price_at_time < 0) {
            this.cartItems[index].purchase_price_at_time = 0;
        }
        this.calculateTotal();
    },

    removeItem(index) {
        console.log('removeItem (Purchase) called for index:', index);
        // Clear messages when item is removed
        this.productMessage = '';
        this.showSuccessNotification = false; // Clear any success notification
        this.successNotificationMessage = ''; // Clear any success message

        this.cartItems.splice(index, 1);
        this.calculateTotal();
    },

    calculateTotal() {
        this.totalAmount = this.cartItems.reduce((sum, item) => sum + (item.quantity * item.purchase_price_at_time), 0);
        console.log('Total Amount (Purchase):', this.totalAmount);
    },

    formatCurrency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 2,
        }).format(value);
    },

    async prepareForSubmission() {
        console.log('prepareForSubmission (Purchase) called.');
        
        // Clear all messages and notifications at the start of submission
        this.productMessage = '';
        this.showSuccessNotification = false;
        this.successNotificationMessage = '';

        if (this.cartItems.length === 0) {
            this.productMessage = 'Keranjang pembelian tidak boleh kosong.';
            console.error('Frontend Validation (Purchase): Cart is empty.');
            return;
        }
        if (!this.purchaseDate) {
            this.productMessage = 'Tanggal pembelian harus diisi.';
            console.error('Frontend Validation (Purchase): Purchase date is empty.');
            return;
        }

        // Validasi tambahan untuk harga jual
        const invalidPriceItem = this.cartItems.find(item => item.selling_price_at_time === null || item.selling_price_at_time < 0);
        if (invalidPriceItem) {
            this.productMessage = `Harga jual untuk produk '${invalidPriceItem.name}' tidak valid.`;
            console.error('Frontend Validation (Purchase): Invalid selling price.');
            return;
        }

        this.formSubmitting = true;
        this.productMessage = 'Memproses pembelian...'; // Ini akan hilang setelah sukses/gagal

        this.cartItemsJson = JSON.stringify(this.cartItems);
        const cartItemsJsonInput = document.getElementById('cartItemsJsonInput');
        if (cartItemsJsonInput) {
            cartItemsJsonInput.value = this.cartItemsJson;
        } else {
            console.error('Error (Purchase): Hidden input with ID "cartItemsJsonInput" not found.');
            this.productMessage = 'Terjadi kesalahan internal. Mohon refresh halaman.';
            this.formSubmitting = false;
            return;
        }

        const form = document.getElementById('purchaseForm');
        if (!form) {
            console.error('Error (Purchase): Form with ID "purchaseForm" not found.');
            this.productMessage = 'Terjadi kesalahan internal. Mohon refresh halaman.';
            this.formSubmitting = false;
            return;
        }

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();

            if (response.ok && data.success) {
                this.successNotificationMessage = data.message; // Set pesan sukses
                this.showSuccessNotification = true; // Tampilkan notifikasi sukses
                this.productMessage = ''; // Bersihkan pesan produk
                console.log('Purchase successful:', data);

                // Reset form dan keranjang setelah berhasil submit
                this.purchaseDate = new Date().toISOString().slice(0, 10);
                this.supplierName = '';
                this.sku = '';
                this.cartItems = [];
                this.totalAmount = 0;
                this.cartItemsJson = '';
                
                // Sembunyikan notifikasi setelah beberapa detik, lalu redirect
                setTimeout(() => {
                    this.showSuccessNotification = false;
                    this.successNotificationMessage = '';
                    window.location.href = `${window.location.origin}/purchases`;
                }, 2000); // Notifikasi terlihat 2 detik sebelum redirect
            } else {
                this.productMessage = data.message || 'Pembelian gagal.';
                this.showSuccessNotification = false; // Pastikan notifikasi sukses tidak muncul
                this.successNotificationMessage = ''; // Clear success message
                console.error('Purchase failed:', data);
                if (data.errors) {
                    Object.values(data.errors).forEach(errorArray => {
                        errorArray.forEach(error => console.error(error));
                    });
                }
            }
        } catch (error) {
            this.productMessage = 'Terjadi kesalahan selama pembelian. Silakan coba lagi.';
            this.showSuccessNotification = false; // Pastikan notifikasi sukses tidak muncul
            this.successNotificationMessage = ''; // Clear success message
            console.error('AJAX submission error (Purchase):', error);
        } finally {
            this.formSubmitting = false;
        }
    }
}));

// Memulai Alpine.js. Ini akan memindai DOM untuk directive Alpine.js
// dan menginisialisasi komponen-komponen Alpine.js.
// PENTING: Alpine.start() dipanggil setelah semua plugin dan data terdaftar.
Alpine.start();
