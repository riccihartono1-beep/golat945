<?php

namespace App\Http\Controllers;

use App\Models\Category; // Impor model Category
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // Untuk logging

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar sumber daya.
     */
    public function index(Request $request) // Tambahkan Request $request
    {
        // Ambil nilai 'per_page' dari request, default ke 5 jika tidak ada atau tidak valid
        $perPage = $request->input('per_page', 5);

        // Pastikan nilai perPage adalah salah satu dari yang diizinkan (5, 10, 100)
        // Jika tidak, gunakan default 5
        if (!in_array($perPage, [5, 10, 100])) {
            $perPage = 5;
        }

        // Ambil nilai 'search' dari request
        $search = $request->input('search');

        // Mulai query kategori
        $query = Category::query();

        // Jika ada parameter pencarian, tambahkan filter
        if ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
        }

        // Memaginasi hasilnya sesuai dengan nilai $perPage.
        $categories = $query->paginate($perPage);
        
        // Tambahkan perPage dan search ke data yang dikirim ke view
        return view('categories.index', compact('categories', 'perPage', 'search'));
    }

    /**
     * Tampilkan formulir untuk membuat sumber daya baru.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Simpan sumber daya yang baru dibuat di penyimpanan.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:1000', // Validasi untuk deskripsi
        ]);

        try {
            Category::create($request->all());
            return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan kategori: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan kategori. Silakan coba lagi.');
        }
    }

    /**
     * Tampilkan sumber daya yang ditentukan.
     */
    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    /**
     * Tampilkan formulir untuk mengedit sumber daya yang ditentukan.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Perbarui sumber daya yang ditentukan di penyimpanan.
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string|max:1000', // Validasi untuk deskripsi
        ]);

        try {
            $category->update($request->all());
            return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error('Gagal memperbarui kategori: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui kategori. Silakan coba lagi.');
        }
    }

    /**
     * Hapus sumber daya yang ditentukan dari penyimpanan.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();
            return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus kategori: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus kategori.');
        }
    }
}
