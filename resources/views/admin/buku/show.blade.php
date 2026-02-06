@extends('layouts.admin')

@section('title', 'Detail Buku')
@section('page-title', 'Detail Buku')
@section('page-description', 'Informasi lengkap buku perpustakaan')

@section('breadcrumb')
<li>
    <div class="flex items-center">
        <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
        </svg>
        <a href="{{ route('admin.buku.index') }}" class="text-gray-500 hover:text-blue-600">Data Buku</a>
    </div>
</li>
<li>
    <div class="flex items-center">
        <svg class="w-4 h-4 mx-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="text-blue-600 font-medium">Detail Buku</span>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl md:text-3xl font-bold text-white">Detail Buku</h1>
                        <p class="text-blue-100 mt-1">{{ $buku->judul }}</p>
                    </div>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-center">
                        <p class="text-sm text-blue-100 font-medium">Kode Koleksi</p>
                        <p class="text-2xl font-bold text-white mt-1 font-mono tracking-wider">
                            {{ $buku->kd_koleksi }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Cover & Quick Info -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <!-- Cover Image -->
                <div class="p-6">
                    <div class="aspect-[3/4] w-full bg-gradient-to-br from-gray-50 to-white rounded-xl overflow-hidden border border-gray-200 shadow-sm">
                        @if ($buku->cover_url)
                            <img src="{{ asset('storage/' . str_replace('/storage/', '', $buku->cover_url)) }}" 
                                 alt="{{ $buku->judul }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100">
                                <svg class="w-20 h-20 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <p class="text-sm text-gray-400 text-center px-4">Tidak ada cover</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="px-6 pb-6 space-y-4">
                    <!-- Kode Koleksi Card -->
                    <div class="bg-gradient-to-r from-blue-50 to-white p-4 rounded-xl border border-blue-100">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Kode Koleksi</p>
                                <p class="text-xl font-bold text-gray-800 mt-1 font-mono">{{ $buku->kd_koleksi }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Status Card -->
                    <div class="bg-gradient-to-r from-emerald-50 to-white p-4 rounded-xl border border-emerald-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Status Ketersediaan</p>
                                <p class="text-2xl font-bold {{ $buku->tersedia > 0 ? 'text-emerald-600' : 'text-red-600' }} mt-1">
                                    {{ $buku->tersedia }} / {{ $buku->stok }}
                                </p>
                            </div>
                            <div class="w-10 h-10 {{ $buku->tersedia > 0 ? 'bg-emerald-100' : 'bg-red-100' }} rounded-lg flex items-center justify-center">
                                @if ($buku->tersedia > 0)
                                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                @endif
                            </div>
                        </div>
                        <div class="mt-3">
                            @php
                                $statusColors = [
                                    'available' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    'unavailable' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    'damaged' => 'bg-red-100 text-red-800 border-red-200',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium {{ $statusColors[$buku->status ?? ''] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
                                @if ($buku->status == 'available')
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Tersedia
                                @elseif($buku->status == 'unavailable')
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Tidak Tersedia
                                @elseif($buku->status == 'damaged')
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.346 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                    Rusak
                                @else
                                    {{ $buku->status ?? 'Unknown' }}
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Jenis Koleksi Card -->
                    <div class="bg-gradient-to-r from-purple-50 to-white p-4 rounded-xl border border-purple-100">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Jenis Koleksi</p>
                                <p class="text-lg font-semibold text-gray-800 mt-1">
                                    {{ $buku->jenisKoleksi->nama_jenis_koleksi ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Jenis Media Card -->
                    <div class="bg-gradient-to-r from-indigo-50 to-white p-4 rounded-xl border border-indigo-100">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 font-medium">Jenis Media</p>
                                <p class="text-lg font-semibold text-gray-800 mt-1">
                                    {{ $buku->jenisMedia->nama_jenis_media ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Detailed Information -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="divide-y divide-gray-100">
                    <!-- Book Header -->
                    <div class="p-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $buku->judul }}</h2>
                        <p class="text-lg text-gray-600 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            oleh <span class="font-semibold ml-1">{{ $buku->pengarang }}</span>
                        </p>
                    </div>

                    <!-- Informasi Buku -->
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Left Column -->
                            <div class="space-y-5">
                                <!-- Penerbit -->
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 mb-1 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                        Penerbit
                                    </p>
                                    <p class="text-gray-800 font-medium">{{ $buku->penerbit }}</p>
                                </div>

                                <!-- Tahun Terbit -->
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 mb-1 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        Tahun Terbit
                                    </p>
                                    <p class="text-gray-800 font-medium">{{ $buku->tahun }}</p>
                                </div>

                                <!-- Cetakan -->
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 mb-1 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                        </svg>
                                        Cetakan
                                    </p>
                                    <p class="text-gray-800 font-medium">{{ $buku->cetakan ?? '-' }}</p>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-5">
                                <!-- Edisi -->
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 mb-1 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                        </svg>
                                        Edisi
                                    </p>
                                    <p class="text-gray-800 font-medium">{{ $buku->edisi ?? '-' }}</p>
                                </div>

                                <!-- ISBN -->
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 mb-1 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                        </svg>
                                        ISBN
                                    </p>
                                    <p class="text-gray-800 font-medium font-mono">{{ $buku->isbn ?? '-' }}</p>
                                </div>

                                <!-- Stok Info -->
                                <div>
                                    <p class="text-sm font-semibold text-gray-500 mb-1 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        Informasi Stok
                                    </p>
                                    <div class="flex items-center space-x-4">
                                        <div class="text-center">
                                            <p class="text-2xl font-bold text-gray-800">{{ $buku->stok }}</p>
                                            <p class="text-xs text-gray-500">Total</p>
                                        </div>
                                        <div class="h-8 w-px bg-gray-200"></div>
                                        <div class="text-center">
                                            <p class="text-2xl font-bold {{ $buku->tersedia > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                                {{ $buku->tersedia }}
                                            </p>
                                            <p class="text-xs text-gray-500">Tersedia</p>
                                        </div>
                                        <div class="h-8 w-px bg-gray-200"></div>
                                        <div class="text-center">
                                            <p class="text-2xl font-bold text-amber-600">{{ $buku->stok - $buku->tersedia }}</p>
                                            <p class="text-xs text-gray-500">Dipinjam</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    @if ($buku->deskripsi)
                    <div class="p-8">
                        <div class="flex items-center mb-4">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-6m-7.25-2.25h5m-5 3h5m-5 3h5M9.5 9.5h.01v.01H9.5zm.01 3h.01v.01H9.51zm.01 3h.01v.01H9.51z"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-800">Deskripsi</h3>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <div class="prose prose-sm max-w-none text-gray-600">
                                {!! nl2br(e($buku->deskripsi)) !!}
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Metadata -->
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500">Dibuat pada</p>
                                <p class="text-gray-800 font-medium">{{ $buku->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Terakhir diperbarui</p>
                                <p class="text-gray-800 font-medium">{{ $buku->updated_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                <a href="{{ route('admin.buku.edit', $buku->id_buku) }}" 
                   class="px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-600 text-white font-medium rounded-xl hover:from-blue-600 hover:to-cyan-700 transform hover:-translate-y-0.5 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center group">
                    <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Buku
                </a>
                <button onclick="deleteBuku('{{ route('admin.buku.destroy', $buku->id_buku) }}', '{{ addslashes($buku->judul) }}')"
                        class="px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white font-medium rounded-xl hover:from-red-600 hover:to-red-700 transform hover:-translate-y-0.5 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center group">
                    <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Hapus Buku
                </button>
                <a href="{{ route('admin.buku.index') }}" 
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
function deleteBuku(url, judul) {
    Swal.fire({
        title: 'Hapus Buku?',
        html: `<div class="text-left">
            <p>Anda akan menghapus buku:</p>
            <p class="font-semibold text-base mt-1">"${judul}"</p>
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
</style>
@endsection