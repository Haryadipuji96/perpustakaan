<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'no_transaksi_peminjaman',
        'anggota_id',
        'buku_id',
        'tanggal_peminjaman',
        'tanggal_jatuh_tempo',
        'snapshot_max_wkt_pjm',
        'snapshot_max_jml_koleksi',
        'snapshot_denda',
        'status',
        'petugas_id'
    ];

    // ✅ PERBAIKAN: Cast tanggal ke datetime
    protected $casts = [
        'tanggal_peminjaman' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'snapshot_max_wkt_pjm' => 'integer',
        'snapshot_max_jml_koleksi' => 'integer',
        'snapshot_denda' => 'decimal:2',
    ];

    // Relationship dengan AnggotaDetail
    public function anggota()
    {
        return $this->belongsTo(AnggotaDetail::class, 'anggota_id', 'id_anggota_detail');
    }

    // Relationship dengan Buku
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id', 'id_buku');
    }

    // Relationship dengan User (petugas)
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id', 'id');
    }

    // Relationship dengan Pengembalian
    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'peminjaman_id', 'id_peminjaman');
    }

    // Scope untuk peminjaman aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'dipinjam');
    }

    // Scope untuk peminjaman selesai
    public function scopeSelesai($query)
    {
        return $query->where('status', 'dikembalikan');
    }

    // Cek apakah sudah dikembalikan
    public function sudahDikembalikan()
    {
        return $this->status === 'dikembalikan';
    }

    public function scopeTerlambat($query)
    {
        return $query->where('status', 'dipinjam')
            ->where('tanggal_jatuh_tempo', '<', now());
    }

    public function scopeBelumKembali($query)
    {
        return $query->where('status', 'dipinjam');
    }

    public static function getAnggotaDenganBukuBelumKembali()
    {
        return self::select('anggota_id', DB::raw('count(*) as jumlah_buku'))
            ->where('status', 'dipinjam')
            ->groupBy('anggota_id')
            ->with('anggota')
            ->orderBy('jumlah_buku', 'desc')
            ->get();
    }

    // // ✅ PERBAIKAN: Method terlambat dengan validasi
    public function terlambat($tanggalKembali = null)
    {
        try {
            // Pastikan ada tanggal jatuh tempo
            if (!$this->tanggal_jatuh_tempo) {
                return false;
            }

            // Konversi ke Carbon
            $tanggalKembali = $tanggalKembali ? Carbon::parse($tanggalKembali) : now();
            $jatuhTempo = Carbon::parse($this->tanggal_jatuh_tempo);

            return $tanggalKembali->gt($jatuhTempo);
        } catch (\Exception $e) {
            Log::error('Error in terlambat method: ' . $e->getMessage());
            return false;
        }
    }

    // ✅ PERBAIKAN: Hitung denda dengan validasi
    public function hitungDenda($tanggalKembali = null)
    {
        try {
            // Pastikan ada tanggal jatuh tempo
            if (!$this->tanggal_jatuh_tempo) {
                return 0;
            }

            $tanggalKembali = $tanggalKembali ? Carbon::parse($tanggalKembali) : now();
            $jatuhTempo = Carbon::parse($this->tanggal_jatuh_tempo);

            if ($tanggalKembali->lte($jatuhTempo)) {
                return 0;
            }

            $keterlambatan = $jatuhTempo->diffInDays($tanggalKembali);
            $dendaPerHari = $this->snapshot_denda ?? 2000;

            return $keterlambatan * $dendaPerHari;
        } catch (\Exception $e) {
            Log::error('Error in hitungDenda method: ' . $e->getMessage());
            return 0;
        }
    }

    // ✅ METHOD BARU: Hitung keterlambatan dalam hari
    public function hitungKeterlambatan($tanggalKembali = null)
    {
        try {
            if (!$this->tanggal_jatuh_tempo) {
                return 0;
            }

            $tanggalKembali = $tanggalKembali ? Carbon::parse($tanggalKembali) : now();
            $jatuhTempo = Carbon::parse($this->tanggal_jatuh_tempo);

            if ($tanggalKembali->lte($jatuhTempo)) {
                return 0;
            }

            return $jatuhTempo->diffInDays($tanggalKembali);
        } catch (\Exception $e) {
            Log::error('Error in hitungKeterlambatan method: ' . $e->getMessage());
            return 0;
        }
    }

    // Tambahkan method ini di class Peminjaman
    public function getJumlahHariPeminjaman()
    {
        try {
            if (!$this->tanggal_peminjaman || !$this->tanggal_jatuh_tempo) {
                return 7; // default
            }

            $tanggalPinjam = \Carbon\Carbon::parse($this->tanggal_peminjaman);
            $tanggalJatuhTempo = \Carbon\Carbon::parse($this->tanggal_jatuh_tempo);

            if ($tanggalPinjam->isValid() && $tanggalJatuhTempo->isValid()) {
                return $tanggalPinjam->diffInDays($tanggalJatuhTempo);
            }

            return 7;
        } catch (\Exception $e) {
            Log::warning('Error in getJumlahHariPeminjaman: ' . $e->getMessage());
            return 7;
        }
    }

    // Dan ganti method terlambat() dengan yang lebih aman:

}
