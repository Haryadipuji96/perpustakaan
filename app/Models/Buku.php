<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id_buku';
    // JANGAN pakai public $timestamps = false; karena tabel punya created_at/updated_at

    protected $fillable = [
        'kd_koleksi',
        'judul',
        'id_jenis_koleksi',
        'id_jenis_media',
        'pengarang',
        'penerbit',
        'tahun',
        'cetakan',
        'edisi',
        'isbn',
        'stok',
        'tersedia',
        'status',
        'cover_url',
        'deskripsi',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'stok' => 'integer',
        'tersedia' => 'integer',
    ];

    public function jenisKoleksi()
    {
        return $this->belongsTo(JenisKoleksi::class, 'id_jenis_koleksi', 'id_jenis_koleksi');
    }

    public function jenisMedia()
    {
        return $this->belongsTo(JenisMedia::class, 'id_jenis_media', 'id_jenis_media');
    }

    // Di dalam class Buku
    public function decrementTersedia()
    {
        if ($this->tersedia > 0) {
            $this->decrement('tersedia');
        }
    }

    public function incrementTersedia()
    {
        $this->increment('tersedia');
    }

    // Di dalam class Buku
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id', 'id_buku');
    }
}
