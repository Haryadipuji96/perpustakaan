@extends('layouts.admin')

@section('title', 'Laporan Perpustakaan')
@section('page-title', 'Laporan Perpustakaan')
@section('page-description', 'Analisis dan statistik aktivitas perpustakaan')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-gray-800">📊 Laporan Perpustakaan</h1>
            <p class="text-sm text-gray-600 mt-1">Analisis dan statistik aktivitas perpustakaan</p>
        </div>
        <div class="flex flex-wrap gap-2 no-print">
            <a href="{{ route('admin.laporan.generate-pdf', request()->all()) }}" 
               class="inline-flex items-center px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 text-sm transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                PDF
            </a>
            <button onclick="window.print()" 
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 text-sm transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak
            </button>
            <a href="{{ route('admin.laporan.index', array_merge(request()->all(), ['export' => true])) }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 text-sm transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Export CSV
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 no-print">
        <form action="{{ route('admin.laporan.index') }}" method="GET" id="filterForm" class="space-y-4">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
                <!-- Report Type -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Laporan
                    </label>
                    <select id="type" name="type" 
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors"
                            onchange="updateFilterForm()">
                        <option value="dashboard" {{ $type == 'dashboard' ? 'selected' : '' }}>Dashboard Statistik</option>
                        <option value="peminjaman" {{ $type == 'peminjaman' ? 'selected' : '' }}>Laporan Peminjaman</option>
                        <option value="pengembalian" {{ $type == 'pengembalian' ? 'selected' : '' }}>Laporan Pengembalian</option>
                        <option value="anggota" {{ $type == 'anggota' ? 'selected' : '' }}>Laporan Anggota</option>
                        <option value="buku" {{ $type == 'buku' ? 'selected' : '' }}>Laporan Buku</option>
                        <option value="buku-belum-kembali" {{ $type == 'buku-belum-kembali' ? 'selected' : '' }}>Buku Belum Kembali</option>
                        <option value="rekap-harian" {{ $type == 'rekap-harian' ? 'selected' : '' }}>Rekap Harian</option>
                        <option value="denda" {{ $type == 'denda' ? 'selected' : '' }}>Laporan Denda</option>
                    </select>
                </div>
                
                <!-- Start Date -->
                <div id="startDateContainer">
                    <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Mulai
                    </label>
                    <input type="date" id="start_date" name="start_date" 
                           value="{{ $startDate }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors">
                </div>
                
                <!-- End Date -->
                <div id="endDateContainer">
                    <label for="end_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Selesai
                    </label>
                    <input type="date" id="end_date" name="end_date" 
                           value="{{ $endDate }}"
                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm transition-colors">
                </div>
                
                <!-- Additional Filters -->
                <div id="additionalFilters">
                    @include('admin.laporan.partials.filters', [
                        'type' => $type,
                        'jenisKoleksiList' => $jenisKoleksiList,
                        'anggotaList' => $anggotaList
                    ])
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-2">
                <button type="submit" 
                        class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-sm transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Tampilkan Laporan
                </button>
                <button type="button" onclick="resetFilter()"
                        class="inline-flex items-center justify-center px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-gray-300 focus:ring-offset-2 text-sm transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Reset
                </button>
            </div>
        </form>
    </div>

    <!-- Report Title & Period -->
    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <h2 class="text-lg font-bold text-gray-800 mb-1">{{ $title }}</h2>
        <p class="text-sm text-gray-600">
            Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} 
            s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
        </p>
        @if($type == 'rekap-harian' && isset($laporanData['tanggal']))
            <p class="text-sm text-gray-600 mt-1">
                Tanggal: {{ \Carbon\Carbon::parse($laporanData['tanggal'])->translatedFormat('d F Y') }}
            </p>
        @endif
    </div>

    <!-- Statistics Cards -->
    @if(!empty($stats))
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($stats as $key => $value)
                @if(!is_object($value) && !is_array($value))
                    <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                        <p class="text-xs font-medium text-gray-500 mb-1 truncate">
                            {{ ucfirst(str_replace('_', ' ', $key)) }}
                        </p>
                        <p class="text-lg font-bold text-gray-800 truncate">
                            @if(strpos($key, 'denda') !== false || in_array($key, ['total_denda_potensial', 'total_denda', 'rata_denda', 'tertinggi', 'terendah']))
                                Rp {{ number_format($value, 0, ',', '.') }}
                            @elseif(is_numeric($value))
                                {{ number_format($value) }}
                            @else
                                {{ $value }}
                            @endif
                        </p>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    <!-- Charts (for dashboard) -->
    @if($type == 'dashboard')
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                <h3 class="text-base font-semibold text-gray-800">📈 Grafik Aktivitas</h3>
                <div class="flex gap-2">
                    <button onclick="loadChartData('monthly')" 
                            class="px-3 py-1.5 text-xs bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition-colors">
                        Bulanan
                    </button>
                    <button onclick="loadChartData('daily')" 
                            class="px-3 py-1.5 text-xs bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                        Harian (30 hari)
                    </button>
                </div>
            </div>
            <div class="relative" style="height: 300px;">
                <canvas id="activityChart"></canvas>
            </div>
        </div>
    @endif

    <!-- Data Table -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h3 class="text-base font-semibold text-gray-800">📋 Data Laporan</h3>
                <p class="text-sm text-gray-600">
                    @if($type == 'rekap-harian')
                        Total: {{ ($laporanData['peminjaman']->count() ?? 0) + ($laporanData['pengembalian']->count() ?? 0) }} data
                    @elseif(is_array($laporanData))
                        Total: {{ count($laporanData) }} data
                    @else
                        Total: {{ $laporanData->count() ?? 0 }} data
                    @endif
                </p>
            </div>
        </div>

        @if(($type == 'rekap-harian' && (($laporanData['peminjaman']->count() ?? 0) + ($laporanData['pengembalian']->count() ?? 0) > 0)) || 
            ($type != 'rekap-harian' && ($laporanData->count() ?? 0) > 0))
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            @include('admin.laporan.partials.table-headers', ['type' => $type])
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @include('admin.laporan.partials.table-rows', [
                            'type' => $type,
                            'laporanData' => $laporanData
                        ])
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h4 class="text-sm font-medium text-gray-600 mb-1">Tidak ada data untuk laporan ini</h4>
                <p class="text-xs text-gray-500">Coba ubah filter atau periode tanggal</p>
            </div>
        @endif
    </div>

    <!-- Action Buttons (Bottom) -->
    <div class="flex flex-wrap justify-end gap-3 no-print">
        <a href="{{ route('admin.laporan.generate-pdf', request()->all()) }}" 
           class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 text-sm transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Download PDF
        </a>
        <a href="{{ route('admin.laporan.index', array_merge(request()->all(), ['export' => true])) }}" 
           class="inline-flex items-center px-5 py-2.5 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 text-sm transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Export CSV
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<script>
// Chart.js initialization
let activityChart = null;

