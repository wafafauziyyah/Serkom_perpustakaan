@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 font-sans text-slate-800">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{--
               SIDEBAR FILTER
               Perbaikan: Form Action ke route('books') dengan method GET
            --}}
            <aside class="lg:col-span-3 bg-white p-6 rounded-2xl shadow-sm border border-slate-200 sticky top-24 h-fit z-20">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        Filter Pencarian
                    </h2>
                </div>

                <form action="{{ route('books') }}" method="GET" class="space-y-5">

                    {{-- Pertahankan Search query jika ada --}}
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    {{-- 1. Filter Penerbit --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Penerbit</label>
                        <div class="relative">
                            <select name="publisher" class="w-full pl-4 pr-10 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none appearance-none cursor-pointer">
                                <option value="">Semua Penerbit</option>
                                @foreach($publishers as $pub)
                                    <option value="{{ $pub }}" {{ request('publisher') == $pub ? 'selected' : '' }}>
                                        {{ $pub }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Filter Penulis --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Penulis</label>
                        <div class="relative">
                            <select name="author" class="w-full pl-4 pr-10 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none appearance-none cursor-pointer">
                                <option value="">Semua Penulis</option>
                                @foreach($authors as $auth)
                                    <option value="{{ $auth }}" {{ request('author') == $auth ? 'selected' : '' }}>
                                        {{ $auth }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Filter Kategori --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kategori</label>
                        <div class="relative">
                            <select name="category" class="w-full pl-4 pr-10 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-blue-500 outline-none appearance-none cursor-pointer">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->category_name }}" {{ request('category') == $cat->category_name ? 'selected' : '' }}>
                                        {{ $cat->category_name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-2 bg-blue-600 text-white py-3.5 rounded-xl hover:bg-blue-700 transition-all font-bold shadow-lg shadow-blue-200 text-sm flex justify-center items-center gap-2 group">
                        <span>Terapkan Filter</span>
                    </button>

                    @if(request()->hasAny(['search', 'category', 'author', 'publisher']))
                        <a href="{{ route('books') }}" class="block text-center text-xs text-slate-500 hover:text-red-500 font-medium transition mt-3">
                            Reset Filter
                        </a>
                    @endif
                </form>
            </aside>

            {{-- MAIN CONTENT AREA --}}
            <main class="lg:col-span-9 space-y-8">

                {{-- Toolbar: Search & Info --}}
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 flex flex-col md:flex-row justify-between items-center gap-6">
                    <p class="text-sm font-medium text-slate-500">
                        Menampilkan <span class="text-slate-900 font-bold">{{ $books->count() }}</span> dari <span class="text-slate-900 font-bold">{{ $books->total() }}</span> buku
                    </p>

                    <form action="{{ route('books') }}" method="GET" class="relative w-full md:w-80 lg:w-96">
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                        @if(request('author')) <input type="hidden" name="author" value="{{ request('author') }}"> @endif
                        @if(request('publisher')) <input type="hidden" name="publisher" value="{{ request('publisher') }}"> @endif

                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau ISBN..."
                            class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition bg-slate-50 focus:bg-white text-sm">
                    </form>
                </div>

                {{-- Book Grid --}}
                @if($books->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($books as $book)
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full overflow-hidden group relative">

                            {{-- Image Wrapper --}}
                            <div class="relative aspect-[3/4] overflow-hidden bg-gray-100">
                                @if($book->cover && str_starts_with($book->cover, 'http'))
                                    <img src="{{ $book->cover }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy">
                                @elseif($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400">No Cover</div>
                                @endif

                                <div class="absolute top-3 right-3">
                                    <span class="bg-emerald-500/90 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-sm uppercase tracking-wider">
                                        {{ $book->available_copies }} Stok
                                    </span>
                                </div>
                            </div>

                            {{-- Content --}}
                            <div class="p-5 flex flex-col flex-grow">
                                <p class="text-[10px] font-extrabold text-blue-600 uppercase tracking-widest mb-1.5 truncate">
                                    {{ $book->category->category_name ?? 'Umum' }}
                                </p>
                                <h3 class="text-base font-bold text-gray-900 leading-tight mb-1 line-clamp-2" title="{{ $book->title }}">
                                    {{ $book->title }}
                                </h3>
                                <p class="text-sm text-slate-500 font-medium mb-4">{{ $book->author }}</p>

                                <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-blue-600 transition-colors">
                                    Lihat Detail &rarr;
                                </div>
                            </div>

                            {{--
                                STRETCHED LINK:
                                Link ini menutupi seluruh card. Pastikan tag <a> ini TERTUTUP dengan benar.
                            --}}
                            <a href="{{ route('books.detail', $book->id) }}" class="absolute inset-0 z-10"></a>
                        </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="pt-8 flex justify-center">
                        {{ $books->links() }}
                    </div>

                @else
                    {{-- Empty State --}}
                    <div class="text-center py-20 bg-white rounded-2xl border border-dashed border-slate-200">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-4">
                            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Buku tidak ditemukan</h3>
                        <p class="text-slate-500 max-w-sm mx-auto mt-2">Coba reset filter Anda.</p>
                        <a href="{{ route('books') }}" class="inline-block mt-4 text-blue-600 font-bold text-sm hover:underline">Reset Filter</a>
                    </div>
                @endif

            </main>
        </div>
    </div>
</div>
@endsection
