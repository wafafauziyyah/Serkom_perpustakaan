@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 py-10">
    <div class="container mx-auto px-4 lg:px-8">
        <h1 class="text-3xl font-extrabold text-slate-900 mb-8">Atur Tanggal Peminjaman</h1>

        {{-- Form dikirim ke route pinjaman.bulk --}}
        <form action="{{ route('pinjaman.bulk') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Kiri: Daftar Buku dari SESSION Keranjang --}}
                <div class="lg:col-span-2 space-y-4">
                    @foreach($cart as $id => $item)
                        <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex gap-4">
                            {{-- Preview Gambar --}}
                            <div class="w-20 h-28 flex-shrink-0">
                                @if(isset($item['cover']) && str_starts_with($item['cover'], 'http'))
                                    <img src="{{ $item['cover'] }}" class="w-full h-full object-cover rounded-lg">
                                @elseif(isset($item['cover']))
                                    <img src="{{ asset('storage/' . $item['cover']) }}" class="w-full h-full object-cover rounded-lg">
                                @else
                                    <div class="w-full h-full bg-slate-200 rounded-lg flex items-center justify-center text-[10px] text-slate-400">No Cover</div>
                                @endif
                            </div>

                            <div>
                                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest block mb-1">
                                    {{ $item['category'] ?? 'BUKU' }}
                                </span>
                                <h3 class="font-bold text-slate-800">{{ $item['title'] }}</h3>
                                <p class="text-slate-500 text-sm italic">By {{ $item['author'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Kanan: Form Pilihan Tanggal --}}
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-3xl shadow-xl border border-blue-100 sticky top-24">
                        <h2 class="text-xl font-bold text-blue-600 mb-6 flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Pilih Waktu
                        </h2>

                        <div class="space-y-5">
                            {{-- Tanggal Pinjam (Otomatis Hari Ini) --}}
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Mulai Pinjam</label>
                                <input type="date" name="tanggal_pinjaman" value="{{ date('Y-m-d') }}" readonly
                                       class="w-full px-4 py-3 rounded-xl bg-slate-50 border-none font-bold text-slate-600 cursor-not-allowed shadow-inner">
                            </div>

                            {{-- Tanggal Kembali (User Wajib Pilih) --}}
                            <div>
                                <label class="block text-xs font-bold text-blue-600 uppercase tracking-widest mb-2">Hingga Tanggal (Kembali)</label>
                                <input type="date" name="tanggal_pengembalian"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       required
                                       class="w-full px-4 py-3 rounded-xl border-2 border-blue-50 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none font-bold transition shadow-sm">
                                <p class="text-[10px] text-slate-400 mt-2 italic">*Pilih tanggal kapan Anda akan mengembalikan buku-buku ini.</p>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white mt-8 py-4 rounded-2xl font-bold shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-1 active:scale-95 flex justify-center items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Konfirmasi Pinjam ({{ count($cart) }} Buku)
                        </button>

                        <a href="{{ route('cart.index') }}" class="block text-center text-xs text-slate-400 mt-4 hover:text-slate-600 transition">
                            Batal dan kembali ke keranjang
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
