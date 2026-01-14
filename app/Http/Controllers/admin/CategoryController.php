<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\categories;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Mengambil data terbaru dengan pagination
        $categories = categories::latest()->paginate(10);
        return view('admin_dashboard.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin_dashboard.categories.create');
    }

    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            // 'name' adalah nama input di form HTML
            // 'category_name' adalah nama kolom di database untuk pengecekan unique
            'name' => 'required|string|max:255|unique:categories,category_name'
        ]);

        // Simpan ke database
        categories::create([
            'category_name' => $request->name
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(categories $category)
    {
        return view('admin_dashboard.categories.edit', compact('category'));
    }

    public function update(Request $request, categories $category)
    {
        // Validasi Update
        $request->validate([
            // Pengecekan unique mengecualikan ID kategori yang sedang diedit
            'name' => 'required|string|max:255|unique:categories,category_name,' . $category->id
        ]);

        // Update data
        $category->update([
            'category_name' => $request->name
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(categories $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
