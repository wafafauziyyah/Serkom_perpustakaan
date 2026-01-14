@extends('layouts.app')

@section('content')
    @php
        $contact_info = [
            'address' => 'Jl. Pendidikan No. 45, Kompleks Perpustakaan, Jakarta Selatan, 12345',
            'email' => 'halo@mylibrary.id',
            'phone' => '+62 812 3456 7890',
            'hours' => 'Senin - Jumat: 08.00 - 17.00 WIB',
        ];
        $success_sent = false;
        if (request()->isMethod('post')) {
            $success_sent = true;
        }
    @endphp

    <div class="bg-gray-50 min-h-screen font-sans text-slate-800">

        {{-- Hero Header --}}
        <section class="bg-blue-600 py-16 lg:py-24 text-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                    <path d="M0 100 C 20 0 50 0 100 100 Z" fill="currentColor"></path>
                </svg>
            </div>
            <div class="container mx-auto px-6 text-center relative z-10">
                <h1 class="text-4xl lg:text-5xl font-extrabold mb-4 tracking-tight">Hubungi Kami</h1>
                <p class="text-blue-100 max-w-xl mx-auto text-lg leading-relaxed">
                    Punya pertanyaan tentang peminjaman atau koleksi buku? Kami siap membantu Anda setiap hari kerja.
                </p>
            </div>
        </section>

        {{-- Main Content --}}
        <div class="container mx-auto px-4 lg:px-8 -mt-16 pb-20 relative z-20">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Sidebar Kontak --}}
                <div class="space-y-6">
                    {{-- Info Card --}}
                    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
                        <h2 class="text-xl font-bold mb-6 text-gray-900 border-b pb-4">Informasi Kontak</h2>
                        <div class="space-y-6">

                            {{-- Item Kontak --}}
                            <div class="flex items-start gap-4 group">
                                <div
                                    class="bg-blue-50 p-3 rounded-xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Alamat</p>
                                    <p class="text-gray-700 font-medium text-sm leading-relaxed">
                                        {{ $contact_info['address'] }}</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 group">
                                <div
                                    class="bg-blue-50 p-3 rounded-xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Email</p>
                                    <a href="mailto:{{ $contact_info['email'] }}"
                                        class="text-blue-600 font-medium text-sm hover:underline">{{ $contact_info['email'] }}</a>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 group">
                                <div
                                    class="bg-blue-50 p-3 rounded-xl text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Telepon</p>
                                    <p class="text-gray-700 font-medium text-sm">{{ $contact_info['phone'] }}</p>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- Jam Layanan --}}
                    <div class="bg-slate-900 p-8 rounded-2xl text-white shadow-xl">
                        <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Jam Layanan
                        </h3>
                        <p class="text-slate-300 text-sm mb-6 pb-6 border-b border-slate-700">{{ $contact_info['hours'] }}
                        </p>

                        <div class="flex gap-3">
                            <a href="#"
                                class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all duration-300 text-slate-400">
                                <span class="sr-only">Facebook</span>
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"></path>
                                </svg>
                            </a>
                            <a href="#"
                                class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center hover:bg-sky-500 hover:text-white transition-all duration-300 text-slate-400">
                                <span class="sr-only">Twitter</span>
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z">
                                    </path>
                                </svg>
                            </a>
                            <a href="#"
                                class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center hover:bg-pink-600 hover:text-white transition-all duration-300 text-slate-400">
                                <span class="sr-only">Instagram</span>
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Form Kirim Pesan --}}
                <div class="lg:col-span-2">
                    <div class="bg-white p-8 lg:p-12 rounded-2xl shadow-xl border border-gray-100 h-full">
                        <h2 class="text-2xl font-bold mb-8 text-gray-900 flex items-center gap-3">
                            <span class="w-1 h-8 bg-blue-600 rounded-full"></span>
                            Kirim Pesan
                        </h2>

                        @if ($success_sent)
                            <div class="mb-8 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 rounded-r-lg flex items-center gap-3 shadow-sm"
                                role="alert">
                                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <div>
                                    <p class="font-bold">Berhasil!</p>
                                    <p class="text-sm">Pesan Anda telah terkirim. Kami akan segera merespons.</p>
                                </div>
                            </div>
                        @endif

                        <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                            @csrf
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-600">Nama Lengkap</label>
                                <input type="text" name="name" required placeholder="John Doe"
                                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-200">
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-gray-600">Alamat Email</label>
                                <input type="email" name="email" required placeholder="nama@email.com"
                                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-200">
                            </div>

                            <div class="md:col-span-2 space-y-2">
                                <label class="text-sm font-bold text-gray-600">Subjek</label>
                                <input type="text" name="subject" required placeholder="Topik pertanyaan..."
                                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-200">
                            </div>

                            <div class="md:col-span-2 space-y-2">
                                <label class="text-sm font-bold text-gray-600">Pesan</label>
                                <textarea name="message" rows="6" required placeholder="Tuliskan detail pertanyaan Anda di sini..."
                                    class="w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all duration-200 resize-none"></textarea>
                            </div>

                            <div class="md:col-span-2 pt-2">
                                <button type="submit"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1 active:translate-y-0 active:shadow-md flex justify-center items-center gap-2">
                                    <span>Kirim Pesan Sekarang</span>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

            {{-- Map Section --}}
            <div
                class="mt-16 rounded-3xl overflow-hidden shadow-2xl h-80 lg:h-96 bg-gray-200 relative group border-4 border-white">
                {{-- Background Image Dummy --}}
                <div
                    class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80')] bg-cover bg-center grayscale group-hover:grayscale-0 transition-all duration-700 opacity-50">
                </div>

                <div
                    class="absolute inset-0 flex items-center justify-center bg-black/10 group-hover:bg-transparent transition duration-500">
                    <div
                        class="text-center bg-white/90 backdrop-blur-md p-8 rounded-2xl shadow-xl max-w-sm transform group-hover:scale-105 transition duration-500">
                        <div
                            class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 text-white shadow-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <p class="text-gray-900 font-extrabold uppercase tracking-widest text-sm mb-1">Lokasi Kami</p>

                        {{-- Menampilkan alamat singkat --}}
                        <p class="text-gray-500 text-xs mb-4">Jl. Pendidikan No. 45, Jakarta Selatan</p>

                        {{-- LOGIKA LINK GOOGLE MAPS --}}
                        {{-- 'urlencode' digunakan agar spasi diubah menjadi format URL yang benar --}}
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($contact_info['address']) }}"
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center text-blue-600 font-bold text-sm hover:underline">
                            Buka di Google Maps
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
