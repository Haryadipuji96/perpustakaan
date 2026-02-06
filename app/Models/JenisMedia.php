<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisMedia extends Model
{
    protected $table = 'jenis_media';
    protected $primaryKey = 'id_jenis_media';
    // JANGAN gunakan $timestamps = false jika tabel punya created_at/updated_at

    protected $fillable = [
        'nama_jenis_media',
        'kode_jenis_media',
        'deskripsi'
    ];

    public function buku()
    {
        return $this->hasMany(Buku::class, 'id_jenis_media', 'id_jenis_media');
    }
}