<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisKoleksi;
use Illuminate\Support\Facades\DB;

class JenisKoleksiSeeder extends Seeder
{
    public function run(): void
    {
        $jenisKoleksi = [
            [
                'nama_jenis_koleksi' => 'Buku Teks',
                'kode_jenis_koleksi' => 'BT',
                'deskripsi' => 'Buku-buku teks pelajaran dan akademik',
            ],
            [
                'nama_jenis_koleksi' => 'Novel',
                'kode_jenis_koleksi' => 'NV',
                'deskripsi' => 'Karya fiksi berupa novel',
            ],
            [
                'nama_jenis_koleksi' => 'Majalah',
                'kode_jenis_koleksi' => 'MJ',
                'deskripsi' => 'Terbitan berkala',
            ],
            [
                'nama_jenis_koleksi' => 'Jurnal',
                'kode_jenis_koleksi' => 'JR',
                'deskripsi' => 'Jurnal ilmiah dan penelitian',
            ],
            [
                'nama_jenis_koleksi' => 'Kamus',
                'kode_jenis_koleksi' => 'KM',
                'deskripsi' => 'Buku referensi kamus',
            ],
            [
                'nama_jenis_koleksi' => 'Ensiklopedia',
                'kode_jenis_koleksi' => 'EN',
                'deskripsi' => 'Buku referensi ensiklopedia',
            ],
        ];

        foreach ($jenisKoleksi as $jenis) {
            // Gunakan updateOrCreate untuk menghindari duplicate
            JenisKoleksi::updateOrCreate(
                ['kode_jenis_koleksi' => $jenis['kode_jenis_koleksi']], // Cari berdasarkan kode
                $jenis // Data yang akan diinsert/update
            );
        }

        echo "Jenis koleksi berhasil disinkronisasi!\n";
    }
}