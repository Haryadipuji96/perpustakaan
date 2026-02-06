<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';

    // ✅ TAMBAHKAN INI: Nonaktifkan timestamps
    public $timestamps = false;

    protected $fillable = [
        'no_transaksi_kembali',
        'peminjaman_id',
        'tanggal_kembali',
        'snapshot_denda',
        'denda',
        'keterangan',
        'petugas_id',
        'created_at' // ✅ karena Anda punya created_at manual
    ];

    protected $casts = [
        'tanggal_kembali' => 'date',
        'denda' => 'decimal:2',
        'snapshot_denda' => 'decimal:2',
        'created_at' => 'datetime'
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id', 'id_peminjaman');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id', 'id');
    }
}