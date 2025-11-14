{{--
    Komponen ini menampilkan logo aplikasi.
    Menggunakan tag <img> untuk menampilkan logo kustom dari direktori public/images.

    Kelas ukuran (seperti h-9 w-auto atau h-40 w-40) akan sepenuhnya
    diteruskan melalui atribut yang diberikan saat komponen ini dipanggil.
    Ini memberikan kontrol penuh atas ukuran logo di setiap lokasi.
--}}
<a href="{{ route('dashboard') }}">
    <img src="{{ asset('images/logominimarket.png') }}" alt="Minimarket Logo" {{ $attributes->merge(['class' => '']) }}>
</a>