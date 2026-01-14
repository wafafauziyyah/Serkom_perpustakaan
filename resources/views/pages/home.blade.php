@extends('layouts.app')

@section('content')
    {{-- 1. Setup Data Dummy --}}
    @php
        $data = [
            'title_prefix' => 'Buat dirimu pintar',
            'title_suffix' => 'dengan membaca buku',
            'quote' => 'The more that you read, the more things you will know. The more that you learn, the more places you\'ll go.',
            'author' => '- Dr. Seuss',
            'placeholder' => 'Cari ISBN, Judul Buku, atau Penulis...',
            'image' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80',
            'stats' => [
                ['count' => '10k+', 'label' => 'Buku'],
                ['count' => '500+', 'label' => 'Penulis'],
                ['count' => '24/7', 'label' => 'Akses'],
            ]
        ];
    @endphp

    {{-- 2. Hero Section --}}
    <section class="relative bg-slate-900 py-20 lg:py-28 overflow-hidden min-h-[90vh] flex items-center">

        {{-- Background Decorations --}}
        <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-blue-600/20 blur-[128px]"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-purple-600/20 blur-[128px]"></div>
        </div>

        <div class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">

                {{-- Kolom Kiri: Konten Teks --}}
                <div class="text-center lg:text-left space-y-8">

                    {{-- Judul Utama --}}
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight">
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400">
                            {{ $data['title_prefix'] }}
                        </span>
                        <br>
                        {{ $data['title_suffix'] }}
                    </h1>

                    {{-- Quote --}}
                    <div class="max-w-xl mx-auto lg:mx-0">
                        <p class="text-lg text-slate-300 italic font-light leading-relaxed">"{{ $data['quote'] }}"</p>
                        <p class="text-sm text-slate-400 font-semibold mt-2">{{ $data['author'] }}</p>
                    </div>

                    {{-- Search Form --}}
                    <div class="relative max-w-lg mx-auto lg:mx-0 group">
                        <form action="#" class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-slate-400 group-focus-within:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text"
                                class="w-full pl-12 pr-32 py-4 bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white/10 transition-all shadow-xl"
                                placeholder="{{ $data['placeholder'] }}">

                            <button type="submit" class="absolute right-2 top-2 bottom-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 rounded-xl transition-all shadow-lg hover:shadow-blue-500/25 active:scale-95">
                                Cari
                            </button>
                        </form>
                    </div>

                    {{-- Statistik --}}
                    <div class="flex flex-wrap justify-center lg:justify-start gap-8 lg:gap-12 pt-4 border-t border-white/10">
                        @foreach($data['stats'] as $stat)
                            <div class="text-center lg:text-left">
                                <p class="text-3xl font-bold text-white mb-1">{{ $stat['count'] }}</p>
                                <p class="text-sm text-slate-400 font-medium uppercase tracking-wider">{{ $stat['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Kolom Kanan: Gambar Hero --}}
                <div class="relative lg:h-full flex justify-center lg:justify-end items-center">
                    <div class="relative w-full max-w-md aspect-[4/5] lg:aspect-square">

                        {{-- Hiasan Garis Belakang --}}
                        <div class="absolute -top-6 -right-6 w-full h-full border-2 border-dashed border-white/10 rounded-[2rem] z-0 hidden md:block"></div>

                        {{-- Gambar Utama --}}
                        <div class="relative h-full w-full rounded-[2rem] overflow-hidden shadow-2xl shadow-blue-900/20 group">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60 z-10"></div>
                            <img src="{{ $data['image'] }}"
                                 alt="Library Hero"
                                 class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700 ease-out">
                        </div>

                        {{-- Floating Card Status --}}
                        <div class="absolute -bottom-8 -left-8 md:bottom-8 md:-left-12 z-20 bg-white/90 backdrop-blur-xl border border-white/20 p-4 md:p-5 rounded-2xl shadow-xl flex items-center gap-4 animate-fade-in-up">
                            <div class="bg-blue-100 p-3 rounded-xl">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 font-bold uppercase tracking-wide">Status Member</p>
                                <p class="text-slate-900 font-bold text-lg">Aktif & Gratis</p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
