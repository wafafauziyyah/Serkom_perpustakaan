<?php

use Illuminate\Support\Facades\Route;

// Import Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\cartController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\logoutController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\PublicBookController;

// --- 1. PUBLIC ROUTES (Bisa diakses siapa saja) ---

Route::get('/', function () {
    return view('welcome');
});

Route::get('home', [homeController::class, 'index'])->name('home');

Route::get('books', function () {
    return view('pages.books');
})->name('books');

// Menggunakan PublicBookController yang baru kita buat
// URL jadi: /book/1, /book/2, dst
Route::get('/book/{id}', [PublicBookController::class, 'show'])->name('books.detail');
Route::get('books', [PublicBookController::class, 'index'])->name('books');

Route::get('testimoni', function () {
    return view('pages.testimoni');
})->name('testimoni');

Route::get('kontak', function () {
    return view('pages.kontak');
})->name('kontak');

Route::get('about', function () {
    return view('pages.about');
})->name('about');

// Route Login (Resource)
Route::resource('login', LoginController::class);


// --- 2. AUTH ROUTES (Hanya untuk User yang sudah Login) ---
Route::middleware('auth')->group(function () {

    Route::post('/logout', [logoutController::class, 'destroy'])->name('logout');
    Route::resource('cart', cartController::class);
    Route::resource('pinjaman', PinjamanController::class);

});


// --- 3. ADMIN ROUTES
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::resource('dashboard', DashboardController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('users', UserController::class);
    Route::resource('books', BookController::class);

    // Route Dummy Admin (Kelola Pinjaman & Denda)
    Route::get('/pinjaman', function () {
        return "Halaman Kelola Pinjaman (Admin)";
    })->name('pinjaman.index');

    Route::get('/denda', function () {
        return "Halaman Kelola Denda (Admin)";
    })->name('denda.index');

});


Route::middleware('auth')->group(function () {

    // ... route lain ...

    // ROUTE KERANJANG
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/add/{id}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::delete('/keranjang/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // ROUTE PINJAM LANGSUNG (Direct Borrow)
    // Kita arahkan ke method baru 'pinjamLangsung' di PinjamanController
    Route::post('/pinjam-langsung/{id}', [PinjamanController::class, 'pinjamLangsung'])->name('pinjaman.direct');

});

// PINJAM BUKU
Route::middleware('auth')->group(function () {
    // ... route lainnya ...

    // 1. Route Baca Buku (Menampilkan halaman baca/PDF)
    Route::get('/baca-buku/{id}', [PinjamanController::class, 'bacaBuku'])->name('pinjaman.baca');

    // 2. Route Kembalikan Buku (Proses pengembalian & tambah stok)
    Route::post('/kembalikan-buku/{id}', [PinjamanController::class, 'kembalikanBuku'])->name('pinjaman.kembalikan');
});

// DENDA
Route::middleware('auth')->group(function () {
    // ... route lain ...

    // Route Bayar Denda
    Route::post('/bayar-denda/{id}', [PinjamanController::class, 'bayarDenda'])->name('pinjaman.bayar');
});


Route::post('/keranjang/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
