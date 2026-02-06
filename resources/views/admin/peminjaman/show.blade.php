@extends('layouts.admin')

@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')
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
        <span class="text-blue-600 font-medium">Detail Peminjaman</span>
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
                    <div class="w-14 h-14 bg-white/20 rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-white">Detail Peminjaman</h1>
                        <p class="text-blue-100 mt-1">Informasi lengkap transaksi peminjaman buku</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-white/10 rounded-xl p-4">
                        <div class="text-center">
                            <p class="text-sm text-blue-100 font-medium">No. Transaksi</p>
                            <p class="text-2xl font-bold text-white mt-1 font-mono tracking-wider">
                                {{ $peminjaman->no_transaksi_peminjaman }}
                            </p>
                        </div>
                    </div>
                    
                    @php
                        $statusColors = [
                            'dipinjam' => 'bg-yellow-500 text-white',
                            'dikembalikan' => 'bg-green-500 text-white',
                            'terlambat' => 'bg-red-500 text-white',
                        ];
                        $statusText = [
                            'dipinjam' => 'Dipinjam',
                            'dikembalikan' => 'Dikembalikan',
                            'terlambat' => 'Terlambat',
                        ];
                    @endphp
                    <div class="bg-white/10 rounded-xl px-6 py-3">
                        <span class="text-sm font-semibold text-blue-100 mr-2">Status:</span>
                        <span class="px-4 py-1.5 inline-flex text-sm leading-5 font-semibold rounded-full {{ $statusColors[$peminjaman->status] ?? 'bg-gray-500 text-white' }}">
                            {{ $statusText[$peminjaman->status] ?? $peminjaman->status }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Keterlambatan -->
    @if($peminjaman->status === 'dipinjam' && $peminjaman->terlambat())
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
                            Terlambat <span class="font-bold text-white">{{ $peminjaman->hitungKeterlambatan() }} hari</span>.
                            @if($peminjaman->snapshot_denda && $peminjaman->snapshot_denda > 0)
                                Denda yang harus dibayar: 
                                <span class="font-bold text-xl text-white ml-2">
                                    Rp {{ number_format($peminjaman->hitungDenda(), 0, ',', '.') }}
                                </span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Timeline Status -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="p-8">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Timeline Peminjaman</h2>
                    <p class="text-gray-500 text-sm mt-1">Jadwal dan status peminjaman</p>
                </div>
            </div>
            
            <div class="relative">
                <!-- Timeline line -->
                <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gray-200"></div>
                
                <div class="space-y-8 relative">
                    <!-- Step 1: Peminjaman -->
                    <div class="flex items-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center z-10">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="ml-6 flex-1">
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-5 border border-blue-100">
                                <h3 class="text-sm font-semibold text-blue-800 mb-2">Tanggal Peminjaman</h3>
                                <p class="text-lg font-bold text-gray-800">{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->translatedFormat('l, d F Y') }}</p>
                                <div class="mt-2 text-sm text-gray-600">
                                    <span class="font-medium">Petugas:</span> {{ $peminjaman->petugas->name ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 2: Jatuh Tempo -->
                    <div class="flex items-center">
                        <div class="w-16 h-16 {{ $peminjaman->terlambat() ? 'bg-red-100' : 'bg-amber-100' }} rounded-full flex items-center justify-center z-10">
                            <svg class="w-8 h-8 {{ $peminjaman->terlambat() ? 'text-red-600' : 'text-amber-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="ml-6 flex-1">
                            <div class="bg-gradient-to-r {{ $peminjaman->terlambat() ? 'from-red-50 to-pink-50 border-red-100' : 'from-amber-50 to-orange-50 border-amber-100' }} rounded-xl p-5 border">
                                <h3 class="text-sm font-semibold {{ $peminjaman->terlambat() ? 'text-red-800' : 'text-amber-800' }} mb-2">Jatuh Tempo</h3>
                                <p class="text-lg font-bold text-gray-800">{{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->translatedFormat('l, d F Y') }}</p>
                                <div class="mt-2 text-sm text-gray-600">
                                    <span class="font-medium">Durasi Peminjaman:</span> {{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->diffInDays($peminjaman->tanggal_jatuh_tempo) }} hari
                                </div>
                                @if($peminjaman->terlambat())
                                    <div class="mt-2">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                            </svg>
                                            Terlambat {{ $peminjaman->hitungKeterlambatan() }} hari
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 3: Status Saat Ini -->
                    <div class="flex items-center">
                        <div class="w-16 h-16 {{ $peminjaman->status === 'dikembalikan' ? 'bg-green-100' : ($peminjaman->status === 'terlambat' ? 'bg-red-100' : 'bg-blue-100') }} rounded-full flex items-center justify-center z-10">
                            <svg class="w-8 h-8 {{ $peminjaman->status === 'dikembalikan' ? 'text-green-600' : ($peminjaman->status === 'terlambat' ? 'text-red-600' : 'text-blue-600') }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($peminjaman->status === 'dikembalikan')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                @endif
                            </svg>
                        </div>
                        <div class="ml-6 flex-1">
                            <div class="bg-gradient-to-r {{ $peminjaman->status === 'dikembalikan' ? 'from-green-50 to-emerald-50 border-green-100' : ($peminjaman->status === 'terlambat' ? 'from-red-50 to-pink-50 border-red-100' : 'from-blue-50 to-indigo-50 border-blue-100') }} rounded-xl p-5 border">
                                <h3 class="text-sm font-semibold {{ $peminjaman->status === 'dikembalikan' ? 'text-green-800' : ($peminjaman->status === 'terlambat' ? 'text-red-800' : 'text-blue-800') }} mb-2">Status Saat Ini</h3>
                                <p class="text-lg font-bold text-gray-800">{{ $statusText[$peminjaman->status] ?? $peminjaman->status }}</p>
                                <div class="mt-2 text-sm text-gray-600">
                                    <span class="font-medium">Terakhir Diperbarui:</span> {{ $peminjaman->updated_at->translatedFormat('l, d F Y H:i') }}
                                </div>
                                @if($peminjaman->status === 'dipinjam' && $peminjaman->terlambat())
                                    <div class="mt-3">
                                        <div class="text-sm text-gray-600 mb-1">
                                            <span class="font-medium">Total Keterlambatan:</span> {{ $peminjaman->hitungKeterlambatan() }} hari
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            <span class="font-medium">Denda:</span> Rp {{ number_format($peminjaman->hitungDenda(), 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Detail -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Informasi Anggota -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="p-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Informasi Anggota</h2>
                        <p class="text-gray-500 text-sm mt-1">Data lengkap anggota peminjam</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                            <span class="text-indigo-600 font-bold text-lg">{{ substr($peminjaman->anggota->nm_anggota ?? 'NA', 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-lg">{{ $peminjaman->anggota->nm_anggota ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-500 font-mono">{{ $peminjaman->anggota->kd_anggota ?? 'N/A' }}</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Jenis Kelamin</p>
                            <p class="font-medium text-gray-800">{{ $peminjaman->anggota->jk == 'L' ? 'Laki-laki' : ($peminjaman->anggota->jk == 'P' ? 'Perempuan' : 'N/A') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Jenis Anggota</p>
                            <p class="font-medium text-gray-800">{{ $peminjaman->anggota->jns_anggota ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Peminjaman</p>
                            <p class="font-medium text-gray-800">{{ $peminjaman->anggota->jml_pjm ?? 0 }} kali</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Nomor HP</p>
                            <p class="font-medium text-gray-800">{{ $peminjaman->anggota->no_hp ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Buku -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
            <div class="p-8">
                <div class="flex items-center mb-6">
                    <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Informasi Buku</h2>
                        <p class="text-gray-500 text-sm mt-1">Detail buku yang dipinjam</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-lg">{{ $peminjaman->buku->judul ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-500 font-mono">{{ $peminjaman->buku->kd_koleksi ?? 'N/A' }}</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Pengarang</p>
                            <p class="font-medium text-gray-800">{{ $peminjaman->buku->pengarang ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Penerbit</p>
                            <p class="font-medium text-gray-800">{{ $peminjaman->buku->penerbit ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Tahun Terbit</p>
                            <p class="font-medium text-gray-800">{{ $peminjaman->buku->tahun ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Jenis Koleksi</p>
                            <p class="font-medium text-gray-800">{{ $peminjaman->buku->jenisKoleksi->nama ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Jenis Media</p>
                            <p class="font-medium text-gray-800">{{ $peminjaman->buku->jenisMedia->nama ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Status Buku</p>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $peminjaman->buku->status == 'available' ? 'bg-green-100 text-green-800' : 
                                   ($peminjaman->buku->status == 'unavailable' ? 'bg-red-100 text-red-800' : 
                                   'bg-yellow-100 text-yellow-800') }}">
                                {{ $peminjaman->buku->status == 'available' ? 'Tersedia' : 
                                   ($peminjaman->buku->status == 'unavailable' ? 'Tidak Tersedia' : 
                                   'Rusak') }}
                            </span>
                        </div>
                    </div>
                    
                    @if($peminjaman->buku->deskripsi)
                        <div class="pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-500 mb-2">Deskripsi Buku</p>
                            <p class="text-gray-700 text-sm leading-relaxed">{{ $peminjaman->buku->deskripsi }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Informasi Pengembalian (jika sudah dikembalikan) -->
    @if($peminjaman->pengembalian)
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="p-8">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Informasi Pengembalian</h2>
                    <p class="text-gray-500 text-sm mt-1">Detail proses pengembalian buku</p>
                </div>
            </div>
            
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100 p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600 mb-1">No. Transaksi</p>
                        <p class="font-bold text-gray-800 font-mono">{{ $peminjaman->pengembalian->no_transaksi_kembali }}</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600 mb-1">Tanggal Kembali</p>
                        <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($peminjaman->pengembalian->tanggal_kembali)->translatedFormat('d M Y') }}</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-12 h-12 {{ $peminjaman->pengembalian->denda > 0 ? 'bg-red-100' : 'bg-green-100' }} rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 {{ $peminjaman->pengembalian->denda > 0 ? 'text-red-600' : 'text-green-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600 mb-1">Denda</p>
                        <p class="font-bold {{ $peminjaman->pengembalian->denda > 0 ? 'text-red-600' : 'text-green-600' }}">
                            Rp {{ number_format($peminjaman->pengembalian->denda, 0, ',', '.') }}
                        </p>
                    </div>
                    
                    <div class="text-center">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-gray-600 mb-1">Durasi Aktual</p>
                        <p class="font-bold text-gray-800">
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->diffInDays($peminjaman->pengembalian->tanggal_kembali) }} hari
                        </p>
                    </div>
                </div>
                
                @if($peminjaman->pengembalian->keterangan)
                    <div class="mt-6 pt-6 border-t border-green-200">
                        <p class="text-sm text-gray-500 mb-2">Keterangan Pengembalian</p>
                        <p class="text-gray-700 text-sm bg-white p-4 rounded-lg border border-green-100">{{ $peminjaman->pengembalian->keterangan }}</p>
                    </div>
                @endif
                
                <div class="mt-6 pt-6 border-t border-green-200">
                    <p class="text-sm text-gray-500">
                        <span class="font-medium">Petugas:</span> {{ $peminjaman->pengembalian->petugas->name ?? 'N/A' }} • 
                        <span class="font-medium">Waktu:</span> {{ $peminjaman->pengembalian->created_at->translatedFormat('l, d F Y H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Action Buttons -->
    <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div class="mb-6 md:mb-0">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Aksi</h3>
                    <p class="text-sm text-gray-500">Kelola data peminjaman ini</p>
                </div>
                
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.peminjaman.index') }}" 
                       class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 hover:border-gray-400 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Daftar
                    </a>
                    
                    <a href="{{ route('admin.peminjaman.cetak', $peminjaman->id_peminjaman) }}" 
                       target="_blank"
                       class="px-6 py-3 bg-gradient-to-r from-purple-500 to-indigo-600 text-white font-medium rounded-xl hover:from-purple-600 hover:to-indigo-700 flex items-center justify-center shadow">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak Detail
                    </a>
                    
                    @if($peminjaman->status === 'dipinjam')
                        <a href="{{ route('admin.peminjaman.edit', $peminjaman->id_peminjaman) }}" 
                           class="px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-medium rounded-xl hover:from-amber-600 hover:to-orange-700 flex items-center justify-center shadow">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit Peminjaman
                        </a>
                        
                        <a href="{{ route('admin.peminjaman.pengembalian', $peminjaman->id_peminjaman) }}" 
                           class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white font-medium rounded-xl hover:from-green-600 hover:to-emerald-700 flex items-center justify-center shadow">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Proses Pengembalian
                        </a>
                    @endif
                    
                    @if(!$peminjaman->pengembalian)
                        <form action="{{ route('admin.peminjaman.destroy', $peminjaman->id_peminjaman) }}" 
                              method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus peminjaman ini?')"
                              class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-6 py-3 bg-gradient-to-r from-red-500 to-pink-600 text-white font-medium rounded-xl hover:from-red-600 hover:to-pink-700 flex items-center justify-center shadow">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Hapus Peminjaman
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fungsi untuk menghitung selisih hari
function hitungSelisihHari(tanggalAwal, tanggalAkhir) {
    const satuHari = 24 * 60 * 60 * 1000; // miliseconds dalam satu hari
    const diffDays = Math.round(Math.abs((tanggalAkhir - tanggalAwal) / satuHari));
    return diffDays;
}

// Validasi konfirmasi hapus dengan pesan khusus
document.addEventListener('DOMContentLoaded', function() {
    const deleteForms = document.querySelectorAll('form[onsubmit]');
    deleteForms.forEach(form => {
        form.onsubmit = function(e) {
            const confirmMessage = 'Apakah Anda yakin ingin menghapus peminjaman ini?';
            if (!confirm(confirmMessage)) {
                e.preventDefault();
                return false;
            }
            return true;
        };
    });
});
</script>
@endsection