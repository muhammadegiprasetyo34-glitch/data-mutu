<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel periode_evaluasi.
     * Sesuai Desain File Table Periode Evaluasi di Skripsi (Tabel 4.4):
     * - id, nama_periode, tahun_akademik, tanggal_mulai, tanggal_selesai, status_aktif
     */
    public function up(): void
    {
        Schema::create('periode_evaluasi', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('id');
            $table->string('nama_periode', 100)
                  ->comment('Nama periode evaluasi, misal: Semester Ganjil 2025/2026');
            $table->string('tahun_akademik', 20)
                  ->comment('Tahun akademik pelaksanaan, misal: 2025/2026');
            $table->datetime('tanggal_mulai')
                  ->comment('Tanggal mulai periode evaluasi');
            $table->datetime('tanggal_selesai')
                  ->comment('Tanggal selesai periode evaluasi');
            $table->enum('status_aktif', ['aktif', 'tidak_aktif'])
                  ->default('tidak_aktif')
                  ->comment('Status apakah periode sedang aktif');
            $table->timestamps();

            // Index
            $table->index('tahun_akademik');
            $table->index('status_aktif');
        });
    }

    /**
     * Hapus tabel periode_evaluasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('periode_evaluasi');
    }
};
