@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="container mx-auto px-4 lg:px-8">

            {{-- Breadcrumb (Navigasi Kecil) --}}
            <nav class="flex text-sm text-slate-500 mb-6">
                <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('books') }}" class="hover:text-blue-600">Buku</a>
                <span class="mx-2">/</span>
                <span class="text-slate-800 font-medium truncate max-w-xs">{{ $book->title }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

                {{-- KOLOM KIRI: COVER GAMBAR --}}
                <div class="lg:col-span-4 xl:col-span-3">
                    <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-200 sticky top-24">
                        <div class="relative aspect-[3/4] overflow-hidden rounded-xl bg-gray-100">
                            @if (str_starts_with($book->cover, 'http'))
                                <img src="{{ $book->cover }}" class="w-full h-full object-cover" alt="{{ $book->title }}">
                            @else
                                <img src="{{ asset('storage/' . $book->cover) }}" class="w-full h-full object-cover"
                                    alt="{{ $book->title }}">
                            @endif
                        </div>

                        {{-- Status Stok --}}
                        <div class="mt-4 text-center">
                            @if ($book->available_copies > 0)
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Stok Tersedia: {{ $book->available_copies }}
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    Stok Habis
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN: DETAIL INFORMASI --}}
                <div class="lg:col-span-8 xl:col-span-9 space-y-8">

                    {{-- Info Utama --}}
                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-slate-200">
                        <div class="mb-4">
                            <span
                                class="text-blue-600 font-bold text-xs uppercase tracking-wider bg-blue-50 px-3 py-1 rounded-full">
                                {{ $book->category->category_name ?? 'Umum' }}
                            </span>
                        </div>

                        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight mb-2">
                            {{ $book->title }}
                        </h1>
                        <p class="text-lg text-slate-500 font-medium mb-6">
                            Karya <span class="text-slate-800">{{ $book->author }}</span>
                        </p>

                        {{-- Grid Info Singkat --}}
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 py-6 border-y border-slate-100 mb-6">
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-bold mb-1">Penerbit</p>
                                <p class="text-sm font-semibold text-slate-800">{{ $book->publisher }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-bold mb-1">Tahun Terbit</p>
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ \Carbon\Carbon::parse($book->publish_date)->year }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-bold mb-1">ISBN</p>
                                <p class="text-sm font-semibold text-slate-800">{{ $book->isbn }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-bold mb-1">Durasi Baca</p>
                                <p class="text-sm font-semibold text-slate-800">~300 Hal</p>
                            </div>
                        </div>

                        {{-- Sinopsis --}}
                        <div class="mb-8">
                            <h3 class="font-bold text-slate-900 text-lg mb-3">Sinopsis</h3>
                            <p class="text-slate-600 leading-relaxed">
                                {{ $book->sinopsis ?? 'Tidak ada sinopsis untuk buku ini.' }}
                            </p>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex flex-col gap-4">
                            @auth
                                {{-- BLOK INI AKAN MUNCUL PERSIS SEPERTI DI GAMBAR JIKA USER SUDAH LOGIN --}}
                                @if ($book->available_copies > 0)
                                    <div class="flex flex-col lg:flex-row gap-4 items-start">

                                        {{-- 1. FORM PINJAM BUKU (KIRI) --}}
                                        <form action="{{ route('pinjaman.direct', $book->id) }}" method="POST"
                                            class="w-full lg:w-2/3 bg-slate-50 p-6 rounded-2xl border border-slate-200 shadow-sm"
                                            onsubmit="return confirm('Yakin ingin meminjam buku sesuai tanggal yang dipilih?')">
                                            @csrf

                                            <div class="grid grid-cols-2 gap-4 mb-4">
                                                <div>
                                                    <label for="tanggal_pinjaman"
                                                        class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Mulai
                                                        Pinjam</label>
                                                    <input type="date" name="tanggal_pinjaman" id="tanggal_pinjaman"
                                                        min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required
                                                        class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none text-sm font-bold text-slate-700 bg-white">
                                                </div>
                                                <div>
                                                    <label for="tanggal_pengembalian"
                                                        class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Sampai
                                                        Tanggal</label>
                                                    <input type="date" name="tanggal_pengembalian" id="tanggal_pengembalian"
                                                        min="{{ date('Y-m-d') }}" required
                                                        class="w-full px-3 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none text-sm font-bold text-slate-700 bg-white">
                                                </div>
                                            </div>

                                            <button type="submit"
                                                class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-4 rounded-xl font-bold shadow-lg shadow-blue-200 transition transform hover:-translate-y-0.5 flex justify-center items-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 4v16m8-8H4"></path>
                                                </svg>
                                                Ajukan Peminjaman
                                            </button>
                                        </form>

                                        {{-- 2. KERANJANG & FAVORIT (KANAN) --}}
                                        <div class="w-full lg:w-1/3 flex flex-col gap-3 h-full">
                                            <form action="{{ route('cart.add', $book->id) }}" method="POST" class="w-full">
                                                @csrf
                                                <button type="submit"
                                                    class="w-full bg-white border-2 border-slate-200 hover:border-blue-600 hover:text-blue-600 text-slate-600 px-6 py-4 rounded-xl font-bold transition flex justify-center items-center gap-2 group shadow-sm">
                                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                                        </path>
                                                    </svg>
                                                    Keranjang
                                                </button>
                                            </form>

                                            <form action="{{ route('favorites.store', $book->id) }}" method="POST"
                                                class="w-full">
                                                @csrf
                                                <button type="submit"
                                                    class="w-full bg-pink-50 border-2 border-pink-100 hover:border-pink-500 hover:bg-pink-500 hover:text-white text-pink-600 px-6 py-4 rounded-xl font-bold transition flex justify-center items-center gap-2 group shadow-sm">
                                                    <svg class="w-5 h-5 transition group-hover:scale-110" fill="currentColor"
                                                        viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                    Favoritkan
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    {{-- Stok Habis --}}
                                    <div class="flex gap-4">
                                        <button disabled
                                            class="flex-1 bg-slate-100 text-slate-400 px-8 py-4 rounded-xl font-bold cursor-not-allowed text-center">Stok
                                            Habis</button>
                                        <form action="{{ route('favorites.store', $book->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="bg-pink-50 text-pink-600 p-4 rounded-xl border border-pink-100 hover:bg-pink-500 hover:text-white transition">
                                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                                    <path
                                                        d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @else
                                {{-- TAMPILAN JIKA BELUM LOGIN (GUEST) --}}
                                <div class="bg-amber-50 border-2 border-dashed border-amber-200 p-8 rounded-3xl text-center">
                                    <div
                                        class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                            </path>
                                        </svg>
                                    </div>
                                    <h4 class="text-xl font-bold text-slate-900 mb-2">Akses Terbatas</h4>
                                    <p class="text-slate-600 mb-6">Silakan masuk ke akun Member Anda untuk meminjam buku atau
                                        menambahkannya ke keranjang.</p>
                                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                        <a href="{{ route('login.index') }}"
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold transition shadow-lg shadow-blue-200">Masuk</a>
                                        <a href="{{ route('register') }}"
                                            class="bg-white border-2 border-slate-200 hover:border-blue-600 text-slate-600 hover:text-blue-600 px-8 py-3 rounded-xl font-bold transition">Daftar
                                            Akun</a>
                                    </div>
                                </div>
                            @endauth
                        </div>

                        {{-- Alert Notifikasi (Tambahkan ini di atas tombol aksi atau di layout utama agar user tahu berhasil/gagal) --}}
                        @if (session('success'))
                            <div class="mt-4 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
                                <span class="font-medium">Berhasil!</span> {{ session('success') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="mt-4 p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50" role="alert">
                                <span class="font-medium">Gagal!</span> {{ session('error') }}
                            </div>
                        @endif
                    </div>

                    {{-- Rekomendasi Buku Sejenis --}}
                    @if ($relatedBooks->count() > 0)
                        <div>
                            <h3 class="font-bold text-xl text-slate-900 mb-6">Buku Sejenis Lainnya</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                                @foreach ($relatedBooks as $relBook)
                                    <a href="{{ route('books.detail', $relBook->id) }}" class="group">
                                        <div
                                            class="aspect-[3/4] bg-gray-200 rounded-xl overflow-hidden mb-3 relative shadow-sm">
                                            @if (str_starts_with($relBook->cover, 'http'))
                                                <img src="{{ $relBook->cover }}"
                                                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                            @else
                                                <img src="{{ asset('storage/' . $relBook->cover) }}"
                                                    class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                            @endif
                                        </div>
                                        <h4
                                            class="font-bold text-slate-800 text-sm leading-tight group-hover:text-blue-600 transition line-clamp-2">
                                            {{ $relBook->title }}
                                        </h4>
                                        <p class="text-xs text-slate-500 mt-1">{{ $relBook->author }}</p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
@endsection
