@extends('layouts.app')

@section('content')
    {{-- Library untuk Generate QR Code Nyata --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <div class="bg-gray-50 min-h-screen py-10" x-data="{
        activeTab: 'active',
        showModal: false,
        selectedDenda: 0,
        selectedId: 0,
        bookTitle: '',
        paymentMethod: null,
        orderId: '',
        adminFee: 2500,
        vaNumber: '',
        copyText: 'Salin',
        // Fungsi Generate QR Code
        generateQR() {
            setTimeout(() => {
                const container = document.getElementById('qris-canvas-container');
                if (container) {
                    container.innerHTML = '';
                    // Simulasi data string pembayaran
                    let totalBayar = this.selectedDenda + this.adminFee;
                    let qrData = 'MYLIB-PAYMENT|' + this.orderId + '|IDR|' + totalBayar;

                    new QRCode(container, {
                        text: qrData,
                        width: 180,
                        height: 180,
                        colorDark: '#1e293b',
                        colorLight: '#ffffff',
                        correctLevel: QRCode.CorrectLevel.M
                    });
                }
            }, 100);
        }
    }">

        <div class="container mx-auto px-4 lg:px-8">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Peminjaman Saya</h1>
                    <p class="text-slate-500 text-sm mt-1">Kelola buku yang sedang dipinjam dan riwayat denda.</p>
                </div>
                <div class="bg-white p-1 rounded-lg border border-gray-200 inline-flex shadow-sm">
                    <button @click="activeTab = 'active'"
                        :class="activeTab === 'active' ? 'bg-blue-600 text-white shadow' : 'text-slate-600 hover:bg-gray-50'"
                        class="px-4 py-2 text-sm font-medium rounded-md transition-all">
                        Sedang Dipinjam <span class="ml-2 text-xs px-1.5 py-0.5 rounded-full"
                            :class="activeTab === 'active' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'">{{ count($activeLoans) }}</span>
                    </button>
                    <button @click="activeTab = 'history'"
                        :class="activeTab === 'history' ? 'bg-blue-600 text-white shadow' : 'text-slate-600 hover:bg-gray-50'"
                        class="px-4 py-2 text-sm font-medium rounded-md transition-all">
                        Riwayat
                    </button>
                </div>
            </div>

            {{-- ALERT INFO --}}
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded-r-lg shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0"><svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd" />
                        </svg></div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            <span class="font-bold">Info Tagihan:</span> Denda keterlambatan sebesar <span
                                class="font-bold text-red-600">Rp 5.000 / hari</span>. Mohon lunasi tagihan agar buku dapat
                            dikembalikan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- TAB 1: SEDANG DIPINJAM --}}
            <div x-show="activeTab === 'active'" class="space-y-6" x-transition>
                @if (count($activeLoans) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($activeLoans as $loan)
                            @php
                                $tglKembali = \Carbon\Carbon::parse($loan->tanggal_pengembalian)->startOfDay();
                                $hariIni = now()->startOfDay();
                                $selisihHari = $hariIni->diffInDays($tglKembali, false);
                                $dendaTampil = $loan->jumlah_denda;
                            @endphp

                            <div
                                class="bg-white rounded-xl shadow-sm border {{ $loan->status == 'telat' ? 'border-red-300 ring-2 ring-red-100' : 'border-gray-100' }} overflow-hidden flex flex-col sm:flex-row transition group">

                                {{-- Cover --}}
                                <div class="w-full sm:w-32 h-48 sm:h-auto bg-gray-200 flex-shrink-0 relative">
                                    @if (str_starts_with($loan->book->cover, 'http'))
                                        <img src="{{ $loan->book->cover }}" class="w-full h-full object-cover">
                                    @else
                                        <img src="{{ asset('storage/' . $loan->book->cover) }}"
                                            class="w-full h-full object-cover">
                                    @endif

                                    @if ($loan->status == 'telat')
                                        <div
                                            class="absolute top-0 left-0 w-full h-full bg-red-900/40 flex items-center justify-center">
                                            <span
                                                class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg animate-pulse">DENDA</span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Info --}}
                                <div class="p-5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <h3 class="font-bold text-slate-800 text-lg">{{ $loan->book->title }}</h3>

                                        @if ($loan->status == 'telat')
                                            <div class="mt-2 p-3 bg-red-50 rounded-lg border border-red-100">
                                                <div class="flex justify-between text-sm text-red-800">
                                                    <span>Terlambat:</span>
                                                    <span class="font-bold">{{ abs($selisihHari) }} Hari</span>
                                                </div>
                                                <div
                                                    class="flex justify-between text-sm text-red-800 border-t border-red-200 mt-1 pt-1">
                                                    <span>Denda:</span>
                                                    <span class="font-extrabold text-lg">Rp
                                                        {{ number_format(abs($dendaTampil), 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        @else
                                            <p class="text-xs text-slate-500 mt-1">Jatuh Tempo: <span
                                                    class="font-bold text-slate-700">{{ $tglKembali->format('d M Y') }}</span>
                                            </p>
                                            <p
                                                class="text-xs {{ $selisihHari < 3 ? 'text-orange-500' : 'text-emerald-500' }} font-bold mt-1">
                                                (Sisa {{ $selisihHari }} Hari)
                                            </p>
                                        @endif
                                    </div>

                                    <div class="mt-4 flex flex-col gap-2">
                                        @if ($loan->status == 'telat')
                                            {{-- TOMBOL BAYAR --}}
                                            <button
                                                @click="
                                                    showModal = true;
                                                    selectedDenda = {{ abs($loan->jumlah_denda) }};
                                                    selectedId = {{ $loan->id }};
                                                    bookTitle = '{{ $loan->book->title }}';
                                                    paymentMethod = null;
                                                    orderId = 'INV-' + Math.floor(Math.random() * 1000000);
                                                "
                                                class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg font-bold text-sm shadow-md shadow-red-200 transition flex items-center justify-center gap-2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                                    </path>
                                                </svg>
                                                Bayar Denda
                                            </button>
                                        @else
                                            {{-- TOMBOL NORMAL --}}
                                            <a href="{{ route('pinjaman.baca', $loan->book->id) }}" target="_blank"
                                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-bold text-sm text-center transition">Baca
                                                E-Book</a>
                                            <form action="{{ route('pinjaman.kembalikan', $loan->id) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="w-full border border-slate-300 hover:bg-slate-50 text-slate-600 py-2 rounded-lg font-bold text-sm transition"
                                                    onclick="return confirm('Kembalikan buku ini?')">Kembalikan</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    {{-- EMPTY STATE: IDENTIK DENGAN HALAMAN FAVORIT (image_abb127.png) --}}
                    <div
                        class="bg-white rounded-[2rem] p-16 text-center shadow-sm border border-slate-100 max-w-4xl mx-auto mt-10">
                        <div
                            class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 text-blue-500">
                            {{-- Ikon Buku sebagai pengganti ikon hati --}}
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-800 mb-2">Belum ada buku yang dipinjam</h3>
                        <p class="text-slate-500 mb-8 text-center max-w-md mx-auto">Sepertinya Anda belum meminjam buku apa
                            pun saat ini. Yuk, cari bacaan menarik di katalog kami!</p>
                        <a href="{{ route('books') }}"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-xl font-bold transition shadow-lg shadow-blue-500/20 inline-block">
                            Cari Buku Sekarang
                        </a>
                    </div>
                @endif
            </div>

            {{-- TAB 2: RIWAYAT --}}
            <div x-show="activeTab === 'history'" x-cloak>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b">
                                <tr>
                                    <th class="px-6 py-4">Buku</th>
                                    <th class="px-6 py-4">Tgl Kembali</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4">Total Bayar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($historyLoans as $hist)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 font-bold text-slate-800">{{ $hist->book->title }}</td>
                                        <td class="px-6 py-4">
                                            {{ \Carbon\Carbon::parse($hist->tanggal_pengembalian)->format('d M Y') }}</td>
                                        <td class="px-6 py-4"><span
                                                class="bg-gray-100 text-gray-800 text-xs font-bold px-2.5 py-0.5 rounded-full uppercase">{{ $hist->status }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600 font-medium">
                                            @if ($hist->jumlah_denda > 0)
                                                <span class="text-red-600">Rp
                                                    {{ number_format($hist->jumlah_denda, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-emerald-600">Gratis</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-slate-400">Belum ada riwayat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{--
                ============================================
                MODAL PEMBAYARAN "REAL"
                ============================================
            --}}
            <div x-show="showModal"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4" x-cloak>
                <div
                    class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden transform transition-all flex flex-col max-h-[90vh]">

                    {{-- 1. Header Modal --}}
                    <div class="px-6 py-4 border-b flex justify-between items-center bg-white sticky top-0 z-10">
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">Pembayaran</h3>
                            <p class="text-xs text-slate-400" x-text="'Order ID: ' + orderId"></p>
                        </div>
                        <button @click="showModal = false" class="text-slate-400 hover:text-red-500 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    {{-- 2. Body Modal (Scrollable) --}}
                    <div class="p-0 overflow-y-auto bg-gray-50">

                        {{-- Total Bayar Card --}}
                        <div class="bg-white p-6 border-b border-gray-100">
                            <p class="text-xs text-slate-500 mb-1">Total Tagihan</p>
                            <div class="flex items-end gap-1">
                                <span class="text-sm font-bold text-slate-700 mb-1">Rp</span>
                                <span class="text-3xl font-extrabold text-slate-800"
                                    x-text="new Intl.NumberFormat('id-ID').format(selectedDenda + adminFee)"></span>
                            </div>
                            <div class="mt-3 text-xs text-slate-500 flex justify-between border-t pt-2 border-dashed">
                                <span>Denda Buku</span>
                                <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(selectedDenda)"></span>
                            </div>
                            <div class="mt-1 text-xs text-slate-500 flex justify-between">
                                <span>Biaya Layanan</span>
                                <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(adminFee)"></span>
                            </div>
                        </div>

                        {{-- Pilihan Metode Pembayaran --}}
                        <div class="p-6">
                            <h4 class="font-bold text-slate-800 text-sm mb-3">Pilih Metode Pembayaran</h4>

                            <div class="space-y-4">
                                {{-- 1. Virtual Account (Grid 2 Kolom) --}}
                                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                                    <div
                                        class="bg-gray-50 px-4 py-2 text-xs font-bold text-slate-500 uppercase tracking-wider border-b">
                                        Virtual Account</div>
                                    <div class="grid grid-cols-2 divide-x divide-gray-100">

                                        {{-- BCA (Logo Eksternal) --}}
                                        <div @click="paymentMethod = 'BCA VA'; vaNumber = '8800' + Math.floor(Math.random() * 1000000000)"
                                            class="p-4 cursor-pointer hover:bg-blue-50 transition flex flex-col items-center justify-center gap-2 h-24 text-center border-b border-gray-100"
                                            :class="paymentMethod === 'BCA VA' ?
                                                'bg-blue-50 ring-inset ring-2 ring-blue-600' : ''">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg"
                                                class="h-6 w-auto object-contain" alt="BCA">
                                            <span class="text-xs font-bold text-slate-600">BCA</span>
                                        </div>

                                        {{-- Mandiri (Logo Eksternal) --}}
                                        <div @click="paymentMethod = 'MANDIRI VA'; vaNumber = '7001' + Math.floor(Math.random() * 1000000000)"
                                            class="p-4 cursor-pointer hover:bg-blue-50 transition flex flex-col items-center justify-center gap-2 h-24 text-center border-b border-gray-100"
                                            :class="paymentMethod === 'MANDIRI VA' ?
                                                'bg-blue-50 ring-inset ring-2 ring-blue-600' : ''">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg"
                                                class="h-6 w-auto object-contain" alt="Mandiri">
                                            <span class="text-xs font-bold text-slate-600">Mandiri</span>
                                        </div>

                                        {{-- BRI (Logo Eksternal) --}}
                                        <div @click="paymentMethod = 'BRI VA'; vaNumber = '8888' + Math.floor(Math.random() * 1000000000)"
                                            class="p-4 cursor-pointer hover:bg-blue-50 transition flex flex-col items-center justify-center gap-2 h-24 text-center"
                                            :class="paymentMethod === 'BRI VA' ?
                                                'bg-blue-50 ring-inset ring-2 ring-blue-600' : ''">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/6/68/BANK_BRI_logo.svg"
                                                class="h-6 w-auto object-contain" alt="BRI">
                                            <span class="text-xs font-bold text-slate-600">BRI</span>
                                        </div>

                                        {{-- BNI (Inline SVG - FIXED) --}}
                                        <div @click="paymentMethod = 'BNI VA'; vaNumber = '9876' + Math.floor(Math.random() * 1000000000)"
                                            class="p-4 cursor-pointer hover:bg-blue-50 transition flex flex-col items-center justify-center gap-2 h-24 text-center"
                                            :class="paymentMethod === 'BNI VA' ?
                                                'bg-blue-50 ring-inset ring-2 ring-blue-600' : ''">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 120"
                                                class="h-6 w-auto object-contain">
                                                <path fill="#005e6a"
                                                    d="M106.8 36.1h18.5L158 83.7h.4V36.1h17.3v83.6h-18.5L125 72.3h-.4v47.4h-17.3V36.1zm70.3 0h17.3v83.6h-17.3zm-128 8.6c0-12.1 6-18.4 17.7-18.4 11.8 0 17.8 6.3 17.8 18.4 0 12.1-6 18.3-17.8 18.3-11.7 0-17.7-6.2-17.7-18.3m17.7 91.7c18.5 0 36.1-9.5 36.1-38.6 0-29.1-17.6-38.6-36.1-38.6-18.5 0-36 9.5-36 38.6 0 29.1 17.5 38.6 36 38.6" />
                                                <path fill="#f15a22"
                                                    d="M264.4 16.2c-13.8 0-25 11.2-25 25s11.2 25 25 25c13.8 0 25-11.2 25-25s-11.2-25-25-25zm37.8 82.5c-13.8 0-25 11.2-25 25s11.2 25 25 25c13.8 0 25-11.2 25-25s-11.2-25-25-25zM226.6 57.5c-13.8 0-25 11.2-25 25s11.2 25 25 25c13.8 0 25-11.2 25-25s-11.2-25-25-25zm37.8 41.2c-13.8 0-25 11.2-25 25s11.2 25 25 25c13.8 0 25-11.2 25-25s-11.2-25-25-25z" />
                                            </svg>
                                            <span class="text-xs font-bold text-slate-600">BNI</span>
                                        </div>

                                        {{-- BSI (Logo Eksternal) --}}
                                        <div @click="paymentMethod = 'BSI VA'; vaNumber = '5555' + Math.floor(Math.random() * 1000000000)"
                                            class="p-4 cursor-pointer hover:bg-blue-50 transition flex flex-col items-center justify-center gap-2 h-24 text-center border-t border-gray-100"
                                            :class="paymentMethod === 'BSI VA' ?
                                                'bg-blue-50 ring-inset ring-2 ring-blue-600' : ''">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a0/Bank_Syariah_Indonesia.svg"
                                                class="h-6 w-auto object-contain" alt="BSI">
                                            <span class="text-xs font-bold text-slate-600">BSI</span>
                                        </div>

                                        {{-- Permata (Inline SVG - FIXED) --}}
                                        <div @click="paymentMethod = 'PERMATA VA'; vaNumber = '8989' + Math.floor(Math.random() * 1000000000)"
                                            class="p-4 cursor-pointer hover:bg-blue-50 transition flex flex-col items-center justify-center gap-2 h-24 text-center border-t border-gray-100"
                                            :class="paymentMethod === 'PERMATA VA' ?
                                                'bg-blue-50 ring-inset ring-2 ring-blue-600' : ''">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2500 792"
                                                class="h-6 w-auto object-contain">
                                                <path fill="#231F20"
                                                    d="M607.8 142.1c0 89.2-70.8 139.1-145 139.1H323v188.4H186.8V142.1h421zm-136.2 0H323v70.5h148.6c34.2 0 61-20.5 61-52.4 0-33.4-27.8-53.2-61-53.2l161.4 3.1zM680.6 469.6c0 89.2 70.8 139.1 145 139.1h139.8V420.3H825.6c-34.2 0-61 20.5-61 52.4 0 33.4 27.8 53.2 61 53.2l161.4-3.1V314.2h136.2v294.5H965.6c-161.4 0-285-75.8-285-215v-79.5h136.2v80.4l-.2 75zM1171.6 314.2h134.9v50.8h1.5c11.6-33 47.3-66.3 96.4-66.3 14.3 0 25.7 2.7 35.4 6.9l-26 122.2c-8.3-4.1-24.4-7.3-41.9-7.3-60 0-91.9 48.5-91.9 126.9v177.8h-136.2V314.2l27.8-1zM1498.6 314.2h134.9v51.9h1.9c27.1-36 71.6-67.3 129.5-67.3 67.1 0 112.3 36.3 127.4 87.2h2.7c28.3-51 80.5-87.2 146.2-87.2 103.3 0 161.8 65 161.8 176.2v234.5h-136.2V496.8c0-52.8-22.1-85.6-69.5-85.6-42.6 0-73.7 30.9-73.7 88.6v210h-136.2V496.8c0-52.8-21.7-85.6-68.3-85.6-44.5 0-74.5 32.1-74.5 91v207.5h-136.2V314.2-10.1zM2430 482c0-70.2-38.4-118.2-92.9-129.8l-101-20.2c-29.4-5.8-40.6-14.3-40.6-29.8 0-18.6 19.7-31.3 53-31.3 39.9 0 61 14.7 69.9 38l118-43c-23.6-64.2-84.7-102.6-176.7-102.6-121.9 0-186.9 62.1-186.9 156.9 0 64.6 39.1 115.8 93.3 127.8l104.9 21.3c28.7 5.8 39.5 16.3 39.5 34.1 0 21.7-21.7 35.6-58.1 35.6-50.7 0-77.8-19-88.6-47.6l-124.2 41.8c25.2 80.2 96 118.9 200.1 118.9C2376.2 652.1 2430 582 2430 482l-1.5-6.9zM626.6 86c33.7 0 61.2-27.5 61.2-61.2S660.3 0 626.6 0 565.4 27.5 565.4 61.2 592.9 86 626.6 86z" />
                                            </svg>
                                            <span class="text-xs font-bold text-slate-600">Permata</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- 2. E-Wallet / QRIS --}}
                                <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                                    <div
                                        class="bg-gray-50 px-4 py-2 text-xs font-bold text-slate-500 uppercase tracking-wider border-b">
                                        E-Wallet / QRIS</div>

                                    <div @click="paymentMethod = 'QRIS'; generateQR()"
                                        class="flex items-center justify-between p-4 cursor-pointer hover:bg-blue-50 transition"
                                        :class="paymentMethod === 'QRIS' ? 'bg-blue-50 border-l-4 border-l-blue-600' : ''">
                                        <div class="flex items-center gap-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 537.6 290.5"
                                                class="h-7 w-auto" fill="currentColor">
                                                <path
                                                    d="M174.8 56.1l-1.1 2.2-.4.7-2.4 4.8-12.8 25.2c-2 3.9-5.2 6.3-9.6 6.3H132c6.6-12.8 13.1-25.6 19.8-38.5l.2-.4-33.6.1-.5 1-25 49.8c-1 1.8-2 4-3 6.1l-3-6.1-6.1-12.3-11.6-22.7-.6-1.1H52.8l25.4 49.5 3.1 6c-2.7 5.3-5.4 10.5-8.1 15.8l-1.4 2.8H89c1.4-2.8 2.9-5.6 4.3-8.5l15.1-29.6 11.5 22.4 1.2 2.4c-.1.2-.2.4-.4.6-3.6 5.2-3.9 8.3-1.3 13.3l.5.9H136c-1.4-2.7-2.7-5.4-4.1-8.1-1.9-3.8-3.9-7.6-5.7-11.4 2.7-5 4.3-10.2 6.7-15.3l2.2-4.4.4.8 18.1 35.3h16.8l-27-52.5 31.4-61.5zM347.9 56.4H331c6.1 11.9 12.1 23.8 18.2 35.6l.5 1-10.2 20H311l-2.5-4.8-2.4-4.7h16.4l6.8-13.3-8.4-16.4h-14.8l-18.9 37-2.3 4.5-1.1-2.2-2.4-4.7-3.9-7.7-1.5-2.8H245l2.8 5.4c2.9 5.6 5.7 11.1 8.5 16.7l-1.4 2.8H272c1.9-3.7 3.8-7.4 5.7-11.2l10.8-21 9 17.7 1.6 3.1 1.6-3.1 4.7-9.1 6.9 13.6c1 1.9 2 3.8 3 5.7h16.7l-7-13.7 9.5-18.5 6.1 12 1.1 2.2 1.1-2.2 2.4-4.8h-17l-3.6-7.1 12.5-24.3 13-25.3z" />
                                                <path
                                                    d="M354.6 130.4h16.1l1.2 2.3c.6 1.2 1.2 2.3 1.8 3.5l2.4-4.7 13-25.4 19.2-37.6h-16.9l-11.8 23.1-10.8-21.1-1.2-2.3c-.6-1.2-1.2-2.4-1.8-3.5l-2.5 4.8-14.1 27.6-6.6 12.9 2.8 5.5 2.7 5.4z" />
                                                <path
                                                    d="M512.3 125.1c2.8 2.6 7.2 3.7 11.1 3.7h14.2v-15H524c-3.1 0-6.3 1.2-8.2 3.2-2.2 2.3-1.9 5.8-3.5 8.1zm-15.3 4.7v38.9h15v-19.7c2.6-3 6.4-4.2 10.7-4.2h14.9v-14.9c0-5.9-3.4-9.6-8.2-12.3-4.2-2.4-8.7-2.8-13.7-2.8h-13.3c-4 0-5.4 5.4-5.4 9.8v5.2z" />
                                                <path
                                                    d="M462.1 56.3h-15.3v38.7h15c.2-1.7.7-3.3 1.2-5 2.7-8.7 9.9-13.8 20.4-13.8 6.5 0 13 2 18.9 5.5 4.5 2.6 7.7 6.2 8 11.6v.7c-.3 6-3.9 10.2-9 13.2-6.2 3.7-13.1 5.6-20.1 5.6-8.5 0-14.4-4.1-17.7-10.8l-.7-1.4-1.3 2.6c-3 5.9-6.6 11.5-11.7 16.1-6.2 5.5-14.1 8-22.6 7.7-9.6-.4-17.5-4.4-23.2-11.7-5.4-6.9-7.9-15.1-7.8-23.6 0-9.3 3.1-17.9 8.8-25.3 5.9-7.6 14-12.1 23.7-12.5 8.7-.4 16.6 2.1 23.2 7.6 5 4.2 8.8 9.4 11.5 15v-1.2l.1-14.1zm2.6 46.5c3.7 4.1 7.9 5.5 13 5.5 6.7 0 12.7-2.9 16.2-8.9 4-6.8 4.3-14.2.3-21.2-3.6-6.3-9.8-9.4-17.1-9.4-5.7 0-10.8 2.5-13.5 7.4-.3.5-.5.9-.7 1.4-1.7 4.1-2 8.5-1.5 12.9.6 4.5 1.6 8.7 3.3 12.3zm-58.3-1.1c3.5 5.2 8.7 7.8 15.1 7.8 6.2 0 11.2-2.8 14.7-8 2.8-4.1 4.1-8.8 4.1-13.6 0-5.1-1.3-9.9-4.3-14.1-3.7-5.2-8.8-7.8-15.2-7.8-6.1 0-11.1 2.7-14.6 7.9-2.8 4.2-4.1 8.9-4.1 13.7-.1 5.1 1.3 10 4.3 14.1z" />
                                            </svg>
                                            <span class="text-sm font-bold text-slate-700">QRIS (GoPay/OVO/Dana)</span>
                                        </div>
                                        <div class="w-4 h-4 rounded-full border border-slate-300"
                                            :class="paymentMethod === 'QRIS' ? 'bg-blue-600 border-blue-600' : ''">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- INSTRUKSI PEMBAYARAN --}}
                            <div x-show="paymentMethod" x-transition
                                class="mt-6 bg-white border border-blue-200 rounded-xl p-4 shadow-sm">
                                {{-- Instruksi VA --}}
                                <template x-if="paymentMethod && paymentMethod.includes('VA')">
                                    <div>
                                        <p class="text-xs text-slate-500 mb-1">Nomor Virtual Account:</p>
                                        <div class="flex justify-between items-center bg-gray-100 p-3 rounded-lg">
                                            <span class="font-mono text-lg font-bold text-slate-800 tracking-wider"
                                                x-text="vaNumber"></span>
                                            <button
                                                @click="copyText = 'Disalin!'; setTimeout(() => copyText = 'Salin', 2000)"
                                                class="text-blue-600 text-xs font-bold hover:underline"
                                                x-text="copyText"></button>
                                        </div>
                                        <p class="text-[10px] text-slate-400 mt-2">*Lakukan transfer ke nomor di atas
                                            sebelum 24 jam.</p>
                                    </div>
                                </template>

                                {{-- Instruksi QRIS --}}
                                <template x-if="paymentMethod === 'QRIS'">
                                    <div class="text-center flex flex-col items-center">
                                        <p class="text-xs text-slate-500 mb-3 font-bold">Scan QRIS di bawah ini:</p>
                                        <div
                                            class="bg-white p-3 inline-block border-2 border-slate-800 rounded-lg shadow-sm">
                                            <div id="qris-canvas-container"></div>
                                        </div>
                                        <p class="text-[10px] text-slate-500 mt-3 max-w-xs">*Buka aplikasi E-Wallet
                                            (GoPay/OVO/Dana) dan Scan QR ini untuk membayar.</p>
                                        <p class="text-[10px] text-blue-600 font-bold mt-1 animate-pulse">QR Code ini valid
                                            dan dapat dipindai.</p>
                                    </div>
                                </template>
                            </div>

                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="p-4 bg-white border-t border-gray-200 shadow-[0_-5px_15px_rgba(0,0,0,0.05)] z-20">
                        {{-- Menggunakan route name agar lebih aman --}}
                        <form :action="'{{ url('bayar-denda') }}/' + selectedId" method="POST"> @csrf
                            <input type="hidden" name="payment_method" :value="paymentMethod">
                            <button type="submit" :disabled="!paymentMethod"
                                :class="!paymentMethod ? 'bg-gray-300 cursor-not-allowed text-gray-500' :
                                    'bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-500/30'"
                                class="w-full font-bold py-3.5 rounded-xl transition flex justify-center items-center gap-2">
                                <span x-text="paymentMethod ? 'Konfirmasi Pembayaran' : 'Pilih Metode Pembayaran'"></span>
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
