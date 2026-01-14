<?php

namespace App\Http\Controllers;

use App\Models\books; // Sesuaikan huruf besar/kecil dengan model Anda
use App\Models\categories;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicBookController extends Controller
{
    public function index(Request $request)
    {
        // 1. Query Dasar (Tampilkan buku yang stoknya > 0)
        $query = books::with('category')->where('available_copies', '>', 0);

        // --- LOGIKA FILTER (PENCARIAN BERFUNGSI) ---

        // A. Search Bar Utama (Judul/ISBN/Penulis)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // B. Filter Penerbit (Gunakan LIKE agar tidak sensitif spasi/huruf besar kecil)
        if ($request->filled('publisher')) {
            $query->where('publisher', 'LIKE', "%" . trim($request->publisher) . "%");
        }

        // C. Filter Penulis
        if ($request->filled('author')) {
            $query->where('author', 'LIKE', "%" . trim($request->author) . "%");
        }

        // D. Filter Kategori (Sidebar)
        if ($request->filled('category')) {
            // Filter berdasarkan nama kategori di tabel relasi
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('category_name', $request->category);
            });
        }

        // 2. Eksekusi Query (Pagination)
        $books = $query->latest()->paginate(12)->withQueryString(); // withQueryString() agar filter tidak hilang saat pindah hal

        // 3. Ambil Data Untuk Dropdown Sidebar (Agar Dinamis)
        $categories = categories::all();

        // Ambil daftar penerbit unik dari database
        $publishers = books::select('publisher')->distinct()->whereNotNull('publisher')->orderBy('publisher')->pluck('publisher');

        // Ambil daftar penulis unik dari database
        $authors = books::select('author')->distinct()->whereNotNull('author')->orderBy('author')->pluck('author');

        return view('pages.books', compact('books', 'categories', 'publishers', 'authors'));
    }

    public function show($id)
    {
        $book = books::with('category')->findOrFail($id);

        // Rekomendasi buku lain dengan kategori sama
        $relatedBooks = books::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('pages.detail_book', compact('book', 'relatedBooks'));
    }
}
