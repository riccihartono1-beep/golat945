<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo Aplikasi -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        {{-- Ini akan menggunakan ukuran yang Anda tetapkan untuk navbar.
                                Contoh: h-9 w-auto untuk menjaga rasio aspek asli logo. --}}
                        <x-application-logo class="h-9 w-auto" />
                    </a>
                </div>

                <!-- Tautan Navigasi Utama (Desktop) -->
                <div class="hidden space-x-8 sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    {{-- Tautan POS Kasir (Untuk Admin dan Kasir) --}}
                    @if (Auth::user()->role === 'admin' || Auth::user()->role === 'cashier')
                    <x-nav-link :href="route('poskasir.index')" :active="request()->routeIs('poskasir.index')">
                        {{ __('POS Kasir') }}
                    </x-nav-link>
                    @endif

                    {{-- Dropdown Manajemen (Hanya untuk Admin) --}}
                    @if (Auth::user()->role === 'admin')
                    <div class="relative flex items-center h-full">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                {{-- Tombol trigger untuk dropdown "Manajemen" --}}
                                <button class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out
                                    {{ (request()->routeIs('products.*') || request()->routeIs('categories.*'))
                                        ? 'border-indigo-400 text-gray-900 focus:border-indigo-700'
                                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:text-gray-700 focus:border-gray-300'
                                    }}">
                                    <div>{{ __('Manajemen') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                {{-- Tautan sub-menu di dalam dropdown --}}
                                <x-dropdown-link :href="route('products.index')">
                                    {{ __('Produk') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('categories.index')">
                                    {{ __('Kategori') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>
                    @endif

                    {{-- Dropdown Transaksi (Hanya untuk Admin) --}}
                    @if (Auth::user()->role === 'admin') {{-- Perubahan di sini: Hanya admin yang bisa melihat menu Transaksi --}}
                    <div class="relative flex items-center h-full">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                {{-- Tombol trigger untuk dropdown "Transaksi" --}}
                                <button class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out
                                    {{ (request()->routeIs('sales.*') || request()->routeIs('purchases.*'))
                                        ? 'border-indigo-400 text-gray-900 focus:border-indigo-700'
                                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:text-gray-700 focus:border-gray-300'
                                    }}">
                                    <div>{{ __('Transaksi') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                {{-- Tautan sub-menu di dalam dropdown Transaksi --}}
                                {{-- Penjualan (Akan terlihat karena parent dropdown hanya untuk Admin) --}}
                                <x-dropdown-link :href="route('sales.index')">
                                    {{ __('Penjualan') }}
                                </x-dropdown-link>
                                {{-- Pembelian (Hanya untuk Admin) --}}
                                @if (Auth::user()->role === 'admin')
                                <x-dropdown-link :href="route('purchases.index')">
                                    {{ __('Pembelian') }}
                                </x-dropdown-link>
                                @endif
                            </x-slot>
                        </x-dropdown>
                    </div>
                    @endif

                    {{-- Dropdown Laporan (Hanya untuk Admin) --}}
                    @if (Auth::user()->role === 'admin')
                    <div class="relative flex items-center h-full">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                {{-- Tombol trigger untuk dropdown "Laporan" --}}
                                <button class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out
                                    {{ (request()->routeIs('reports.*'))
                                        ? 'border-indigo-400 text-gray-900 focus:border-indigo-700'
                                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:text-gray-700 focus:border-gray-300'
                                    }}">
                                    <div>{{ __('Laporan') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                {{-- Tautan sub-menu di dalam dropdown Laporan --}}
                                <x-dropdown-link :href="route('reports.sales')">
                                    {{ __('Laporan Penjualan') }}
                                </x-dropdown-link>
                                {{-- <x-dropdown-link :href="route('reports.stock')">
                                    {{ __('Laporan Stok') }}
                                </x-dropdown-link> --}}
                                {{-- <x-dropdown-link :href="route('reports.profit_loss')">
                                    {{ __('Laporan Laba/Rugi') }}
                                </x-dropdown-link> --}}
                                {{-- <span class="block px-4 py-2 text-xs text-gray-400">
                                    {{ __('Fitur Laporan Segera Hadir') }}
                                </span> --}}
                            </x-slot>
                        </x-dropdown>
                    </div>
                    @endif

                    {{-- Dropdown Data User (Hanya untuk Admin) --}}
                    @if (Auth::user()->role === 'admin')
                    <div class="relative flex items-center h-full">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                {{-- Tombol trigger untuk dropdown "Data User" --}}
                                <button class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out
                                    {{ (request()->routeIs('suppliers.*') || request()->routeIs('users.*'))
                                        ? 'border-indigo-400 text-gray-900 focus:border-indigo-700'
                                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:text-gray-700 focus:border-gray-300'
                                    }}">
                                    <div>{{ __('Data User') }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                {{-- Tautan sub-menu di dalam dropdown Data User --}}
                                {{-- <x-dropdown-link :href="route('suppliers.index')">
                                    {{ __('Pemasok') }}
                                </x-dropdown-link> --}}
                                <x-dropdown-link :href="route('users.index')">
                                    {{ __('Pengguna') }}
                                </x-dropdown-link>
                                {{-- <span class="block px-4 py-2 text-xs text-gray-400">
                                    {{ __('Fitur Data User Segera Hadir') }}
                                </span> --}}
                            </x-slot>
                        </x-dropdown>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Pengaturan Dropdown Pengguna (Desktop) -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (untuk tampilan mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Tampilan Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            {{-- Responsive Tautan POS Kasir (Untuk Admin dan Kasir) --}}
            @if (Auth::user()->role === 'admin' || Auth::user()->role === 'cashier')
            <x-responsive-nav-link :href="route('poskasir.index')" :active="request()->routeIs('poskasir.index')">
                {{ __('POS Kasir') }}
            </x-responsive-nav-link>
            @endif

            {{-- Responsive Dropdown Manajemen (Hanya untuk Admin) --}}
            @if (Auth::user()->role === 'admin')
            <div x-data="{ open: false }" class="relative">
                <x-responsive-nav-link @click="open = ! open" :active="request()->routeIs('products.*') || request()->routeIs('categories.*')">
                    <div class="flex items-center justify-between w-full">
                        <span>{{ __('Manajemen') }}</span>
                        <svg class="fill-current h-4 w-4 transition-transform duration-200" :class="{'rotate-180': open}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </x-responsive-nav-link>

                <div x-show="open" x-collapse class="pl-8 pt-2 pb-2 space-y-1">
                    <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                        {{ __('Produk') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('categories.index')" :active="request()->routeIs('categories.*')">
                        {{ __('Kategori') }}
                    </x-responsive-nav-link>
                </div>
            </div>
            @endif

            {{-- Responsive Dropdown Transaksi (Hanya untuk Admin) --}}
            @if (Auth::user()->role === 'admin') {{-- Perubahan di sini --}}
            <div x-data="{ open: false }" class="relative">
                <x-responsive-nav-link @click="open = ! open" :active="request()->routeIs('sales.*') || request()->routeIs('purchases.*')">
                    <div class="flex items-center justify-between w-full">
                        <span>{{ __('Transaksi') }}</span>
                        <svg class="fill-current h-4 w-4 transition-transform duration-200" :class="{'rotate-180': open}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </x-responsive-nav-link>

                <div x-show="open" x-collapse class="pl-8 pt-2 pb-2 space-y-1">
                    {{-- Tautan sub-menu di dalam dropdown Transaksi --}}
                    {{-- Penjualan (Akan terlihat karena parent dropdown hanya untuk Admin) --}}
                    <x-responsive-nav-link :href="route('sales.index')" :active="request()->routeIs('sales.*')">
                        {{ __('Penjualan') }}
                    </x-responsive-nav-link>
                    {{-- Pembelian (Hanya untuk Admin) --}}
                    @if (Auth::user()->role === 'admin')
                    <x-responsive-nav-link :href="route('purchases.index')" :active="request()->routeIs('purchases.*')">
                        {{ __('Pembelian') }}
                    </x-responsive-nav-link>
                    @endif
                </div>
            </div>
            @endif

            {{-- Responsive Dropdown Laporan (Hanya untuk Admin) --}}
            @if (Auth::user()->role === 'admin')
            <div x-data="{ open: false }" class="relative">
                <x-responsive-nav-link @click="open = ! open" :active="request()->routeIs('reports.*')">
                    <div class="flex items-center justify-between w-full">
                        <span>{{ __('Laporan') }}</span>
                        <svg class="fill-current h-4 w-4 transition-transform duration-200" :class="{'rotate-180': open}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </x-responsive-nav-link>

                <div x-show="open" x-collapse class="pl-8 pt-2 pb-2 space-y-1">
                    {{-- Tautan sub-menu di dalam dropdown Laporan --}}
                    <x-responsive-nav-link :href="route('reports.sales')" :active="request()->routeIs('reports.sales')">
                        {{ __('Laporan Penjualan') }}
                    </x-responsive-nav-link>
                    {{-- <x-responsive-nav-link :href="route('reports.stock')" :active="request()->routeIs('reports.stock')">
                        {{ __('Laporan Stok') }}
                    </x-responsive-nav-link> --}}
                    {{-- <x-responsive-nav-link :href="route('reports.profit_loss')" :active="request()->routeIs('reports.profit_loss')">
                        {{ __('Laporan Laba/Rugi') }}
                    </x-responsive-nav-link> --}}
                    {{-- <span class="block px-4 py-2 text-xs text-gray-400">
                        {{ __('Fitur Laporan Segera Hadir') }}
                    </span> --}}
                </div>
            </div>
            @endif

            {{-- Responsive Dropdown Data User (Hanya untuk Admin) --}}
            @if (Auth::user()->role === 'admin')
            <div x-data="{ open: false }" class="relative">
                <x-responsive-nav-link @click="open = ! open" :active="request()->routeIs('suppliers.*') || request()->routeIs('users.*')">
                    <div class="flex items-center justify-between w-full">
                        <span>{{ __('Data User') }}</span>
                        <svg class="fill-current h-4 w-4 transition-transform duration-200" :class="{'rotate-180': open}" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </x-responsive-nav-link>

                <div x-show="open" x-collapse class="pl-8 pt-2 pb-2 space-y-1">
                    {{-- Tautan sub-menu di dalam dropdown Data User --}}
                    {{-- <x-responsive-nav-link :href="route('suppliers.index')" :active="request()->routeIs('suppliers.index')">
                        {{ __('Pemasok') }}
                    </x-responsive-nav-link> --}}
                    <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.index')">
                        {{ __('Pengguna') }}
                    </x-responsive-nav-link>
                    {{-- <span class="block px-4 py-2 text-xs text-gray-400">
                        {{ __('Fitur Data User Segera Hadir') }}
                    </span> --}}
                </div>
            </div>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                    this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
