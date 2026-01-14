@extends('admin_dashboard.layouts.admin')

@section('content')
    <div class="container mx-auto px-6 py-8">

        {{-- Header Page --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-3xl font-medium text-gray-700">Riwayat Denda</h3>
                <p class="mt-1 text-sm text-gray-500">Monitor status pembayaran denda anggota dari tabel denda.</p>
            </div>

            <div>
                <a href="{{ route('admin.dashboard.index') }}" class="flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="flex flex-col mt-8">
            <div class="-my-2 py-2 overflow-x-auto sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
                <div class="align-middle inline-block min-w-full shadow-sm sm:rounded-lg border-b border-gray-200 bg-white">

                    {{-- Table Header Info --}}
                    <div class="px-6 py-4 border-b border-gray-200 bg-white flex justify-between items-center">
                        <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Daftar Transaksi Denda (Tabel Denda)
                        </h2>

                        <span class="bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full">
                            {{-- Jika menggunakan pagination gunakan $dendas->total(), jika get() biasa gunakan $dendas->count() --}}
                            Total Data: {{ $dendas instanceof \Illuminate\Pagination\LengthAwarePaginator ? $dendas->total() : $dendas->count() }}
                        </span>
                    </div>

                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Anggota</th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Buku</th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Total Denda</th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-center text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Status Pembayaran</th>
                                <th class="px-6 py-3 border-b border-gray-200 bg-gray-50 text-right text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white">
                            @forelse($dendas as $d)
                                <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                                    <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm uppercase">
                                                    {{ substr($d->pinjaman->user->name ?? '?', 0, 2) }}
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm leading-5 font-medium text-gray-900">{{ $d->pinjaman->user->name ?? 'User Terhapus' }}</div>
                                                <div class="text-sm leading-5 text-gray-500">{{ $d->pinjaman->user->email ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200">
                                        <div class="text-sm leading-5 font-bold text-gray-800">
                                            {{ \Illuminate\Support\Str::limit($d->pinjaman->book->title ?? 'Buku Terhapus', 25) }}
                                        </div>
                                        <div class="text-[10px] text-gray-400">ID Pinjam: #{{ $d->pinjaman_id }}</div>
                                    </td>

                                    <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200">
                                        <span class="text-sm font-extrabold text-rose-600">
                                            Rp {{ number_format($d->jumlah_denda, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200 text-center">
                                        @if($d->status_pembayaran == 'lunas')
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200 uppercase">
                                                Lunas
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 border border-red-200 animate-pulse uppercase">
                                                Belum Lunas
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom Aksi Konfirmasi Lunas --}}
                                    <td class="px-6 py-4 whitespace-no-wrap border-b border-gray-200 text-right">
                                        @if($d->status_pembayaran == 'belum_bayar')
                                            <form action="{{ route('admin.denda.update', $d->id) }}" method="POST" onsubmit="return confirm('Tandai denda ini sebagai lunas?')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-bold py-1.5 px-3 rounded shadow-sm transition uppercase">
                                                    Konfirmasi Lunas
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-300 italic text-xs">Selesai ({{ $d->updated_at->format('d/m/y') }})</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 border-b border-gray-200 bg-white text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <p>Tidak ada catatan denda di tabel dendas.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    @if($dendas instanceof \Illuminate\Pagination\LengthAwarePaginator && $dendas->hasPages())
                        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                            {{ $dendas->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
