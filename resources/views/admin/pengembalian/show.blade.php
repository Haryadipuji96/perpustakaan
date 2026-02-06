@extends('layouts.admin')

@section('title', 'Detail Pengembalian')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <!-- Header -->
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <div class="flex items-center mb-2">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-800">Detail Pengembalian</h1>
                                <p class="text-gray-600 mt-1">Informasi lengkap transaksi pengembalian buku</p>
                            </div>
                        </div>
                        <div class="mt-4 p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-green-700">
                                <span class="font-semibold">No. Transaksi Pengembalian:</span> 
                                <span class="font-mono text-lg font-bold">{{ $pengembalian->no_transaksi_kembali }}</span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Tombol Cetak -->
                    <a href="{{ route('admin.pengembalian.cetak', $pengembalian->id_pengembalian) }}" 
                       target="_blank"
                       class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Cetak Bukti
                    </a>
                </div>

                <!-- Informasi Pengembalian -->
                <div class="mb-8">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">🔄 Informasi Pengembalian</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Tanggal Kembali</label>
                                <p class="mt-1 text-gray-900">{{ \Carbon\Carbon::parse($pengembalian->tanggal_kembali)->translatedFormat('l, d F Y') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Waktu Transaksi</label>
                                <p class="mt-1 text-gray-900">{{ $pengembalian->created_at->translatedFormat('H:i:s') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Keterlambatan</label>
                                <p class="mt-1 {{ $keterlambatan > 0 ? 'text-red-600 font-bold' : 'text-green-600' }}">
                                    {{ $keterlambatan }} hari
                                </p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Denda</label>
                                <p class="mt-1 text-2xl font-bold {{ $pengembalian->denda > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}
                                </p>
                                @if($pengembalian->denda > 0)
                                    <p class="text-sm text-gray-500 mt-1">
                                        Snapshot denda: Rp {{ number_format($pengembalian->snapshot_denda, 0, ',', '.') }}/hari
                                    </p>
                                @endif
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Petugas</label>
                                <p class="mt-1 text-gray-900">{{ $pengembalian->petugas->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    @if($pengembalian->keterangan)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <label class="block text-sm font-medium text-gray-500 mb-2">Keterangan</label>
                            <p class="text-gray-700 bg-gray-50 p-4 rounded-lg">{{ $pengembalian->keterangan }}</p>
                        </div>
                    @endif
                </div>

                <!-- Informasi Peminjaman Terkait -->
                <div class="mb-8">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">📋 Informasi Peminjaman Terkait</h2>
                    <div class="bg-blue-50 p-6 rounded-lg">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">No. Transaksi Peminjaman</label>
                                    <p class="mt-1 text-gray-900 font-semibold">{{ $pengembalian->peminjaman->no_transaksi_peminjaman ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Tanggal Peminjaman</label>
                                    <p class="mt-1 text-gray-900">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_peminjaman)->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Jatuh Tempo</label>
                                    <p class="mt-1 text-gray-900">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_jatuh_tempo)->format('d/m/Y') }}</p>
                                </div>
                            </div>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Lama Peminjaman</label>
                                    <p class="mt-1 text-gray-900">
                                        {{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_peminjaman)->diffInDays($pengembalian->peminjaman->tanggal_jatuh_tempo) }} hari
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Status Peminjaman</label>
                                    <p class="mt-1">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Dikembalikan
                                        </span>
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Petugas Peminjaman</label>
                                    <p class="mt-1 text-gray-900">{{ $pengembalian->peminjaman->petugas->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-between items-center pt-6 border-t">
                    <a href="{{ route('admin.pengembalian.index') }}" 
                       class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Daftar
                    </a>
                    
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.peminjaman.show', $pengembalian->peminjaman_id) }}" 
                           class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            Lihat Peminjaman
                        </a>
                        
                        <a href="{{ route('admin.pengembalian.cetak', $pengembalian->id_pengembalian) }}" 
                           target="_blank"
                           class="px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                            </svg>
                            Cetak Bukti
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection