@extends('layouts.admin')

@section('title', 'Riwayat Kebijakan')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg">
            <div class="p-6">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">📜 Riwayat Kebijakan</h2>
                        <p class="text-gray-600 mt-1">Daftar perubahan kebijakan perpustakaan</p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.kebijakan.index') }}" 
                           class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            ← Kembali
                        </a>
                        @if($kebijakanAktif)
                        <div class="px-4 py-2 bg-green-100 text-green-800 rounded-md text-sm">
                            <span class="font-medium">Kebijakan Aktif:</span>
                            {{ $kebijakanAktif->max_wkt_pjm }} hari, 
                            {{ $kebijakanAktif->max_jml_koleksi }} buku, 
                            Rp {{ number_format($kebijakanAktif->denda, 0, ',', '.') }}/hari
                        </div>
                        @endif
                    </div>
                </div>

                @if (session('success'))
                    <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Table -->
                <div class="overflow-x-auto border rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Maks. Hari</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Maks. Buku</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Denda/Hari</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Diperbarui</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($riwayat as $index => $item)
                                <tr class="hover:bg-gray-50 {{ $item->id_kebijakan == ($kebijakanAktif->id_kebijakan ?? 0) ? 'bg-blue-50' : '' }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $loop->iteration + ($riwayat->currentPage() - 1) * $riwayat->perPage() }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-medium">{{ $item->max_wkt_pjm }}</span> hari
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-medium">{{ $item->max_jml_koleksi }}</span> buku
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        Rp <span class="font-medium">{{ number_format($item->denda, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ \Carbon\Carbon::parse($item->updated_at)->format('d/m/Y') }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($item->updated_at)->format('H:i:s') }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center space-x-2">
                                            @if($item->id_kebijakan != ($kebijakanAktif->id_kebijakan ?? 0))
                                            <form action="{{ route('admin.kebijakan.restore', $item->id_kebijakan) }}" 
                                                  method="POST" 
                                                  onsubmit="return confirm('Yakin ingin mengembalikan kebijakan ini?')">
                                                @csrf
                                                <button type="submit" 
                                                        class="text-blue-600 hover:text-blue-900 px-2 py-1 rounded hover:bg-blue-50"
                                                        title="Kembalikan">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>
                                                </button>
                                            </form>
                                            @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                Aktif
                                            </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="text-lg font-medium text-gray-600">Belum ada riwayat kebijakan</p>
                                        <p class="mt-2">
                                            <a href="{{ route('admin.kebijakan.index') }}" 
                                               class="text-blue-600 hover:underline font-medium">
                                                Kembali ke pengaturan kebijakan
                                            </a>
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($riwayat->hasPages())
                    <div class="mt-6">
                        {{ $riwayat->withQueryString()->links() }}
                    </div>
                @endif

                <!-- Info -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold text-gray-700 mb-2">ℹ️ Informasi:</h4>
                    <ul class="text-sm text-gray-600 list-disc pl-5 space-y-1">
                        <li>Setiap perubahan kebijakan akan membuat record baru</li>
                        <li>Hanya kebijakan terbaru (berdasarkan updated_at) yang aktif</li>
                        <li>Klik tombol restore untuk mengembalikan kebijakan lama</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection