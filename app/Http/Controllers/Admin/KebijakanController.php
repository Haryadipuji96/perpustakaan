<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kebijakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class KebijakanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            // Cek apakah ada data di database
            $dataCount = Kebijakan::count();
            Log::info('Jumlah data kebijakan: ' . $dataCount);

            // Ambil kebijakan aktif (terbaru)
            $kebijakan = Kebijakan::aktif();

            Log::info('Kebijakan aktif: ', $kebijakan ? $kebijakan->toArray() : ['message' => 'Tidak ada data']);

            // Jika belum ada data, buat object kosong untuk form
            if (!$kebijakan) {
                $kebijakan = new Kebijakan(); // Buat instance model kosong
                $kebijakan->max_wkt_pjm = 7;
                $kebijakan->max_jml_koleksi = 3;
                $kebijakan->denda = 2000;

                Log::info('Membuat object dummy untuk form');
            }

            return view('admin.kebijakan.index', compact('kebijakan'));
        } catch (\Exception $e) {
            Log::error('KebijakanController index error: ' . $e->getMessage());
            return redirect()->route('admin.dashboard')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request)
    {
        Log::info('=== KEBIJAKAN CREATE/UPDATE START ===');
        Log::info('Request method: ' . $request->method());
        Log::info('Request data:', $request->all());
        Log::info('CSRF Token: ' . ($request->has('_token') ? 'Ada' : 'Tidak ada'));

        // SIMPAN DATA KE LOG UNTUK DEBUG
        file_put_contents(
            storage_path('logs/kebijakan_debug.log'),
            date('Y-m-d H:i:s') . " - Data dari form: " . json_encode($request->all()) . "\n",
            FILE_APPEND
        );

        try {
            // Validasi
            $validated = $request->validate([
                'max_wkt_pjm' => ['required', 'integer', 'min:1', 'max:30'],
                'max_jml_koleksi' => ['required', 'integer', 'min:1', 'max:10'],
                'denda' => ['required', 'numeric', 'min:0', 'max:100000'],
            ]);

            Log::info('Validasi berhasil:', $validated);

            DB::beginTransaction();

            Log::info('Mencoba menyimpan ke database...');

            // Cara 1: Pakai Model
            $kebijakan = Kebijakan::create([
                'max_wkt_pjm' => $validated['max_wkt_pjm'],
                'max_jml_koleksi' => $validated['max_jml_koleksi'],
                'denda' => $validated['denda'],
                'updated_at' => now(),
            ]);

            Log::info('Data berhasil disimpan dengan Model, ID: ' . $kebijakan->id_kebijakan);
            Log::info('Data yang disimpan: ', $kebijakan->toArray());

            // Cara 2: Pakai DB Facade (backup)
            // $insertId = DB::table('kebijakan')->insertGetId([
            //     'max_wkt_pjm' => $validated['max_wkt_pjm'],
            //     'max_jml_koleksi' => $validated['max_jml_koleksi'],
            //     'denda' => $validated['denda'],
            //     'updated_at' => now(),
            // ]);
            // \Log::info('Data berhasil disimpan dengan DB, ID: ' . $insertId);

            DB::commit();

            Log::info('=== KEBIJAKAN CREATE/UPDATE SUCCESS ===');

            return redirect()->route('admin.kebijakan.index')
                ->with('success', '✅ Kebijakan berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Kebijakan update error: ' . $e->getMessage());
            Log::error('Error trace:', ['trace' => $e->getTraceAsString()]);

            // Log error detail ke file
            file_put_contents(
                storage_path('logs/kebijakan_error.log'),
                date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . "\n" .
                    "Trace: " . $e->getTraceAsString() . "\n\n",
                FILE_APPEND
            );

            return back()->withInput()->withErrors([
                'error' => '❌ Gagal menyimpan: ' . $e->getMessage()
            ]);
        }
    }

   public function riwayat()
{
    try {
        $riwayat = Kebijakan::orderBy('updated_at', 'desc')->paginate(10);
        $kebijakanAktif = Kebijakan::aktif();
        
        return view('admin.kebijakan.riwayat', compact('riwayat', 'kebijakanAktif'));
        
    } catch (\Exception $e) {
        Log::error('KebijakanController riwayat error: ' . $e->getMessage());
        return redirect()->route('admin.kebijakan.index')
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

    /**
     * Restore kebijakan lama (opsional, hati-hati!).
     */
    public function restore($id)
    {
        try {
            $kebijakanLama = Kebijakan::findOrFail($id);

            DB::beginTransaction();

            // Buat duplikat sebagai kebijakan baru
            $kebijakanBaru = Kebijakan::create([
                'max_wkt_pjm' => $kebijakanLama->max_wkt_pjm,
                'max_jml_koleksi' => $kebijakanLama->max_jml_koleksi,
                'denda' => $kebijakanLama->denda,
            ]);

            DB::commit();

            return redirect()->route('admin.kebijakan.index')
                ->with('success', 'Kebijakan lama berhasil dipulihkan.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }
}
