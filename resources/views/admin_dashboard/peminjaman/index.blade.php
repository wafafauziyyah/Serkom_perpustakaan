@extends('admin_dashboard.layouts.admin')

@section('content')
    <div class="container mx-auto px-6 py-8">

        {{-- 1. Header Section --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-8 gap-4">
            <div>
                <h3 class="text-2xl font-bold text-gray-800 tracking-tight">Kelola Peminjaman</h3>
                <p class="mt-1 text-sm text-gray-500">Pantau aktivitas peminjaman, pengembalian, dan denda secara real-time.</p>
            </div>

            <div>
                <a href="{{ route('admin.dashboard.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:border-gray-300 transition shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Dashboard Admin</span>
                </a>
            </div>
        </div>

        {{-- 2. Card Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-50 flex justify-between items-center bg-white">
                <div class="flex items-center gap-2">
                    <div class="w-1.5 h-6 bg-indigo-600 rounded-full"></div>
                    <h2 class="text-lg font-bold text-gray-800">Riwayat Transaksi</h2>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-600 border border-indigo-100 uppercase tracking-wider">
                    {{ $pinjamans->total() }} Total Data
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">Anggota</th>
                            <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">Buku</th>
                            <th scope="col" class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">Tenggat Kembali</th>
                            <th scope="col" class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">Status</th>
                            <th scope="col" class="px-6 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-[0.15em]">Tagihan Denda</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-50">
                        @forelse($pinjamans as $loan)
                            @php
                                $isOverdue = \Carbon\Carbon::parse($loan->tanggal_pengembalian)->isPast() && $loan->status != 'kembali';
                            @endphp

                            <tr class="hover:bg-gray-50/50 transition duration-150 group">
                                {{-- Kolom Anggota --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-black text-xs shadow-inner">
                                                {{ strtoupper(substr($loan->user->nama_lengkap ?? '?', 0, 2)) }}
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-gray-800 group-hover:text-indigo-600 transition">
                                                {{ $loan->user->nama_lengkap ?? 'User Terhapus' }}
                                            </div>
                                            <div class="text-[11px] text-gray-400 font-medium">
                                                {{ $loan->user->email ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- Kolom Buku --}}
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-700 line-clamp-1 max-w-[200px]" title="{{ $loan->book->title ?? '' }}">
                                        {{ $loan->book->title ?? 'Buku Terhapus' }}
                                    </div>
                                    <div class="text-[10px] text-gray-400 mt-0.5 font-bold uppercase tracking-widest">
                                        ID: #{{ $loan->book->id ?? '0' }}
                                    </div>
                                </td>

                                {{-- Jadwal Kembali --}}
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="text-sm font-bold {{ $loan->status == 'telat' || $isOverdue ? 'text-red-600' : 'text-gray-600' }}">
                                        {{ \Carbon\Carbon::parse($loan->tanggal_pengembalian)->format('d M Y') }}
                                    </div>
                                    @if ($loan->status == 'telat' || $isOverdue)
                                        <span class="inline-flex items-center text-[9px] text-red-600 font-black bg-red-50 px-2 py-0.5 rounded-md mt-1 uppercase tracking-tighter border border-red-100">
                                            Lewat Jatuh Tempo
                                        </span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                                    @if ($loan->status == 'kembali')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-600 border border-emerald-100 uppercase tracking-widest">
                                            Selesai
                                        </span>
                                    @elseif($loan->status == 'telat' || $isOverdue)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-red-50 text-red-600 border border-red-100 uppercase tracking-widest">
                                            Terlambat
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-blue-50 text-blue-600 border border-blue-100 uppercase tracking-widest">
                                            Dipinjam
                                        </span>
                                    @endif
                                </td>

                                {{-- Denda (Identik dengan Dashboard) --}}
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @php $dendaPositif = abs($loan->jumlah_denda); @endphp
                                    @if ($dendaPositif > 0)
                                        <div class="flex flex-col items-end">
                                            <div class="flex items-baseline gap-0.5 text-red-600">
                                                <span class="text-[10px] font-black">Rp</span>
                                                <span class="text-sm font-black tracking-tight">
                                                    {{ number_format($dendaPositif, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-gray-200 font-bold">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                        <p class="text-sm text-gray-400 font-bold uppercase tracking-widest">Belum ada data peminjaman</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pinjamans->hasPages())
                <div class="bg-gray-50/50 px-6 py-4 border-t border-gray-100">
                    {{ $pinjamans->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
