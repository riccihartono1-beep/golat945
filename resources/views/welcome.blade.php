<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Goklat 954</title>

    <!-- Fonts: Menggunakan Inter dari Google Fonts untuk tampilan modern -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN (sebagai fallback jika Vite tidak berjalan) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for a more polished look */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc; /* Light gray background */
        }
        /* Card styles are no longer needed as the card is removed, but kept for reference if needed elsewhere */
        .card-custom {
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            border-radius: 1.5rem;
            overflow: hidden;
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            min-height: 300px;
            padding: 2.5rem;
        }
        .card-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            border-radius: 1.5rem;
            z-index: 1;
        }
        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        .card-content {
            position: relative;
            z-index: 2;
            color: white;
            height: 100%;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
        }
        .btn-access {
            background-color: rgba(255, 255, 255, 0.9);
            color: #333;
            padding: 0.8rem 2.5rem;
            border-radius: 9999px;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .btn-access:hover {
            background-color: rgb(82, 47, 47);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }
        /* Background images for cards */
        .card-dashboard {
            background-image: url('https://placehold.co/600x400/3b82f6/ffffff?text=Multiuser');
        }
        .logo {
            max-width: 433px; /* Adjust logo size as needed */
            height: auto;
            margin-bottom: -9.5rem;
        }
        /* New style for top-right login button */
        .top-right-login-btn {
            background-color: #3b82f6; /* Blue background */
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 4px 6px rgba(255, 28, 28, 0.1);
        }
        .top-right-login-btn:hover {
            background-color: #2563eb; /* Darker blue on hover */
            transform: translateY(-1px);
        }
    </style>

    <!-- Vite directives if you are using Vite for asset compilation -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        {{-- Fallback for local development without `npm run dev` --}}
    @endif
</head>
<body class="flex items-center justify-center min-h-screen p-6 bg-gray-100 relative">
    <header class="absolute top-6 right-6">
        @if (Route::has('login'))
            <nav class="flex items-center justify-end gap-4">
                @auth
                    {{-- Jika sudah login, bisa arahkan ke dashboard atau halaman lain --}}
                    <a href="{{ url('/dashboard') }}" class="top-right-login-btn">
                        Dashboard
                    </a>
                @else
                    {{-- Tombol Login di kanan atas --}}
                    <a href="{{ route('login') }}" class="top-right-login-btn">
                        Login
                    </a>
                @endauth
            </nav>
        @endif
    </header>

    <div class="container mx-auto max-w-md text-center">
        <div class="text-center mb-12">
            <img src="{{ asset('images/logominimarket.png') }}" alt="Logo UD.MAYASARI" class="logo mx-auto">
        {{-- Konten utama halaman sekarang lebih fokus pada sambutan --}}
        <p class="text-xl text-gray-700 mt-8 mb-12">
            Silakan login untuk mengakses fitur-fitur aplikasi kami.
        </p>
    </div>
</body>
</html>
