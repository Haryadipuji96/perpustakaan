<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\AnggotaDetail;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // 1. Total Buku - Cek dengan dump langsung
            $totalBuku = Buku::count();
            Log::info('=== DASHBOARD DATA ===');
            Log::info('Total Buku Query: ' . Buku::count());
            Log::info('Total Buku Model: ' . $totalBuku);
            
            // 2. Total Anggota
            $totalAnggota = AnggotaDetail::count();
            Log::info('Total Anggota: ' . $totalAnggota);
            
            // 3. Buku yang belum dikembalikan
            $bukuBelumKembali = Peminjaman::where('status', 'dipinjam')->count();
            Log::info('Buku Belum Kembali: ' . $bukuBelumKembali);
            
            // 4. Buku terlambat hari ini
            $bukuTerlambat = Peminjaman::where('status', 'dipinjam')
                ->where('tanggal_jatuh_tempo', '<', Carbon::now())
                ->count();
            Log::info('Buku Terlambat: ' . $bukuTerlambat);
            
            // 5. Peminjaman hari ini
            $peminjamanHariIni = Peminjaman::whereDate('tanggal_peminjaman', Carbon::today())->count();
            Log::info('Peminjaman Hari Ini: ' . $peminjamanHariIni);
            
            // 6. Pengembalian hari ini
            $pengembalianHariIni = Pengembalian::whereDate('tanggal_kembali', Carbon::today())->count();
            Log::info('Pengembalian Hari Ini: ' . $pengembalianHariIni);
            
            // 7. Denda hari ini
            $dendaHariIni = Pengembalian::whereDate('tanggal_kembali', Carbon::today())->sum('denda');
            Log::info('Denda Hari Ini: ' . $dendaHariIni);
            
            // 8. Buku populer
            $bukuPopuler = Buku::withCount('peminjaman')
                ->orderBy('peminjaman_count', 'desc')
                ->take(5)
                ->get();
            
            // 9. Anggota aktif
            $anggotaAktif = AnggotaDetail::withCount('peminjaman')
                ->orderBy('peminjaman_count', 'desc')
                ->take(5)
                ->get();
            
            // 10. Buku yang akan jatuh tempo
            $bukuAkanJatuhTempo = Peminjaman::where('status', 'dipinjam')
                ->whereBetween('tanggal_jatuh_tempo', [Carbon::today(), Carbon::today()->addDays(7)])
                ->with(['anggota', 'buku'])
                ->orderBy('tanggal_jatuh_tempo')
                ->get();
            
            // 11. Chart data
            $chartData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $chartData[] = [
                    'date' => $date->format('Y-m-d'),
                    'peminjaman' => Peminjaman::whereDate('tanggal_peminjaman', $date)->count(),
                    'pengembalian' => Pengembalian::whereDate('tanggal_kembali', $date)->count(),
                ];
            }
            
            // **DEBUG: Cek apakah data benar-benar ada**
            Log::info('=== FINAL DATA TO VIEW ===');
            Log::info('totalBuku: ' . $totalBuku);
            Log::info('totalAnggota: ' . $totalAnggota);
            Log::info('bukuBelumKembali: ' . $bukuBelumKembali);
            
            // **PERBAIKAN UTAMA: Pastikan semua variabel dikirim**
            $data = [
                'totalBuku' => $totalBuku,
                'totalAnggota' => $totalAnggota,
                'bukuBelumKembali' => $bukuBelumKembali,
                'bukuTerlambat' => $bukuTerlambat,
                'peminjamanHariIni' => $peminjamanHariIni,
                'pengembalianHariIni' => $pengembalianHariIni,
                'dendaHariIni' => $dendaHariIni,
                'bukuPopuler' => $bukuPopuler,
                'anggotaAktif' => $anggotaAktif,
                'bukuAkanJatuhTempo' => $bukuAkanJatuhTempo,
                'chartData' => $chartData
            ];
            
            Log::info('Data array: ', $data);
            
            // **CARA 1: Kirim dengan compact**
            return view('admin.dashboard', compact(
                'totalBuku',
                'totalAnggota',
                'bukuBelumKembali',
                'bukuTerlambat',
                'peminjamanHariIni',
                'pengembalianHariIni',
                'dendaHariIni',
                'bukuPopuler',
                'anggotaAktif',
                'bukuAkanJatuhTempo',
                'chartData'
            ));
            
            // **ATAU CARA 2: Kirim dengan array (pilih salah satu)**
            // return view('admin.dashboard', $data);
            
        } catch (\Exception $e) {
            Log::error('Dashboard error: ' . $e->getMessage());
            Log::error('Error trace: ' . $e->getTraceAsString());
            
            // Return dengan data default
            return view('admin.dashboard', [
                'totalBuku' => 0,
                'totalAnggota' => 0,
                'bukuBelumKembali' => 0,
                'bukuTerlambat' => 0,
                'peminjamanHariIni' => 0,
                'pengembalianHariIni' => 0,
                'dendaHariIni' => 0,
                'bukuPopuler' => collect(),
                'anggotaAktif' => collect(),
                'bukuAkanJatuhTempo' => collect(),
                'chartData' => []
            ]);
        }
    }
}