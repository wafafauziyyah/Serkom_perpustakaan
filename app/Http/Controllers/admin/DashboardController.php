<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pinjaman;
use App\Models\books;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data untuk Stats Cards
        $totalBuku = books::count(); //
        $anggotaAktif = User::where('role', 'member')->count(); //

        // Menghitung jumlah buku yang statusnya 'dipinjam' atau 'telat'
        $sedangDipinjam = Pinjaman::whereIn('status', ['dipinjam', 'telat'])->count(); //

        // Menjumlahkan seluruh denda yang belum dibayar (status telat)
        $totalDenda = Pinjaman::where('status', 'telat')->sum('jumlah_denda'); //

        // 2. Data untuk Tabel Peminjaman Terakhir
        // Mengambil 5 data terbaru beserta relasi user dan book
        $peminjamanTerakhir = Pinjaman::with(['user', 'book'])
            ->latest()
            ->take(5)
            ->get();

        // 3. Data untuk Stok Menipis
        // Mengambil buku dengan stok tersedia kurang dari 5
        $stokMenipis = books::where('available_copies', '<', 5)
            ->orderBy('available_copies', 'asc')
            ->get();

        return view('admin_dashboard.dashboard.index', compact(
            'totalBuku',
            'anggotaAktif',
            'sedangDipinjam',
            'totalDenda',
            'peminjamanTerakhir',
            'stokMenipis'
        ));
    }
}
