<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pinjaman;
use Carbon\Carbon;

class PinjamanController extends Controller
{
    /**
     * Menampilkan semua data pinjaman (History Semua Member)
     */
    public function index()
    {
        // Ambil data pinjaman dengan relasi user dan book
        // Gunakan latest() agar yang baru pinjam/update muncul paling atas
        $pinjamans = Pinjaman::with(['user', 'book'])
            ->latest()
            ->paginate(10);

        return view('admin_dashboard.peminjaman.index', compact('pinjamans'));
    }

    /**
     * Update Status: Tandai buku sudah kembali (Manual oleh Admin)
     * Ini menggantikan cara manual lewat database/tinker.
     */
    public function update(Request $request, string $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        // Ubah status jadi kembali & denda jadi 0 (LUNAS/SELESAI)
        $pinjaman->update([
            'status' => 'kembali',
            'tanggal_kembali' => Carbon::now(),
            'denda' => 0 // Asumsi admin memaafkan denda atau sudah dibayar cash
        ]);

        return redirect()->route('admin.pinjaman.index')
            ->with('success', 'Buku berhasil ditandai kembali (Selesai).');
    }

    /**
     * Menghapus data pinjaman (Untuk tombol Hapus yang Anda buat)
     */
    public function destroy(string $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        $pinjaman->delete();

        return redirect()->route('admin.pinjaman.index')
            ->with('success', 'Data pinjaman berhasil dihapus.');
    }
}
