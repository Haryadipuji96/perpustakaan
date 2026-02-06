@extends('layouts.admin')

@section('title', 'Pengembalian Buku')
@section('page-title', 'Pengembalian Buku')
@section('page-description', 'Analisis dan statistik aktivitas perpustakaan')
@section('breadcrumb')
<li>
    <span class="inline-flex items-center">
        <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
        </svg>
        <a href="{{ route('admin.peminjaman.index') }}" class="text-gray-500 hover:text-blue-600">Peminjaman</a>
    </span>
</li>
<li>
    <div class="flex items-center">
        <svg class="w-4 h-4 mx-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <a href="{{ route('admin.peminjaman.show', $peminjaman->id_peminjaman) }}" class="text-gray-500 hover:text-blue-600">
            Detail
        </a>
    </div>
</li>
<li>
    <div class="flex items-center">
        <svg class="w-4 h-4 mx-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="text-green-600 font-medium">Pengembalian</span>
    </div>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl shadow-xl overflow-hidden">
        <div class="p-6 md:p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-white">Pengembalian Buku</h1>
                        <p class="text-green-100 mt-1">Proses pengembalian buku yang dipinjam</p>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-center">
                        <p class="text-sm text-green-100 font-medium">No. Transaksi</p>
                        <p class="text-2xl font-bold text-white mt-1 font-mono tracking-wider">
                            {{ $peminjaman->no_transaksi_peminjaman }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Keterlambatan -->
    @if($keterlambatan > 0)
    <div class="bg-gradient-to-r from-red-500 to-pink-600 text-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold">Peminjaman Telah Terlambat!</h3>
                    <div class="mt-2">
                        <p class="text-red-100">
                            Terlambat <span class="font-bold text-white">{{ $keterlambatan }} hari</span>.
                            Denda yang harus dibayar: 
                            <span class="font-bold text-xl text-white ml-2">
                                Rp {{ number_format($denda, 0, ',', '.') }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Informasi Peminjaman -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="p-8">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Informasi Peminjaman</h2>
                    <p class="text-gray-500 text-sm mt-1">Detail peminjaman yang akan dikembalikan</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Data Anggota -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-100">
                    <h3 class="text-sm font-semibold text-blue-800 mb-4 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Data Anggota
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <span class="text-blue-600 font-bold">{{ substr($peminjaman->anggota->nm_anggota ?? 'NA', 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">{{ $peminjaman->anggota->nm_anggota ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500 font-mono">{{ $peminjaman->anggota->kd_anggota ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Data Buku -->
                <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-xl p-6 border border-emerald-100">
                    <h3 class="text-sm font-semibold text-emerald-800 mb-4 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Data Buku
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-800">{{ $peminjaman->buku->judul ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500 font-mono">{{ $peminjaman->buku->kd_koleksi ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Timeline -->
            <div class="mt-8 bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl border border-amber-100 p-6">
                <h3 class="text-sm font-semibold text-amber-800 mb-6 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Timeline Peminjaman
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600 mb-1">Tanggal Pinjam</p>
                        <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->format('d M Y') }}</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-12 h-12 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600 mb-1">Jatuh Tempo</p>
                        <p class="font-bold {{ $keterlambatan > 0 ? 'text-red-600' : 'text-gray-800' }}">
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d M Y') }}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->diffInDays($peminjaman->tanggal_jatuh_tempo) }} hari
                        </p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600 mb-1">Status</p>
                        <p class="font-bold {{ $keterlambatan > 0 ? 'text-red-600' : 'text-green-600' }}">
                            @if($keterlambatan > 0)
                                TERLAMBAT
                            @else
                                AKTIF
                            @endif
                        </p>
                        @if($keterlambatan > 0)
                        <p class="text-xs text-red-500 mt-1">{{ $keterlambatan }} hari terlambat</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pengembalian -->
    <form action="{{ route('admin.peminjaman.proses-pengembalian', $peminjaman->id_peminjaman) }}" method="POST" class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        @csrf
        
        <div class="p-8">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Data Pengembalian</h2>
                    <p class="text-gray-500 text-sm mt-1">Lengkapi data pengembalian buku</p>
                </div>
            </div>
            
            <!-- No. Transaksi Pengembalian -->
            <div class="mb-8">
                <label for="no_transaksi_kembali" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center">
                        <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        No. Transaksi Pengembalian
                    </span>
                    <span class="text-red-500 ml-1">*</span>
                </label>
                <div class="relative">
                    <input type="text" id="no_transaksi_kembali" name="no_transaksi_kembali" 
                           value="{{ old('no_transaksi_kembali', $noTransaksiKembali) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 font-mono font-medium"
                           readonly>
                    <div class="absolute right-3 top-3">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-2 text-xs text-gray-500 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Otomatis di-generate oleh sistem
                </p>
            </div>
            
            <!-- Tanggal Kembali dan Denda -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Tanggal Kembali -->
                <div>
                    <label for="tanggal_kembali" class="block text-sm font-semibold text-gray-700 mb-2">
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Tanggal Kembali
                        </span>
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input type="date" id="tanggal_kembali" name="tanggal_kembali" 
                               value="{{ old('tanggal_kembali', date('Y-m-d')) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 @error('tanggal_kembali') border-red-500 @enderror"
                               required onchange="hitungDenda()">
                        @error('tanggal_kembali')
                        <div class="absolute right-3 top-3">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        @enderror
                    </div>
                    @error('tanggal_kembali')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>
                
                <!-- Denda -->
                <div>
                    <label for="denda" class="block text-sm font-semibold text-gray-700 mb-2">
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Denda (Rp)
                        </span>
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" id="denda" name="denda" 
                               value="{{ old('denda', $denda) }}"
                               min="0" step="1000"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 @error('denda') border-red-500 @enderror"
                               required>
                        <div class="absolute right-3 top-3">
                            <span class="text-gray-500">Rp</span>
                        </div>
                        @error('denda')
                        <div class="absolute right-16 top-3">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        @enderror
                    </div>
                    <p class="mt-2 text-xs text-gray-500 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Otomatis terisi berdasarkan keterlambatan
                    </p>
                    @error('denda')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>
            </div>
            
            <!-- Perhitungan Aktual -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100 p-6">
                    <h3 class="text-sm font-semibold text-blue-800 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Lama Peminjaman Aktual
                    </h3>
                    <div class="text-center">
                        <p id="lamaPeminjamanAktual" class="text-3xl font-bold text-blue-600">0</p>
                        <p class="text-sm text-gray-600 mt-1">Hari</p>
                    </div>
                </div>
                
                <div class="bg-gradient-to-r from-red-50 to-pink-50 rounded-xl border border-red-100 p-6">
                    <h3 class="text-sm font-semibold text-red-800 mb-3 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        Keterlambatan
                    </h3>
                    <div class="text-center">
                        <p id="keterlambatanHari" class="text-3xl font-bold text-red-600">0</p>
                        <p class="text-sm text-gray-600 mt-1">Hari</p>
                    </div>
                </div>
            </div>
            
            <!-- Keterangan -->
            <div class="mt-8">
                <label for="keterangan" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center">
                        <svg class="w-4 h-4 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                        </svg>
                        Keterangan
                    </span>
                </label>
                <div class="relative">
                    <textarea id="keterangan" name="keterangan" rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('keterangan') border-red-500 @enderror"
                              placeholder="Catatan tambahan tentang pengembalian...">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                    <div class="absolute right-3 top-3">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    @enderror
                </div>
                @error('keterangan')
                <p class="mt-2 text-sm text-red-600 flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $message }}
                </p>
                @enderror
            </div>
        </div>
        
        <!-- Ringkasan -->
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-t border-gray-200 p-8">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Ringkasan Pengembalian</h2>
                    <p class="text-gray-500 text-sm mt-1">Detail lengkap pengembalian buku</p>
                </div>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <span class="text-gray-600">No. Transaksi</span>
                        </div>
                        <span class="font-bold text-gray-800 font-mono">{{ $peminjaman->no_transaksi_peminjaman }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <span class="text-gray-600">Anggota</span>
                        </div>
                        <span class="font-bold text-gray-800">{{ $peminjaman->anggota->nm_anggota }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <span class="text-gray-600">Buku</span>
                        </div>
                        <span class="font-bold text-gray-800 text-right max-w-[200px]">{{ $peminjaman->buku->judul }}</span>
                    </div>
                    
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-600">Tanggal Kembali</span>
                        </div>
                        <span id="summaryTanggalKembali" class="font-bold text-gray-800">-</span>
                    </div>
                    
                    <div class="flex justify-between items-center py-3">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-gray-600">Total Denda</span>
                        </div>
                        <span id="summaryDenda" class="text-xl font-bold text-green-600">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Actions -->
        <div class="p-8 bg-gray-50 border-t border-gray-200 rounded-b-2xl">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div class="mb-4 md:mb-0">
                    <p class="text-sm text-gray-500">
                        <span class="font-medium">Catatan:</span> Pastikan data sudah benar sebelum memproses pengembalian
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('admin.peminjaman.show', $peminjaman->id_peminjaman) }}" 
                       class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 flex items-center justify-center group">
                        <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Detail
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-medium rounded-xl hover:from-green-600 hover:to-emerald-700 transform hover:-translate-y-0.5 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center group">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Proses Pengembalian
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Data dari PHP - FUNGSI KHUSUS HALAMAN
const tanggalPinjam = new Date('{{ $peminjaman->tanggal_peminjaman->format("Y-m-d") }}');
const tanggalJatuhTempo = new Date('{{ $peminjaman->tanggal_jatuh_tempo->format("Y-m-d") }}');
const dendaPerHari = {{ $denda / max($keterlambatan, 1) }};

// Format tanggal ke DD/MM/YYYY
function formatTanggal(date) {
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    return `${day}/${month}/${year}`;
}

// Format tanggal dengan nama bulan
function formatTanggalLengkap(date) {
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
}

// Hitung selisih hari
function hitungSelisihHari(tanggalAwal, tanggalAkhir) {
    const satuHari = 24 * 60 * 60 * 1000;
    return Math.round(Math.abs((tanggalAkhir - tanggalAwal) / satuHari));
}

// Fungsi untuk menghitung denda otomatis
function hitungDenda() {
    const tanggalKembaliInput = document.getElementById('tanggal_kembali');
    const tanggalKembali = new Date(tanggalKembaliInput.value);
    
    if (!tanggalKembaliInput.value) {
        resetPerhitungan();
        return;
    }
    
    // Hitung lama peminjaman aktual
    const lamaPeminjaman = hitungSelisihHari(tanggalPinjam, tanggalKembali);
    document.getElementById('lamaPeminjamanAktual').textContent = lamaPeminjaman;
    
    // Hitung keterlambatan
    let keterlambatan = 0;
    if (tanggalKembali > tanggalJatuhTempo) {
        keterlambatan = hitungSelisihHari(tanggalJatuhTempo, tanggalKembali);
    }
    document.getElementById('keterlambatanHari').textContent = keterlambatan;
    
    // Hitung denda
    const denda = Math.round(keterlambatan * dendaPerHari);
    document.getElementById('denda').value = denda;
    
    // Update summary
    document.getElementById('summaryTanggalKembali').textContent = formatTanggalLengkap(tanggalKembali);
    document.getElementById('summaryDenda').textContent = formatRupiah(denda);
    
    // Warna merah jika ada denda
    const dendaElement = document.getElementById('summaryDenda');
    const keterlambatanElement = document.getElementById('keterlambatanHari');
    
    if (denda > 0) {
        dendaElement.classList.remove('text-green-600');
        dendaElement.classList.add('text-red-600');
        keterlambatanElement.classList.add('text-red-600');
    } else {
        dendaElement.classList.remove('text-red-600');
        dendaElement.classList.add('text-green-600');
        keterlambatanElement.classList.remove('text-red-600');
    }
}

// Format angka ke Rupiah
function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// Reset perhitungan
function resetPerhitungan() {
    document.getElementById('lamaPeminjamanAktual').textContent = '0';
    document.getElementById('keterlambatanHari').textContent = '0';
    document.getElementById('denda').value = 0;
    document.getElementById('summaryTanggalKembali').textContent = '-';
    document.getElementById('summaryDenda').textContent = 'Rp 0';
    document.getElementById('summaryDenda').classList.remove('text-red-600');
    document.getElementById('summaryDenda').classList.add('text-green-600');
}

// Event listener
document.getElementById('tanggal_kembali').addEventListener('change', hitungDenda);

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('tanggal_kembali').value = today;
    hitungDenda(); // Hitung denda untuk tanggal default
    
    // Animasi input focus
    const inputs = document.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2');
        });
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2');
        });
    });
    
    // Form submission loading
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const tanggalKembali = document.getElementById('tanggal_kembali').value;
        const denda = document.getElementById('denda').value;
        
        // Validasi
        if (!tanggalKembali) {
            e.preventDefault();
            showToast('Harap pilih tanggal pengembalian.', 'error');
            return false;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalHTML = submitBtn.innerHTML;
        submitBtn.innerHTML = `
            <svg class="animate-spin w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Memproses...
        `;
        submitBtn.disabled = true;
        
        // Jika ada error, kembalikan tombol ke keadaan semula
        setTimeout(() => {
            if (this.checkValidity()) {
                return true;
            } else {
                submitBtn.innerHTML = originalHTML;
                submitBtn.disabled = false;
            }
        }, 1000);
        
        return true;
    });
});

// HAPUS fungsi showToast() yang lama, karena sudah ada di layout
</script>
@endsection