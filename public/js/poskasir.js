      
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

        const reportModal = document.getElementById('report-modal');
        const closeReportModalButton = document.getElementById('close-report-modal');
        const savePrintReportButton = document.getElementById('save-print-report-button');
        const reportCashSales = document.getElementById('report-cash-sales');
        const reportQrisSales = document.getElementById('report-qris-sales');
        const reportTotalSales = document.getElementById('report-total-sales');
        const reportTransactionCount = document.getElementById('report-transaction-count');
        const reportOperatorName = document.getElementById('report-operator-name');
        const reportTimestamp = document.getElementById('report-timestamp');
        const reportProductSummary = document.getElementById('report-product-summary');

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
            window.open(url, '_blank', 'width=800,height=600');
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
                'Tutup Buku Harian',
                'Anda akan mengakhiri sesi kasir harian dan mencetak laporan. Anda yakin ingin melanjutkan?',
                async () => {
                    // Lakukan POST untuk menutup buku
                    try {
                        const response = await fetch('/daily-book/close', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });

                        const data = await response.json();
                        
                        if (response.ok && data.success) {
                            // Tampilkan data laporan di modal
                            reportModal.style.display = 'flex';
                            
                            // Isi detail laporan
                            reportCashSales.textContent = formatRupiah(data.report.total_cash_sales);
                            reportQrisSales.textContent = formatRupiah(data.report.total_qris_sales);
                            reportTotalSales.textContent = formatRupiah(data.report.total_sales);
                            reportTransactionCount.textContent = data.report.transaction_count;
                            reportOperatorName.textContent = data.report.operator_name;
                            reportTimestamp.textContent = data.report.timestamp;
                            savePrintReportButton.dataset.reportId = data.report.id;

                            // Isi ringkasan produk
                            reportProductSummary.innerHTML = '';
                            if (data.report.product_summary.length > 0) {
                                data.report.product_summary.forEach(item => {
                                    const row = document.createElement('tr');
                                    row.classList.add('hover:bg-gray-50');
                                    row.innerHTML = `
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${item.product_name}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${item.total_quantity}</td>
                                    `;
                                    reportProductSummary.appendChild(row);
                                });
                            } else {
                                reportProductSummary.innerHTML = '<tr><td colspan="2" class="text-center text-gray-500 py-4">Tidak ada produk terjual dalam laporan ini.</td></tr>';
                            }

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
                const url = `/daily-book/${reportId}/print-report`;
                window.open(url, '_blank', 'width=800,height=600');
            }
        });

        // Inisialisasi tampilan keranjang saat halaman dimuat
        document.addEventListener('DOMContentLoaded', () => {
            updateCartDisplay();
            skuSearchInput.focus(); // Fokuskan input SKU saat halaman dimuat
        });
