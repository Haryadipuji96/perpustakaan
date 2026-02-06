<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_pengembalian');
            $table->string('no_transaksi_kembali', 50)->unique();
            $table->unsignedBigInteger('peminjaman_id')->unique();
            $table->date('tanggal_kembali');
            
            // SNAPSHOT dari peminjaman
            $table->decimal('snapshot_denda', 10, 2)->default(2000);
            
            $table->decimal('denda', 10, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->unsignedBigInteger('petugas_id');
            $table->timestamp('created_at')->useCurrent();
            
            // ✅ PERBAIKAN: references('id') bukan references('id_user')
            $table->foreign('peminjaman_id')
                  ->references('id_peminjaman')
                  ->on('peminjaman')
                  ->onDelete('restrict');
                  
            $table->foreign('petugas_id')
                  ->references('id')  // ✅ FIX: ke users.id
                  ->on('users')
                  ->onDelete('restrict');
            
            $table->index('peminjaman_id');
            $table->index('tanggal_kembali');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};