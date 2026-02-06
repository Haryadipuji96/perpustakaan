<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Buku;
use App\Models\AnggotaDetail;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $type = $request->input('type', 'dashboard');
            $startDate = $request->input('start_date', date('Y-m-01'));
            $endDate = $request->input('end_date', date('Y-m-d'));
            $export = $request->input('export', false);

            $laporanData = [];
            $stats = [];
            $title = '';

            switch ($type) {
                case 'dashboard':
                    $title = 'Dashboard Statistik';
                    $stats = $this->getDashboardStats($startDate, $endDate);

                    // Data real-time buku terlambat
                    $laporanData = Peminjaman::where('status', 'dipinjam')
                        ->whereDate('tanggal_jatuh_tempo', '<', Carbon::now())
                        ->with(['anggota', 'buku'])
                        ->orderBy('tanggal_jatuh_tempo', 'asc')
                        ->take(10)
                        ->get();
                    break;

                case 'peminjaman':
                    $title = 'Laporan Peminjaman Buku';

                    // Query real-time
                    $query = Peminjaman::with(['anggota', 'buku', 'petugas'])
                        ->whereDate('tanggal_peminjaman', '>=', $startDate)
                        ->whereDate('tanggal_peminjaman', '<=', $endDate);

                    if ($request->has('status') && $request->status != '') {
                        $query->where('status', $request->status);
                    }

                    if ($request->has('anggota_id') && $request->anggota_id != '') {
                        $query->where('anggota_id', $request->anggota_id);
                    }

                    $laporanData = $query->orderBy('tanggal_peminjaman', 'desc')
                        ->get();

                    // Stats real-time
                    $stats = [
                        'total' => $laporanData->count(),
                        'dipinjam' => $laporanData->where('status', 'dipinjam')->count(),
                        'dikembalikan' => $laporanData->where('status', 'dikembalikan')->count(),
                        'terlambat' => $laporanData->where(function ($item) {
                            return $item->status == 'dipinjam' &&
                                Carbon::parse($item->tanggal_jatuh_tempo)->lt(Carbon::now());
                        })->count(),
                    ];
                    break;

                case 'pengembalian':
                    $title = 'Laporan Pengembalian Buku';

                    // Query real-time
                    $query = Pengembalian::with(['peminjaman.anggota', 'peminjaman.buku', 'petugas'])
                        ->whereDate('tanggal_kembali', '>=', $startDate)
                        ->whereDate('tanggal_kembali', '<=', $endDate);

                    if ($request->has('min_denda') && $request->min_denda != '') {
                        $query->where('denda', '>=', $request->min_denda);
                    }

                    if ($request->has('anggota_id') && $request->anggota_id != '') {
                        $query->whereHas('peminjaman', function ($q) use ($request) {
                            $q->where('anggota_id', $request->anggota_id);
                        });
                    }

                    $laporanData = $query->orderBy('tanggal_kembali', 'desc')
                        ->get();

                    // Stats real-time
                    $stats = [
                        'total' => $laporanData->count(),
                        'total_denda' => $laporanData->sum('denda'),
                        'rata_denda' => $laporanData->avg('denda') ?? 0,
                        'with_denda' => $laporanData->where('denda', '>', 0)->count(),
                    ];
                    break;

                case 'anggota':
                    $title = 'Laporan Aktivitas Anggota';

                    // Query real-time dengan peminjaman dalam periode
                    $query = AnggotaDetail::withCount(['peminjaman' => function ($q) use ($startDate, $endDate) {
                        $q->whereDate('tanggal_peminjaman', '>=', $startDate)
                            ->whereDate('tanggal_peminjaman', '<=', $endDate);
                    }])
                        ->with(['peminjaman' => function ($q) use ($startDate, $endDate) {
                            $q->whereDate('tanggal_peminjaman', '>=', $startDate)
                                ->whereDate('tanggal_peminjaman', '<=', $endDate)
                                ->with('buku')
                                ->orderBy('tanggal_peminjaman', 'desc');
                        }]);

                    if ($request->has('jns_anggota') && $request->jns_anggota != '') {
                        $query->where('jns_anggota', $request->jns_anggota);
                    }

                    $laporanData = $query->orderBy('peminjaman_count', 'desc')
                        ->get();

                    // Stats real-time
                    $stats = [
                        'total' => $laporanData->count(),
                        'aktif' => $laporanData->where('peminjaman_count', '>', 0)->count(),
                        'total_peminjaman' => $laporanData->sum('peminjaman_count'),
                        'top_member' => $laporanData->sortByDesc('peminjaman_count')->first(),
                    ];
                    break;

                case 'buku':
                    $title = 'Laporan Popularitas Buku';

                    // Query real-time
                    $query = Buku::withCount(['peminjaman' => function ($q) use ($startDate, $endDate) {
                        $q->whereDate('tanggal_peminjaman', '>=', $startDate)
                            ->whereDate('tanggal_peminjaman', '<=', $endDate);
                    }])
                        ->with(['jenisKoleksi', 'jenisMedia']);

                    if ($request->has('jenis_koleksi') && $request->jenis_koleksi != '') {
                        $query->where('id_jenis_koleksi', $request->jenis_koleksi);
                    }

                    if ($request->has('status_buku') && $request->status_buku != '') {
                        $query->where('status', $request->status_buku);
                    }

                    $laporanData = $query->orderBy('peminjaman_count', 'desc')
                        ->get();

                    // Stats real-time
                    $stats = [
                        'total' => $laporanData->count(),
                        'dipinjam' => $laporanData->where('peminjaman_count', '>', 0)->count(),
                        'total_peminjaman' => $laporanData->sum('peminjaman_count'),
                        'top_book' => $laporanData->sortByDesc('peminjaman_count')->first(),
                    ];
                    break;

                case 'buku-belum-kembali':
                    $title = 'Laporan Buku Belum Dikembalikan';

                    // Query real-time
                    $query = Peminjaman::where('status', 'dipinjam')
                        ->with(['anggota', 'buku', 'petugas']);

                    if ($request->has('filter_terlambat') && $request->filter_terlambat != '') {
                        if ($request->filter_terlambat == 'terlambat') {
                            $query->whereDate('tanggal_jatuh_tempo', '<', Carbon::now());
                        } elseif ($request->filter_terlambat == 'masih_waktu') {
                            $query->whereDate('tanggal_jatuh_tempo', '>=', Carbon::now());
                        }
                    }

                    if ($request->has('anggota_id') && $request->anggota_id != '') {
                        $query->where('anggota_id', $request->anggota_id);
                    }

                    $laporanData = $query->orderBy('tanggal_jatuh_tempo', 'asc')
                        ->get();

                    // Hitung stats real-time
                    $totalTerlambat = $laporanData->filter(function ($item) {
                        return Carbon::parse($item->tanggal_jatuh_tempo)->lt(Carbon::now());
                    })->count();

                    $totalDendaPotensial = 0;
                    foreach ($laporanData as $item) {
                        if (Carbon::parse($item->tanggal_jatuh_tempo)->lt(Carbon::now())) {
                            // Hitung denda berdasarkan hari keterlambatan
                            $hariTerlambat = Carbon::parse($item->tanggal_jatuh_tempo)->diffInDays(Carbon::now());
                            $dendaPerHari = $item->snapshot_denda ?? 2000; // Default 2000
                            $totalDendaPotensial += ($hariTerlambat * $dendaPerHari);
                        }
                    }

                    $stats = [
                        'total_belum_kembali' => $laporanData->count(),
                        'total_terlambat' => $totalTerlambat,
                        'total_denda_potensial' => $totalDendaPotensial,
                        'anggota_terbanyak' => $this->getAnggotaTerbanyakBelumKembali($laporanData),
                    ];
                    break;

                case 'rekap-harian':
                    $title = 'Laporan Rekap Harian';
                    $selectedDate = $request->input('tanggal', date('Y-m-d'));

                    // Data real-time untuk tanggal tertentu
                    $peminjamanHariIni = Peminjaman::whereDate('tanggal_peminjaman', $selectedDate)
                        ->with(['anggota', 'buku'])
                        ->orderBy('created_at', 'desc')
                        ->get();

                    $pengembalianHariIni = Pengembalian::whereDate('tanggal_kembali', $selectedDate)
                        ->with(['peminjaman.anggota', 'peminjaman.buku'])
                        ->orderBy('created_at', 'desc')
                        ->get();

                    // Gabungkan data untuk ditampilkan
                    $laporanData = [
                        'tanggal' => $selectedDate,
                        'peminjaman' => $peminjamanHariIni,
                        'pengembalian' => $pengembalianHariIni,
                    ];

                    // Stats real-time
                    $stats = [
                        'total_peminjaman' => $peminjamanHariIni->count(),
                        'total_pengembalian' => $pengembalianHariIni->count(),
                        'total_denda' => $pengembalianHariIni->sum('denda'),
                        'buku_terpopuler_hari_ini' => $this->getBukuTerpopulerHariIni($selectedDate),
                    ];
                    break;

                case 'denda':
                    $title = 'Laporan Denda';

                    $query = Pengembalian::where('denda', '>', 0)
                        ->with(['peminjaman.anggota', 'peminjaman.buku', 'petugas'])
                        ->whereDate('tanggal_kembali', '>=', $startDate)
                        ->whereDate('tanggal_kembali', '<=', $endDate);

                    if ($request->has('min_denda') && $request->min_denda != '') {
                        $query->where('denda', '>=', $request->min_denda);
                    }

                    if ($request->has('anggota_id') && $request->anggota_id != '') {
                        $query->whereHas('peminjaman', function ($q) use ($request) {
                            $q->where('anggota_id', $request->anggota_id);
                        });
                    }

                    $laporanData = $query->orderBy('denda', 'desc')
                        ->get();

                    $stats = [
                        'total_denda' => $laporanData->sum('denda'),
                        'rata_denda' => $laporanData->avg('denda') ?? 0,
                        'tertinggi' => $laporanData->max('denda') ?? 0,
                        'terendah' => $laporanData->where('denda', '>', 0)->min('denda') ?? 0,
                        'jumlah_transaksi' => $laporanData->count(),
                    ];
                    break;

                default:
                    $title = 'Dashboard Statistik';
                    $stats = $this->getDashboardStats($startDate, $endDate);
                    break;
            }

            // Get data untuk filter
            $jenisKoleksiList = \App\Models\JenisKoleksi::orderBy('nama_jenis_koleksi')->get();
            $anggotaList = AnggotaDetail::orderBy('nm_anggota')->get();

            // Jika export requested
            if ($export) {
                return $this->exportLaporan($type, $laporanData, $title, $startDate, $endDate, $stats);
            }

            return view('admin.laporan.index', compact(
                'type',
                'laporanData',
                'title',
                'startDate',
                'endDate',
                'stats',
                'jenisKoleksiList',
                'anggotaList'
            ));
        } catch (\Exception $e) {
            Log::error('LaporanController index error: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get dashboard statistics
     */
    private function getDashboardStats($startDate, $endDate)
    {
        // Data real-time
        $totalPeminjaman = Peminjaman::whereDate('tanggal_peminjaman', '>=', $startDate)
            ->whereDate('tanggal_peminjaman', '<=', $endDate)
            ->count();

        $totalPengembalian = Pengembalian::whereDate('tanggal_kembali', '>=', $startDate)
            ->whereDate('tanggal_kembali', '<=', $endDate)
            ->count();

        $totalDenda = Pengembalian::whereDate('tanggal_kembali', '>=', $startDate)
            ->whereDate('tanggal_kembali', '<=', $endDate)
            ->sum('denda');

        // Buku belum dikembalikan real-time
        $bukuBelumKembali = Peminjaman::where('status', 'dipinjam')->count();
        $bukuTerlambat = Peminjaman::where('status', 'dipinjam')
            ->whereDate('tanggal_jatuh_tempo', '<', Carbon::now())
            ->count();

        // Anggota aktif (yang pernah meminjam dalam periode)
        $anggotaAktif = AnggotaDetail::whereHas('peminjaman', function ($q) use ($startDate, $endDate) {
            $q->whereDate('tanggal_peminjaman', '>=', $startDate)
                ->whereDate('tanggal_peminjaman', '<=', $endDate);
        })->count();

        // Buku tersedia real-time
        $bukuTersedia = Buku::where('status', 'available')->sum('tersedia');
        $totalBuku = Buku::count();

        // Anggota baru
        $anggotaBaru = AnggotaDetail::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->count();

        return [
            'total_peminjaman' => $totalPeminjaman,
            'total_pengembalian' => $totalPengembalian,
            'total_denda' => $totalDenda,
            'total_anggota' => AnggotaDetail::count(),
            'anggota_baru' => $anggotaBaru,
            'total_buku' => $totalBuku,
            'buku_tersedia' => $bukuTersedia,
            'buku_belum_kembali' => $bukuBelumKembali,
            'buku_terlambat' => $bukuTerlambat,
            'anggota_aktif' => $anggotaAktif,
        ];
    }

    /**
     * Helper methods
     */
    private function getBukuTerpopulerHariIni($tanggal)
    {
        $buku = Buku::withCount(['peminjaman' => function ($q) use ($tanggal) {
            $q->whereDate('tanggal_peminjaman', $tanggal);
        }])
            ->orderBy('peminjaman_count', 'desc')
            ->first();

        return $buku ? $buku->judul . ' (' . $buku->peminjaman_count . 'x)' : '-';
    }

    private function getAnggotaTerbanyakBelumKembali($data)
    {
        if ($data->isEmpty()) return '-';

        $grouped = $data->groupBy('anggota_id');
        $maxCount = 0;
        $anggotaName = '-';

        foreach ($grouped as $anggotaId => $items) {
            $count = $items->count();
            if ($count > $maxCount) {
                $maxCount = $count;
                $anggota = $items->first()->anggota;
                $anggotaName = $anggota->nm_anggota . ' (' . $count . ' buku)';
            }
        }

        return $anggotaName;
    }

    /**
     * Export laporan to CSV
     */
    private function exportLaporan($type, $data, $title, $startDate, $endDate, $stats = [])
    {
        $filename = 'laporan_' . $type . '_' . $startDate . '_' . $endDate . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($type, $data, $title, $startDate, $endDate, $stats) {
            $file = fopen('php://output', 'w');

            // Header
            fputcsv($file, [$title]);
            fputcsv($file, ['Periode: ' . $startDate . ' s/d ' . $endDate]);
            fputcsv($file, ['Tanggal Export: ' . date('Y-m-d H:i:s')]);
            fputcsv($file, []);

            // Stats
            if (!empty($stats)) {
                fputcsv($file, ['STATISTIK:']);
                foreach ($stats as $key => $value) {
                    if (!is_object($value)) {
                        $label = ucfirst(str_replace('_', ' ', $key));
                        fputcsv($file, [$label, $this->formatExportValue($key, $value)]);
                    }
                }
                fputcsv($file, []);
            }

            // Data headers dan rows akan diproses di view partials
            // Untuk export, kita akan reuse logic dari table-rows.blade.php
            $this->exportDataRows($file, $type, $data);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportDataRows($file, $type, $data)
    {
        $no = 1;

        // Set headers berdasarkan type
        $headers = $this->getExportHeaders($type);
        fputcsv($file, $headers);

        if ($type == 'rekap-harian') {
            foreach ($data['peminjaman'] as $item) {
                fputcsv($file, [
                    $no++,
                    'PEMINJAMAN',
                    $item->no_transaksi_peminjaman,
                    $item->anggota->nm_anggota ?? '-',
                    $item->buku->judul ?? '-',
                    $item->tanggal_peminjaman,
                    Carbon::parse($item->tanggal_peminjaman)->format('H:i'),
                    'Pinjam - Jatuh Tempo: ' . $item->tanggal_jatuh_tempo
                ]);
            }

            foreach ($data['pengembalian'] as $item) {
                fputcsv($file, [
                    $no++,
                    'PENGEMBALIAN',
                    $item->no_transaksi_kembali,
                    $item->peminjaman->anggota->nm_anggota ?? '-',
                    $item->peminjaman->buku->judul ?? '-',
                    $item->tanggal_kembali,
                    Carbon::parse($item->tanggal_kembali)->format('H:i'),
                    'Kembali, Denda: Rp ' . number_format($item->denda, 0, ',', '.')
                ]);
            }
        } else {
            foreach ($data as $item) {
                $row = $this->getExportRow($type, $item, $no++);
                fputcsv($file, $row);
            }
        }
    }

    private function getExportHeaders($type)
    {
        switch ($type) {
            case 'peminjaman':
                return ['No', 'Tanggal', 'No. Transaksi', 'Anggota', 'Buku', 'Status', 'Jatuh Tempo', 'Petugas'];
            case 'pengembalian':
                return ['No', 'Tanggal', 'No. Transaksi', 'Anggota', 'Buku', 'Denda', 'Keterangan'];
            case 'anggota':
                return ['No', 'Kode', 'Nama', 'Jenis', 'Total Peminjaman', 'Terakhir Pinjam'];
            case 'buku':
                return ['No', 'Kode', 'Judul', 'Pengarang', 'Jenis Koleksi', 'Total Dipinjam', 'Stok', 'Tersedia'];
            case 'buku-belum-kembali':
                return ['No', 'No. Transaksi', 'Anggota', 'Buku', 'Tanggal Pinjam', 'Jatuh Tempo', 'Terlambat', 'Denda Potensial'];
            case 'denda':
                return ['No', 'Tanggal', 'No. Transaksi', 'Anggota', 'Buku', 'Denda', 'Keterangan'];
            default:
                return ['No', 'Data'];
        }
    }

    private function getExportRow($type, $item, $no)
    {
        switch ($type) {
            case 'peminjaman':
                return [
                    $no,
                    $item->tanggal_peminjaman,
                    $item->no_transaksi_peminjaman,
                    $item->anggota->nm_anggota ?? '-',
                    $item->buku->judul ?? '-',
                    $item->status,
                    $item->tanggal_jatuh_tempo,
                    $item->petugas->name ?? '-',
                ];
            case 'pengembalian':
                return [
                    $no,
                    $item->tanggal_kembali,
                    $item->no_transaksi_kembali,
                    $item->peminjaman->anggota->nm_anggota ?? '-',
                    $item->peminjaman->buku->judul ?? '-',
                    'Rp ' . number_format($item->denda, 0, ',', '.'),
                    $item->keterangan ?? '-',
                ];
            case 'anggota':
                $lastBorrow = $item->peminjaman->isNotEmpty() ?
                    $item->peminjaman->sortByDesc('tanggal_peminjaman')->first()->tanggal_peminjaman : '-';
                return [
                    $no,
                    $item->kd_anggota,
                    $item->nm_anggota,
                    $item->jns_anggota,
                    $item->peminjaman_count,
                    $lastBorrow,
                ];
            case 'buku':
                return [
                    $no,
                    $item->kd_koleksi,
                    $item->judul,
                    $item->pengarang,
                    $item->jenisKoleksi->nama_jenis_koleksi ?? '-',
                    $item->peminjaman_count,
                    $item->stok,
                    $item->tersedia,
                ];
            case 'buku-belum-kembali':
                $terlambatHari = Carbon::parse($item->tanggal_jatuh_tempo)->lt(Carbon::now()) ?
                    Carbon::parse($item->tanggal_jatuh_tempo)->diffInDays(Carbon::now()) : 0;
                $dendaPotensial = $terlambatHari * ($item->snapshot_denda ?? 2000);

                return [
                    $no,
                    $item->no_transaksi_peminjaman,
                    $item->anggota->nm_anggota ?? '-',
                    $item->buku->judul ?? '-',
                    $item->tanggal_peminjaman,
                    $item->tanggal_jatuh_tempo,
                    $terlambatHari > 0 ? $terlambatHari . ' hari' : '-',
                    'Rp ' . number_format($dendaPotensial, 0, ',', '.')
                ];
            case 'denda':
                return [
                    $no,
                    $item->tanggal_kembali,
                    $item->no_transaksi_kembali,
                    $item->peminjaman->anggota->nm_anggota ?? '-',
                    $item->peminjaman->buku->judul ?? '-',
                    'Rp ' . number_format($item->denda, 0, ',', '.'),
                    $item->keterangan ?? '-'
                ];
            default:
                return [$no, json_encode($item)];
        }
    }

    private function formatExportValue($key, $value)
    {
        if (strpos($key, 'denda') !== false || strpos($key, 'potensial') !== false) {
            return 'Rp ' . number_format($value, 0, ',', '.');
        }

        if (is_numeric($value)) {
            return number_format($value);
        }

        return $value;
    }

    /**
     * Get chart data for dashboard.
     */
    public function getChartData(Request $request)
    {
        try {
            $type = $request->input('type', 'monthly');
            $year = $request->input('year', date('Y'));

            $data = [];

            switch ($type) {
                case 'monthly':
                    for ($month = 1; $month <= 12; $month++) {
                        $start = Carbon::create($year, $month, 1)->startOfMonth();
                        $end = Carbon::create($year, $month, 1)->endOfMonth();

                        $data[] = [
                            'month' => $start->translatedFormat('M'),
                            'peminjaman' => Peminjaman::whereBetween('tanggal_peminjaman', [$start, $end])->count(),
                            'pengembalian' => Pengembalian::whereBetween('tanggal_kembali', [$start, $end])->count(),
                            'denda' => Pengembalian::whereBetween('tanggal_kembali', [$start, $end])->sum('denda'),
                        ];
                    }
                    break;

                case 'daily':
                    for ($day = 29; $day >= 0; $day--) {
                        $date = Carbon::now()->subDays($day);

                        $data[] = [
                            'date' => $date->format('d/m'),
                            'peminjaman' => Peminjaman::whereDate('tanggal_peminjaman', $date)->count(),
                            'pengembalian' => Pengembalian::whereDate('tanggal_kembali', $date)->count(),
                            'denda' => Pengembalian::whereDate('tanggal_kembali', $date)->sum('denda'),
                        ];
                    }
                    break;
            }

            return response()->json([
                'success' => true,
                'data' => $data,
                'labels' => array_column($data, $type === 'monthly' ? 'month' : 'date'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate PDF Report
     */
    /**
     * Generate PDF Report
     */
    public function generatePDF(Request $request)
    {
        try {
            $type = $request->input('type', 'dashboard');
            $startDate = $request->input('start_date', date('Y-m-01'));
            $endDate = $request->input('end_date', date('Y-m-d'));

            // Reuse the same logic from index method to get data
            $tempRequest = new Request([
                'type' => $type,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'status' => $request->input('status'),
                'anggota_id' => $request->input('anggota_id'),
                'jenis_koleksi' => $request->input('jenis_koleksi'),
                'filter_terlambat' => $request->input('filter_terlambat'),
                'tanggal' => $request->input('tanggal'),
                'min_denda' => $request->input('min_denda'),
                'jns_anggota' => $request->input('jns_anggota'),
                'status_buku' => $request->input('status_buku'),
            ]);

            // Get data by calling index method logic
            $laporanData = [];
            $stats = [];
            $title = '';

            // Copy the data fetching logic from index method
            switch ($type) {
                case 'peminjaman':
                    $title = 'Laporan Peminjaman Buku';
                    $query = Peminjaman::with(['anggota', 'buku', 'petugas'])
                        ->whereDate('tanggal_peminjaman', '>=', $startDate)
                        ->whereDate('tanggal_peminjaman', '<=', $endDate);

                    if ($request->has('status') && $request->status != '') {
                        $query->where('status', $request->status);
                    }

                    if ($request->has('anggota_id') && $request->anggota_id != '') {
                        $query->where('anggota_id', $request->anggota_id);
                    }

                    $laporanData = $query->orderBy('tanggal_peminjaman', 'desc')->get();

                    $stats = [
                        'total' => $laporanData->count(),
                        'dipinjam' => $laporanData->where('status', 'dipinjam')->count(),
                        'dikembalikan' => $laporanData->where('status', 'dikembalikan')->count(),
                    ];
                    break;

                case 'pengembalian':
                    $title = 'Laporan Pengembalian Buku';
                    $query = Pengembalian::with(['peminjaman.anggota', 'peminjaman.buku', 'petugas'])
                        ->whereDate('tanggal_kembali', '>=', $startDate)
                        ->whereDate('tanggal_kembali', '<=', $endDate);

                    if ($request->has('min_denda') && $request->min_denda != '') {
                        $query->where('denda', '>=', $request->min_denda);
                    }

                    $laporanData = $query->orderBy('tanggal_kembali', 'desc')->get();

                    $stats = [
                        'total' => $laporanData->count(),
                        'total_denda' => $laporanData->sum('denda'),
                        'rata_denda' => $laporanData->avg('denda') ?? 0,
                    ];
                    break;

                case 'anggota':
                    $title = 'Laporan Aktivitas Anggota';
                    $query = AnggotaDetail::withCount(['peminjaman' => function ($q) use ($startDate, $endDate) {
                        $q->whereDate('tanggal_peminjaman', '>=', $startDate)
                            ->whereDate('tanggal_peminjaman', '<=', $endDate);
                    }]);

                    if ($request->has('jns_anggota') && $request->jns_anggota != '') {
                        $query->where('jns_anggota', $request->jns_anggota);
                    }

                    $laporanData = $query->orderBy('peminjaman_count', 'desc')->get();

                    $stats = [
                        'total' => $laporanData->count(),
                        'aktif' => $laporanData->where('peminjaman_count', '>', 0)->count(),
                        'total_peminjaman' => $laporanData->sum('peminjaman_count'),
                    ];
                    break;

                case 'buku':
                    $title = 'Laporan Popularitas Buku';
                    $query = Buku::withCount(['peminjaman' => function ($q) use ($startDate, $endDate) {
                        $q->whereDate('tanggal_peminjaman', '>=', $startDate)
                            ->whereDate('tanggal_peminjaman', '<=', $endDate);
                    }])
                        ->with(['jenisKoleksi']);

                    if ($request->has('jenis_koleksi') && $request->jenis_koleksi != '') {
                        $query->where('id_jenis_koleksi', $request->jenis_koleksi);
                    }

                    $laporanData = $query->orderBy('peminjaman_count', 'desc')->get();

                    $stats = [
                        'total' => $laporanData->count(),
                        'dipinjam' => $laporanData->where('peminjaman_count', '>', 0)->count(),
                        'total_peminjaman' => $laporanData->sum('peminjaman_count'),
                    ];
                    break;

                case 'buku-belum-kembali':
                    $title = 'Laporan Buku Belum Dikembalikan';
                    $query = Peminjaman::where('status', 'dipinjam')
                        ->with(['anggota', 'buku', 'petugas']);

                    if ($request->has('filter_terlambat') && $request->filter_terlambat != '') {
                        if ($request->filter_terlambat == 'terlambat') {
                            $query->whereDate('tanggal_jatuh_tempo', '<', Carbon::now());
                        } elseif ($request->filter_terlambat == 'masih_waktu') {
                            $query->whereDate('tanggal_jatuh_tempo', '>=', Carbon::now());
                        }
                    }

                    $laporanData = $query->orderBy('tanggal_jatuh_tempo', 'asc')->get();

                    $totalTerlambat = $laporanData->filter(function ($item) {
                        return Carbon::parse($item->tanggal_jatuh_tempo)->lt(Carbon::now());
                    })->count();

                    $totalDendaPotensial = 0;
                    foreach ($laporanData as $item) {
                        if (Carbon::parse($item->tanggal_jatuh_tempo)->lt(Carbon::now())) {
                            $hariTerlambat = Carbon::parse($item->tanggal_jatuh_tempo)->diffInDays(Carbon::now());
                            $dendaPerHari = $item->snapshot_denda ?? 2000;
                            $totalDendaPotensial += ($hariTerlambat * $dendaPerHari);
                        }
                    }

                    $stats = [
                        'total_belum_kembali' => $laporanData->count(),
                        'total_terlambat' => $totalTerlambat,
                        'total_denda_potensial' => $totalDendaPotensial,
                    ];
                    break;

                case 'rekap-harian':
                    $title = 'Laporan Rekap Harian';
                    $selectedDate = $request->input('tanggal', date('Y-m-d'));

                    $peminjamanHariIni = Peminjaman::whereDate('tanggal_peminjaman', $selectedDate)
                        ->with(['anggota', 'buku'])
                        ->orderBy('created_at', 'desc')
                        ->get();

                    $pengembalianHariIni = Pengembalian::whereDate('tanggal_kembali', $selectedDate)
                        ->with(['peminjaman.anggota', 'peminjaman.buku'])
                        ->orderBy('created_at', 'desc')
                        ->get();

                    $laporanData = [
                        'tanggal' => $selectedDate,
                        'peminjaman' => $peminjamanHariIni,
                        'pengembalian' => $pengembalianHariIni,
                    ];

                    $stats = [
                        'total_peminjaman' => $peminjamanHariIni->count(),
                        'total_pengembalian' => $pengembalianHariIni->count(),
                        'total_denda' => $pengembalianHariIni->sum('denda'),
                    ];
                    break;

                case 'denda':
                    $title = 'Laporan Denda';
                    $query = Pengembalian::where('denda', '>', 0)
                        ->with(['peminjaman.anggota', 'peminjaman.buku', 'petugas'])
                        ->whereDate('tanggal_kembali', '>=', $startDate)
                        ->whereDate('tanggal_kembali', '<=', $endDate);

                    if ($request->has('min_denda') && $request->min_denda != '') {
                        $query->where('denda', '>=', $request->min_denda);
                    }

                    $laporanData = $query->orderBy('denda', 'desc')->get();

                    $stats = [
                        'total_denda' => $laporanData->sum('denda'),
                        'rata_denda' => $laporanData->avg('denda') ?? 0,
                        'tertinggi' => $laporanData->max('denda') ?? 0,
                        'terendah' => $laporanData->where('denda', '>', 0)->min('denda') ?? 0,
                        'jumlah_transaksi' => $laporanData->count(),
                    ];
                    break;

                default: // dashboard
                    $title = 'Dashboard Statistik';
                    // Get some sample data for dashboard
                    $laporanData = Peminjaman::where('status', 'dipinjam')
                        ->whereDate('tanggal_jatuh_tempo', '<', Carbon::now())
                        ->with(['anggota', 'buku'])
                        ->orderBy('tanggal_jatuh_tempo', 'asc')
                        ->take(10)
                        ->get();

                    $stats = $this->getDashboardStats($startDate, $endDate);
                    break;
            }

            // Load PDF view
            $pdf = PDF::loadView('admin.laporan.pdf', [
                'type' => $type,
                'laporanData' => $laporanData,
                'title' => $title,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'stats' => $stats,
            ]);

            // Set paper size and orientation
            $pdf->setPaper('A4', 'portrait');

            $filename = 'laporan_' . $type . '_' . $startDate . '_' . $endDate . '.pdf';

            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('Generate PDF error: ' . $e->getMessage());
            return back()->with('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }
    }

    /**
     * Get filters partial view
     */
    public function getFilters(Request $request)
    {
        $type = $request->input('type', 'dashboard');

        $jenisKoleksiList = \App\Models\JenisKoleksi::orderBy('nama_jenis_koleksi')->get();
        $anggotaList = \App\Models\AnggotaDetail::orderBy('nm_anggota')->get();

        return view('admin.laporan.partials.filters', compact(
            'type',
            'jenisKoleksiList',
            'anggotaList'
        ))->render();
    }
}
