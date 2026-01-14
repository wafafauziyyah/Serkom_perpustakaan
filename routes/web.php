<?php

use Illuminate\Support\Facades\Route;

// --- IMPORT CONTROLLERS ---
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\PublicBookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PinjamanController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DendaController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\PinjamanController as AdminPinjamanController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/home');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::view('/testimoni', 'pages.testimoni')->name('testimoni');
Route::view('/kontak', 'pages.kontak')->name('kontak');
Route::view('/about', 'pages.about')->name('about');

Route::controller(PublicBookController::class)->group(function () {
    Route::get('/books', 'index')->name('books');
    Route::get('/book/{id}', 'show')->name('books.detail');
});

// AUTHENTICATION
Route::controller(LoginController::class)->group(function () {
    // PENTING: Gunakan nama 'login' agar dikenali middleware auth Laravel
    Route::get('/login', 'index')->name('login.index')->name('login');
    Route::post('/login', 'store')->name('login.store');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'index')->name('register');
    Route::post('/register', 'store')->name('register.store');
});

/*
|--------------------------------------------------------------------------
| 2. MEMBER ROUTES (Hanya User Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::post('/logout', [LogoutController::class, 'destroy'])->name('logout');

    // PROFILE MEMBER
    Route::controller(ProfileController::class)->prefix('profile')->name('profile.')->group(function () {
        Route::get('/', 'edit')->name('edit');
        Route::patch('/', 'update')->name('update');
    });

    // FAVORITES
    Route::controller(FavoritesController::class)->group(function () {
        Route::get('/favorites', 'index')->name('favorites.index');
        Route::post('/favorites/{id}', 'store')->name('favorites.store');
        Route::delete('/favorites/{id}', 'destroy')->name('favorites.destroy');
    });

    // KERANJANG
    Route::controller(CartController::class)->prefix('keranjang')->name('cart.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/add/{id}', 'addToCart')->name('add');
        Route::delete('/remove/{id}', 'remove')->name('remove');
        Route::get('/checkout', 'checkout')->name('checkout');
    });

    // PINJAMAN & DENDA (User Side)
    Route::controller(PinjamanController::class)->group(function () {
        Route::get('/pinjaman-saya', 'index')->name('pinjaman.index');
        Route::post('/pinjaman/bulk', 'bulkStore')->name('pinjaman.bulk');
        Route::post('/pinjam-langsung/{id}', 'pinjamLangsung')->name('pinjaman.direct');
        Route::get('/baca-buku/{id}', 'bacaBuku')->name('pinjaman.baca');
        Route::post('/kembalikan-buku/{id}', 'kembalikanBuku')->name('pinjaman.kembalikan');
        Route::post('/bayar-denda/{id}', 'bayarDenda')->name('pinjaman.bayar');
    });
});

/*
|--------------------------------------------------------------------------
| 3. ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth']) // Disarankan tambah middleware 'can:admin' di sini
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

        // CRUD MASTER DATA
        Route::resource('categories', CategoryController::class);
        Route::resource('users', UserController::class);
        Route::resource('books', AdminBookController::class);

        // TRANSAKSI ADMIN
        Route::resource('denda', DendaController::class)->only(['index', 'update']);
        Route::resource('pinjaman', AdminPinjamanController::class);

        // PROFILE ADMIN
        Route::controller(AdminProfileController::class)->prefix('profile')->name('profile.')->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::patch('/', 'update')->name('update');
        });
    });
