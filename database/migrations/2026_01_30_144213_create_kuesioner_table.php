<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel kuesioner.
     * Sesuai Desain File Table Kuesioner di Skripsi (Tabel 4.5):
     * - id, periode_id, judul_kuesioner, jenis_evaluasi, metode_hitung, status
     */
    public function up(): void
    {
        Schema::create('kuesioner', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('periode_id')
                  ->comment('FK ke tabel periode_evaluasi');
            $table->string('judul_kuesioner', 255)
                  ->comment('Judul kuesioner evaluasi');
            $table->string('jenis_evaluasi', 50)
                  ->comment('Jenis evaluasi: PMB, PKKMB, Tugas Akhir, Wisuda, Kinerja Karyawan');
            $table->string('metode_hitung', 50)
                  ->comment('Metode perhitungan: Skala Likert, SAW, CSI');
            $table->enum('status', ['aktif', 'tidak_aktif'])
                  ->default('aktif')
                  ->comment('Status keaktifan kuesioner');
            $table->timestamps();

            // Foreign key ke tabel periode_evaluasi
            $table->foreign('periode_id')
                  ->references('id')
                  ->on('periode_evaluasi')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Index
            $table->index('jenis_evaluasi');
            $table->index('metode_hitung');
            $table->index('status');
        });
    }

    /**
     * Hapus tabel kuesioner.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuesioner');
    }
};
