<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('id_peminjaman');
            $table->string('no_transaksi_peminjaman', 50)->unique();
            
            // Foreign key columns - PASTIKAN TIPE DATA SAMA
            $table->unsignedBigInteger('anggota_id');
            $table->unsignedBigInteger('buku_id');
            $table->unsignedBigInteger('petugas_id'); // Ini akan refer ke users.id
            
            $table->date('tanggal_peminjaman');
            $table->date('tanggal_jatuh_tempo');
            
            // SNAPSHOT KEBIJAKAN
            $table->integer('snapshot_max_wkt_pjm');
            $table->integer('snapshot_max_jml_koleksi');
            $table->decimal('snapshot_denda', 10, 2);
            
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
            $table->timestamps();
            
            // ✅ PERBAIKAN: references('id') bukan references('id_user')
            $table->foreign('anggota_id')
                  ->references('id_anggota_detail')
                  ->on('anggota_details')
                  ->onDelete('restrict');
                  
            $table->foreign('buku_id')
                  ->references('id_buku')
                  ->on('buku')
                  ->onDelete('restrict');
                  
            // ✅ INI YANG PERLU DIPERBAIKI:
            $table->foreign('petugas_id')
                  ->references('id')  // ✅ REFER KE users.id (bukan id_user)
                  ->on('users')
                  ->onDelete('restrict');
            
            // Indexes
            $table->index(['anggota_id', 'buku_id']);
            $table->index('status');
            $table->index('tanggal_peminjaman');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};