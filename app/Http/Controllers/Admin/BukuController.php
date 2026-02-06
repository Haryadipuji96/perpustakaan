<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\JenisKoleksi;
use App\Models\JenisMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // ✅ INI YANG BENAR
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $search = $request->input('search');
            $status = $request->input('status');
            $jenisKoleksiId = $request->input('jenis_koleksi');
            $sort = $request->input('sort', 'newest'); // Default: newest

            $query = Buku::query();
            $query->with(['jenisKoleksi', 'jenisMedia']);

            // Filter pencarian
            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('pengarang', 'like', '%' . $search . '%')
                        ->orWhere('kd_koleksi', 'like', '%' . $search . '%')
                        ->orWhere('isbn', 'like', '%' . $search . '%');
                });
            }

            // Filter status
            if ($status) {
                $query->where('status', $status);
            }

            // Filter jenis koleksi
            if ($jenisKoleksiId) {
                $query->where('id_jenis_koleksi', $jenisKoleksiId);
            }

            // Sorting berdasarkan pilihan
            if ($sort === 'oldest') {
                $query->orderBy('id_buku', 'asc'); // Terlama di atas
            } elseif ($sort === 'title_asc') {
                $query->orderBy('judul', 'asc'); // Judul A-Z
            } elseif ($sort === 'title_desc') {
                $query->orderBy('judul', 'desc'); // Judul Z-A
            } else {
                $query->orderBy('id_buku', 'desc'); // Default: terbaru di atas
            }

            // Get jenis koleksi untuk dropdown
            $jenisKoleksiList = JenisKoleksi::orderBy('nama_jenis_koleksi')->get();

            // Paginate results
            $buku = $query->paginate(10)->withQueryString();

            return view('admin.buku.index', compact(
                'buku',
                'search',
                'status',
                'jenisKoleksiList',
                'jenisKoleksiId',
                'sort'
            ));
        } catch (\Exception $e) {
            // Untuk debugging, tampilkan error di log
            \Illuminate\Support\Facades\Log::error('BukuController index error: ' . $e->getMessage());

            // Return dengan error message
            return redirect()->route('admin.buku.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Versi sederhana untuk generate kode
        $lastBuku = Buku::orderBy('id_buku', 'desc')->first();

        if ($lastBuku && preg_match('/BUK(\d+)/', $lastBuku->kd_koleksi, $matches)) {
            $nextNumber = (int)$matches[1] + 1;
        } else {
            $nextNumber = 1;
        }

        $kdKoleksi = 'BUK' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $jenisKoleksi = JenisKoleksi::all();
        $jenisMedia = JenisMedia::all();

        return view('admin.buku.create', compact('kdKoleksi', 'jenisKoleksi', 'jenisMedia'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'kd_koleksi' => ['required', 'string', 'max:20', 'unique:buku,kd_koleksi'],
                'judul' => ['required', 'string', 'max:255'],
                'id_jenis_koleksi' => ['required', 'exists:jenis_koleksi,id_jenis_koleksi'],
                'id_jenis_media' => ['required', 'exists:jenis_media,id_jenis_media'],
                'pengarang' => ['required', 'string', 'max:255'],
                'penerbit' => ['required', 'string', 'max:255'],
                'tahun' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
                'cetakan' => ['nullable', 'string', 'max:50'],
                'edisi' => ['nullable', 'string', 'max:50'],
                'isbn' => ['nullable', 'string', 'max:20'],
                'stok' => ['required', 'integer', 'min:1'],
                'status' => ['required', 'in:available,unavailable,damaged'],
                'cover' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
                'deskripsi' => ['nullable', 'string'],
            ]);

            DB::beginTransaction();

            // Handle cover upload
            $coverUrl = null;
            if ($request->hasFile('cover')) {
                $coverPath = $request->file('cover')->store('covers', 'public');
                $coverUrl = Storage::url($coverPath);
            }

            // Create book - Eloquent akan otomatis menambahkan created_at & updated_at
            $buku = Buku::create([
                'kd_koleksi' => $validated['kd_koleksi'],
                'judul' => $validated['judul'],
                'id_jenis_koleksi' => $validated['id_jenis_koleksi'],
                'id_jenis_media' => $validated['id_jenis_media'],
                'pengarang' => $validated['pengarang'],
                'penerbit' => $validated['penerbit'],
                'tahun' => $validated['tahun'],
                'cetakan' => $validated['cetakan'] ?? null,
                'edisi' => $validated['edisi'] ?? null,
                'isbn' => $validated['isbn'] ?? null,
                'stok' => $validated['stok'],
                'tersedia' => $validated['stok'],
                'status' => $validated['status'],
                'cover_url' => $coverUrl,
                'deskripsi' => $validated['deskripsi'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('admin.buku.index')
                ->with('success', 'Buku berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();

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
        $buku = Buku::with(['jenisKoleksi', 'jenisMedia'])
            ->where('id_buku', $id)
            ->firstOrFail();

        return view('admin.buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $buku = Buku::with(['jenisKoleksi', 'jenisMedia'])
            ->where('id_buku', $id)
            ->firstOrFail();

        $jenisKoleksi = JenisKoleksi::all();
        $jenisMedia = JenisMedia::all();

        return view('admin.buku.edit', compact('buku', 'jenisKoleksi', 'jenisMedia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $buku = Buku::where('id_buku', $id)->firstOrFail();

            $validated = $request->validate([
                'kd_koleksi' => ['required', 'string', 'max:20', 'unique:buku,kd_koleksi,' . $buku->id_buku . ',id_buku'],
                'judul' => ['required', 'string', 'max:255'],
                'id_jenis_koleksi' => ['required', 'exists:jenis_koleksi,id_jenis_koleksi'],
                'id_jenis_media' => ['required', 'exists:jenis_media,id_jenis_media'],
                'pengarang' => ['required', 'string', 'max:255'],
                'penerbit' => ['required', 'string', 'max:255'],
                'tahun' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
                'cetakan' => ['nullable', 'string', 'max:50'],
                'edisi' => ['nullable', 'string', 'max:50'],
                'isbn' => ['nullable', 'string', 'max:20'],
                'status' => ['required', 'in:available,unavailable,damaged'],
                'cover' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
                'deskripsi' => ['nullable', 'string'],
            ]);

            DB::beginTransaction();

            // Handle cover upload
            $coverUrl = $buku->cover_url;
            if ($request->hasFile('cover')) {
                // Delete old cover if exists
                if ($buku->cover_url) {
                    $oldCoverPath = str_replace('/storage/', '', $buku->cover_url);
                    Storage::disk('public')->delete($oldCoverPath);
                }

                $coverPath = $request->file('cover')->store('covers', 'public');
                $coverUrl = Storage::url($coverPath);
            }

            // Update stok if changed
            if ($request->has('stok') && $request->stok != $buku->stok) {
                $request->validate([
                    'stok' => ['required', 'integer', 'min:0'],
                ]);

                $selisih = $request->stok - $buku->stok;
                $buku->stok = $request->stok;
                $buku->tersedia += $selisih;

                // Ensure tersedia doesn't exceed stok
                if ($buku->tersedia > $buku->stok) {
                    $buku->tersedia = $buku->stok;
                }

                $buku->save();
            }

            // Update buku
            $buku->update(array_merge($validated, [
                'cover_url' => $coverUrl,
            ]));

            DB::commit();

            return redirect()->route('admin.buku.index')
                ->with('success', 'Data buku berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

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
            // Cek jika request menginginkan JSON
            $wantsJson = request()->expectsJson() || request()->ajax();

            // Cari buku berdasarkan id_buku
            $buku = Buku::where('id_buku', $id)->first();

            if (!$buku) {
                if ($wantsJson) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Buku tidak ditemukan!'
                    ], 404);
                }
                return back()->with('error', 'Buku tidak ditemukan!');
            }

            DB::beginTransaction();

            // Cek apakah buku sedang dipinjam
            if ($buku->peminjaman()->whereIn('status', ['dipinjam', 'proses'])->exists()) {
                throw new \Exception('Buku tidak dapat dihapus karena sedang dipinjam.');
            }

            // Delete cover if exists
            if ($buku->cover_url) {
                try {
                    $coverPath = str_replace('/storage/', '', $buku->cover_url);
                    Storage::disk('public')->delete($coverPath);
                } catch (\Exception $e) {
                    Log::warning('Gagal menghapus cover: ' . $e->getMessage());
                    // Lanjutkan meskipun gagal hapus cover
                }
            }

            // Delete buku
            $buku->delete();

            DB::commit();

            // Return JSON response untuk AJAX
            if ($wantsJson) {
                return response()->json([
                    'success' => true,
                    'message' => 'Buku "' . $buku->judul . '" berhasil dihapus!',
                    'reload' => true
                ]);
            }

            return redirect()->route('admin.buku.index')
                ->with('success', 'Buku "' . $buku->judul . '" berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error deleting buku ID ' . $id . ': ' . $e->getMessage());

            if (request()->expectsJson() || request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors([
                'error' => 'Gagal menghapus buku: ' . $e->getMessage()
            ]);
        }
    }
}
