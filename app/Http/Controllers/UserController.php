<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Tampilkan daftar semua pengguna.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Ambil nilai per_page dari request, default 10 jika tidak ada
        $perPage = $request->input('per_page', 10);

        // Ambil nilai pencarian dari request
        $search = $request->input('search');

        // Query dasar untuk pengguna
        $query = User::query();

        // Terapkan filter pencarian jika ada
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
        }

        // Dapatkan pengguna dengan paginasi
        $users = $query->paginate($perPage);

        // Kirim data pengguna, perPage, dan search ke view 'users.index'
        return view('users.index', compact('users', 'perPage', 'search'));
    }

    /**
     * Tampilkan formulir untuk membuat pengguna baru.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Tampilkan view formulir 'users.create'
        return view('users.create');
    }

    /**
     * Simpan pengguna baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi data yang masuk dari formulir
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', Rule::in(['admin', 'cashier', 'staff'])], // Tambahkan validasi role
        ]);

        // Buat pengguna baru dengan data yang divalidasi
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash password sebelum disimpan
            'role' => $request->role, // Simpan role
        ]);

        // Redirect kembali ke daftar pengguna dengan pesan sukses
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail pengguna tertentu.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function show(User $user)
    {
        // Tampilkan view 'users.show' dengan data pengguna
        return view('users.show', compact('user'));
    }

    /**
     * Tampilkan formulir untuk mengedit pengguna yang sudah ada.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\View\View
     */
    public function edit(User $user)
    {
        // Tampilkan view formulir 'users.edit' dengan data pengguna yang akan diedit
        return view('users.edit', compact('user'));
    }

    /**
     * Perbarui pengguna yang sudah ada di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, User $user)
    {
        // Validasi data yang masuk dari formulir
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'], // Password opsional saat update
            'role' => ['required', 'string', Rule::in(['admin', 'cashier', 'staff'])], // Tambahkan validasi role
        ]);

        // Perbarui informasi pengguna
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role; // Perbarui role

        // Jika password baru diberikan, hash dan perbarui
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save(); // Simpan perubahan

        // Redirect kembali ke daftar pengguna dengan pesan sukses
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Hapus pengguna dari database.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(User $user)
    {
        // Hapus pengguna
        $user->delete();

        // Redirect kembali ke daftar pengguna dengan pesan sukses
        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
