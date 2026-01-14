<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\favorites; // Sesuai nama model Anda
use App\Models\books;     // Sesuai nama model Anda

class FavoritesController extends Controller
{
    public function index()
    {
        // Pastikan menggunakan 'book' (tanpa s) sesuai fungsi di model favorites
        $favorites = favorites::with('book')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pages.favorite', compact('favorites'));
    }

    public function store($id)
    {
        // Menggunakan kolom 'books_id' sesuai database Anda
        favorites::firstOrCreate([
            'user_id' => Auth::id(),
            'books_id' => $id
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan ke favorit!');
    }

    public function destroy($id)
    {
        // Menghapus baris favorit berdasarkan ID unik di tabel favorites
        $favorite = favorites::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if ($favorite) {
            $favorite->delete();
        }

        return back()->with('success', 'Buku berhasil dihapus dari favorit.');
    }
}
