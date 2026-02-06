@extends('layouts.admin')

@section('title', 'Tambah Peminjaman Buku')
@section('page-title', 'Tambah Peminjaman Buku')
@section('page-description', 'Analisis dan statistik aktivitas perpustakaan')
@section('breadcrumb')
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
        <span class="text-blue-600 font-medium">Tambah Peminjaman</span>
    </div>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl shadow-xl overflow-hidden">
        <div class="p-6 md:p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-white">Tambah Peminjaman Baru</h1>
                        <p class="text-blue-100 mt-1">Lengkapi form berikut untuk membuat peminjaman buku baru</p>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-center">
                        <p class="text-sm text-blue-100 font-medium">No. Transaksi</p>
                        <p class="text-2xl font-bold text-white mt-1 font-mono tracking-wider">
                            {{ $noTransaksi ?? 'TRX-' . date('Ymd') . '-0001' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Policy Info Cards -->
    @if($kebijakan)
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Durasi Maksimal</p>
                    <p class="text-lg font-bold text-gray-800">{{ $kebijakan->max_wkt_pjm ?? 7 }} Hari</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Maks. Buku</p>
                    <p class="text-lg font-bold text-gray-800">{{ $kebijakan->max_jml_koleksi }} Buku</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Denda / Hari</p>
                    <p class="text-lg font-bold text-gray-800">Rp {{ number_format($kebijakan->denda, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Main Form -->
    <form action="{{ route('admin.peminjaman.store') }}" method="POST" id="peminjamanForm" class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        @csrf
        
        <!-- Hidden Transaction Number -->
        <input type="hidden" id="no_transaksi_peminjaman" name="no_transaksi_peminjaman" value="{{ old('no_transaksi_peminjaman', $noTransaksi ?? '') }}">

        <!-- Form Sections -->
        <div class="divide-y divide-gray-100">
            <!-- Section 1: Informasi Transaksi -->
            <div class="p-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Informasi Transaksi</h2>
                        <p class="text-gray-500 text-sm mt-1">Detail informasi transaksi peminjaman</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Tanggal Peminjaman -->
                    <div>
                        <label for="tanggal_peminjaman" class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="inline-flex items-center">
                                <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Tanggal Peminjaman
                            </span>
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input type="date" id="tanggal_peminjaman" name="tanggal_peminjaman" 
                                   value="{{ old('tanggal_peminjaman', date('Y-m-d')) }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 @error('tanggal_peminjaman') border-red-500 @enderror"
                                   required>
                            @error('tanggal_peminjaman')
                            <div class="absolute right-3 top-3">
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            @enderror
                        </div>
                        @error('tanggal_peminjaman')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>
                    
                    <!-- Tanggal Jatuh Tempo -->
                    <div>
                        <label for="tanggal_jatuh_tempo" class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="inline-flex items-center">
                                <svg class="w-4 h-4 mr-1 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Tanggal Jatuh Tempo
                            </span>
                        </label>
                        <div class="relative">
                            <input type="text" id="tanggal_jatuh_tempo" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 font-medium text-gray-700"
                                   readonly>
                            <div class="absolute right-3 top-3">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Otomatis dihitung berdasarkan jumlah hari peminjaman</p>
                    </div>
                </div>
            </div>

            <!-- Section 2: Data Anggota -->
            <div class="p-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Data Anggota</h2>
                        <p class="text-gray-500 text-sm mt-1">Pilih anggota yang akan meminjam buku</p>
                    </div>
                </div>
                
                <div>
                    <label for="anggota_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Pilih Anggota
                        </span>
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    
                    <div class="relative">
                        <select id="anggota_id" name="anggota_id" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent appearance-none transition-all duration-300 @error('anggota_id') border-red-500 @enderror"
                                required onchange="getAnggotaInfo(this.value)">
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($anggotaList as $anggota)
                                <option value="{{ $anggota->id_anggota_detail }}" {{ old('anggota_id') == $anggota->id_anggota_detail ? 'selected' : '' }}>
                                    {{ $anggota->kd_anggota }} - {{ $anggota->nm_anggota }}
                                    @if($anggota->jml_pjm > 0)
                                        (📚 {{ $anggota->jml_pjm }} buku dipinjam)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                        @error('anggota_id')
                        <div class="absolute right-10 top-3">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        @enderror
                    </div>
                    @error('anggota_id')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                    
                    <!-- Info Anggota -->
                    <div id="anggotaInfo" class="mt-6 p-5 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-xl border border-indigo-100 hidden">
                        <h3 class="text-sm font-semibold text-indigo-800 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Informasi Anggota
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Nama Lengkap</span>
                                    <span id="infoNama" class="text-sm font-medium text-gray-800">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Kode Anggota</span>
                                    <span id="infoKode" class="text-sm font-medium text-gray-800 font-mono">-</span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Jenis Anggota</span>
                                    <span id="infoJenis" class="text-sm font-medium text-gray-800">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Buku Dipinjam</span>
                                    <span id="infoJmlPjm" class="text-sm font-bold text-blue-600">0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Data Buku -->
            <div class="p-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Data Buku</h2>
                        <p class="text-gray-500 text-sm mt-1">Pilih buku yang akan dipinjam</p>
                    </div>
                </div>
                
                <div>
                    <label for="buku_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            Pilih Buku
                        </span>
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    
                    <div class="relative">
                        <select id="buku_id" name="buku_id" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent appearance-none transition-all duration-300 @error('buku_id') border-red-500 @enderror"
                                required onchange="getBukuInfo(this.value)">
                            <option value="">-- Pilih Buku --</option>
                            @foreach($bukuList as $buku)
                                <option value="{{ $buku->id_buku }}" {{ old('buku_id') == $buku->id_buku ? 'selected' : '' }}>
                                    {{ $buku->kd_koleksi }} - {{ $buku->judul }}
                                    @if($buku->tersedia > 0)
                                        (✅ Tersedia: {{ $buku->tersedia }})
                                    @else
                                        (❌ Habis)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-700">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                        @error('buku_id')
                        <div class="absolute right-10 top-3">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        @enderror
                    </div>
                    @error('buku_id')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                    
                    <!-- Info Buku -->
                    <div id="bukuInfo" class="mt-6 p-5 bg-gradient-to-r from-emerald-50 to-green-50 rounded-xl border border-emerald-100 hidden">
                        <h3 class="text-sm font-semibold text-emerald-800 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Detail Buku
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Judul Buku</span>
                                    <span id="infoJudul" class="text-sm font-medium text-gray-800 text-right max-w-[200px] truncate">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Kode Koleksi</span>
                                    <span id="infoKdKoleksi" class="text-sm font-medium text-gray-800 font-mono">-</span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Pengarang</span>
                                    <span id="infoPengarang" class="text-sm font-medium text-gray-800">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-sm text-gray-600">Penerbit</span>
                                    <span id="infoPenerbit" class="text-sm font-medium text-gray-800">-</span>
                                </div>
                            </div>
                            <div class="flex justify-between md:col-span-2 pt-2 border-t border-emerald-200">
                                <div class="text-center">
                                    <span class="text-sm text-gray-600 block">Total Stok</span>
                                    <span id="infoStok" class="text-lg font-bold text-gray-800">0</span>
                                </div>
                                <div class="text-center">
                                    <span class="text-sm text-gray-600 block">Tersedia</span>
                                    <span id="infoTersedia" class="text-lg font-bold text-emerald-600">0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 4: Lama Peminjaman -->
            <div class="p-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Durasi Peminjaman</h2>
                        <p class="text-gray-500 text-sm mt-1">Tentukan lama waktu peminjaman</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Jumlah Hari -->
                    <div>
                        <label for="jumlah_hari" class="block text-sm font-semibold text-gray-700 mb-2">
                            <span class="inline-flex items-center">
                                <svg class="w-4 h-4 mr-1 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Jumlah Hari
                            </span>
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" id="jumlah_hari" name="jumlah_hari" 
                                   value="{{ old('jumlah_hari', $kebijakan->max_wkt_pjm ?? 7) }}"
                                   min="1" max="{{ $kebijakan->max_wkt_pjm ?? 30 }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all duration-300 @error('jumlah_hari') border-red-500 @enderror"
                                   required onchange="hitungJatuhTempo()" oninput="hitungJatuhTempo()">
                            <div class="absolute right-3 top-3">
                                <span class="text-gray-500">hari</span>
                            </div>
                            @error('jumlah_hari')
                            <div class="absolute right-16 top-3">
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            @enderror
                        </div>
                        <div class="mt-2 text-xs text-gray-500 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Maksimal {{ $kebijakan->max_wkt_pjm ?? 30 }} hari sesuai kebijakan
                        </div>
                        @error('jumlah_hari')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $message }}
                        </p>
                        @enderror
                    </div>
                    
                    <!-- Summary Card -->
                    <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-xl border border-amber-200 p-5">
                        <h3 class="text-sm font-semibold text-amber-800 mb-3 flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Ringkasan Peminjaman
                        </h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Tanggal Pinjam</span>
                                <span id="summaryTanggalPinjam" class="text-sm font-medium text-gray-800">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Jatuh Tempo</span>
                                <span id="summaryJatuhTempo" class="text-sm font-medium text-amber-700">-</span>
                            </div>
                            <div class="flex justify-between pt-2 border-t border-amber-200">
                                <span class="text-sm font-medium text-gray-700">Durasi</span>
                                <span id="summaryDurasi" class="text-sm font-bold text-amber-600">0 hari</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="p-8 bg-gray-50 border-t border-gray-200 rounded-b-2xl">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div class="mb-4 md:mb-0">
                    <p class="text-sm text-gray-500">
                        <span class="font-medium">Catatan:</span> Pastikan semua data sudah benar sebelum disimpan
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('admin.peminjaman.index') }}" 
                       class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 flex items-center justify-center group">
                        <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Daftar
                    </a>
                    <button type="submit" 
                            class="px-8 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-medium rounded-xl hover:from-blue-600 hover:to-indigo-700 transform hover:-translate-y-0.5 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center group">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        Simpan Peminjaman
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>


<script>
// Data anggota dan buku dari PHP
const anggotaData = @json($anggotaList->keyBy('id_anggota_detail'));
const bukuData = @json($bukuList->keyBy('id_buku'));
const kebijakan = @json($kebijakan ?? []);

// Fungsi untuk menampilkan info anggota
function getAnggotaInfo(anggotaId) {
    const anggotaInfoDiv = document.getElementById('anggotaInfo');
    if (!anggotaId) {
        anggotaInfoDiv.classList.add('hidden');
        return;
    }
    
    const anggota = anggotaData[anggotaId];
    if (anggota) {
        document.getElementById('infoNama').textContent = anggota.nm_anggota;
        document.getElementById('infoKode').textContent = anggota.kd_anggota;
        document.getElementById('infoJenis').textContent = anggota.jns_anggota || '-';
        document.getElementById('infoJmlPjm').textContent = anggota.jml_pjm || 0;
        
        // Warna peringatan jika sudah mencapai batas
        const jmlPjmEl = document.getElementById('infoJmlPjm');
        if (anggota.jml_pjm >= (kebijakan.max_jml_koleksi || 5)) {
            jmlPjmEl.classList.remove('text-blue-600');
            jmlPjmEl.classList.add('text-red-600');
        } else {
            jmlPjmEl.classList.remove('text-red-600');
            jmlPjmEl.classList.add('text-blue-600');
        }
        
        anggotaInfoDiv.classList.remove('hidden');
    }
}

// Fungsi untuk menampilkan info buku
function getBukuInfo(bukuId) {
    const bukuInfoDiv = document.getElementById('bukuInfo');
    if (!bukuId) {
        bukuInfoDiv.classList.add('hidden');
        return;
    }
    
    const buku = bukuData[bukuId];
    if (buku) {
        document.getElementById('infoJudul').textContent = buku.judul;
        document.getElementById('infoKdKoleksi').textContent = buku.kd_koleksi;
        document.getElementById('infoPengarang').textContent = buku.pengarang;
        document.getElementById('infoPenerbit').textContent = buku.penerbit;
        document.getElementById('infoStok').textContent = buku.stok;
        document.getElementById('infoTersedia').textContent = buku.tersedia;
        
        // Warna peringatan jika tidak tersedia
        const tersediaEl = document.getElementById('infoTersedia');
        if (buku.tersedia < 1) {
            tersediaEl.classList.remove('text-emerald-600');
            tersediaEl.classList.add('text-red-600');
        } else {
            tersediaEl.classList.remove('text-red-600');
            tersediaEl.classList.add('text-emerald-600');
        }
        
        bukuInfoDiv.classList.remove('hidden');
    }
}

// Fungsi untuk menghitung tanggal jatuh tempo
function hitungJatuhTempo() {
    const tanggalPinjam = document.getElementById('tanggal_peminjaman').value;
    const jumlahHari = parseInt(document.getElementById('jumlah_hari').value) || 0;
    const jatuhTempoInput = document.getElementById('tanggal_jatuh_tempo');
    const summaryTanggalPinjam = document.getElementById('summaryTanggalPinjam');
    const summaryJatuhTempo = document.getElementById('summaryJatuhTempo');
    const summaryDurasi = document.getElementById('summaryDurasi');
    
    if (tanggalPinjam) {
        // Format tanggal pinjam untuk summary
        const tanggalPinjamObj = new Date(tanggalPinjam);
        const formattedTanggalPinjam = tanggalPinjamObj.toLocaleDateString('id-ID', {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
        summaryTanggalPinjam.textContent = formattedTanggalPinjam;
    } else {
        summaryTanggalPinjam.textContent = '-';
    }
    
    if (tanggalPinjam && jumlahHari > 0) {
        const tanggal = new Date(tanggalPinjam);
        tanggal.setDate(tanggal.getDate() + jumlahHari);
        
        // Format tanggal jatuh tempo untuk display
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const formattedDate = tanggal.toLocaleDateString('id-ID', options);
        
        jatuhTempoInput.value = formattedDate;
        summaryJatuhTempo.textContent = formattedDate;
        summaryDurasi.textContent = jumlahHari + ' hari';
    } else {
        jatuhTempoInput.value = '';
        summaryJatuhTempo.textContent = '-';
        summaryDurasi.textContent = '0 hari';
    }
}

// Event listeners
document.getElementById('tanggal_peminjaman').addEventListener('change', hitungJatuhTempo);
document.getElementById('jumlah_hari').addEventListener('input', hitungJatuhTempo);

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const anggotaId = document.getElementById('anggota_id').value;
    const bukuId = document.getElementById('buku_id').value;
    
    if (anggotaId) getAnggotaInfo(anggotaId);
    if (bukuId) getBukuInfo(bukuId);
    hitungJatuhTempo();
    
    // Animasi input focus
    const inputs = document.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2');
        });
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2');
        });
    });
});

