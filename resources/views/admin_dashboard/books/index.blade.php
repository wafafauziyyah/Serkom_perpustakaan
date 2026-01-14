@extends('admin_dashboard.layouts.admin')

@section('title', 'Data Buku')
@section('header', 'Manajemen Buku')

@section('content')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- HEADER KONTEN: PENCARIAN & TOMBOL TAMBAH --}}
        <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">

            {{-- 1. Form Pencarian --}}
            <form action="{{ route('admin.books.index') }}" method="GET" class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Cari judul atau penulis...">
            </form>

            {{-- 2. Tombol Tambah Buku --}}
            <a href="{{ route('admin.books.create') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center transition shadow-lg shadow-blue-500/30">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah Buku
            </a>

        </div>

        {{-- TABEL DATA --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                    <tr>
                        <th class="px-6 py-4">#</th>
                        <th class="px-6 py-4">Cover</th>
                        <th class="px-6 py-4">Judul Buku</th>
                        <th class="px-6 py-4">Penulis</th>
                        <th class="px-6 py-4 w-64">Sinopsis</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Stok</th>
                        {{-- Header Kolom Digital Baru --}}
                        <th class="px-6 py-4 text-center">Digital</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                        <tr class="bg-white border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                {{ $loop->iteration + ($books->currentPage() - 1) * $books->perPage() }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="w-10 h-14 bg-gray-200 rounded overflow-hidden shadow-sm">
                                    @if ($book->cover)
                                        @if (str_starts_with($book->cover, 'http'))
                                            <img src="{{ $book->cover }}" class="w-full h-full object-cover" alt="Cover">
                                        @else
                                            <img src="{{ asset('storage/' . $book->cover) }}" class="w-full h-full object-cover" alt="Cover">
                                        @endif
                                    @else
                                        <img src="https://via.placeholder.com/40x60?text=No+Img" class="w-full h-full object-cover">
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900 line-clamp-2 max-w-xs" title="{{ $book->title }}">
                                {{ $book->title }}
                            </td>
                            <td class="px-6 py-4">{{ $book->author }}</td>

                            <td class="px-6 py-4">
                                <p class="text-xs text-gray-500 line-clamp-2 max-w-xs" title="{{ $book->sinopsis }}">
                                    {{ $book->sinopsis ?? '-' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $colors = [
                                        'bg-blue-100 text-blue-800',
                                        'bg-emerald-100 text-emerald-800',
                                        'bg-purple-100 text-purple-800',
                                        'bg-amber-100 text-amber-800',
                                        'bg-rose-100 text-rose-800',
                                        'bg-indigo-100 text-indigo-800',
                                        'bg-cyan-100 text-cyan-800',
                                        'bg-fuchsia-100 text-fuchsia-800',
                                    ];
                                    $catId = $book->category->id ?? 0;
                                    $selectedColor = $colors[$catId % count($colors)];
                                @endphp

                                <span class="{{ $selectedColor }} text-xs font-semibold px-2.5 py-0.5 rounded border border-opacity-20 border-gray-400 whitespace-nowrap">
                                    {{ $book->category->category_name ?? 'Umum' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 font-bold text-gray-700">
                                {{ $book->available_copies ?? '0' }}
                            </td>

                            {{-- KOLOM DIGITAL: Menampilkan Ekstensi File --}}
                            <td class="px-6 py-4 text-center">
                                @if($book->file_buku)
                                    <div class="flex flex-col items-center group">
                                        <span class="px-2 py-1 text-[9px] font-black bg-indigo-50 text-indigo-600 rounded-md border border-indigo-100 uppercase tracking-tighter">
                                            {{ pathinfo($book->file_buku, PATHINFO_EXTENSION) }}
                                        </span>
                                        <span class="text-[8px] text-gray-400 mt-1 uppercase font-black tracking-widest">Tersedia</span>
                                    </div>
                                @else
                                    <span class="text-gray-300 font-bold">—</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.books.edit', $book->id) }}"
                                        class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition"
                                        title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </a>

                                    <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                            title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <div class="bg-gray-100 p-3 rounded-full mb-3">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                            </path>
                                        </svg>
                                    </div>
                                    <p class="font-medium">Belum ada data buku.</p>
                                    <p class="text-xs mt-1">Silakan tambah buku baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination Links --}}
        <div class="p-4 border-t border-gray-100 bg-gray-50 flex items-center justify-between">
            <span class="text-xs text-gray-500">
                Menampilkan {{ $books->firstItem() ?? 0 }} - {{ $books->lastItem() ?? 0 }} dari {{ $books->total() }} data
            </span>
            <div>
                {{ $books->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
