@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen font-sans text-slate-800">

    {{-- 1. Hero Section --}}
    <section class="relative bg-gradient-to-br from-blue-700 to-blue-900 py-20 lg:py-32 overflow-hidden text-white">
        {{-- Background Pattern --}}
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>

        {{-- Decorative Shapes --}}
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-blue-500/30 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-purple-500/20 blur-3xl"></div>

        <div class="container mx-auto px-6 relative z-10 text-center">
            <span class="inline-block py-1 px-3 rounded-full bg-blue-800/50 border border-blue-600 text-sm font-semibold tracking-wide mb-6">Since 2024</span>
            <h1 class="text-4xl lg:text-6xl font-extrabold mb-6 tracking-tight leading-tight">
                Membangun Jendela Dunia <br> Melalui Literasi
            </h1>
            <p class="text-blue-100 text-lg lg:text-xl max-w-3xl mx-auto leading-relaxed font-light">
                MyLibrary hadir sebagai solusi perpustakaan digital modern yang menghubungkan ribuan pembaca dengan koleksi buku terbaik dari seluruh penjuru dunia.
            </p>
        </div>
    </section>

    {{-- 2. Visi & Misi Section --}}
    <section class="py-20 lg:py-28">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                {{-- Image Side --}}
                <div class="relative group">
                    <div class="absolute -top-4 -left-4 w-full h-full bg-blue-100 rounded-[2.5rem] transform group-hover:rotate-2 transition-transform duration-500"></div>
                    <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&q=80&w=800"
                         alt="Library Atmosphere"
                         class="relative z-10 rounded-[2.5rem] shadow-2xl object-cover w-full h-[500px] transform transition duration-500 group-hover:-translate-y-2">
                </div>

                {{-- Text Side --}}
                <div class="space-y-10">
                    <div>
                        <div class="flex items-center gap-3 mb-4">
                            <span class="w-10 h-1 bg-blue-600 rounded-full"></span>
                            <h2 class="text-3xl font-bold text-slate-900">Visi Kami</h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-lg">
                            Menjadi pusat literasi digital terdepan di Indonesia yang inklusif, inovatif, dan mampu menginspirasi perubahan positif melalui pengetahuan tanpa batas.
                        </p>
                    </div>

                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-10 h-1 bg-blue-600 rounded-full"></span>
                            <h2 class="text-3xl font-bold text-slate-900">Misi Kami</h2>
                        </div>
                        <ul class="space-y-6">
                            @foreach([
                                'Menyediakan akses mudah dan cepat ke ribuan koleksi buku fisik dan digital.',
                                'Mendorong minat baca masyarakat melalui fitur komunitas dan teknologi cerdas.',
                                'Membangun ekosistem perpustakaan yang ramah bagi segala usia dan latar belakang.'
                            ] as $index => $misi)
                            <li class="flex gap-5 items-start p-4 rounded-xl bg-white border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-bold shadow-lg shadow-blue-600/30">
                                    {{ $index + 1 }}
                                </div>
                                <p class="text-slate-600 font-medium">{{ $misi }}</p>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Statistics Section (Dark) --}}
    <section class="bg-slate-900 py-20 text-white relative">
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center divide-slate-800 lg:divide-x">
                <div class="p-4">
                    <p class="text-4xl lg:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400 mb-2">15K+</p>
                    <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Koleksi Buku</p>
                </div>
                <div class="p-4">
                    <p class="text-4xl lg:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400 mb-2">5K+</p>
                    <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Anggota Aktif</p>
                </div>
                <div class="p-4">
                    <p class="text-4xl lg:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400 mb-2">20+</p>
                    <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Mitra Penerbit</p>
                </div>
                <div class="p-4">
                    <p class="text-4xl lg:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400 mb-2">100+</p>
                    <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Event Selesai</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Team Section --}}
    <section class="py-20 lg:py-28 bg-white">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-blue-600 font-bold uppercase tracking-wider text-sm">People</span>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-slate-900 mt-2 mb-4">Tim di Balik Layar</h2>
                <p class="text-slate-500 text-lg">Kumpulan individu yang berdedikasi untuk memajukan dunia literasi melalui teknologi.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
                {{-- Team Member 1 --}}
                <div class="group bg-gray-50 rounded-3xl p-6 hover:bg-white hover:shadow-xl transition-all duration-300 border border-transparent hover:border-gray-100">
                    <div class="relative overflow-hidden rounded-2xl mb-6 aspect-square">
                        <img src="https://i.pravatar.cc/400?u=1" alt="CEO" class="w-full h-full object-cover transition duration-500 group-hover:scale-110 grayscale group-hover:grayscale-0">
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Aris Setiawan</h3>
                    <p class="text-blue-600 font-semibold text-sm mb-3">Founder & CEO</p>
                    <p class="text-slate-500 text-sm leading-relaxed">"Pecinta buku fiksi yang ingin membuat perpustakaan semudah memesan kopi."</p>
                </div>

                {{-- Team Member 2 --}}
                <div class="group bg-gray-50 rounded-3xl p-6 hover:bg-white hover:shadow-xl transition-all duration-300 border border-transparent hover:border-gray-100">
                    <div class="relative overflow-hidden rounded-2xl mb-6 aspect-square">
                        <img src="https://i.pravatar.cc/400?u=2" alt="CTO" class="w-full h-full object-cover transition duration-500 group-hover:scale-110 grayscale group-hover:grayscale-0">
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Linda Wijaya</h3>
                    <p class="text-blue-600 font-semibold text-sm mb-3">Head of Tech</p>
                    <p class="text-slate-500 text-sm leading-relaxed">"Mengintegrasikan sistem automasi perpustakaan tercanggih di kelasnya."</p>
                </div>

                {{-- Team Member 3 --}}
                <div class="group bg-gray-50 rounded-3xl p-6 hover:bg-white hover:shadow-xl transition-all duration-300 border border-transparent hover:border-gray-100">
                    <div class="relative overflow-hidden rounded-2xl mb-6 aspect-square">
                        <img src="https://i.pravatar.cc/400?u=3" alt="Librarian" class="w-full h-full object-cover transition duration-500 group-hover:scale-110 grayscale group-hover:grayscale-0">
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">Bagus Pratama</h3>
                    <p class="text-blue-600 font-semibold text-sm mb-3">Chief Librarian</p>
                    <p class="text-slate-500 text-sm leading-relaxed">"Berpengalaman lebih dari 10 tahun dalam kurasi koleksi buku internasional."</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. CTA Section --}}
    <section class="container mx-auto px-6 pb-24">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-[3rem] p-10 lg:p-20 text-center text-white shadow-2xl relative overflow-hidden">
            {{-- Decoration --}}
            <div class="absolute top-0 left-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>

            <div class="relative z-10">
                <h2 class="text-3xl lg:text-5xl font-bold mb-6 tracking-tight">Jadilah Bagian dari Perjalanan Kami</h2>
                <p class="text-blue-100 mb-10 max-w-xl mx-auto text-lg">Kami selalu mencari rekan kolaborasi, relawan, dan tentu saja, pembaca setia baru.</p>

                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="#" class="inline-block bg-white text-blue-700 px-10 py-4 rounded-full font-bold shadow-lg hover:shadow-xl hover:bg-gray-100 transition transform hover:-translate-y-1">
                        Hubungi Kami
                    </a>
                    <a href="#" class="inline-block border border-white/30 bg-white/10 text-white px-10 py-4 rounded-full font-bold hover:bg-white/20 transition backdrop-blur-sm">
                        Lihat Karir
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