// Validasi form sebelum submit
document.getElementById('peminjamanForm').addEventListener('submit', function(e) {
    const anggotaId = document.getElementById('anggota_id').value;
    const bukuId = document.getElementById('buku_id').value;
    const jumlahHari = document.getElementById('jumlah_hari').value;
    
    // Basic validation
    if (!anggotaId || !bukuId || !jumlahHari) {
        e.preventDefault();
        // GUNAKAN FUNGSI GLOBAL showToast()
        showToast('Harap lengkapi semua field yang diperlukan.', 'error');
        return false;
    }
    
    // Validasi stok buku
    const buku = bukuData[bukuId];
    if (buku && buku.tersedia < 1) {
        e.preventDefault();
        showToast('Buku yang dipilih tidak tersedia untuk dipinjam.', 'error');
        return false;
    }
    
    // Validasi batas peminjaman anggota
    const anggota = anggotaData[anggotaId];
    if (anggota && anggota.jml_pjm >= (kebijakan.max_jml_koleksi || 5)) {
        e.preventDefault();
        showToast('Anggota telah mencapai batas maksimal peminjaman.', 'error');
        return false;
    }
    
    // Validasi jumlah hari
    const maxHari = kebijakan.max_wkt_pjm || 30;
    if (parseInt(jumlahHari) > maxHari) {
        e.preventDefault();
        showToast(`Jumlah hari tidak boleh melebihi ${maxHari} hari.`, 'error');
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
        Menyimpan...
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

// HAPUS fungsi showToast() yang lama, karena sudah ada di layout
// HAPUS semua script SweetAlert untuk session messages
</script>
@endsection