@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-header', 'Dashboard')
@section('page-description', 'Selamat datang, ' . Auth::user()->name)

@section('content')
    <div class="space-y-6">
        <!-- Alert untuk buku terlambat -->
        @php
            $bukuTerlambat = \App\Models\Peminjaman::where('status', 'dipinjam')
                ->where('tanggal_jatuh_tempo', '<', now())
                ->count();
            $bukuBelumKembali = \App\Models\Peminjaman::where('status', 'dipinjam')->count();
        @endphp

        @if ($bukuTerlambat > 0)
            <div
                class="p-4 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl shadow-lg flex items-center justify-between">
                <div class="flex items-center">
                    <div class="p-2 bg-white/20 rounded-lg mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                    </div>
                    <div>
                        <span class="font-bold text-lg">⚠️ PERINGATAN!</span>
                        <p class="text-sm mt-1">
                            Ada <span class="font-bold text-xl">{{ $bukuTerlambat }} buku</span> yang belum dikembalikan
                            melewati batas waktu.
                        </p>
                    </div>
                </div>
                <a href="{{ route('admin.peminjaman.index') }}"
                    class="px-4 py-2 bg-white/20 hover:bg-white/30 text-white font-medium rounded-lg transition-all duration-300 flex items-center">
                    Lihat Detail
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        @endif

        <!-- Stats Grid - Compact -->
        <!-- Ganti Stats Grid dengan versi yang lebih aman -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Buku -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl border-0 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-100">Total Buku</p>
                        @php
                            // Ambil data langsung dari database jika variable null
                            $bukuCount = $totalBuku ?? \App\Models\Buku::count();
                        @endphp
                        <p class="text-2xl font-bold mt-1">{{ number_format($bukuCount) }}</p>
                    </div>
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-white/20">
                    <a href="{{ route('admin.buku.index') }}"
                        class="text-blue-100 hover:text-white text-sm flex items-center">
                        Kelola buku
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Total Anggota -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl border-0 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-green-100">Total Anggota</p>
                        @php
                            $anggotaCount = $totalAnggota ?? \App\Models\AnggotaDetail::count();
                        @endphp
                        <p class="text-2xl font-bold mt-1">{{ number_format($anggotaCount) }}</p>
                    </div>
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-white/20">
                    <a href="{{ route('admin.anggota.index') }}"
                        class="text-green-100 hover:text-white text-sm flex items-center">
                        Kelola anggota
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Buku Belum Kembali -->
            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white p-5 rounded-xl border-0 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-yellow-100">Buku Dipinjam</p>
                        @php
                            $pinjamCount =
                                $bukuBelumKembali ?? \App\Models\Peminjaman::where('status', 'dipinjam')->count();
                            $terlambatCount = \App\Models\Peminjaman::where('status', 'dipinjam')
                                ->where('tanggal_jatuh_tempo', '<', now())
                                ->count();
                        @endphp
                        <p class="text-2xl font-bold mt-1">{{ number_format($pinjamCount) }}</p>
                        @if ($terlambatCount > 0)
                            <div class="flex items-center mt-1">
                                <span class="text-xs px-2 py-0.5 bg-red-500/30 text-white rounded-full">
                                    {{ $terlambatCount }} terlambat
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-white/20">
                    <a href="{{ route('admin.peminjaman.index', ['status' => 'dipinjam']) }}"
                        class="text-yellow-100 hover:text-white text-sm flex items-center">
                        Lihat peminjaman aktif
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Aktivitas Hari Ini -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl border-0 shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-purple-100">Aktivitas Hari Ini</p>
                        @php
                            $pinjamHariIni = \App\Models\Peminjaman::whereDate('tanggal_peminjaman', today())->count();
                            $kembaliHariIni = \App\Models\Pengembalian::whereDate('tanggal_kembali', today())->count();
                        @endphp
                        <div class="flex items-center space-x-3 mt-1">
                            <div class="text-center">
                                <p class="text-xl font-bold">{{ $pinjamHariIni }}</p>
                                <p class="text-xs text-purple-100">Pinjam</p>
                            </div>
                            <div class="h-8 w-px bg-white/30"></div>
                            <div class="text-center">
                                <p class="text-xl font-bold">{{ $kembaliHariIni }}</p>
                                <p class="text-xs text-purple-100">Kembali</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-3 bg-white/20 rounded-xl">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-white/20">
                    <a href="{{ route('admin.laporan.index') }}"
                        class="text-purple-100 hover:text-white text-sm flex items-center">
                        Lihat laporan
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Chart & Quick Actions -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Activity Chart -->
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">📈 Aktivitas 7 Hari Terakhir</h3>
                        <div class="flex items-center space-x-2 text-sm">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                                <span class="text-gray-600">Peminjaman</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <span class="text-gray-600">Pengembalian</span>
                            </div>
                        </div>
                    </div>
                    @if (!empty($chartData))
                        <canvas id="activityChart" height="180"></canvas>
                    @else
                        <div class="h-48 flex items-center justify-center text-gray-500">
                            Data chart tidak tersedia
                        </div>
                    @endif
                </div>

                <!-- Quick Actions -->
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">🚀 Akses Cepat</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('admin.peminjaman.create') }}"
                            class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-xl hover:from-blue-100 hover:to-blue-200 transition-all duration-300 group">
                            <div class="p-3 bg-white rounded-lg group-hover:bg-blue-50 shadow-sm">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-semibold text-gray-800">Pinjam Buku</p>
                                <p class="text-xs text-gray-500">Tambah peminjaman baru</p>
                            </div>
                            <div class="ml-auto text-blue-600 group-hover:translate-x-1 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </a>

                        <a href="{{ route('admin.anggota.create') }}"
                            class="flex items-center p-4 bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-xl hover:from-green-100 hover:to-green-200 transition-all duration-300 group">
                            <div class="p-3 bg-white rounded-lg group-hover:bg-green-50 shadow-sm">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-semibold text-gray-800">Tambah Anggota</p>
                                <p class="text-xs text-gray-500">Daftarkan anggota baru</p>
                            </div>
                            <div class="ml-auto text-green-600 group-hover:translate-x-1 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </a>

                        <a href="{{ route('admin.buku.create') }}"
                            class="flex items-center p-4 bg-gradient-to-r from-yellow-50 to-yellow-100 border border-yellow-200 rounded-xl hover:from-yellow-100 hover:to-yellow-200 transition-all duration-300 group">
                            <div class="p-3 bg-white rounded-lg group-hover:bg-yellow-50 shadow-sm">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-semibold text-gray-800">Tambah Buku</p>
                                <p class="text-xs text-gray-500">Tambah koleksi buku</p>
                            </div>
                            <div class="ml-auto text-yellow-600 group-hover:translate-x-1 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </a>

                        <a href="{{ route('admin.laporan.index', ['type' => 'denda']) }}"
                            class="flex items-center p-4 bg-gradient-to-r from-purple-50 to-purple-100 border border-purple-200 rounded-xl hover:from-purple-100 hover:to-purple-200 transition-all duration-300 group">
                            <div class="p-3 bg-white rounded-lg group-hover:bg-purple-50 shadow-sm">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-semibold text-gray-800">Laporan Denda</p>
                                <p class="text-xs text-gray-500">
                                    @if (($dendaHariIni ?? 0) > 0)
                                        Rp {{ number_format($dendaHariIni, 0, ',', '.') }} hari ini
                                    @else
                                        Lihat laporan denda
                                    @endif
                                </p>
                            </div>
                            <div class="ml-auto text-purple-600 group-hover:translate-x-1 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Column: Buku Jatuh Tempo -->
            <div class="space-y-6">
                <!-- Buku Akan Jatuh Tempo -->
                @if (($bukuAkanJatuhTempo ?? collect())->count() > 0)
                    <div
                        class="bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 p-6 rounded-xl shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">⏰ Akan Jatuh Tempo</h3>
                            <span class="px-3 py-1 bg-orange-500 text-white rounded-full text-sm font-bold">
                                {{ $bukuAkanJatuhTempo->count() }}
                            </span>
                        </div>
                        <div class="space-y-3 max-h-80 overflow-y-auto pr-2">
                            @foreach ($bukuAkanJatuhTempo as $item)
                                @php
                                    $sisaHari = \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->diffInDays(today());
                                @endphp
                                <div
                                    class="p-3 bg-white border border-orange-100 rounded-lg hover:shadow transition-all duration-300">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-gray-800 truncate">
                                                {{ $item->buku->judul ?? '-' }}</p>
                                            <p class="text-xs text-gray-500 mt-1 truncate">
                                                {{ $item->anggota->nm_anggota ?? '-' }}</p>
                                        </div>
                                        <div class="ml-2">
                                            <span
                                                class="px-2 py-1 text-xs font-bold rounded-full 
                                            {{ $sisaHari == 0
                                                ? 'bg-red-500 text-white'
                                                : ($sisaHari == 1
                                                    ? 'bg-orange-500 text-white'
                                                    : 'bg-yellow-500 text-white') }}">
                                                {{ $sisaHari == 0 ? 'HARI INI' : $sisaHari . ' HARI' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="text-xs text-gray-500">
                                            Jatuh tempo:
                                            {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->translatedFormat('d M Y') }}
                                        </span>
                                        <a href="{{ route('admin.peminjaman.pengembalian', $item->id_peminjaman) }}"
                                            class="text-xs font-bold text-orange-600 hover:text-orange-800">
                                            Kembalikan →
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Buku Populer -->
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">📚 Buku Populer</h3>
                    <div class="space-y-3">
                        @forelse($bukuPopuler ?? [] as $index => $buku)
                            <div class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all duration-300">
                                <div
                                    class="w-8 h-8 flex items-center justify-center bg-blue-500 text-white rounded-lg text-sm font-bold">
                                    {{ $loop->iteration }}
                                </div>
                                <div class="ml-3 flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-800 truncate">{{ $buku->judul }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ $buku->pengarang }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">
                                        {{ $buku->peminjaman_count }}x pinjam
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <p class="text-gray-500 text-sm">Belum ada data buku populer</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Row: Anggota Aktif & Lainnya -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Anggota Aktif -->
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">👥 Anggota Teraktif</h3>
                    <span class="text-sm text-gray-500">
                        Bulan {{ \Carbon\Carbon::now()->translatedFormat('F') }}
                    </span>
                </div>
                <div class="space-y-3">
                    @forelse($anggotaAktif ?? [] as $index => $anggota)
                        <div class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all duration-300">
                            <div
                                class="w-8 h-8 flex items-center justify-center bg-green-500 text-white rounded-lg text-sm font-bold">
                                {{ $loop->iteration }}
                            </div>
                            <div class="ml-3 flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ $anggota->nm_anggota }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $anggota->kd_anggota }}</p>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">
                                    {{ $anggota->peminjaman_count }}x pinjam
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-gray-500 text-sm">Belum ada data anggota aktif</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">🔄 Aktivitas Terbaru</h3>
                <div class="space-y-3">
                    @php
                        $recentActivities = \App\Models\Peminjaman::with(['anggota', 'buku'])
                            ->latest()
                            ->limit(6)
                            ->get();
                    @endphp

                    @forelse($recentActivities as $activity)
                        <div class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition-all duration-300">
                            <div
                                class="w-10 h-10 flex items-center justify-center {{ $activity->status == 'dipinjam' ? 'bg-blue-100 text-blue-600' : 'bg-green-100 text-green-600' }} rounded-lg">
                                @if ($activity->status == 'dipinjam')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @endif
                            </div>
                            <div class="ml-3 flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-800 truncate">
                                    {{ $activity->anggota->nm_anggota ?? '-' }}
                                    <span
                                        class="text-xs font-normal {{ $activity->status == 'dipinjam' ? 'text-blue-600' : 'text-green-600' }}">
                                        {{ $activity->status == 'dipinjam' ? 'meminjam' : 'mengembalikan' }}
                                    </span>
                                </p>
                                <p class="text-xs text-gray-500 truncate">{{ $activity->buku->judul ?? '-' }}</p>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-gray-500">
                                    {{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-gray-500 text-sm">Belum ada aktivitas terbaru</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Chart Data
                const chartData = @json($chartData ?? []);

                if (chartData.length > 0) {
                    const ctx = document.getElementById('activityChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: chartData.map(item => {
                                const date = new Date(item.date);
                                return date.toLocaleDateString('id-ID', {
                                    weekday: 'short'
                                });
                            }),
                            datasets: [{
                                    label: 'Peminjaman',
                                    data: chartData.map(item => item.peminjaman),
                                    borderColor: 'rgb(59, 130, 246)',
                                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                    borderWidth: 3,
                                    tension: 0.4,
                                    fill: true,
                                    pointBackgroundColor: 'rgb(59, 130, 246)',
                                    pointBorderColor: '#fff',
                                    pointBorderWidth: 2,
                                    pointRadius: 4
                                },
                                {
                                    label: 'Pengembalian',
                                    data: chartData.map(item => item.pengembalian),
                                    borderColor: 'rgb(34, 197, 94)',
                                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                                    borderWidth: 3,
                                    tension: 0.4,
                                    fill: true,
                                    pointBackgroundColor: 'rgb(34, 197, 94)',
                                    pointBorderColor: '#fff',
                                    pointBorderWidth: 2,
                                    pointRadius: 4
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                    titleFont: {
                                        size: 12
                                    },
                                    bodyFont: {
                                        size: 11
                                    },
                                    padding: 10,
                                    cornerRadius: 6
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        font: {
                                            size: 11
                                        },
                                        color: '#6b7280'
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: 'rgba(0, 0, 0, 0.05)'
                                    },
                                    ticks: {
                                        font: {
                                            size: 11
                                        },
                                        color: '#6b7280',
                                        precision: 0
                                    }
                                }
                            },
                            interaction: {
                                intersect: false,
                                mode: 'index'
                            }
                        }
                    });
                }
            });
        </script>
    @endpush

    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }
    </style>
@endsection