function loadChartData(type = 'monthly') {
    Swal.fire({
        title: 'Memuat data...',
        text: 'Sedang mengambil data grafik',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(`{{ route('admin.laporan.chart-data') }}?type=${type}`)
        .then(response => response.json())
        .then(data => {
            Swal.close();
            if (data.success) {
                renderChart(data.data, data.labels, type);
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Gagal memuat data grafik',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        })
        .catch(error => {
            Swal.close();
            Swal.fire({
                title: 'Error',
                text: 'Gagal memuat data grafik',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            console.error('Error loading chart data:', error);
        });
}

function renderChart(data, labels, type) {
    const ctx = document.getElementById('activityChart').getContext('2d');
    
    if (activityChart) {
        activityChart.destroy();
    }
    
    activityChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Peminjaman',
                    data: data.map(item => item.peminjaman),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.1
                },
                {
                    label: 'Pengembalian',
                    data: data.map(item => item.pengembalian),
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.1
                },
                {
                    label: 'Denda',
                    data: data.map(item => item.denda),
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.1,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: `Grafik Aktivitas ${type === 'monthly' ? 'Bulanan' : 'Harian (30 Hari Terakhir)'}`,
                    font: {
                        size: 14
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Transaksi'
                    }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    title: {
                        display: true,
                        text: 'Denda (Rp)'
                    },
                    grid: {
                        drawOnChartArea: false,
                    }
                }
            }
        }
    });
}

// Update filter form based on report type
function updateFilterForm() {
    const type = document.getElementById('type').value;
    const url = `{{ route('admin.laporan.get-filters') }}?type=${type}`;
    
    fetch(url)
        .then(response => response.text())
        .then(html => {
            document.getElementById('additionalFilters').innerHTML = html;
            
            // Show/hide date fields based on report type
            const startDateContainer = document.getElementById('startDateContainer');
            const endDateContainer = document.getElementById('endDateContainer');
            
            if (type === 'rekap-harian') {
                startDateContainer.style.display = 'none';
                endDateContainer.style.display = 'none';
            } else {
                startDateContainer.style.display = 'block';
                endDateContainer.style.display = 'block';
            }
        });
}

// Reset filter
function resetFilter() {
    Swal.fire({
        title: 'Reset Filter?',
        text: 'Semua filter akan dikembalikan ke nilai default',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Reset',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "{{ route('admin.laporan.index') }}";
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    @if($type == 'dashboard')
        loadChartData('monthly');
    @endif
    
    // Set default dates if empty
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    
    if (startDate && !startDate.value) {
        startDate.value = '{{ date("Y-m-01") }}';
    }
    if (endDate && !endDate.value) {
        endDate.value = '{{ date("Y-m-d") }}';
    }
    
    // Hide date fields for rekap-harian
    const type = document.getElementById('type').value;
    if (type === 'rekap-harian') {
        document.getElementById('startDateContainer').style.display = 'none';
        document.getElementById('endDateContainer').style.display = 'none';
    }
});
</script>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    body {
        font-size: 11px;
    }
    
    table {
        font-size: 9px;
    }
    
    th, td {
        padding: 3px;
    }
}
</style>
@endpush