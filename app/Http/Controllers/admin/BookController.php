<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\books;
use App\Models\categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * 1. INDEX: Menampilkan daftar buku + Pencarian + Pagination
     */
    public function index(Request $request)
    {
        $query = books::with('category')->latest();

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
        }

        $books = $query->paginate(10);
        return view('admin_dashboard.books.index', compact('books'));
    }

    /**
     * 2. CREATE: Form tambah buku
     */
    public function create()
    {
        $categories = categories::all();
        return view('admin_dashboard.books.create', compact('categories'));
    }

    /**
     * 3. STORE: Proses simpan data ke database
     */
    public function store(Request $request)
    {
        // Validasi ditingkatkan untuk file digital
        $request->validate([
            'title'             => 'required|string|max:255',
            'author'            => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'isbn'              => 'nullable|string|max:50',
            'publisher'         => 'required|string|max:255',
            'publish_date'      => 'nullable|date',
            'available_copies'  => 'nullable|integer|min:0',
            'cover'             => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'file_buku'         => 'nullable|mimes:pdf,epub|max:20480', // Tambahan: Maks 20MB
            'sinopsis'          => 'required|string',
        ]);

        // Upload Cover
        $imagePath = $request->file('cover')->store('covers', 'public');

        // Upload File Buku Digital jika ada
        $filePath = null;
        if ($request->hasFile('file_buku')) {
            $filePath = $request->file('file_buku')->store('buku_digital', 'public');
        }

        // Simpan Data
        books::create([
            'title'             => $request->title,
            'author'            => $request->author,
            'category_id'       => $request->category_id,
            'isbn'              => $request->isbn,
            'publisher'         => $request->publisher,
            'publish_date'      => $request->publish_date,
            'available_copies'  => $request->available_copies ?? 0,
            'cover'             => $imagePath,
            'file_buku'         => $filePath, // Simpan path file digital
            'sinopsis'          => $request->sinopsis,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * 4. EDIT: Form edit buku
     */
    public function edit(string $id)
    {
        $book = books::findOrFail($id);
        $categories = categories::all();
        return view('admin_dashboard.books.edit', compact('book', 'categories'));
    }

    /**
     * 5. UPDATE: Proses update data
     */
    public function update(Request $request, string $id)
    {
        $book = books::findOrFail($id);

        $request->validate([
            'title'             => 'required|string|max:255',
            'author'            => 'required|string|max:255',
            'category_id'       => 'required|exists:categories,id',
            'isbn'              => 'nullable|string|max:50',
            'publisher'         => 'required|string|max:255',
            'publish_date'      => 'nullable|date',
            'available_copies'  => 'nullable|integer|min:0',
            'cover'             => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file_buku'         => 'nullable|mimes:pdf,epub|max:20480', // Tambahan: Maks 20MB
            'sinopsis'          => 'required|string',
        ]);

        $dataToUpdate = [
            'title'             => $request->title,
            'author'            => $request->author,
            'category_id'       => $request->category_id,
            'isbn'              => $request->isbn,
            'publisher'         => $request->publisher,
            'publish_date'      => $request->publish_date,
            'available_copies'  => $request->available_copies,
            'sinopsis'          => $request->sinopsis,
        ];

        // Update Cover
        if ($request->hasFile('cover')) {
            if ($book->cover && !str_starts_with($book->cover, 'http')) {
                Storage::disk('public')->delete($book->cover);
            }
            $dataToUpdate['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // Update File Buku Digital
        if ($request->hasFile('file_buku')) {
            // Hapus file lama jika ada
            if ($book->file_buku) {
                Storage::disk('public')->delete($book->file_buku);
            }
            $dataToUpdate['file_buku'] = $request->file('file_buku')->store('buku_digital', 'public');
        }

        $book->update($dataToUpdate);

        return redirect()->route('admin.books.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    /**
     * 6. DESTROY: Hapus buku
     */
    public function destroy(string $id)
    {
        $book = books::findOrFail($id);

        // Hapus Cover
        if ($book->cover && !str_starts_with($book->cover, 'http')) {
            Storage::disk('public')->delete($book->cover);
        }

        // Hapus File Buku Digital
        if ($book->file_buku) {
            Storage::disk('public')->delete($book->file_buku);
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
