<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\books;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('pages.cart', compact('cart'));
    }

    public function addToCart($id)
    {
        $book = books::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            return redirect()->back()->with('error', 'Buku ini sudah ada di keranjang Anda!');
        }

        $cart[$id] = [
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'cover' => $book->cover,
            'category' => $book->category->category_name ?? 'Umum'
        ];

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Buku berhasil ditambahkan ke keranjang!');
    }

    public function remove($id)
    {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Buku dihapus dari keranjang.');
    }

    // MODIFIKASI: Hanya menampilkan halaman Checkout (Pilih Tanggal)
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (!$cart || count($cart) < 1) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }

        // Kirim data cart ke halaman checkout.blade.php
        return view('pages.checkout', compact('cart'));
    }
}
