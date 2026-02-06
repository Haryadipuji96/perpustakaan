<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaDetail extends Model
{
    use HasFactory;

    protected $table = 'anggota_details';
    protected $primaryKey = 'id_anggota_detail';

    protected $fillable = [
        'user_id',
        'kd_anggota',
        'nm_anggota',
        'jk',
        'tp_lahir',
        'tg_lahir',
        'alamat',
        'no_hp',
        'jns_id',
        'no_id',
        'jns_anggota',
        'jml_pjm',
    ];

    protected $casts = [
        'tg_lahir' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($anggota) {
            // Hapus semua peminjaman terkait
            $anggota->peminjaman()->delete();
        });
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'id_anggota_detail';
    }

    // ✅ PERBAIKAN: Relasi ke User dengan scope aktif
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // HAPUS whereIn()
    }

    // Accessor untuk jenis kelamin lengkap
    public function getJenisKelaminLengkapAttribute()
    {
        return $this->jk == 'L' ? 'Laki-laki' : 'Perempuan';
    }

    // Accessor untuk jenis anggota lengkap
    public function getJenisAnggotaLengkapAttribute()
    {
        $jenis = [
            'siswa' => 'Siswa',
            'mahasiswa' => 'Mahasiswa',
            'guru' => 'Guru',
            'dosen' => 'Dosen',
            'umum' => 'Umum'
        ];

        return $jenis[$this->jns_anggota] ?? $this->jns_anggota;
    }

    // Accessor untuk jenis identitas lengkap
    public function getJenisIdentitasLengkapAttribute()
    {
        $jenis = [
            'KTP' => 'KTP',
            'SIM' => 'SIM',
            'Kartu Pelajar' => 'Kartu Pelajar',
            'Kartu Mahasiswa' => 'Kartu Mahasiswa',
            'Paspor' => 'Paspor'
        ];

        return $jenis[$this->jns_id] ?? $this->jns_id;
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $search)
    {
        if (!$search) return $query;

        return $query->where('nm_anggota', 'like', "%{$search}%")
            ->orWhere('kd_anggota', 'like', "%{$search}%")
            ->orWhere('no_hp', 'like', "%{$search}%")
            ->orWhere('no_id', 'like', "%{$search}%");
    }

    // Scope untuk filter jenis anggota
    public function scopeJenisAnggota($query, $jenis)
    {
        if ($jenis) {
            return $query->where('jns_anggota', $jenis);
        }
        return $query;
    }

    // Relasi peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'anggota_id', 'id_anggota_detail');
    }

    // ✅ PERBAIKAN: Scope untuk anggota aktif (dengan user aktif)
    public function scopeAktif($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->whereIn('hak_akses', ['anggota']);
        });
    }
}
