<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        {{-- Div utama yang membungkus seluruh konten aplikasi.
             Mengatur tinggi minimal layar dan latar belakang default. --}}
        <div class="min-h-screen bg-gray-100">
            {{-- Menyertakan navigasi utama aplikasi dari file terpisah.
                 File ini (layouts/navigation.blade.php) berisi navbar, logo,
                 link navigasi, dan dropdown pengguna. --}}
            @include('layouts.navigation')

            <!-- Page Heading -->
            {{-- Bagian ini menampilkan header halaman jika didefinisikan di view Blade anak. --}}
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            {{-- Bagian ini adalah tempat konten utama dari view Blade anak akan dimasukkan.
                 Misalnya, konten dari dashboard.blade.php atau product.index.blade.php. --}}
            <main>
                {{ $slot }}
            </main>
        </div>

        {{-- Ini adalah tempat di mana skrip yang didorong dari view anak akan dirender. --}}
        @stack('scripts')
    </body>
</html>
