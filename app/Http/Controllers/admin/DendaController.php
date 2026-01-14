<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Denda;
use App\Models\Pinjaman;
use App\Models\books;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DendaController extends Controller
{
    public function index()
    {
        // Menggunakan paginate(10) agar sesuai dengan link pagination di view
        $dendas = Denda::with(['pinjaman.user', 'pinjaman.book'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin_dashboard.denda.index', compact('dendas'));
    }

    /**
     * Admin melakukan konfirmasi pelunasan denda secara manual
     */
    public function update(Request $request, $id)
    {
        // Gunakan Database Transaction agar data tabel Denda dan Pinjaman konsisten
        DB::beginTransaction();

        try {
            $denda = Denda::findOrFail($id);
            $pinjaman = Pinjaman::findOrFail($denda->pinjaman_id);

            // 1. Update status di tabel dendas
            $denda->update([
                'status_pembayaran' => 'lunas'
            ]);

            // 2. SINKRONISASI: Update status di tabel pinjamans
            // Jika denda lunas, maka buku dianggap dikembalikan hari ini
            $pinjaman->update([
                'status' => 'kembali',
                'tanggal_pengembalian' => Carbon::now(),
                'jumlah_denda' => 0
            ]);

            // 3. Tambahkan stok buku kembali
            $book = books::find($pinjaman->books_id);
            if ($book) {
                $book->increment('available_copies');
            }

            DB::commit();
            return redirect()->back()->with('success', 'Denda berhasil dilunasi dan buku telah dikembalikan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
