<nav class="bg-slate-900/95 backdrop-blur-md text-white shadow-xl sticky top-0 z-50 border-b border-white/10"
    x-data="{ open: false, profileOpen: false }">

    <div class="container mx-auto px-4 lg:px-8 py-4 flex justify-between items-center">

        {{-- 1. LOGO BRAND (KIRI) --}}
        <a href="/" class="flex items-center gap-2 group shrink-0">
            <div class="p-2 bg-slate-800 rounded-lg group-hover:bg-slate-700 transition">
                <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                    </path>
                </svg>
            </div>
            <span class="text-xl font-extrabold tracking-tight hidden sm:block">My<span
                    class="text-blue-500">Library</span></span>
        </a>

        {{-- 2. DESKTOP MENU (TENGAH) --}}
        <div class="hidden md:flex items-center space-x-8 text-sm font-medium">
            <a href="{{ route('home') }}"
                class="transition-colors duration-300 {{ request()->routeIs('home') ? 'text-blue-400' : 'text-slate-300 hover:text-white' }}">Home</a>
            <a href="{{ route('books') }}"
                class="{{ request()->routeIs('books*') ? 'text-blue-400' : 'text-slate-300 hover:text-white' }}">
                Buku
            </a>
            <a href="{{ route('testimoni') }}"
                class="transition-colors duration-300 {{ request()->routeIs('testimoni') ? 'text-blue-400' : 'text-slate-300 hover:text-white' }}">Testimoni</a>
            <a href="{{ route('kontak') }}"
                class="transition-colors duration-300 {{ request()->routeIs('kontak') ? 'text-blue-400' : 'text-slate-300 hover:text-white' }}">Kontak</a>
        </div>

        {{-- 3. RIGHT SECTION (MEMBER AREA) --}}
        <div class="hidden md:flex items-center gap-5">

            {{-- MENU KHUSUS ANGGOTA --}}
            @auth
                @if (Auth::user()->role === 'anggota')
                    <div class="flex items-center gap-4 mr-2">

                        {{-- A. ICON PINJAMAN --}}
                        <a href="{{ route('pinjaman.index') }}"
                            class="relative group transition transform hover:scale-105 {{ request()->routeIs('pinjaman.*') ? 'text-blue-400' : 'text-slate-300 hover:text-white' }}"
                            title="Riwayat Peminjaman">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                </path>
                            </svg>
                            <span
                                class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 text-[10px] bg-slate-800 text-white px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition duration-200 pointer-events-none whitespace-nowrap">
                                Peminjaman
                            </span>
                        </a>

                        {{-- B. ICON FAVORITE (BARU DITAMBAHKAN DI SINI) --}}
                        <a href="{{ route('favorites.index') }}"
                            class="relative group transition transform hover:scale-105 {{ request()->routeIs('favorites.index') ? 'text-pink-500' : 'text-slate-300 hover:text-pink-500' }}"
                            title="Buku Favorit">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                </path>
                            </svg>
                            <span
                                class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 text-[10px] bg-slate-800 text-white px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition duration-200 pointer-events-none whitespace-nowrap">
                                Favorit
                            </span>
                        </a>

                        {{-- C. ICON CART --}}
                        <a href="{{ route('cart.index') }}"
                            class="relative group transition transform hover:scale-105 {{ request()->routeIs('cart.index') ? 'text-blue-400' : 'text-slate-300 hover:text-white' }}"
                            title="Keranjang Buku">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            {{-- Badge Logic (Jika ada $cart_count) --}}
                            @if (isset($cart_count) && $cart_count > 0)
                                <span
                                    class="absolute -top-1.5 -right-1.5 flex h-4 w-4 items-center justify-center rounded-full bg-red-600 text-[10px] text-white font-bold ring-2 ring-slate-900">
                                    {{ $cart_count }}
                                </span>
                            @endif
                        </a>
                    </div>
                    <div class="h-6 w-px bg-slate-700"></div>
                @endif
            @endauth

            {{-- AUTH BUTTONS / PROFILE --}}
            @guest
                <a href="{{ route('login.index') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-full font-semibold shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5">
                    Login
                </a>
            @else
                <div class="relative" x-data="{ profileOpen: false }">
                    <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false"
                        class="flex items-center gap-3 focus:outline-none hover:bg-white/5 py-1 px-2 rounded-full transition border border-transparent hover:border-white/10">
                        <div class="text-right hidden lg:block leading-tight">
                            <p class="text-sm font-bold text-white">{{ Auth::user()->nama_lengkap }}</p>
                            <p class="text-[10px] text-slate-400 uppercase tracking-wider">{{ Auth::user()->role }}</p>
                        </div>
                        <div
                            class="w-9 h-9 rounded-full bg-linear-to-tr from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold shadow-md ring-2 ring-slate-800">
                            {{ substr(Auth::user()->nama_lengkap ?? 'U', 0, 1) }}
                        </div>
                        <svg class="w-4 h-4 text-slate-400" :class="{ 'rotate-180': profileOpen }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    {{-- Dropdown Profile --}}
                    <div x-show="profileOpen" x-cloak x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-2xl py-2 border border-slate-100 z-50 overflow-hidden">

                        <div class="px-4 py-3 border-b border-slate-100 lg:hidden">
                            <p class="text-sm font-bold text-slate-800">{{ Auth::user()->nama_lengkap }}</p>
                            <p class="text-xs text-slate-500 capitalize">{{ Auth::user()->role }}</p>
                        </div>

                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Edit Profil
                        </a>

                        @if (Auth::user()->role === 'staff')
                            <a href="{{ route('admin.dashboard.index') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50 hover:text-blue-600 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                                    </path>
                                </svg>
                                Dashboard Admin
                            </a>
                        @endif

                        <div class="border-t border-slate-100 my-1"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition text-left">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endguest
        </div>

        {{-- 4. MOBILE HAMBURGER & ICONS --}}
        <div class="md:hidden flex items-center gap-4">
            @auth
                @if (Auth::user()->role === 'anggota')
                    {{-- Icon Favorite Mobile (BARU) --}}
                    <a href="{{ route('favorites.index') }}"
                        class="relative text-slate-300 hover:text-pink-500 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                            </path>
                        </svg>
                    </a>

                    {{-- Icon Cart Mobile --}}
                    <a href="{{ route('cart.index') }}" class="relative text-slate-300 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        @if (isset($cart_count) && $cart_count > 0)
                            <span
                                class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-600 text-[10px] font-bold text-white ring-2 ring-slate-900">
                                {{ $cart_count }}
                            </span>
                        @endif
                    </a>
                @endif
            @endauth

            <button @click="open = !open"
                class="text-slate-300 hover:text-white focus:outline-none p-2 rounded-lg hover:bg-white/10 transition">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!open">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7">
                    </path>
                </svg>
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="open"
                    x-cloak>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
    </div>

    {{-- 5. MOBILE MENU DROPDOWN --}}
    <div class="md:hidden absolute top-full left-0 w-full bg-slate-900 border-t border-white/10 shadow-2xl origin-top"
        x-show="open" x-cloak x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2" @click.away="open = false">

        <div class="flex flex-col p-4 space-y-1">
            <a href="{{ route('home') }}"
                class="block text-slate-300 hover:text-white hover:bg-white/10 px-4 py-3 rounded-xl transition font-medium">Home</a>
            <a href="{{ route('books') }}"
                class="block text-slate-300 hover:text-white hover:bg-white/10 px-4 py-3 rounded-xl transition font-medium">Buku</a>

            @auth
                @if (Auth::user()->role === 'anggota')
                    {{-- Keranjang Buku Mobile --}}
                    <a href="{{ route('cart.index') }}"
                        class="flex justify-between items-center px-4 py-3 rounded-xl transition font-medium {{ request()->routeIs('cart.index') ? 'text-blue-400 bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <span>Keranjang Buku</span>
                        @if (isset($cart_count) && $cart_count > 0)
                            <span
                                class="bg-red-600 text-white text-xs px-2 py-0.5 rounded-full">{{ $cart_count }}</span>
                        @endif
                    </a>

                    {{-- Favorit Buku Mobile (BARU) --}}
                    <a href="{{ route('favorites.index') }}"
                        class="flex justify-between items-center px-4 py-3 rounded-xl transition font-medium {{ request()->routeIs('favorites.index') ? 'text-blue-400 bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <span>Buku Favorit</span>
                    </a>

                    {{-- Peminjaman Mobile --}}
                    <a href="{{ route('pinjaman.index') }}"
                        class="block px-4 py-3 rounded-xl transition font-medium {{ request()->routeIs('pinjaman.*') ? 'text-blue-400 bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        Riwayat Peminjaman
                    </a>
                @endif
            @endauth

            <a href="{{ route('testimoni') }}"
                class="block text-slate-300 hover:text-white hover:bg-white/10 px-4 py-3 rounded-xl transition font-medium">Testimoni</a>
            <a href="{{ route('kontak') }}"
                class="block text-slate-300 hover:text-white hover:bg-white/10 px-4 py-3 rounded-xl transition font-medium">Kontak</a>

            <div class="pt-4 mt-2 border-t border-white/10">
                @guest
                    <a href="{{ route('login.index') }}"
                        class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-3.5 rounded-xl font-bold transition shadow-lg">Login</a>
                @else
                    <div class="px-4 py-2 mb-2 flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-lg">
                            {{ substr(Auth::user()->nama_lengkap ?? 'U', 0, 1) }}
                        </div>
                        <div>
                            <p class="text-white font-bold">{{ Auth::user()->nama_lengkap }}</p>
                            <p class="text-xs text-slate-400 capitalize">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                    @if (Auth::user()->role === 'staff')
                        <a href="{{ route('admin.dashboard.index') }}"
                            class="block w-full text-center bg-slate-800 hover:bg-slate-700 text-blue-400 py-3 rounded-xl font-bold mb-2 transition border border-slate-700">Dashboard
                            Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="block w-full text-center bg-red-600/10 hover:bg-red-600 text-red-500 hover:text-white py-3.5 rounded-xl font-bold transition border border-red-600/20">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>
</nav>
