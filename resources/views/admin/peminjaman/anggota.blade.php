@extends('layouts.admin')

@section('title', 'Peminjaman Anggota - ' . $anggota->nm_anggota)
@section('page-title', 'Peminjaman Anggota')
@section('page-description', 'Semua transaksi peminjaman oleh ' . $anggota->nm_anggota)

@section('breadcrumb')
<li>
    <span class="inline-flex items-center">
        <svg class="w-4 h-4 mr-2 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
        </svg>
        <a href="{{ route('admin.peminjaman.index') }}" class="text-gray-500 hover:text-blue-600">Data Peminjaman</a>
    </span>
</li>
<li>
    <div class="flex items-center">
        <svg class="w-4 h-4 mx-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>
        <span class="text-blue-600 font-medium">{{ $anggota->nm_anggota }}</span>
    </div>
</li>
@endsection

@section('content')
<div class="space-y-5">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl shadow-xl overflow-hidden">
        <div class="p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center mr-4">
                        <span class="text-white font-bold text-xl">{{ substr($anggota->nm_anggota, 0, 1) }}</span>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white">{{ $anggota->nm_anggota }}</h1>
                        <p class="text-blue-100 mt-1">
                            Kode: <span class="font-mono font-bold">{{ $anggota->kd_anggota }}</span> • 
                            Jenis: <span class="font-semibold">{{ $anggota->jns_anggota }}</span>
                        </p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div class="text-center bg-white/10 backdrop-blur-sm rounded-lg p-3">
                        <p class="text-xs text-blue-100">Total</p>
                        <p class="text-2xl font-bold text-white">{{ $stats['total'] }}</p>
                    </div>
                    <div class="text-center bg-white/10 backdrop-blur-sm rounded-lg p-3">
                        <p class="text-xs text-blue-100">Dipinjam</p>
                        <p class="text-2xl font-bold text-yellow-300">{{ $stats['dipinjam'] }}</p>
                    </div>
                    <div class="text-center bg-white/10 backdrop-blur-sm rounded-lg p-3">
                        <p class="text-xs text-blue-100">Dikembalikan</p>
                        <p class="text-2xl font-bold text-green-300">{{ $stats['dikembalikan'] }}</p>
                    </div>
                    <div class="text-center bg-white/10 backdrop-blur-sm rounded-lg p-3">
                        <p class="text-xs text-blue-100">Terlambat</p>
                        <p class="text-2xl font-bold text-red-300">{{ $stats['terlambat'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Transaction List -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-800 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Semua Transaksi Peminjaman
            </h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaksi</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Buku</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($anggota->peminjaman as $index => $peminjaman)
                    <tr class="hover:bg-gray-50 {{ $peminjaman->terlambat() ? 'bg-red-50' : '' }}">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="text-sm font-medium text-gray-900">{{ $loop->iteration }}</span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="text-xs font-mono font-bold text-blue-600">{{ $peminjaman->no_transaksi_peminjaman }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div>
                                <p class="text-sm font-medium text-gray-900 truncate max-w-[150px]">{{ $peminjaman->buku->judul ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500">{{ $peminjaman->buku->kd_koleksi ?? 'N/A' }}</p>
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="space-y-1">
                                <div class="text-xs">
                                    <span class="text-gray-500">Pinjam:</span>
                                    <span class="ml-1 font-medium">{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->format('d/m/Y') }}</span>
                                </div>
                                <div class="text-xs">
                                    <span class="text-gray-500">Jatuh:</span>
                                    <span class="ml-1 font-medium {{ $peminjaman->terlambat() ? 'text-red-600' : '' }}">
                                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d/m/Y') }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'dipinjam' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'dikembalikan' => 'bg-green-100 text-green-800 border-green-200',
                                ];
                                $statusText = $peminjaman->status == 'dipinjam' && $peminjaman->terlambat() ? 'Terlambat' : $peminjaman->status;
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium border {{ $statusColors[$peminjaman->status] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $statusText }}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex space-x-1">
                                <a href="{{ route('admin.peminjaman.show', $peminjaman->id_peminjaman) }}" 
                                   class="inline-flex items-center p-1.5 text-blue-600 hover:text-blue-900 hover:bg-blue-50 rounded transition-all duration-150">
                                    Detail
                                </a>
                                @if($peminjaman->status === 'dipinjam')
                                    <a href="{{ route('admin.peminjaman.pengembalian', $peminjaman->id_peminjaman) }}" 
                                       class="inline-flex items-center p-1.5 text-green-600 hover:text-green-900 hover:bg-green-50 rounded transition-all duration-150">
                                        Kembalikan
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center">
                            <div class="text-gray-500">
                                <p>Tidak ada transaksi peminjaman</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Back Button -->
    <div class="text-center">
        <a href="{{ route('admin.peminjaman.index') }}" 
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-gray-600 to-gray-700 text-white font-medium rounded-lg hover:from-gray-700 hover:to-gray-800 transition-all duration-300 shadow">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar
        </a>
    </div>
</div>
@endsection