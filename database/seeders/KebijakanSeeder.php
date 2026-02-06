<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kebijakan;
use Illuminate\Support\Facades\DB;

class KebijakanSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama jika ada
        DB::table('kebijakan')->truncate();
        
        // Buat kebijakan default
        Kebijakan::create([
            'max_wkt_pjm' => 7,
            'max_jml_koleksi' => 3,
            'denda' => 2000,
            'updated_at' => now(),
        ]);
        
        echo "✅ Data kebijakan default berhasil dibuat!\n";
        echo "   - Maksimal waktu: 7 hari\n";
        echo "   - Maksimal buku: 3 buku\n";
        echo "   - Denda per hari: Rp 2.000\n";
    }
}