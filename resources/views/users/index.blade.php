<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Pengguna') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Menggunakan styling yang sama dengan container utama produk --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Header dan tombol "Tambah Pengguna Baru" --}}
                    <div class="mb-4 flex justify-between items-center">
                        <h3 class="text-2xl font-bold text-gray-900">Daftar Pengguna</h3>
                        <div class="flex items-center space-x-4"> {{-- Container untuk tombol dan dropdown --}}
                            {{-- Dropdown untuk memilih jumlah item per halaman --}}
                            <label for="perPage" class="text-sm font-medium text-gray-700">Tampilkan:</label>
                            <select id="perPage" onchange="window.location.href = this.value"
                                class="block w-auto rounded-md border-gray-300 shadow-sm focus:border-amber-300 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm bg-amber-100 text-gray-800">
                                <option value="{{ route('users.index', array_merge(request()->query(), ['per_page' => 5])) }}" @if($perPage == 5) selected @endif>5</option>
                                <option value="{{ route('users.index', array_merge(request()->query(), ['per_page' => 10])) }}" @if($perPage == 10) selected @endif>10</option>
                                <option value="{{ route('users.index', array_merge(request()->query(), ['per_page' => 100])) }}" @if($perPage == 100) selected @endif>100</option>
                            </select>

                            {{-- Styling tombol disamakan dengan tombol "Tambah Produk Baru" --}}
                            <a href="{{ route('users.create') }}" class="inline-flex items-center px-4 py-2 bg-amber-400 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-amber-500 focus:bg-amber-500 active:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                                Tambah Pengguna Baru
                            </a>
                        </div>
                    </div>

                    {{-- Pesan Sukses --}}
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

                    {{-- Form Pencarian --}}
                    <div class="mb-4">
                        <form action="{{ route('users.index') }}" method="GET" class="flex items-center space-x-2">
                            <input type="text" name="search" placeholder="Cari berdasarkan Nama atau Email..."
                                value="{{ $search ?? '' }}" {{-- Mempertahankan nilai pencarian --}}
                                class="block w-full md:w-1/3 rounded-md border-gray-300 shadow-sm focus:border-amber-300 focus:ring focus:ring-amber-200 focus:ring-opacity-50 text-sm">
                            <input type="hidden" name="per_page" value="{{ $perPage }}"> {{-- Mempertahankan per_page --}}
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-amber-400 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-amber-500 focus:bg-amber-500 active:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                                Cari
                            </button>
                            @if ($search) {{-- Tombol reset pencarian --}}
                                <a href="{{ route('users.index', ['per_page' => $perPage]) }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-400 focus:bg-gray-400 active:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-200 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    {{-- Wrapper untuk tabel agar responsif (scroll horizontal) --}}
                    <div class="overflow-x-auto rounded-lg shadow-md border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-amber-200"> {{-- Warna kepala tabel diubah menjadi cokelat muda --}}
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider rounded-tl-lg">ID</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Nama</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Email</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Role</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">Tanggal Dibuat</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-800 uppercase tracking-wider rounded-tr-lg">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($users as $user)
                                    <tr class="odd:bg-white even:bg-gray-50 hover:bg-gray-100">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ ucfirst($user->role) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->created_at->format('d M Y, H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center space-x-2">
                                                {{-- Tombol Lihat --}}
                                                {{--<a href="{{ route('users.show', $user->id) }}" class="inline-flex items-center px-3 py-1 bg-amber-400 text-gray-800 rounded-md hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 transform hover:scale-105 shadow-sm">Lihat</a>--}}
                                                {{-- Tombol Edit --}}
                                                <a href="{{ route('users.edit', $user->id) }}" class="inline-flex items-center px-3 py-1 bg-amber-400 text-gray-800 rounded-md hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 transform hover:scale-105 shadow-sm">Edit</a>
                                                {{-- Tombol Hapus --}}
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center px-3 py-1 bg-amber-400 text-gray-800 rounded-md hover:bg-amber-500 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 transition ease-in-out duration-150 transform hover:scale-105 shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">Tidak ada pengguna yang ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div> {{-- Akhir dari wrapper tabel --}}

                    {{-- Pagination Links --}}
                    <div class="mt-4">
                        {{-- Memastikan parameter query dipertahankan saat navigasi paginasi, termasuk 'search' --}}
                        {{ $users->appends(request()->query())->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
