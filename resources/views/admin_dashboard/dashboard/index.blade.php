@extends('admin_dashboard.layouts.admin')

@section('title', 'Dashboard Overview')
@section('header', 'Dashboard')

@section('content')
    <div class="space-y-6">

        {{-- 1. STATS CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            {{-- Total Buku --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center transition hover:shadow-md">
                <div class="p-3 rounded-full bg-blue-50 text-blue-600 mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Buku</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ number_format($totalBuku) }}</h3>
                </div>
            </div>

            {{-- Anggota Aktif --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center transition hover:shadow-md">
                <div class="p-3 rounded-full bg-emerald-50 text-emerald-600 mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Anggota Aktif</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ number_format($anggotaAktif) }}</h3>
                </div>
            </div>

            {{-- Sedang Dipinjam --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center transition hover:shadow-md">
                <div class="p-3 rounded-full bg-orange-50 text-orange-600 mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-medium">Sedang Dipinjam</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $sedangDipinjam }}</h3>
                </div>
            </div>

            {{-- Denda Belum Lunas (DISESUAIKAN) --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-center transition hover:shadow-md">
                <div class="p-3 rounded-full bg-red-50 text-red-600 mr-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest leading-tight">Denda Belum Lunas</p>
                    <div class="flex items-baseline">
                        <span class="text-red-600 font-extrabold text-sm mr-0.5">Rp</span>
                        <h3 class="text-xl font-black text-red-600 tracking-tight leading-none">
                            {{ number_format(abs($totalDenda), 0, ',', '.') }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. GRID KONTEN --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Tabel Peminjaman Terakhir --}}
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="font-bold text-gray-800">Peminjaman Terakhir</h3>
                    <a href="{{ route('admin.pinjaman.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat Semua &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">Member</th>
                                <th class="px-6 py-3">Buku</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($peminjamanTerakhir as $pinjam)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $pinjam->user->nama_lengkap }}</td>
                                    <td class="px-6 py-4">{{ $pinjam->book->title }}</td>
                                    <td class="px-6 py-4 text-xs">{{ $pinjam->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-4 text-center">
                                        @if ($pinjam->status == 'dipinjam')
                                            <span class="px-2 py-1 text-[10px] font-bold bg-blue-50 text-blue-600 rounded-full uppercase">Dipinjam</span>
                                        @elseif($pinjam->status == 'telat')
                                            <span class="px-2 py-1 text-[10px] font-bold bg-red-50 text-red-600 rounded-full uppercase">Terlambat</span>
                                        @else
                                            <span class="px-2 py-1 text-[10px] font-bold bg-gray-50 text-gray-500 rounded-full uppercase">{{ $pinjam->status }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada peminjaman terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="space-y-6">
                {{-- Quick Actions --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Aksi Cepat</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('admin.books.create') }}" class="flex flex-col items-center justify-center p-4 bg-gray-50 hover:bg-blue-50 border border-gray-200 rounded-xl transition group">
                            <div class="p-2 bg-blue-100 rounded-full text-blue-600 mb-2 group-hover:bg-blue-600 group-hover:text-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                            <span class="text-xs font-medium text-gray-600 group-hover:text-blue-700">Tambah Buku</span>
                        </a>
                        <a href="{{ route('admin.pinjaman.index') }}" class="flex flex-col items-center justify-center p-4 bg-gray-50 hover:bg-emerald-50 border border-gray-200 rounded-xl transition group">
                            <div class="p-2 bg-emerald-100 rounded-full text-emerald-600 mb-2 group-hover:bg-emerald-600 group-hover:text-white transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            </div>
                            <span class="text-xs font-medium text-gray-600 group-hover:text-emerald-700">Catat Pinjam</span>
                        </a>
                    </div>
                </div>

                {{-- Stok Menipis --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center text-sm">
                        <svg class="w-4 h-4 text-amber-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Stok Buku Menipis
                    </h3>
                    <div class="space-y-3">
                        @forelse($stokMenipis as $book)
                            <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-10 bg-gray-200 rounded overflow-hidden flex-shrink-0">
                                        @if ($book->cover && str_starts_with($book->cover, 'http'))
                                            <img src="{{ $book->cover }}" class="w-full h-full object-cover">
                                        @elseif($book->cover)
                                            <img src="{{ asset('storage/' . $book->cover) }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="text-xs">
                                        <p class="font-medium text-gray-800 line-clamp-1">{{ $book->title }}</p>
                                        <p class="text-gray-500 line-clamp-1">{{ $book->author }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded">Sisa: {{ $book->available_copies }}</span>
                            </div>
                        @empty
                            <div class="text-center text-xs text-gray-500 py-4">Stok buku aman.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
