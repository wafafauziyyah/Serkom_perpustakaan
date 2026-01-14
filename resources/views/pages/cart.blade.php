@extends('layouts.app')

@section('content')

    {{-- Ambil data keranjang dari Controller (dikirim via compact('cart')) --}}
    {{-- Jika controller mengirim 'cart', kita gunakan itu. Jika tidak, ambil dari session langsung sebagai fallback --}}
    @php
        $cartItems = session()->get('cart', []);
    @endphp

    <div class="bg-gray-50 min-h-screen py-10">
        <div class="container mx-auto px-4 lg:px-8">

            {{-- Alert Notifikasi --}}
            @if (session('success'))
                <div class="mb-6 p-4 text-green-700 bg-green-100 rounded-lg border border-green-200">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 p-4 text-red-700 bg-red-100 rounded-lg border border-red-200">
                    {{ session('error') }}
                </div>
            @endif

            {{-- HEADER HALAMAN --}}
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Keranjang Buku</h1>
                    <p class="text-slate-500 text-sm mt-1">Anda memiliki {{ count($cartItems) }} buku dalam daftar pinjaman.
                    </p>
                </div>
                <a href="{{ route('books') }}"
                    class="text-sm font-medium text-blue-600 hover:text-blue-700 flex items-center gap-1 transition">
                    &larr; Cari Buku Lain
                </a>
            </div>

            @if (count($cartItems) > 0)
                <div class="flex flex-col lg:flex-row gap-8">

                    {{-- KOLOM KIRI: DAFTAR ITEM --}}
                    <div class="w-full lg:w-2/3 space-y-4">
                        @foreach ($cartItems as $id => $item)
                            <div
                                class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex gap-4 transition hover:shadow-md">

                                {{-- Cover Buku --}}
                                <div class="w-20 h-28 flex-shrink-0 bg-gray-200 rounded-lg overflow-hidden">
                                    @if (isset($item['cover']) && str_starts_with($item['cover'], 'http'))
                                        <img src="{{ $item['cover'] }}" class="w-full h-full object-cover">
                                    @elseif(isset($item['cover']))
                                        <img src="{{ asset('storage/' . $item['cover']) }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div
                                            class="w-full h-full bg-slate-200 flex items-center justify-center text-xs text-slate-500">
                                            No Cover</div>
                                    @endif
                                </div>

                                {{-- Info Buku --}}
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <span
                                            class="text-[10px] font-bold tracking-wider text-blue-600 uppercase bg-blue-50 px-2 py-0.5 rounded-full mb-2 inline-block">
                                            {{ $item['category'] ?? 'Umum' }}
                                        </span>
                                        <h3 class="font-bold text-slate-800 text-lg leading-tight">{{ $item['title'] }}</h3>
                                        <p class="text-sm text-slate-500 mt-1">{{ $item['author'] }}</p>
                                    </div>

                                    <div class="flex items-center justify-between mt-3">
                                        <div class="text-xs text-slate-400 font-medium">
                                            Durasi Pinjam: <span class="text-slate-600">7 Hari</span>
                                        </div>

                                        {{-- Tombol Hapus (FORM DELETE) --}}
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-500 hover:text-red-700 text-sm font-medium flex items-center gap-1 transition group">
                                                <svg class="w-4 h-4 group-hover:scale-110 transition-transform"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- KOLOM KANAN: RINGKASAN --}}
                    <div class="w-full lg:w-1/3">
                        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 sticky top-24">
                            <h3 class="font-bold text-lg text-slate-800 mb-4 border-b border-gray-100 pb-3">Ringkasan
                                Peminjaman</h3>

                            <div class="space-y-3 mb-6">
                                <div class="flex justify-between text-sm text-slate-600">
                                    <span>Total Buku</span>
                                    <span class="font-bold text-slate-800">{{ count($cartItems) }} Buku</span>
                                </div>
                                <div class="flex justify-between text-sm text-slate-600">
                                    <span>Maksimal Durasi</span>
                                    <span class="font-bold text-slate-800">7 Hari</span>
                                </div>
                                <div class="flex justify-between text-sm text-slate-600">
                                    <span>Biaya Peminjaman</span>
                                    <span class="font-bold text-green-600">Gratis</span>
                                </div>
                            </div>

                            <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 flex gap-3 mb-6">
                                <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-xs text-blue-700 leading-relaxed">
                                    Pastikan Anda mengembalikan buku tepat waktu untuk menghindari denda keterlambatan.
                                </p>
                            </div>

                            {{-- Tombol Checkout (Sekarang mengarah ke halaman pilih tanggal) --}}
                            <div class="space-y-3">
                                <a href="{{ route('cart.checkout') }}"
                                    class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/30 transition transform hover:-translate-y-0.5 active:scale-95">
                                    Lanjutkan ke Peminjaman
                                </a>

                                <p class="text-center text-[10px] text-slate-400">
                                    Anda dapat mengatur tanggal pengembalian di halaman berikutnya.
                                </p>
                            </div>

                            <p class="text-center text-xs text-slate-400 mt-4">
                                Dengan mengklik tombol di atas, Anda menyetujui syarat & ketentuan perpustakaan.
                            </p>
                        </div>
                    </div>

                </div>
            @else
                {{-- TAMPILAN JIKA KERANJANG KOSONG --}}
                <div
                    class="flex flex-col items-center justify-center py-16 bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-slate-800 mb-2">Keranjang Anda Kosong</h2>
                    <p class="text-slate-500 mb-6 text-center max-w-md">Sepertinya Anda belum memilih buku apa pun. Yuk,
                        jelajahi koleksi buku kami dan temukan bacaan menarik!</p>
                    <a href="{{ route('books') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-full shadow-lg transition transform hover:-translate-y-1">
                        Jelajahi Buku
                    </a>
                </div>
            @endif

        </div>
    </div>
@endsection
