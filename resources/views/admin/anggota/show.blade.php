@extends('layouts.admin')

@section('title', 'Detail Anggota')
@section('page-title', 'Detail Anggota')
@section('page-description', 'Informasi lengkap anggota perpustakaan')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
        </svg>
        <a href="{{ route('admin.anggota.index') }}" class="text-gray-500 hover:text-blue-600">Data Anggota</a>
    </div>
</li>
<li>
    <div class="flex items-center">
        <svg class="w-4 h-4 mx-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="text-blue-600 font-medium">Detail Anggota</span>
    </div>
</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-gradient-to-r from-blue-500 to-cyan-600 rounded-2xl shadow-xl overflow-hidden">
        <div class="p-6 md:p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-white">Detail Anggota</h1>
                        <p class="text-blue-100 mt-1">{{ $anggota->nm_anggota }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('admin.anggota.edit', $anggota->id_anggota_detail) }}" 
                       class="px-4 py-2 bg-white/20 backdrop-blur-sm text-white font-medium rounded-xl hover:bg-white/30 transition-all duration-300 flex items-center group">
                        <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3">
                        <div class="text-center">
                            <p class="text-sm text-blue-100 font-medium">Kode Anggota</p>
                            <p class="text-xl font-bold text-white mt-1 font-mono tracking-wider">
                                {{ $anggota->kd_anggota }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Profile & Quick Info -->
        <div class="lg:col-span-1">
            <!-- Profile Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden mb-6">
                <div class="p-6">
                    <div class="flex flex-col items-center">
                        <div class="relative mb-4">
                            <div class="w-32 h-32 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-2xl flex items-center justify-center shadow-lg">
                                <span class="text-white text-5xl font-bold">
                                    {{ strtoupper(substr($anggota->nm_anggota, 0, 1)) }}
                                </span>
                            </div>
                            <div class="absolute -bottom-2 -right-2 w-12 h-12 bg-gradient-to-br from-emerald-400 to-emerald-500 rounded-full flex items-center justify-center border-4 border-white shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                        
                        <h2 class="text-xl font-bold text-gray-800 text-center mb-1">{{ $anggota->nm_anggota }}</h2>
                        <p class="text-gray-600 text-center flex items-center justify-center mb-4">
                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                            </svg>
                            {{ $anggota->user->email }}
                        </p>
                        
                        <div class="flex flex-wrap justify-center gap-2">
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold bg-gradient-to-r from-blue-100 to-blue-50 text-blue-800 border border-blue-200">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                </svg>
                                {{ $anggota->kd_anggota }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-semibold {{ $anggota->jk == 'L' ? 'bg-gradient-to-r from-blue-100 to-blue-50 text-blue-800 border border-blue-200' : 'bg-gradient-to-r from-pink-100 to-pink-50 text-pink-800 border border-pink-200' }}">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                {{ $anggota->jenis_kelamin_lengkap }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Cards -->
            <div class="space-y-4">
                <!-- Status Card -->
                <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Status</h3>
                                <p class="text-lg font-bold text-emerald-600 mt-1">
                                    Aktif
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <span class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold bg-gradient-to-r from-emerald-100 to-emerald-50 text-emerald-800 border border-emerald-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Anggota Aktif
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Metadata Cards -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- Jenis Anggota -->
                    <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="p-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-100 to-indigo-50 rounded-lg flex items-center justify-center mb-3 mx-auto">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                            <p class="text-xs text-gray-500 font-medium text-center">Jenis Anggota</p>
                            <p class="text-sm font-semibold text-gray-800 mt-1 text-center">
                                {{ $anggota->jenis_anggota_lengkap }}
                            </p>
                        </div>
                    </div>

                    <!-- Jenis Identitas -->
                    <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="p-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-100 to-purple-50 rounded-lg flex items-center justify-center mb-3 mx-auto">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <p class="text-xs text-gray-500 font-medium text-center">Jenis Identitas</p>
                            <p class="text-sm font-semibold text-gray-800 mt-1 text-center">
                                {{ $anggota->jenis_identitas_lengkap }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Timeline Card -->
                <div class="bg-gradient-to-r from-white to-gray-50 rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="p-5">
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Timeline</h3>
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Tanggal Daftar</p>
                                    <p class="text-sm font-semibold text-gray-800">{{ $anggota->created_at->format('d M Y') }}</p>
                                    <p class="text-xs text-gray-500">{{ $lamaKeanggotaan }}</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Terakhir diperbarui</p>
                                    <p class="text-sm font-semibold text-gray-800">{{ $anggota->updated_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Detailed Information -->
        <div class="lg:col-span-2">
            <!-- Main Details Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="divide-y divide-gray-100">
                    <!-- Stats Section -->
                    <div class="p-6">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-xl text-center">
                                <p class="text-2xl font-bold text-blue-700">{{ $anggota->jml_pjm }}</p>
                                <p class="text-xs text-blue-600 font-medium mt-1">Total Pinjaman</p>
                            </div>
                            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 p-4 rounded-xl text-center">
                                <p class="text-2xl font-bold text-emerald-700">{{ $usia }}</p>
                                <p class="text-xs text-emerald-600 font-medium mt-1">Usia</p>
                            </div>
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-xl text-center">
                                <p class="text-2xl font-bold text-purple-700">{{ $anggota->created_at->diffInDays(now()) }}</p>
                                <p class="text-xs text-purple-600 font-medium mt-1">Hari Terdaftar</p>
                            </div>
                            <div class="bg-gradient-to-br from-amber-50 to-amber-100 p-4 rounded-xl text-center">
                                <p class="text-2xl font-bold text-amber-700">{{ $anggota->created_at->format('Y') }}</p>
                                <p class="text-xs text-amber-600 font-medium mt-1">Tahun Daftar</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pribadi -->
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Left Column -->
                            <div class="space-y-6">
                                <!-- Nama Akun -->
                                <div>
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2 block">Nama Akun</label>
                                    <div class="flex items-center p-3 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span class="text-gray-800 font-medium">{{ $anggota->user->name }}</span>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2 block">Email</label>
                                    <div class="flex items-center p-3 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-gray-800 font-medium">{{ $anggota->user->email }}</span>
                                    </div>
                                </div>

                                <!-- Tempat Lahir -->
                                <div>
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2 block">Tempat Lahir</label>
                                    <div class="flex items-center p-3 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span class="text-gray-800 font-medium">{{ $anggota->tp_lahir ?? 'Tidak diketahui' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-6">
                                <!-- Tanggal Lahir -->
                                <div>
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2 block">Tanggal Lahir</label>
                                    <div class="flex items-center p-3 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-gray-800 font-medium">
                                            @if($anggota->tg_lahir)
                                                {{ $anggota->tg_lahir->format('d F Y') }}
                                            @else
                                                Tidak diketahui
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- No. HP/Telepon -->
                                <div>
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2 block">No. HP/Telepon</label>
                                    <div class="flex items-center p-3 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                        <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-gray-800 font-medium">{{ $anggota->no_hp }}</span>
                                    </div>
                                </div>

                                <!-- Status Informasi -->
                                <div>
                                    <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2 block">Status Informasi</label>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="flex flex-col items-center p-3 bg-gradient-to-br from-green-50 to-green-100 rounded-xl">
                                            <p class="text-xs text-green-600 font-medium">Hak Akses</p>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 mt-1">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ ucfirst($anggota->user->hak_akses ?? 'anggota') }}
                                            </span>
                                        </div>
                                        <div class="flex flex-col items-center p-3 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl">
                                            <p class="text-xs text-blue-600 font-medium">Email</p>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $anggota->user->email_verified_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} mt-1">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ $anggota->user->email_verified_at ? 'Terverifikasi' : 'Belum' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Identitas -->
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Nomor Identitas -->
                            <div>
                                <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2 block">Nomor Identitas</label>
                                <div class="flex items-center p-3 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200">
                                    <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/>
                                    </svg>
                                    <span class="text-gray-800 font-medium">{{ $anggota->no_id }}</span>
                                </div>
                            </div>

                            <!-- Total Pinjaman -->
                            <div>
                                <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2 block">Total Pinjaman</label>
                                <div class="flex items-center justify-center p-3 bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-xl">
                                    <svg class="w-6 h-6 text-emerald-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <div class="text-center">
                                        <p class="text-2xl font-bold text-emerald-700">{{ $anggota->jml_pjm }}</p>
                                        <p class="text-xs text-emerald-600 font-medium">buku</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alamat Lengkap -->
                    <div class="p-8">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-blue-50 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Alamat Lengkap</h3>
                                <p class="text-sm text-gray-500">Tempat tinggal anggota</p>
                            </div>
                        </div>
                        <div class="bg-gradient-to-br from-gray-50 to-white rounded-xl p-5 border border-gray-200">
                            <div class="prose prose-sm max-w-none text-gray-600">
                                {!! nl2br(e($anggota->alamat)) !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Peminjaman Terbaru -->
            @if($anggota->peminjaman->count() > 0)
            <div class="mt-6 bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-100 to-indigo-50 rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Riwayat Pinjaman Terbaru</h3>
                            <p class="text-sm text-gray-500">{{ $anggota->peminjaman->count() }} transaksi ditemukan</p>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buku</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($anggota->peminjaman->take(5) as $peminjaman)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center">
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-gray-900">{{ $peminjaman->buku->judul ?? 'Buku tidak ditemukan' }}</p>
                                                <p class="text-xs text-gray-500">{{ $peminjaman->buku->kd_buku ?? '' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-900">
                                        {{ $peminjaman->tgl_pinjam ? \Carbon\Carbon::parse($peminjaman->tgl_pinjam)->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                                            {{ $peminjaman->status == 'selesai' ? 'bg-gradient-to-r from-green-100 to-green-50 text-green-800 border border-green-200' : 
                                               ($peminjaman->status == 'dipinjam' ? 'bg-gradient-to-r from-yellow-100 to-yellow-50 text-yellow-800 border border-yellow-200' : 
                                               'bg-gradient-to-r from-gray-100 to-gray-50 text-gray-800 border border-gray-200') }}">
                                            @if($peminjaman->status == 'selesai')
                                                <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Selesai
                                            @elseif($peminjaman->status == 'dipinjam')
                                                <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                Dipinjam
                                            @else
                                                <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                {{ ucfirst($peminjaman->status) }}
                                            @endif
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div class="mt-6 flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                <a href="{{ route('admin.anggota.edit', $anggota->id_anggota_detail) }}" 
                   class="px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-600 text-white font-medium rounded-xl hover:from-blue-600 hover:to-cyan-700 transform hover:-translate-y-0.5 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center group">
                    <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Anggota
                </a>
                <button onclick="deleteAnggota('{{ route('admin.anggota.destroy', $anggota->id_anggota_detail) }}', '{{ addslashes($anggota->nm_anggota) }}')"
                        class="px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white font-medium rounded-xl hover:from-red-600 hover:to-red-700 transform hover:-translate-y-0.5 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center group">
                    <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus Anggota
                </button>
                <a href="{{ route('admin.anggota.index') }}" 
                   class="px-6 py-3 border-2 border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-300 flex items-center justify-center group">
                    <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// SweetAlert for Delete Confirmation
function deleteAnggota(url, nama) {
    Swal.fire({
        title: 'Hapus Anggota?',
        html: `<div class="text-left">
            <p>Anda akan menghapus anggota:</p>
            <p class="font-semibold text-base mt-1">"${nama}"</p>
            <p class="text-xs text-gray-600 mt-2">Data yang dihapus tidak dapat dikembalikan.</p>
        </div>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true,
        backdrop: 'rgba(0,0,0,0.5)'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create form dynamically
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;

            // Add CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Add method spoofing
            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';

            form.appendChild(csrfToken);
            form.appendChild(method);
            document.body.appendChild(form);

            form.submit();
        }
    });
}
</script>

<style>
/* Custom styles for prose content */
.prose {
    line-height: 1.75;
}

.prose p {
    margin-bottom: 0.75rem;
}

.prose p:last-child {
    margin-bottom: 0;
}

/* Smooth animations */
.group:hover .group-hover\:rotate-12 {
    transform: rotate(12deg);
}

.group:hover .group-hover\:-translate-x-1 {
    transform: translateX(-4px);
}

/* Hover effects for table rows */
tr.hover\:bg-gray-50:hover {
    background-color: rgba(249, 250, 251, var(--tw-bg-opacity));
}
</style>

<!-- SweetAlert for Success/Error Messages -->
@if (session('success'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        timer: 3000,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
        background: '#10B981',
        color: 'white',
        iconColor: 'white'
    });
});
</script>
@endif

@if (session('error') || $errors->any())
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'error',
        title: 'Error!',
        text: '{{ session('error') ?: "Terdapat kesalahan pada data yang diinput" }}',
        timer: 4000,
        showConfirmButton: true,
        background: '#EF4444',
        color: 'white',
        iconColor: 'white'
    });
});
</script>
@endif
@endsection