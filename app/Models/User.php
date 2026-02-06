<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'hak_akses',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    
    // Relasi ke AnggotaDetail
    public function anggotaDetail()
    {
        return $this->hasOne(AnggotaDetail::class, 'user_id', 'id');
    }
    
    // Cek apakah user adalah admin
    public function isAdmin()
    {
        return $this->hak_akses === 'admin';
    }
    
    // Cek apakah user adalah anggota
    public function isAnggota()
    {
        return $this->hak_akses === 'anggota';
    }
    
    // ✅ PERBAIKAN: Tambah property untuk primary key
    protected $primaryKey = 'id';
    
    // ✅ PERBAIKAN: Scope untuk user aktif (menggunakan hak_akses)
    public function scopeAktif($query)
    {
        return $query->whereIn('hak_akses', ['admin', 'anggota']);
    }
}