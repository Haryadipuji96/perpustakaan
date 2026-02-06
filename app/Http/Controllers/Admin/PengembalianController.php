<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; 
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $search = $request->input('search');
            $tanggal = $request->input('tanggal');
            $anggotaId = $request->input('anggota_id');

            $query = Pengembalian::with([
                'peminjaman.anggota',
                'peminjaman.buku',
                'petugas'
            ]);

            // Filter pencarian
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_transaksi_kembali', 'like', '%' . $search . '%')
                      ->orWhereHas('peminjaman', function ($q) use ($search) {
                          $q->whereHas('anggota', function ($q) use ($search) {
                              $q->where('nm_anggota', 'like', '%' . $search . '%')
                                ->orWhere('kd_anggota', 'like', '%' . $search . '%');
                          })
                          ->orWhereHas('buku', function ($q) use ($search) {
                              $q->where('judul', 'like', '%' . $search . '%')
                                ->orWhere('kd_koleksi', 'like', '%' . $search . '%');
                          });
                      });
                });
            }

            // Filter tanggal
            if ($tanggal) {
                $query->whereDate('tanggal_kembali', $tanggal);
            }

            // Filter anggota
            if ($anggotaId) {
                $query->whereHas('peminjaman', function ($q) use ($anggotaId) {
                    $q->where('anggota_id', $anggotaId);
                });
            }

            // Get all anggota for filter dropdown
            $anggotaList = \App\Models\AnggotaDetail::orderBy('nm_anggota')->get();

            // Paginate results
            $pengembalian = $query->orderBy('tanggal_kembali', 'desc')
                                 ->orderBy('created_at', 'desc')
                                 ->paginate(10);

            // Statistics
            $stats = [
                'total' => Pengembalian::count(),
                'total_denda' => Pengembalian::sum('denda'),
                'avg_denda' => Pengembalian::avg('denda'),
                'today' => Pengembalian::whereDate('tanggal_kembali', today())->count(),
            ];

            return view('admin.pengembalian.index', compact(
                'pengembalian',
                'search',
                'tanggal',
                'anggotaList',
                'anggotaId',
                'stats'
            ));
            
        } catch (\Exception $e) {
            Log::error('PengembalianController index error: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $pengembalian = Pengembalian::with([
                'peminjaman.anggota',
                'peminjaman.buku.jenisKoleksi',
                'peminjaman.buku.jenisMedia',
                'petugas'
            ])->findOrFail($id);

            // Hitung keterlambatan
            $peminjaman = $pengembalian->peminjaman;
            $keterlambatan = 0;
            if ($peminjaman->tanggal_jatuh_tempo < $pengembalian->tanggal_kembali) {
                $keterlambatan = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)
                    ->diffInDays($pengembalian->tanggal_kembali);
            }

            return view('admin.pengembalian.show', compact(
                'pengembalian',
                'keterlambatan'
            ));
            
        } catch (\Exception $e) {
            return redirect()->route('admin.pengembalian.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Cetak bukti pengembalian.
     */
    public function cetak($id)
    {
        try {
            $pengembalian = Pengembalian::with([
                'peminjaman.anggota',
                'peminjaman.buku',
                'petugas'
            ])->findOrFail($id);

            return view('admin.pengembalian.cetak', compact('pengembalian'));
            
        } catch (\Exception $e) {
            return redirect()->route('admin.pengembalian.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}