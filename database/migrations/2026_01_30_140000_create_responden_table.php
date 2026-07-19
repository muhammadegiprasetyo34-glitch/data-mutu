<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel responden.
     * Sesuai Desain File Table Responden di Skripsi (Tabel 4.3):
     * - id, nim, nama_lengkap, program_studi, jenis_responden, status_validasi
     */
    public function up(): void
    {
        Schema::create('responden', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('id');
            $table->string('nim', 20)->unique()
                  ->comment('Nomor Induk Mahasiswa');
            $table->string('nama_lengkap', 255)
                  ->comment('Nama lengkap responden');
            $table->string('program_studi', 100)
                  ->comment('Program studi responden');
            $table->string('jenis_responden', 50)
                  ->comment('Jenis responden: mahasiswa, dosen, tenaga kependidikan');
            $table->enum('status_validasi', ['valid', 'tidak', 'pending'])
                  ->default('pending')
                  ->comment('Status validasi responden oleh Admin/LPM');
            $table->timestamps();

            // Index untuk pencarian
            $table->index('nama_lengkap');
            $table->index('program_studi');
            $table->index('status_validasi');
        });
    }

    /**
     * Hapus tabel responden.
     */
    public function down(): void
    {
        Schema::dropIfExists('responden');
    }
};
