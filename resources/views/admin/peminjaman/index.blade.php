@extends('layouts.admin')

@section('title', 'Data Peminjaman Buku')
@section('page-title', 'Data Peminjaman Buku')
@section('page-description', 'Kelola peminjaman per anggota')

@section('breadcrumb')
    <li class="inline-flex items-center">
        <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-blue-600 font-medium">Data Peminjaman</span>
    </li>
@endsection

@section('content')
<div class="space-y-5">
    <!-- Header with Stats -->
    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-3">
        <div class="flex-1">
            <div class="flex items-center gap-2 mb-2">
                <div class="p-1.5 bg-gradient-to-br from-blue-500 to-cyan-400 rounded-lg shadow">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-800">📋 Data Peminjaman per Anggota</h1>
                    <p class="text-sm text-gray-600">Kelola peminjaman berdasarkan anggota perpustakaan</p>
                </div>
            </div>
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mt-3">
                <div class="bg-gradient-to-br from-blue-50 to-white p-3 rounded-lg border border-blue-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-blue-600 font-medium">Total Anggota</p>
                            <p class="text-lg font-bold text-gray-800">{{ number_format(\App\Models\AnggotaDetail::count()) }}</p>
                        </div>
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-green-50 to-white p-3 rounded-lg border border-green-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-green-600 font-medium">Aktif Pinjam</p>
                            <p class="text-lg font-bold text-gray-800">{{ number_format(\App\Models\Peminjaman::where('status', 'dipinjam')->count()) }}</p>
                        </div>
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-red-50 to-white p-3 rounded-lg border border-red-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-red-600 font-medium">Terlambat</p>
                            <p class="text-lg font-bold text-gray-800">
                                {{ number_format(\App\Models\Peminjaman::where('status', 'dipinjam')->where('tanggal_jatuh_tempo', '<', now())->count()) }}
                            </p>
                        </div>
                        <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-purple-50 to-white p-3 rounded-lg border border-purple-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-purple-600 font-medium">Total Transaksi</p>
                            <p class="text-lg font-bold text-gray-800">{{ number_format(\App\Models\Peminjaman::count()) }}</p>
                        </div>
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex-shrink-0">
            <a href="{{ route('admin.peminjaman.create') }}" 
               class="inline-flex items-center px-3 py-2 bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm font-medium rounded-lg hover:from-blue-700 hover:to-cyan-600 transition-all duration-300 shadow shadow-blue-500/25 hover:shadow-blue-500/40">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Peminjaman
            </a>
        </div>
    </div>
    
    <!-- Filter & Search -->
    <div class="bg-white rounded-xl border border-gray-200 p-3 shadow-sm">
        <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="space-y-3 md:space-y-0 md:grid md:grid-cols-5 md:gap-2">
            <div class="md:col-span-2">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" placeholder="Nama anggota atau kode anggota..." 
                           value="{{ $search ?? '' }}"
                           class="w-full pl-9 pr-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                </div>
            </div>
            <div>
                <select name="status"
                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white">
                    <option value="">Semua Status</option>
                    <option value="dipinjam" {{ ($status ?? '') == 'dipinjam' ? 'selected' : '' }}>Sedang Meminjam</option>
                    <option value="terlambat" {{ ($status ?? '') == 'terlambat' ? 'selected' : '' }}>Ada Keterlambatan</option>
                    <option value="dikembalikan" {{ ($status ?? '') == 'dikembalikan' ? 'selected' : '' }}>Sudah Dikembalikan</option>
                    <option value="belum_pinjam" {{ ($status ?? '') == 'belum_pinjam' ? 'selected' : '' }}>Belum Pernah Pinjam</option>
                </select>
            </div>
            <div>
                <input type="date" name="tanggal" value="{{ $tanggal ?? '' }}"
                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    placeholder="Tanggal Pinjam">
            </div>
            <div>
                <select name="anggota_id"
                    class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white">
                    <option value="">Semua Anggota</option>
                    @foreach ($semuaAnggota as $anggota)
                        <option value="{{ $anggota->id_anggota_detail }}"
                            {{ ($anggotaId ?? '') == $anggota->id_anggota_detail ? 'selected' : '' }}>
                            {{ $anggota->kd_anggota }} - {{ \Illuminate\Support\Str::limit($anggota->nm_anggota, 15) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-1.5 md:flex-col">
                <button type="submit" 
                        class="flex-1 px-3 py-2 text-sm bg-gradient-to-r from-blue-600 to-cyan-500 text-white font-medium rounded-lg hover:from-blue-700 hover:to-cyan-600 transition-all duration-300 shadow shadow-blue-500/25 hover:shadow-blue-500/40">
                    Cari
                </button>
                <a href="{{ route('admin.peminjaman.index') }}" 
                   class="flex-1 px-3 py-2 text-sm border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-all duration-300 text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>
    
    <!-- Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                            No
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                            Anggota
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                            Status Peminjaman
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                            Buku Dipinjam
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                            Statistik
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider border-b border-gray-200">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($anggotaList as $index => $anggota)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                            {{ $loop->iteration + ($anggotaList->currentPage() - 1) * $anggotaList->perPage() }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center shadow-sm">
                                        <span class="text-white font-bold text-sm">{{ substr($anggota->nm_anggota, 0, 1) }}</span>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $anggota->nm_anggota }}</div>
                                    <div class="text-xs text-gray-500">{{ $anggota->kd_anggota }} • {{ $anggota->jns_anggota }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="space-y-1">
                                @if($anggota->dipinjam > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 00.994-1.11l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $anggota->dipinjam }} aktif
                                </span>
                                @endif
                                
                                @if($anggota->terlambat > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $anggota->terlambat }} terlambat
                                </span>
                                @endif
                                
                                @if($anggota->dikembalikan > 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $anggota->dikembalikan }} selesai
                                </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if($anggota->peminjaman && $anggota->peminjaman->count() > 0)
                            <div class="space-y-2">
                                @foreach($anggota->peminjaman->take(2) as $peminjaman)
                                <div class="flex items-center justify-between">
                                    <div class="flex-1 truncate">
                                        <div class="text-sm font-medium text-gray-900 truncate">{{ $peminjaman->buku->judul ?? 'N/A' }}</div>
                                        <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d/m/Y') }}</div>
                                    </div>
                                    @if($peminjaman->terlambat())
                                    <span class="ml-2 text-xs text-red-600 font-semibold">⚠️ Terlambat</span>
                                    @endif
                                </div>
                                @endforeach
                                @if($anggota->dipinjam > 2)
                                <div class="text-xs text-gray-500">
                                    +{{ $anggota->dipinjam - 2 }} buku lainnya
                                </div>
                                @endif
                            </div>
                            @else
                            <span class="text-sm text-gray-500">Tidak ada peminjaman aktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="space-y-2">
                                <div class="text-sm">
                                    <span class="text-gray-600">Total:</span>
                                    <span class="font-semibold text-gray-900 ml-2">{{ $anggota->total_peminjaman }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-1.5">
                                    @php
                                        $total = $anggota->total_peminjaman;
                                        $activePercent = $total > 0 ? ($anggota->dipinjam / $total) * 100 : 0;
                                        $returnedPercent = $total > 0 ? ($anggota->dikembalikan / $total) * 100 : 0;
                                    @endphp
                                    <div class="flex h-1.5 rounded-full overflow-hidden">
                                        @if($anggota->dipinjam > 0)
                                        <div class="bg-yellow-500" style="width: {{ $activePercent }}%"></div>
                                        @endif
                                        @if($anggota->dikembalikan > 0)
                                        <div class="bg-green-500" style="width: {{ $returnedPercent }}%"></div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.anggota.peminjaman', $anggota->id_anggota_detail) }}" 
                                   class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg hover:from-blue-600 hover:to-indigo-700 transition-all duration-300 shadow-sm">
                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    Lihat
                                </a>
                                
                                @if($anggota->dipinjam > 0 && $anggota->terlambat > 0)
                                <a href="{{ route('admin.peminjaman.create') }}?anggota_id={{ $anggota->id_anggota_detail }}" 
                                   class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-gradient-to-r from-red-500 to-pink-600 rounded-lg hover:from-red-600 hover:to-pink-700 transition-all duration-300 shadow-sm">
                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                    Denda
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-50 rounded-full flex items-center justify-center mb-3">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <h3 class="text-base font-medium text-gray-900 mb-1">Tidak ada data anggota</h3>
                                <p class="text-sm text-gray-500 mb-3">Belum ada anggota dengan peminjaman</p>
                                <a href="{{ route('admin.anggota.create') }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm font-medium rounded-lg hover:from-blue-700 hover:to-cyan-600 transition-all duration-300">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Tambah Anggota
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pagination -->
    @if ($anggotaList->hasPages())
    <div class="bg-white rounded-xl border border-gray-200 p-3 shadow-sm">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-600">
                Menampilkan {{ $anggotaList->firstItem() }} - {{ $anggotaList->lastItem() }} dari {{ $anggotaList->total() }} anggota
            </p>
            {{ $anggotaList->links('vendor.pagination.simple-tailwind') }}
        </div>
    </div>
    @endif
</div>

<script>
// Date validation for filter
document.addEventListener('DOMContentLoaded', function() {
    const tanggalInput = document.querySelector('input[name="tanggal"]');
    if (tanggalInput) {
        const today = new Date().toISOString().split('T')[0];
        tanggalInput.max = today;
    }
});
</script>
@endsection