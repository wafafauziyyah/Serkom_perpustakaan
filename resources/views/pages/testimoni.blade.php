@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 min-h-screen font-sans text-slate-800">

        {{-- Hero Section --}}
        <section class="bg-blue-600 py-16 lg:py-24 text-white relative overflow-hidden">
            {{-- Background Decoration --}}
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-white/10 blur-3xl"></div>

            <div class="container mx-auto px-6 text-center relative z-10">
                <h1 class="text-4xl lg:text-5xl font-extrabold mb-6 tracking-tight">Apa Kata Mereka?</h1>
                <p class="text-blue-100 text-lg lg:text-xl max-w-2xl mx-auto leading-relaxed">
                    Dengarkan pengalaman langsung dari para pembaca setia kami yang telah menemukan inspirasi melalui
                    koleksi buku kami.
                </p>
            </div>
        </section>

        {{-- Statistics Section --}}
        <section class="relative -mt-16 px-4 lg:px-6 mb-20 z-20">
            <div class="container mx-auto max-w-5xl">
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-8 lg:p-10">
                    <div
                        class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-gray-100">
                        <div class="py-2 md:py-0">
                            <p class="text-4xl font-extrabold text-blue-600 mb-1">1,200+</p>
                            <p class="text-gray-500 font-bold uppercase tracking-wider text-xs">Total Review</p>
                        </div>
                        <div class="py-2 md:py-0">
                            <p class="text-4xl font-extrabold text-blue-600 mb-1">4.8/5</p>
                            <p class="text-gray-500 font-bold uppercase tracking-wider text-xs">Rating Rata-rata</p>
                        </div>
                        <div class="py-2 md:py-0">
                            <p class="text-4xl font-extrabold text-blue-600 mb-1">99%</p>
                            <p class="text-gray-500 font-bold uppercase tracking-wider text-xs">Kepuasan User</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Testimonials Grid --}}
        <section class="container mx-auto px-4 lg:px-6 mb-24">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8 max-w-6xl mx-auto">

                {{-- Card 1 --}}
                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col h-full">
                    <div class="flex-grow">
                        <div class="flex text-yellow-400 mb-6 gap-1">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                        </div>
                        <blockquote class="text-gray-600 text-lg leading-relaxed mb-8 italic">
                            "Koleksi bukunya sangat lengkap! Saya menemukan banyak referensi untuk skripsi saya di sini.
                            Proses peminjamannya juga sangat mudah dan cepat."
                        </blockquote>
                    </div>

                    <div class="flex items-center gap-4 pt-6 border-t border-gray-50">
                        <img src="https://i.pravatar.cc/150?u=budi" alt="User"
                            class="w-12 h-12 rounded-full border-2 border-blue-50">
                        <div>
                            <h4 class="font-bold text-gray-900 text-base">Budi Santoso</h4>
                            <p class="text-sm text-gray-500 font-medium">Mahasiswa Teknik</p>
                        </div>
                        <div class="ml-auto">
                            <span class="text-xs font-semibold text-gray-400 bg-gray-50 px-3 py-1 rounded-full">2 hari
                                lalu</span>
                        </div>
                    </div>
                </div>

                {{-- Card 2 --}}
                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col h-full">
                    <div class="flex-grow">
                        <div class="flex text-yellow-400 mb-6 gap-1">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                        </div>
                        <blockquote class="text-gray-600 text-lg leading-relaxed mb-8 italic">
                            "Anak-anak saya jadi suka membaca karena banyak buku cerita bergambar yang menarik. Website-nya
                            juga ramah pengguna, bahkan untuk saya yang gaptek."
                        </blockquote>
                    </div>

                    <div class="flex items-center gap-4 pt-6 border-t border-gray-50">
                        <img src="https://i.pravatar.cc/150?u=siti" alt="User"
                            class="w-12 h-12 rounded-full border-2 border-blue-50">
                        <div>
                            <h4 class="font-bold text-gray-900 text-base">Siti Aminah</h4>
                            <p class="text-sm text-gray-500 font-medium">Ibu Rumah Tangga</p>
                        </div>
                        <div class="ml-auto">
                            <span class="text-xs font-semibold text-gray-400 bg-gray-50 px-3 py-1 rounded-full">1 minggu
                                lalu</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- CTA Section --}}
        <section class="container mx-auto px-4 lg:px-6 pb-24">
            <div
                class="bg-slate-900 rounded-[2.5rem] p-10 lg:p-16 text-white text-center shadow-2xl relative overflow-hidden max-w-5xl mx-auto">

                {{-- Decorative Blobs --}}
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-600 rounded-full blur-[80px] opacity-40"></div>
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-purple-600 rounded-full blur-[80px] opacity-40"></div>

                <div class="relative z-10">
                    <h2 class="text-3xl lg:text-4xl font-bold mb-6 tracking-tight">Siap Menemukan Buku Favorit Anda?</h2>
                    <p class="text-slate-400 mb-10 text-lg">Bergabunglah dengan ribuan pembaca lainnya sekarang juga.</p>

                    <div class="flex flex-col sm:flex-row justify-center gap-4">

                        {{-- LOGIKA: Tombol ini HANYA muncul jika user BELUM login (Tamu) --}}
                        {{-- Kalau sudah login, tombol ini otomatis hilang --}}
                        @guest
                            <a href="{{ route('register') }}"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3.5 rounded-full font-bold transition-all shadow-lg hover:shadow-blue-500/30 transform hover:-translate-y-1">
                                Daftar Sekarang
                            </a>
                        @endguest

                        {{-- Tombol Lihat Katalog (Selalu Muncul untuk siapa saja) --}}
                        <a href="{{ route('books') }}"
                            class="bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/10 text-white px-8 py-3.5 rounded-full font-bold transition-all">
                            Lihat Katalog
                        </a>

                    </div>

                    <p class="mt-12 text-slate-500 text-xs uppercase tracking-widest font-semibold">
                        &copy; 2024 MyLibrary. Verified Reviews.
                    </p>
                </div>
            </div>
        </section>

    </div>
@endsection
