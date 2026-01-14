@extends('admin_dashboard.layouts.admin')

@section('title', 'Edit Buku')
@section('header', 'Edit Data Buku')

@section('content')
    <div class="max-w-4xl">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

            <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data"
                class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Judul --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Judul Buku</label>
                        <input type="text" name="title" value="{{ old('title', $book->title) }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition"
                            required>
                    </div>

                    {{-- Penulis --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Penulis</label>
                        <input type="text" name="author" value="{{ old('author', $book->author) }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition"
                            required>
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                        <select name="category_id"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition"
                            required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ISBN --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">ISBN</label>
                        <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                    </div>

                    {{-- Penerbit --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Penerbit</label>
                        <input type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition"
                            required>
                    </div>

                    {{-- Tanggal Terbit --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Terbit</label>
                        <input type="date" name="publish_date" value="{{ old('publish_date', $book->publish_date) }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition">
                    </div>

                    {{-- Stok --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok Tersedia</label>
                        <input type="number" name="available_copies"
                            value="{{ old('available_copies', $book->available_copies) }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition"
                            min="0">
                    </div>

                    {{-- Cover Image (Preview & Input) --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Cover Buku</label>

                        {{-- Preview Gambar Lama --}}
                        @if ($book->cover)
                            <div class="mb-3">
                                <p class="text-xs text-gray-500 mb-1">Cover saat ini:</p>
                                <img src="{{ asset('storage/' . $book->cover) }}" class="w-32 h-auto mb-2">
                            </div>
                        @endif

                        <input type="file" name="cover"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition"
                            accept="image/*">
                        <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah cover.</p>
                    </div>

                    {{-- Tambahan: Upload File Digital (EPUB/PDF) --}}
                    <div class="md:col-span-2 p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <label class="block text-sm font-bold text-slate-700 mb-2">File Buku Digital (E-Book)</label>

                        @if ($book->file_buku)
                            <div
                                class="mb-3 flex items-center gap-2 p-2 bg-green-50 text-green-700 rounded-lg border border-green-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-xs font-medium italic">File tersedia:
                                    {{ basename($book->file_buku) }}</span>
                            </div>
                        @endif

                        <input type="file" name="file_buku"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300 transition"
                            accept=".pdf,.epub">
                        <p class="text-xs text-slate-500 mt-2 italic">*Upload file baru untuk mengganti file lama. Format
                            yang didukung: PDF, EPUB (Maks 20MB).</p>
                    </div>

                    {{-- Sinopsis --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sinopsis</label>
                        <textarea name="sinopsis" rows="4"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 shadow-sm transition" required>{{ old('sinopsis', $book->sinopsis) }}</textarea>
                    </div>

                </div>

                <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                    <a href="{{ route('admin.books.index') }}"
                        class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 shadow-lg shadow-blue-500/30 transition">
                        Update Buku
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection
