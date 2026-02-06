<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id('id_buku');
            $table->string('kd_koleksi')->unique();
            $table->string('judul');
            $table->unsignedBigInteger('id_jenis_koleksi');
            $table->unsignedBigInteger('id_jenis_media');
            $table->string('pengarang');
            $table->string('penerbit');
            $table->year('tahun');
            $table->string('cetakan')->nullable();
            $table->string('edisi')->nullable();
            $table->string('isbn')->nullable();
            $table->integer('stok')->default(0);
            $table->integer('tersedia')->default(0);
            $table->enum('status', ['available', 'unavailable', 'damaged'])->default('available');
            $table->string('cover_url')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('id_jenis_koleksi')->references('id_jenis_koleksi')->on('jenis_koleksi');
            $table->foreign('id_jenis_media')->references('id_jenis_media')->on('jenis_media');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};