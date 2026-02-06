<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKoleksi extends Model
{
    protected $table = 'jenis_koleksi';
    protected $primaryKey = 'id_jenis_koleksi';
    // JANGAN gunakan $timestamps = false jika tabel punya created_at/updated_at
    
    protected $fillable = [
        'nama_jenis_koleksi',
        'kode_jenis_koleksi',
        'deskripsi'
    ];
    
    public function buku()
    {
        return $this->hasMany(Buku::class, 'id_jenis_koleksi', 'id_jenis_koleksi');
    }
}