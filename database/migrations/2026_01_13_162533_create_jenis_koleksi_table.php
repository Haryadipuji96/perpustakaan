<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_koleksi', function (Blueprint $table) {
            $table->id('id_jenis_koleksi');
            $table->string('nama_jenis_koleksi');
            $table->string('kode_jenis_koleksi')->unique();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_koleksi');
    }
};