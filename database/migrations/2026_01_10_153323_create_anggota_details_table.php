<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota_details', function (Blueprint $table) {
            $table->id('id_anggota_detail');
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('kd_anggota')->unique();
            $table->string('nm_anggota');
            $table->enum('jk', ['L', 'P']);
            $table->string('tp_lahir');
            $table->date('tg_lahir');
            $table->text('alamat');
            $table->string('no_hp');
            $table->string('jns_id');
            $table->string('no_id');
            $table->enum('jns_anggota', ['siswa', 'mahasiswa', 'guru', 'dosen', 'umum']);
            $table->integer('jml_pjm')->default(0);
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_details');
    }
};