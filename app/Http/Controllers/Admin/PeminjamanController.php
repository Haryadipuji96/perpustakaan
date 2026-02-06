<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\AnggotaDetail;
use App\Models\Buku;
use App\Models\Kebijakan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Log::info('=== GROUP BY ANGGOTA INDEX ===');

        try {
            $search = $request->input('search');
            $status = $request->input('status');
            $tanggal = $request->input('tanggal');
            $anggotaId = $request->input('anggota_id');
            $sort = $request->input('sort', 'newest');

            // **PERUBAHAN UTAMA:** Query untuk ambil UNIQUE anggota dengan data peminjaman
            $query = AnggotaDetail::query()->withCount([
                'peminjaman as total_peminjaman',
                'peminjaman as dipinjam' => function ($q) {
                    $q->where('status', 'dipinjam');
                },
                'peminjaman as terlambat' => function ($q) {
                    $q->where('status', 'dipinjam')
                        ->where('tanggal_jatuh_tempo', '<', now());
                },
                'peminjaman as dikembalikan' => function ($q) {
                    $q->where('status', 'dikembalikan');
                }
            ])->with([
                'peminjaman' => function ($q) {
                    $q->where('status', 'dipinjam') // Hanya tampilkan yang masih dipinjam di list
                        ->with('buku')
                        ->orderBy('tanggal_jatuh_tempo', 'asc')
                        ->limit(3); // Tampilkan max 3 buku yang masih dipinjam
                }
            ]);

            // Filter pencarian
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nm_anggota', 'like', '%' . $search . '%')
                        ->orWhere('kd_anggota', 'like', '%' . $search . '%');
                });
            }

            // Filter status (berdasarkan peminjaman aktif)
            if ($status === 'terlambat') {
                $query->whereHas('peminjaman', function ($q) {
                    $q->where('status', 'dipinjam')
                        ->where('tanggal_jatuh_tempo', '<', now());
                });
            } elseif ($status === 'dipinjam') {
                $query->whereHas('peminjaman', function ($q) {
                    $q->where('status', 'dipinjam');
                });
            } elseif ($status === 'dikembalikan') {
                $query->whereHas('peminjaman', function ($q) {
                    $q->where('status', 'dikembalikan');
                });
            }

            // Filter tanggal (berdasarkan peminjaman terbaru)
            if ($tanggal) {
                $query->whereHas('peminjaman', function ($q) use ($tanggal) {
                    $q->whereDate('tanggal_peminjaman', $tanggal);
                });
            }

            // Filter anggota (ini sudah berdasarkan anggota)
            if ($anggotaId) {
                $query->where('id_anggota_detail', $anggotaId);
            }

            // Sorting
            if ($sort === 'oldest') {
                $query->orderBy('created_at', 'asc');
            } elseif ($sort === 'deadline') {
                // Sort by nearest deadline from active loans
                $query->addSelect([
                    'nearest_deadline' => Peminjaman::select('tanggal_jatuh_tempo')
                        ->whereColumn('anggota_id', 'anggota_details.id_anggota_detail')
                        ->where('status', 'dipinjam')
                        ->orderBy('tanggal_jatuh_tempo', 'asc')
                        ->limit(1)
                ])->orderBy('nearest_deadline', 'asc');
            } else {
                $query->orderBy('created_at', 'desc'); // Default: anggota terbaru
            }

            // Paginate results
            $anggotaList = $query->paginate(10)->withQueryString();

            // Untuk filter dropdown
            $semuaAnggota = AnggotaDetail::orderBy('nm_anggota')->get();

            return view('admin.peminjaman.index', [
                'anggotaList' => $anggotaList,
                'semuaAnggota' => $semuaAnggota,
                'search' => $search,
                'status' => $status,
                'tanggal' => $tanggal,
                'anggotaId' => $anggotaId,
                'sort' => $sort
            ]);
        } catch (\Exception $e) {
            Log::error('Anggota-based index error: ' . $e->getMessage());

            return view('admin.peminjaman.index', [
                'anggotaList' => AnggotaDetail::where('id_anggota_detail', 0)->paginate(10),
                'semuaAnggota' => collect(),
                'sort' => 'newest'
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            // Generate nomor transaksi
            $lastPeminjaman = Peminjaman::orderBy('id_peminjaman', 'desc')->first();
            $kode = 'TRX-' . date('Ymd') . '-';

            if ($lastPeminjaman && preg_match('/TRX-\d+-(\d+)/', $lastPeminjaman->no_transaksi_peminjaman, $matches)) {
                $nextNumber = (int)$matches[1] + 1;
            } else {
                $nextNumber = 1;
            }

            $noTransaksi = $kode . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            // ✅ PERBAIKAN: Ambil semua anggota yang memiliki hak akses 'anggota'
            $anggotaList = AnggotaDetail::whereHas('user', function ($q) {
                $q->where('hak_akses', 'anggota');
            })
                ->where('status_anggota', 'aktif') // Hanya anggota aktif
                ->orderBy('nm_anggota')
                ->get();

            $bukuList = Buku::where('status', 'available')
                ->where('tersedia', '>', 0)
                ->orderBy('judul')
                ->get();

            // Get kebijakan
            $kebijakan = Kebijakan::first();
            if (!$kebijakan) {
                throw new \Exception('Kebijakan perpustakaan belum diatur. Silakan atur kebijakan terlebih dahulu.');
            }

            return view('admin.peminjaman.create', compact(
                'noTransaksi',
                'anggotaList',
                'bukuList',
                'kebijakan'
            ));
        } catch (\Exception $e) {
            return redirect()->route('admin.peminjaman.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'no_transaksi_peminjaman' => ['required', 'string', 'max:50', 'unique:peminjaman,no_transaksi_peminjaman'],
                'anggota_id' => ['required', 'exists:anggota_details,id_anggota_detail'],
                'buku_id' => ['required', 'exists:buku,id_buku'],
                'tanggal_peminjaman' => ['required', 'date'],
                'jumlah_hari' => ['required', 'integer', 'min:1', 'max:30'],
            ]);

            DB::beginTransaction();

            // 1. AMBIL SNAPSHOT KEBIJAKAN SAAT INI
            $kebijakan = Kebijakan::aktif();
            if (!$kebijakan) {
                throw new \Exception('Kebijakan perpustakaan belum diatur. Silakan atur kebijakan terlebih dahulu.');
            }

            // ✅ VALIDASI DENDA HARUS NUMERIC
            $denda = (float) ($kebijakan->denda ?? 2000);
            if (!is_numeric($denda)) {
                $denda = 2000.00;
            }

            // 2. Validasi ketersediaan buku
            $buku = Buku::findOrFail($validated['buku_id']);
            if ($buku->tersedia < 1) {
                throw new \Exception('Buku tidak tersedia untuk dipinjam.');
            }

            // 3. Validasi peminjaman aktif anggota untuk buku yang sama
            $peminjamanAktif = Peminjaman::where('anggota_id', $validated['anggota_id'])
                ->where('buku_id', $validated['buku_id'])
                ->where('status', 'dipinjam')
                ->exists();
            if ($peminjamanAktif) {
                throw new \Exception('Anggota masih memiliki peminjaman aktif untuk buku ini.');
            }

            // 4. Validasi batas peminjaman berdasarkan SNAPSHOT
            $jmlPeminjamanAktif = Peminjaman::where('anggota_id', $validated['anggota_id'])
                ->where('status', 'dipinjam')
                ->count();
            if ($jmlPeminjamanAktif >= $kebijakan->max_jml_koleksi) {
                throw new \Exception('Anggota telah mencapai batas maksimal peminjaman (' . $kebijakan->max_jml_koleksi . ' buku).');
            }

            // 5. Validasi jumlah hari berdasarkan SNAPSHOT
            if ($validated['jumlah_hari'] > $kebijakan->max_wkt_pjm) {
                throw new \Exception('Jumlah hari peminjaman melebihi batas maksimal (' . $kebijakan->max_wkt_pjm . ' hari).');
            }

            // 6. Hitung tanggal jatuh tempo - PASTIKAN VALID
            $tanggalPeminjaman = $validated['tanggal_peminjaman'];
            $jumlahHari = (int) $validated['jumlah_hari'];

            // Manual calculation tanpa Carbon
            $tglJatuhTempo = date('Y-m-d', strtotime($tanggalPeminjaman . " +{$jumlahHari} days"));

            // 7. Buat peminjaman dengan SNAPSHOT - PASTIKAN NUMERIC
            $peminjaman = Peminjaman::create([
                'no_transaksi_peminjaman' => $validated['no_transaksi_peminjaman'],
                'anggota_id' => $validated['anggota_id'],
                'buku_id' => $validated['buku_id'],
                'tanggal_peminjaman' => $tanggalPeminjaman,
                'tanggal_jatuh_tempo' => $tglJatuhTempo,
                // SNAPSHOT KEBIJAKAN - PASTIKAN INTEGER/DECIMAL
                'snapshot_max_wkt_pjm' => (int) ($kebijakan->max_wkt_pjm ?? 7),
                'snapshot_max_jml_koleksi' => (int) ($kebijakan->max_jml_koleksi ?? 3),
                'snapshot_denda' => $denda,
                'status' => 'dipinjam',
                'petugas_id' => Auth::id(),
            ]);

            // 8. Update stok buku
            $buku->decrement('tersedia');

            // 9. Update jumlah peminjaman anggota
            $anggota = AnggotaDetail::findOrFail($validated['anggota_id']);
            $anggota->increment('jml_pjm');

            DB::commit();

            return redirect()->route('admin.peminjaman.index')
                ->with('success', 'Peminjaman berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('PeminjamanController store error: ' . $e->getMessage());
            Log::error('Store error trace: ', ['trace' => $e->getTraceAsString()]);

            return back()->withInput()->withErrors([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $peminjaman = Peminjaman::with([
                'anggota',
                'buku.jenisKoleksi',
                'buku.jenisMedia',
                'petugas',
                'pengembalian'
            ])->findOrFail($id);

            // ✅ PERBAIKAN: Gunakan method dari model
            $keterlambatan = $peminjaman->hitungKeterlambatan();
            $denda = $peminjaman->hitungDenda();
            $kebijakan = Kebijakan::first();

            return view('admin.peminjaman.show', compact(
                'peminjaman',
                'keterlambatan',
                'denda',
                'kebijakan'
            ));
        } catch (\Exception $e) {
            Log::error('PeminjamanController show error: ' . $e->getMessage());
            return redirect()->route('admin.peminjaman.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $peminjaman = Peminjaman::with(['anggota', 'buku'])->findOrFail($id);

            // Cek apakah peminjaman bisa diedit
            if ($peminjaman->status !== 'dipinjam') {
                throw new \Exception('Peminjaman yang sudah dikembalikan tidak dapat diedit.');
            }

            $anggotaList = AnggotaDetail::orderBy('nm_anggota')->get();
            $bukuList = Buku::where('status', 'available')
                ->where('tersedia', '>', 0)
                ->orWhere('id_buku', $peminjaman->buku_id)
                ->orderBy('judul')
                ->get();

            // ✅ PERBAIKAN: Hitung jumlah hari dengan validasi
            $jumlahHari = 7; // default

            try {
                if ($peminjaman->tanggal_peminjaman && $peminjaman->tanggal_jatuh_tempo) {
                    $tanggalPinjam = \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman);
                    $tanggalJatuhTempo = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo);

                    if ($tanggalPinjam->isValid() && $tanggalJatuhTempo->isValid()) {
                        $jumlahHari = $tanggalPinjam->diffInDays($tanggalJatuhTempo);
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Error calculating jumlah hari for peminjaman ID ' . $id . ': ' . $e->getMessage());
                $jumlahHari = 7; // fallback
            }

            return view('admin.peminjaman.edit', compact(
                'peminjaman',
                'anggotaList',
                'bukuList',
                'jumlahHari'
            ));
        } catch (\Exception $e) {
            Log::error('PeminjamanController edit error: ' . $e->getMessage());
            return redirect()->route('admin.peminjaman.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            // Cek apakah peminjaman bisa diedit
            if ($peminjaman->status !== 'dipinjam') {
                throw new \Exception('Peminjaman yang sudah dikembalikan tidak dapat diedit.');
            }

            $validated = $request->validate([
                'anggota_id' => ['required', 'exists:anggota_details,id_anggota_detail'],
                'buku_id' => ['required', 'exists:buku,id_buku'],
                'tanggal_peminjaman' => ['required', 'date'],
                'jumlah_hari' => ['required', 'integer', 'min:1', 'max:30'],
            ]);

            // ✅ PERBAIKAN: Validasi integer untuk jumlah_hari
            $jumlahHari = (int) $validated['jumlah_hari'];
            if ($jumlahHari < 1 || $jumlahHari > 30) {
                throw new \Exception('Jumlah hari harus antara 1-30.');
            }

            DB::beginTransaction();

            // Jika buku berubah
            if ($peminjaman->buku_id != $validated['buku_id']) {
                // Kembalikan buku lama
                $bukuLama = Buku::findOrFail($peminjaman->buku_id);
                $bukuLama->increment('tersedia');

                // Cek ketersediaan buku baru
                $bukuBaru = Buku::findOrFail($validated['buku_id']);
                if ($bukuBaru->tersedia < 1) {
                    throw new \Exception('Buku baru tidak tersedia untuk dipinjam.');
                }
                $bukuBaru->decrement('tersedia');
            }

            // ✅ PERBAIKAN: Hitung tanggal jatuh tempo baru dengan validasi
            try {
                $tanggalPeminjaman = \Carbon\Carbon::parse($validated['tanggal_peminjaman']);
                $tanggalJatuhTempo = $tanggalPeminjaman->copy()->addDays($jumlahHari);
            } catch (\Exception $e) {
                throw new \Exception('Format tanggal tidak valid: ' . $e->getMessage());
            }

            // Update peminjaman
            $peminjaman->update([
                'anggota_id' => $validated['anggota_id'],
                'buku_id' => $validated['buku_id'],
                'tanggal_peminjaman' => $validated['tanggal_peminjaman'],
                'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
            ]);

            DB::commit();

            return redirect()->route('admin.peminjaman.index')
                ->with('success', 'Peminjaman berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('PeminjamanController update error: ' . $e->getMessage());

            return back()->withInput()->withErrors([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            // Cek apakah peminjaman bisa dihapus
            if ($peminjaman->pengembalian) {
                throw new \Exception('Peminjaman yang sudah dikembalikan tidak dapat dihapus.');
            }

            DB::beginTransaction();

            // Kembalikan stok buku
            $buku = Buku::findOrFail($peminjaman->buku_id);
            $buku->increment('tersedia');

            // Kurangi jumlah peminjaman anggota
            $anggota = AnggotaDetail::findOrFail($peminjaman->anggota_id);
            $anggota->decrement('jml_pjm');

            // Hapus peminjaman
            $peminjaman->delete();

            DB::commit();

            return redirect()->route('admin.peminjaman.index')
                ->with('success', 'Peminjaman berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Proses pengembalian buku
     */
    public function pengembalian($id)
    {
        try {
            // ✅ PERBAIKAN: Ambil data dengan eager loading yang benar
            $peminjaman = Peminjaman::with([
                'anggota' => function ($query) {
                    $query->select('id_anggota_detail', 'kd_anggota', 'nm_anggota');
                },
                'buku' => function ($query) {
                    $query->select('id_buku', 'kd_koleksi', 'judul');
                }
            ])->findOrFail($id);

            if ($peminjaman->status === 'dikembalikan') {
                throw new \Exception('Buku sudah dikembalikan sebelumnya.');
            }

            // Generate nomor transaksi pengembalian
            $lastPengembalian = \App\Models\Pengembalian::orderBy('id_pengembalian', 'desc')->first();
            $kode = 'KMB-' . date('Ymd') . '-';

            if ($lastPengembalian && preg_match('/KMB-\d+-(\d+)/', $lastPengembalian->no_transaksi_kembali, $matches)) {
                $nextNumber = (int)$matches[1] + 1;
            } else {
                $nextNumber = 1;
            }

            $noTransaksiKembali = $kode . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            // ✅ PERBAIKAN: Gunakan method yang sudah diperbaiki
            $keterlambatan = $peminjaman->hitungKeterlambatan();
            $denda = $peminjaman->hitungDenda();

            return view('admin.peminjaman.pengembalian', compact(
                'peminjaman',
                'noTransaksiKembali',
                'denda',
                'keterlambatan'
            ));
        } catch (\Exception $e) {
            Log::error('PeminjamanController pengembalian error: ' . $e->getMessage());
            Log::error('Trace: ', ['trace' => $e->getTraceAsString()]);

            return redirect()->route('admin.peminjaman.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function prosesPengembalian(Request $request, $id)
    {
        try {
            Log::info('=== PROSES PENGEMBALIAN DIPANGGIL ===');
            Log::info('ID Peminjaman: ' . $id);
            Log::info('Request Data: ', $request->all());

            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status === 'dikembalikan') {
                throw new \Exception('Buku sudah dikembalikan sebelumnya.');
            }

            $validated = $request->validate([
                'no_transaksi_kembali' => ['required', 'string', 'max:50', 'unique:pengembalian,no_transaksi_kembali'],
                'tanggal_kembali' => ['required', 'date'],
                'denda' => ['required', 'numeric', 'min:0'],
                'keterangan' => ['nullable', 'string'],
            ]);

            Log::info('Validasi berhasil: ', $validated);

            DB::beginTransaction();

            // Update status peminjaman
            $peminjaman->update([
                'status' => 'dikembalikan'
            ]);

            Log::info('Status peminjaman diupdate ke: dikembalikan');

            // Update stok buku
            $buku = Buku::findOrFail($peminjaman->buku_id);
            $buku->increment('tersedia');
            Log::info('Stok buku diupdate, tersedia sekarang: ' . $buku->tersedia);

            // Update jumlah peminjaman anggota
            $anggota = AnggotaDetail::findOrFail($peminjaman->anggota_id);
            $anggota->decrement('jml_pjm');
            Log::info('Jumlah peminjaman anggota dikurangi: ' . $anggota->jml_pjm);

            // ✅ PERBAIKAN: Gunakan array yang sesuai dengan migration
            $pengembalianData = [
                'no_transaksi_kembali' => $validated['no_transaksi_kembali'],
                'peminjaman_id' => $peminjaman->id_peminjaman,
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'snapshot_denda' => $peminjaman->snapshot_denda,
                'denda' => $validated['denda'],
                'keterangan' => $validated['keterangan'],
                'petugas_id' => Auth::id(),
                'created_at' => now(), // ✅ manual set jika tidak ada timestamps
            ];

            // Buat record pengembalian
            $pengembalian = \App\Models\Pengembalian::create($pengembalianData);

            Log::info('Pengembalian berhasil dibuat. ID: ' . $pengembalian->id_pengembalian);

            DB::commit();

            return redirect()->route('admin.peminjaman.show', $peminjaman->id_peminjaman)
                ->with('success', 'Pengembalian buku berhasil diproses.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Validation error: ', $e->errors());
            return back()->withInput()->withErrors($e->errors());
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Proses pengembalian error: ' . $e->getMessage());
            Log::error('Error trace: ', ['trace' => $e->getTraceAsString()]);

            return back()->withInput()->withErrors([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Cetak surat peminjaman
     */
    public function cetak($id)
    {
        try {
            $peminjaman = Peminjaman::with([
                'anggota',
                'buku',
                'petugas'
            ])->findOrFail($id);

            // ✅ PERBAIKAN: Gunakan method dari model
            $keterlambatan = $peminjaman->hitungKeterlambatan();
            $denda = $peminjaman->hitungDenda();

            return view('admin.peminjaman.cetak', compact(
                'peminjaman',
                'keterlambatan',
                'denda'
            ));
        } catch (\Exception $e) {
            Log::error('PeminjamanController cetak error: ' . $e->getMessage());
            return redirect()->route('admin.peminjaman.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // app/Http/Controllers/Admin/PeminjamanController.php
    public function showAnggotaPeminjaman($anggotaId)
    {
        try {
            $anggota = AnggotaDetail::with([
                'peminjaman' => function ($q) {
                    $q->with(['buku', 'pengembalian'])
                        ->orderBy('tanggal_peminjaman', 'desc');
                }
            ])->findOrFail($anggotaId);

            // Hitung statistik
            $stats = [
                'total' => $anggota->peminjaman->count(),
                'dipinjam' => $anggota->peminjaman->where('status', 'dipinjam')->count(),
                'dikembalikan' => $anggota->peminjaman->where('status', 'dikembalikan')->count(),
                'terlambat' => $anggota->peminjaman->filter(function ($p) {
                    return $p->status === 'dipinjam' && $p->terlambat();
                })->count()
            ];

            return view('admin.peminjaman.anggota', compact('anggota', 'stats'));
        } catch (\Exception $e) {
            Log::error('Show anggota peminjaman error: ' . $e->getMessage());
            return redirect()->route('admin.peminjaman.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
