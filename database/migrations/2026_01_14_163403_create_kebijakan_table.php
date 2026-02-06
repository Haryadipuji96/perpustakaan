<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kebijakan', function (Blueprint $table) {
            $table->id('id_kebijakan');
            $table->integer('max_wkt_pjm')->comment('Maksimal waktu peminjaman (hari)');
            $table->integer('max_jml_koleksi')->comment('Maksimal jumlah koleksi yang bisa dipinjam');
            $table->decimal('denda', 10, 2)->comment('Denda per hari keterlambatan');
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            
            $table->index('updated_at');
            $table->comment('Tabel kebijakan perpustakaan dengan timestamp');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kebijakan');
    }
};