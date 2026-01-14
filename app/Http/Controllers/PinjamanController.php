<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use App\Models\Pinjaman;
use App\Models\books;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PinjamanController extends Controller
{
    // --- 1. DAFTAR PINJAMAN SAYA ---
    public function index()
    {
        $userId = Auth::id();

        // Cek denda otomatis saat user buka halaman
        $cekPinjaman = Pinjaman::where('user_id', $userId)
            ->whereIn('status', ['dipinjam', 'telat'])
            ->get();

        foreach ($cekPinjaman as $pinjam) {
            $jatuhTempo = Carbon::parse($pinjam->tanggal_pengembalian)->startOfDay();
            $hariIni = Carbon::now()->startOfDay();

            if ($hariIni->gt($jatuhTempo)) {
                $telatHari = $hariIni->diffInDays($jatuhTempo);
                $totalDenda = $telatHari * 5000;

                $pinjam->update([
                    'status' => 'telat',
                    'jumlah_denda' => $totalDenda
                ]);

                // Simpan ke tabel dendas (Sesuai migrasi: status_pembayaran)
                Denda::updateOrCreate(
                    ['pinjaman_id' => $pinjam->id],
                    [
                        'jumlah_denda' => $totalDenda,
                        'status_pembayaran' => 'belum_bayar'
                    ]
                );
            }
        }

        $activeLoans = Pinjaman::with('book')
            ->where('user_id', $userId)
            ->whereIn('status', ['dipinjam', 'telat'])
            ->orderBy('tanggal_pengembalian', 'asc')
            ->get();

        $historyLoans = Pinjaman::with('book')
            ->where('user_id', $userId)
            ->where('status', 'kembali')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('pages.pinjaman', compact('activeLoans', 'historyLoans'));
    }

    // --- 2. BAYAR DENDA ---
    // Sesuai Route: name('pinjaman.bayar')
    public function bayarDenda(Request $request, $id)
    {
        $pinjaman = Pinjaman::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        DB::beginTransaction();
        try {
            // Update tabel pinjaman
            $pinjaman->update([
                'status' => 'kembali',
                'tanggal_pengembalian' => Carbon::now(),
                'jumlah_denda' => 0
            ]);

            // Update tabel dendas sesuai migrasi kamu
            Denda::where('pinjaman_id', $id)->update([
                'status_pembayaran' => 'lunas'
            ]);

            // Kembalikan stok buku
            books::findOrFail($pinjaman->books_id)->increment('available_copies');

            DB::commit();
            return redirect()->route('pinjaman.index')->with('success', 'Denda lunas! Buku telah dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses pembayaran.');
        }
    }

    // --- 3. KEMBALIKAN BUKU (TANPA DENDA) ---
    // Sesuai Route: name('pinjaman.kembalikan')
    public function kembalikanBuku($id)
    {
        $pinjaman = Pinjaman::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($pinjaman->status == 'telat') {
            return redirect()->back()->with('error', 'Buku telat dikembalikan. Harap bayar denda.');
        }

        DB::transaction(function () use ($pinjaman) {
            $pinjaman->update([
                'status' => 'kembali',
                'tanggal_pengembalian' => Carbon::now(),
            ]);

            books::findOrFail($pinjaman->books_id)->increment('available_copies');
        });

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan.');
    }

    // --- 4. PINJAM MASAL ---
    // Sesuai Route: name('pinjaman.bulk')
    public function bulkStore(Request $request)
    {
        $request->validate([
            'tanggal_pinjaman' => 'required|date',
            'tanggal_pengembalian' => 'required|date|after:tanggal_pinjaman',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) return redirect()->route('books')->with('error', 'Keranjang kosong.');

        DB::beginTransaction();
        try {
            foreach ($cart as $item) {
                $book = books::find($item['id']);
                if ($book->available_copies < 1) throw new \Exception('Stok "' . $book->title . '" habis.');

                Pinjaman::create([
                    'user_id' => Auth::id(),
                    'books_id' => $book->id,
                    'tanggal_pinjaman' => $request->tanggal_pinjaman,
                    'tanggal_pengembalian' => $request->tanggal_pengembalian,
                    'status' => 'dipinjam',
                    'jumlah_denda' => 0
                ]);
                $book->decrement('available_copies');
            }
            session()->forget('cart');
            DB::commit();
            return redirect()->route('pinjaman.index')->with('success', 'Berhasil meminjam buku!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    // --- 5. PINJAM LANGSUNG ---
    // Sesuai Route: name('pinjaman.direct')
    public function pinjamLangsung(Request $request, $id)
    {
        $request->validate([
            'tanggal_pinjaman' => 'required|date',
            'tanggal_pengembalian' => 'required|date|after:tanggal_pinjaman',
        ]);

        $book = books::findOrFail($id);
        if ($book->available_copies < 1) return redirect()->back()->with('error', 'Stok habis.');

        $book->decrement('available_copies');
        Pinjaman::create([
            'user_id' => Auth::id(),
            'books_id' => $book->id,
            'tanggal_pinjaman' => $request->tanggal_pinjaman,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'status' => 'dipinjam',
            'jumlah_denda' => 0
        ]);

        return redirect()->route('pinjaman.index')->with('success', 'Buku berhasil dipinjam.');
    }

    public function bacaBuku($id)
    {
        $book = books::findOrFail($id);
        return view('pages.read_book', compact('book'));
    }
}
