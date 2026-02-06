<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('admin123'),
            'hak_akses' => 'admin',
            'email_verified_at' => now(),
        ]);
        
        // Buat anggota
        User::create([
            'name' => 'Anggota Test',
            'email' => 'anggota@perpustakaan.com',
            'password' => Hash::make('anggota123'),
            'hak_akses' => 'anggota',
            'email_verified_at' => now(),
        ]);
        
        echo "User berhasil dibuat!\n";
        echo "Admin: admin@perpustakaan.com / admin123\n";
        echo "Anggota: anggota@perpustakaan.com / anggota123\n";
    }
}