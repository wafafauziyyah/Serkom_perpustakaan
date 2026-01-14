@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-10">
    <div class="container mx-auto px-4 lg:px-8">

        {{-- Header Section --}}
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Buku Favorit Saya</h1>
                <p class="text-slate-500 mt-1">Simpan buku yang Anda sukai untuk dipinjam di kemudian hari.</p>
            </div>
            <a href="{{ route('books') }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-600 hover:text-blue-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Eksplor Buku Lainnya
            </a>
        </div>

        @if($favorites->isEmpty())
            {{-- Tampilan Saat Favorit Kosong (Sesuai image_abb127.png) --}}
            <div class="bg-white rounded-[2rem] p-16 text-center shadow-sm border border-slate-100 max-w-4xl mx-auto mt-10">
                <div class="w-24 h-24 bg-pink-50 rounded-full flex items-center justify-center mx-auto mb-6 text-pink-500">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2">Belum ada buku favorit</h3>
                <p class="text-slate-500 mb-8">Sepertinya Anda belum menandai buku manapun sebagai favorit.</p>
                <a href="{{ route('books') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-xl font-bold transition shadow-lg shadow-blue-500/20 inline-block">
                    Cari Buku Sekarang
                </a>
            </div>
        @else
            {{-- Grid Koleksi Buku (Identik dengan Katalog, Perbaikan dari image_aba1e0.png) --}}
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 lg:gap-8">
                @foreach($favorites as $fav)
                    <div class="group bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition duration-300">

                        {{-- Image Container --}}
                        <div class="relative aspect-[3/4] overflow-hidden bg-slate-200">
                            {{-- Logic Gambar: Mendukung URL internet & Storage lokal --}}
                            @php
                                $coverPath = $fav->book->cover;
                                $imageUrl = str_starts_with($coverPath, 'http')
                                            ? $coverPath
                                            : asset('storage/' . $coverPath);
                            @endphp

                            <img src="{{ $imageUrl }}"
                                 alt="{{ $fav->book->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">

                            {{-- Tombol Hapus Cepat (Overlay) --}}
                            <form action="{{ route('favorites.destroy', $fav->id) }}" method="POST" class="absolute top-3 right-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-white/90 backdrop-blur text-red-500 p-2 rounded-full shadow-lg hover:bg-red-500 hover:text-white transition" onclick="return confirm('Hapus buku ini dari favorit?')">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>

                        {{-- Content Section --}}
                        <div class="p-5">
                            <span class="text-[10px] font-bold text-blue-600 uppercase tracking-widest block mb-1">
                                {{ $fav->book->category->category_name ?? 'BUKU' }}
                            </span>
                            <h3 class="font-bold text-slate-800 truncate mb-1" title="{{ $fav->book->title }}">
                                {{ $fav->book->title }}
                            </h3>
                            <p class="text-xs text-slate-500 mb-4 mt-1">By {{ $fav->book->author }}</p>

                            <a href="{{ route('books.detail', $fav->book->id) }}"
                               class="block w-full text-center bg-slate-50 text-slate-700 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-600 hover:text-white transition duration-200">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
