<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\JenisKoleksi;
use App\Models\JenisMedia;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        // HAPUS data lama (opsional, hati-hati!)
        // DB::table('buku')->truncate();

        // Atau lebih aman: Hapus hanya data dari seeder
        Buku::where('kd_koleksi', 'like', 'BUK%')->delete();

        // Ambil data jenis koleksi dan media
        $jenisKoleksi = JenisKoleksi::all();
        $jenisMedia = JenisMedia::all();

        // Pastikan ada data jenis koleksi dan media
        if ($jenisKoleksi->isEmpty() || $jenisMedia->isEmpty()) {
            echo "Error: Data jenis koleksi atau media belum ada!\n";
            echo "Jalankan JenisKoleksiSeeder dan JenisMediaSeeder terlebih dahulu.\n";
            return;
        }

        $bukuData = [
            [
                'judul' => 'Pemrograman Laravel untuk Pemula',
                'pengarang' => 'Budi Santoso',
                'penerbit' => 'Penerbit Informatika',
                'tahun' => 2023,
                'cetakan' => 'Cetakan Pertama',
                'edisi' => 'Edisi 1',
                'isbn' => '978-623-456-789-0',
                'stok' => 10,
                'deskripsi' => 'Buku panduan lengkap belajar Laravel dari dasar hingga mahir.',
            ],
            [
                'judul' => 'Struktur Data dan Algoritma',
                'pengarang' => 'Dewi Anggraini',
                'penerbit' => 'Pustaka Ilmu',
                'tahun' => 2022,
                'cetakan' => 'Cetakan Kedua',
                'edisi' => 'Edisi Revisi',
                'isbn' => '978-623-123-456-7',
                'stok' => 8,
                'deskripsi' => 'Materi lengkap struktur data dan algoritma untuk pemrograman.',
            ],
            [
                'judul' => 'Database Management System',
                'pengarang' => 'Ahmad Fauzi',
                'penerbit' => 'Media Komputer',
                'tahun' => 2021,
                'cetakan' => 'Cetakan Pertama',
                'edisi' => 'Edisi 1',
                'isbn' => '978-623-789-012-3',
                'stok' => 5,
                'deskripsi' => 'Panduan mengelola database dengan berbagai sistem manajemen.',
            ],
            [
                'judul' => 'Design Pattern dengan PHP',
                'pengarang' => 'Rina Melati',
                'penerbit' => 'Digital Press',
                'tahun' => 2023,
                'cetakan' => 'Cetakan Pertama',
                'edisi' => 'Edisi 1',
                'isbn' => '978-623-234-567-8',
                'stok' => 7,
                'deskripsi' => 'Implementasi design pattern dalam pengembangan aplikasi PHP.',
            ],
            [
                'judul' => 'Machine Learning Dasar',
                'pengarang' => 'Hendra Wijaya',
                'penerbit' => 'AI Publishing',
                'tahun' => 2022,
                'cetakan' => 'Cetakan Ketiga',
                'edisi' => 'Edisi 2',
                'isbn' => '978-623-345-678-9',
                'stok' => 6,
                'deskripsi' => 'Pengenalan machine learning untuk pemula dengan contoh praktis.',
            ],
        ];

        $counter = 1;
        foreach ($bukuData as $buku) {
            // Gunakan updateOrCreate berdasarkan kode koleksi
            Buku::updateOrCreate(
                [
                    'kd_koleksi' => 'BUK' . str_pad($counter, 4, '0', STR_PAD_LEFT)
                ],
                array_merge($buku, [
                    'id_jenis_koleksi' => $jenisKoleksi->random()->id_jenis_koleksi,
                    'id_jenis_media' => $jenisMedia->random()->id_jenis_media,
                    'tersedia' => $buku['stok'],
                    'status' => 'available',
                    'cover_url' => null,
                ])
            );
            $counter++;
        }

        echo "Data buku berhasil disinkronisasi!\n";
        echo "Total buku: " . Buku::count() . "\n";
    }
}