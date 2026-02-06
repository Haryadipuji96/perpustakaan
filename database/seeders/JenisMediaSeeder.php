<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisMedia;
use Illuminate\Support\Facades\DB;

class JenisMediaSeeder extends Seeder
{
    public function run(): void
    {
        $jenisMedia = [
            [
                'nama_jenis_media' => 'Buku Cetak',
                'kode_jenis_media' => 'BC',
                'deskripsi' => 'Buku dalam bentuk cetak fisik',
            ],
            [
                'nama_jenis_media' => 'E-Book',
                'kode_jenis_media' => 'EB',
                'deskripsi' => 'Buku dalam bentuk digital',
            ],
            [
                'nama_jenis_media' => 'Audio Book',
                'kode_jenis_media' => 'AB',
                'deskripsi' => 'Buku dalam bentuk audio',
            ],
            [
                'nama_jenis_media' => 'Braille',
                'kode_jenis_media' => 'BR',
                'deskripsi' => 'Buku untuk tunanetra',
            ],
            [
                'nama_jenis_media' => 'CD/DVD',
                'kode_jenis_media' => 'CD',
                'deskripsi' => 'Media penyimpanan digital',
            ],
        ];

        foreach ($jenisMedia as $media) {
            // Gunakan updateOrCreate untuk menghindari duplicate
            JenisMedia::updateOrCreate(
                ['kode_jenis_media' => $media['kode_jenis_media']], // Cari berdasarkan kode
                $media // Data yang akan diinsert/update
            );
        }

        echo "Jenis media berhasil disinkronisasi!\n";
    }
}