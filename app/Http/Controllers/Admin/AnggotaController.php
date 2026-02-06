<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnggotaDetail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Log;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $jenis = $request->input('jenis');

        $anggota = AnggotaDetail::with('user')
            ->search($search)
            ->jenisAnggota($jenis)
            ->oldest()
            ->paginate(10);

        return view('admin.anggota.index', compact('anggota', 'search', 'jenis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Generate kode anggota otomatis - PERBAIKAN INI
        $lastAnggota = AnggotaDetail::latest('id_anggota_detail')->first();
        $nextNumber = $lastAnggota ? intval(substr($lastAnggota->kd_anggota, 3)) + 1 : 1;
        $kdAnggota = 'AGT' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return view('admin.anggota.create', compact('kdAnggota'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // VALIDASI GABUNGAN UNTUK SEMUA DATA
        $validated = $request->validate([
            // User data
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

            // AnggotaDetail data
            'kd_anggota' => ['required', 'string', 'max:20', 'unique:anggota_details'],
            'nm_anggota' => ['required', 'string', 'max:255'],
            'jk' => ['required', 'in:L,P'],
            'tp_lahir' => ['required', 'string', 'max:100'],
            'tg_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string'],
            'no_hp' => ['required', 'string', 'max:20'],
            'jns_id' => ['required', 'string'],
            'no_id' => ['required', 'string', 'max:50'],
            'jns_anggota' => ['required', 'in:siswa,mahasiswa,guru,dosen,umum'],
        ]);

        try {
            DB::beginTransaction();

            // 1. Buat User
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'hak_akses' => 'anggota',
                'email_verified_at' => now(), // Otomatis verifikasi
            ]);

            // 2. Buat AnggotaDetail
            $anggota = AnggotaDetail::create([
                'user_id' => $user->id,
                'kd_anggota' => $validated['kd_anggota'],
                'nm_anggota' => $validated['nm_anggota'],
                'jk' => $validated['jk'],
                'tp_lahir' => $validated['tp_lahir'],
                'tg_lahir' => $validated['tg_lahir'],
                'alamat' => $validated['alamat'],
                'no_hp' => $validated['no_hp'],
                'jns_id' => $validated['jns_id'],
                'no_id' => $validated['no_id'],
                'jns_anggota' => $validated['jns_anggota'],
                'jml_pjm' => 0, // Default 0 peminjaman
            ]);

            DB::commit();

            return redirect()->route('admin.anggota.index')
                ->with('success', 'Anggota ' . $validated['nm_anggota'] . ' berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error creating anggota: ' . $e->getMessage());

            return back()
                ->withInput()
                ->withErrors(['error' => 'Gagal menyimpan data: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            // Cari anggota berdasarkan id_anggota_detail
            $anggota = AnggotaDetail::with(['user', 'peminjaman' => function ($query) {
                $query->with('buku')->latest()->take(5);
            }])
                ->where('id_anggota_detail', $id)
                ->firstOrFail();

            // Hitung statistik tambahan
            $totalPinjaman = $anggota->peminjaman->count();
            $pinjamanAktif = $anggota->peminjaman->where('status', '!=', 'selesai')->count();

            // Hitung usia - PASTIKAN TANGGAL LAHIR ADA
            $usia = $anggota->tg_lahir ? $anggota->tg_lahir->age : 'Tidak diketahui';

            // Hitung lama keanggotaan - GUNAKAN CARBON DIFFFORHUMANS
            $lamaKeanggotaan = $anggota->created_at ? $anggota->created_at->diffForHumans() : 'Tidak diketahui';

            // Debug: Cek data
            Log::info('Anggota ditemukan:', [
                'id' => $anggota->id_anggota_detail,
                'nama' => $anggota->nm_anggota,
                'usia' => $usia,
                'lama_keanggotaan' => $lamaKeanggotaan,
                'tanggal_daftar' => $anggota->created_at
            ]);
            return view('admin.anggota.show', compact(
                'anggota',
                'totalPinjaman',
                'pinjamanAktif',
                'usia',
                'lamaKeanggotaan'  // PASTIKAN INI DICOMPACT
            ));
        } catch (\Exception $e) {
            Log::error('Error showing anggota detail: ' . $e->getMessage());

            return back()
                ->withErrors(['error' => 'Anggota tidak ditemukan atau terjadi kesalahan.']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id) // UBAH PARAMETER MENJADI $id
    {
        // Cari anggota berdasarkan id_anggota_detail
        $anggota = AnggotaDetail::with('user')
            ->where('id_anggota_detail', $id)
            ->firstOrFail();

        return view('admin.anggota.edit', compact('anggota'));
    }

    /**
     * Update the specified resource in storage.
     */
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Cari anggota berdasarkan id_anggota_detail
            $anggota = AnggotaDetail::with('user')
                ->where('id_anggota_detail', $id)
                ->firstOrFail();

            // DEBUG: Log data yang masuk
            Log::info('Update request data:', $request->all());
            Log::info('Anggota ditemukan:', [
                'id' => $anggota->id_anggota_detail,
                'kd_anggota' => $anggota->kd_anggota,
                'user_id' => $anggota->user_id
            ]);

            // VALIDASI YANG LEBIH SIMPLE DAN PASTI BERJALAN
            $rules = [
                // User data
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $anggota->user_id],

                // Password optional
                'password' => ['nullable', 'confirmed', Rules\Password::defaults()],

                // AnggotaDetail data - HAPUS VALIDASI UNIQUE UNTUK KODE ANGGOTA
                'kd_anggota' => ['required', 'string', 'max:20'],
                'nm_anggota' => ['required', 'string', 'max:255'],
                'jk' => ['required', 'in:L,P'],
                'tp_lahir' => ['required', 'string', 'max:100'],
                'tg_lahir' => ['required', 'date'],
                'alamat' => ['required', 'string'],
                'no_hp' => ['required', 'string', 'max:20'],
                'jns_id' => ['required', 'string'],
                'no_id' => ['required', 'string', 'max:50'],
                'jns_anggota' => ['required', 'in:siswa,mahasiswa,guru,dosen,umum'],
            ];

            $validated = $request->validate($rules);

            // DEBUG: Log data setelah validasi
            Log::info('Data setelah validasi:', $validated);

            // Mulai transaction
            DB::beginTransaction();

            // 1. Update User
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            // Update password hanya jika diisi
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
                Log::info('Password akan diupdate');
            }

            $userUpdated = $anggota->user->update($userData);
            Log::info('User update status: ' . ($userUpdated ? 'sukses' : 'gagal'));

            // 2. Update AnggotaDetail - HAPUS KODE ANGGOTA JIKA SAMA DENGAN YANG LAMA
            $anggotaData = [
                'nm_anggota' => $validated['nm_anggota'],
                'jk' => $validated['jk'],
                'tp_lahir' => $validated['tp_lahir'],
                'tg_lahir' => $validated['tg_lahir'],
                'alamat' => $validated['alamat'],
                'no_hp' => $validated['no_hp'],
                'jns_id' => $validated['jns_id'],
                'no_id' => $validated['no_id'],
                'jns_anggota' => $validated['jns_anggota'],
            ];

            // Hanya update kd_anggota jika berbeda dengan yang lama
            if ($validated['kd_anggota'] !== $anggota->kd_anggota) {
                // Cek apakah kode baru sudah digunakan oleh anggota lain
                $existing = AnggotaDetail::where('kd_anggota', $validated['kd_anggota'])
                    ->where('id_anggota_detail', '!=', $id)
                    ->first();

                if ($existing) {
                    throw new \Exception("Kode anggota '{$validated['kd_anggota']}' sudah digunakan oleh anggota lain.");
                }

                $anggotaData['kd_anggota'] = $validated['kd_anggota'];
                Log::info('Kode anggota akan diubah dari ' . $anggota->kd_anggota . ' ke ' . $validated['kd_anggota']);
            }

            $anggotaUpdated = $anggota->update($anggotaData);
            Log::info('AnggotaDetail update status: ' . ($anggotaUpdated ? 'sukses' : 'gagal'));
            Log::info('Data yang diupdate:', $anggotaData);

            // Commit transaction
            DB::commit();

            return redirect()->route('admin.anggota.index')
                ->with('success', 'Data anggota ' . $validated['nm_anggota'] . ' berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error updating anggota ID ' . $id . ': ' . $e->getMessage());
            Log::error('Error trace: ' . $e->getTraceAsString());
            Log::error('Request data: ', $request->all());

            return back()
                ->withInput()
                ->withErrors(['error' => 'Gagal memperbarui data: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Cari anggota berdasarkan id_anggota_detail
            $anggota = AnggotaDetail::with(['user', 'peminjaman.pengembalian'])
                ->where('id_anggota_detail', $id)
                ->firstOrFail();

            DB::beginTransaction();

            // 1. Hapus semua PENGEMBALIAN terlebih dahulu
            foreach ($anggota->peminjaman as $peminjaman) {
                // Hapus pengembalian jika ada
                if ($peminjaman->pengembalian) {
                    $peminjaman->pengembalian->delete();
                }
            }

            // 2. Hapus semua PEMINJAMAN
            $anggota->peminjaman()->delete();

            // 3. Hapus anggota detail
            $anggota->delete();

            // 4. Hapus user terkait
            if ($anggota->user) {
                $anggota->user->delete();
            }

            DB::commit();

            return redirect()->route('admin.anggota.index')
                ->with('success', 'Anggota berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error deleting anggota: ' . $e->getMessage(), [
                'id' => $id,
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors([
                'error' => 'Gagal menghapus anggota: ' . $e->getMessage()
            ]);
        }
    }
}
