// public/js/DailyBookClose.js

// Mendapatkan elemen-elemen DOM yang relevan
const closeBookButton = document.getElementById('close-book-button');
const reportModal = document.getElementById('report-modal');
const closeReportModalButton = document.getElementById('close-report-modal');
const reportDateSpan = document.getElementById('report-date');
const reportTotalSalesSpan = document.getElementById('report-total-sales');
const reportTotalTransactionsSpan = document.getElementById('report-total-transactions');
const reportNetRevenueSpan = document.getElementById('report-net-revenue');
const reportProductSummaryTableBody = document.getElementById('report-product-summary');
const savePrintReportButton = document.getElementById('save-print-report-button');

// Pastikan showMessageModal tersedia
const messageModal = document.getElementById('message-modal');
if (!window.showMessageModal) {
    console.error("showMessageModal function is not available. Ensure it's defined in your main script.");
    // Fallback function to prevent errors
    window.showMessageModal = (title, message, receiptId, isConfirmation, onConfirm, onCancel) => {
        alert(`${title}\n${message}`);
        if (isConfirmation) {
            const result = confirm("Lanjutkan?");
            if (result && onConfirm) onConfirm();
            else if (!result && onCancel) onCancel();
        }
    };
}

/**
 * Menampilkan modal laporan harian dengan data yang diberikan.
 * @param {object} reportData - Objek yang berisi data laporan harian.
 */
function showReportModal(reportData) {
    reportDateSpan.textContent = new Date(reportData.report_date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
    reportTotalSalesSpan.textContent = formatRupiah(reportData.total_sales);
    reportTotalTransactionsSpan.textContent = reportData.total_transactions;
    reportNetRevenueSpan.textContent = formatRupiah(reportData.net_revenue);

    // Kosongkan tabel ringkasan produk sebelumnya
    reportProductSummaryTableBody.innerHTML = '';
    // Tambahkan baris untuk setiap produk
    reportData.product_summary.forEach(product => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${product.product_name}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${product.total_quantity_sold}</td>
        `;
        reportProductSummaryTableBody.appendChild(row);
    });

    // Simpan ID laporan di data attribute tombol cetak
    savePrintReportButton.dataset.reportId = reportData.report_id;
    
    // Tampilkan modal
    reportModal.style.display = 'flex';
}

/**
 * Menyembunyikan modal laporan.
 */
function hideReportModal() {
    reportModal.style.display = 'none';
}

/**
 * Menangani permintaan tutup buku harian.
 * Mengirim permintaan ke backend untuk mendapatkan dan menyimpan laporan harian.
 */
async function handleCloseBook() {
    // Tampilkan modal konfirmasi
    window.showMessageModal(
        'Konfirmasi Tutup Buku',
        'Apakah Anda yakin ingin menutup buku harian? Tindakan ini tidak dapat dibatalkan.',
        null, // Tidak ada ID struk
        true, // Ini adalah modal konfirmasi
        async () => {
            // Callback jika pengguna mengonfirmasi
            try {
                // Tampilkan pesan loading
                window.showMessageModal('Memproses', 'Membuat laporan harian...', null, false);
                
                const response = await fetch('{{ route("daily-book.close") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                });

                const data = await response.json();
                hideMessageModal(); // Sembunyikan modal loading

                if (data.success) {
                    showReportModal(data.report);
                } else {
                    window.showMessageModal('Gagal', data.message || 'Terjadi kesalahan saat menutup buku.');
                }

            } catch (error) {
                console.error('Error closing daily book:', error);
                hideMessageModal(); // Sembunyikan modal loading
                window.showMessageModal('Error', 'Terjadi kesalahan jaringan atau server.');
            }
        },
        () => {
            // Callback jika pengguna membatalkan
            window.showMessageModal('Dibatalkan', 'Tutup buku harian dibatalkan.');
        }
    );
}

// Event Listener untuk tombol "Tutup Buku Harian"
closeBookButton.addEventListener('click', handleCloseBook);

// Event Listener untuk tombol tutup modal laporan
closeReportModalButton.addEventListener('click', hideReportModal);

// Event Listener untuk tombol "Simpan dan Cetak Laporan"
savePrintReportButton.addEventListener('click', (e) => {
    const reportId = e.target.dataset.reportId;
    if (reportId) {
        const url = `/daily-book/${reportId}/print-report`;
        const width = 800;
        const height = 800;
        const left = (window.screen.width / 2) - (width / 2);
        const top = (window.screen.height / 2) - (height / 2);
        window.open(url, '_blank', `width=${width},height=${height},top=${top},left=${left},resizable=yes,scrollbars=yes`);
    } else {
        window.showMessageModal('Error', 'ID laporan tidak ditemukan.');
    }
});

// Pastikan fungsi-fungsi utama dari index.blade.php tersedia secara global
// (Jika tidak, pastikan fungsi `formatRupiah` diekspor atau didefinisikan ulang di sini)
// Jika Anda memindahkan seluruh script, Anda perlu mengekspor fungsi.
// Jika tidak, biarkan seperti ini dan pastikan script DailyBookClose.js dimuat setelah yang utama.

