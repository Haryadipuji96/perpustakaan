<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan seeder dengan urutan yang benar
        $this->call([
            JenisKoleksiSeeder::class,
            JenisMediaSeeder::class,
            BukuSeeder::class,
            // Tambahkan seeder lain jika ada
        ]);
    }
}