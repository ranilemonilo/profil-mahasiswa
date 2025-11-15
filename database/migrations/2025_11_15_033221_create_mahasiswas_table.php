<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('nim')->unique();
            $table->string('nama_lengkap');
            $table->string('username')->unique();
            $table->string('email_akademik')->unique();
            $table->string('program_studi');
            $table->string('kelas');
            $table->string('wali_mahasiswa');
            $table->string('jalur_usm');
            $table->date('tanggal_masuk');
            $table->integer('angkatan');
            $table->string('status_akhir')->default('Aktif');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};