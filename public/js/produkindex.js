 // Fungsi untuk menampilkan modal deskripsi
    function showDescriptionModal(productName, description) {
        // Mengganti <br /> dari nl2br kembali menjadi baris baru untuk tampilan yang lebih bersih di innerText
        const formattedDescription = description.replace(/<br\s*\/?>/gi, '\n');
        
        document.getElementById('modalTitle').innerText = 'Keterangan Produk: ' + productName;
        // Gunakan innerHTML karena nl2br digunakan di Blade, tapi pastikan konten aman.
        // Karena kita menggunakan addslashes dan nl2br dari data model, ini seharusnya aman.
        document.getElementById('modalDescription').innerHTML = description; 
        
        document.getElementById('descriptionModal').classList.remove('hidden');
        // Animasi masuk modal
        setTimeout(() => {
            document.getElementById('modalContent').classList.remove('scale-95', 'opacity-0');
            document.getElementById('modalContent').classList.add('scale-100', 'opacity-100');
        }, 10); // Sedikit delay untuk memastikan transisi berjalan
    }

    // Fungsi untuk menutup modal deskripsi
    function closeDescriptionModal() {
        // Animasi keluar modal
        document.getElementById('modalContent').classList.remove('scale-100', 'opacity-100');
        document.getElementById('modalContent').classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            document.getElementById('descriptionModal').classList.add('hidden');
        }, 300); // Sesuaikan dengan durasi transisi CSS
    }

    // Menutup modal jika klik di luar konten modal
    document.getElementById('descriptionModal').addEventListener('click', function(event) {
        const modalContent = document.getElementById('modalContent');
        if (!modalContent.contains(event.target) && event.target.id === 'descriptionModal') {
            closeDescriptionModal();
        }
    });

    // Menutup modal jika menekan tombol ESC
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape' && !document.getElementById('descriptionModal').classList.contains('hidden')) {
            closeDescriptionModal();
        }
    });