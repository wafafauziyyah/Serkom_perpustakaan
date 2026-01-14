@extends('layouts.app')

@section('content')
<div class="bg-slate-900 h-screen text-white flex flex-col overflow-hidden">
    {{-- Top Bar --}}
    <div class="h-16 bg-slate-800 border-b border-slate-700 flex items-center justify-between px-6 shrink-0 z-50">
        <div class="flex items-center gap-4">
            <a href="{{ route('pinjaman.index') }}" class="text-slate-400 hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="font-bold text-sm md:text-base line-clamp-1">{{ $book->title }}</h1>
                <p class="text-xs text-slate-400">{{ $book->author }}</p>
            </div>
        </div>
    </div>

    {{-- PDF Viewer Area --}}
    <div class="flex-1 bg-slate-900">
        @if($book->file_buku)
            {{-- Menggunakan iframe untuk menampilkan PDF secara native --}}
            <iframe
                src="{{ asset('storage/' . $book->file_buku) }}#toolbar=0"
                class="w-full h-full border-none"
                allow="fullscreen">
            </iframe>
        @else
            <div class="flex items-center justify-center h-full text-slate-500">
                <p>Maaf, file PDF belum tersedia untuk buku ini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
