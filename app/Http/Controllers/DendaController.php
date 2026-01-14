<?php

namespace App\Http\Controllers\Admin; // Pastikan namespace mengarah ke folder Admin

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pinjaman; // Kita pakai Model Pinjaman karena data denda ada di tabel ini

class DendaController extends Controller
{
    /**
     * Menampilkan daftar riwayat denda.
     */
    public function index()
    {
        // Logika: Ambil data peminjaman yang memiliki denda (lebih dari 0)
        // Relasi: Load 'user' dan 'book' agar bisa menampilkan nama peminjam & judul buku
        $dendaLoans = Pinjaman::with(['user', 'book'])
            ->where('jumlah_denda', '>', 0)
            ->orderBy('updated_at', 'desc') // Urutkan dari update terakhir (biar yang baru bayar ada di atas)
            ->paginate(10);

        // Arahkan ke View yang sudah Anda desain dengan Tailwind tadi
        // Sesuaikan 'admin_dashboard' dengan nama folder view Anda yang sebenarnya
        return view('admin_dashboard.denda.index', compact('dendaLoans'));
    }
}
