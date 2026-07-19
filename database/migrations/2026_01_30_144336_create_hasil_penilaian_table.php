<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel hasil_evaluasi.
     * Sesuai Desain File Table Hasil Evaluasi di Skripsi (Tabel 4.8):
     * - id, kuesioner_id, periode_id, total_responden, rata_rata, indeks_csi, status_hasil
     */
    public function up(): void
    {
        Schema::create('hasil_evaluasi', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('kuesioner_id')
                  ->comment('FK ke tabel kuesioner');
            $table->unsignedBigInteger('periode_id')
                  ->comment('FK ke tabel periode_evaluasi');
            $table->integer('total_responden')->unsigned()->default(0)
                  ->comment('Jumlah responden yang mengisi kuesioner');
            $table->decimal('rata_rata', 5, 2)->default(0)
                  ->comment('Rata-rata nilai evaluasi');
            $table->decimal('indeks_csi', 5, 2)->nullable()
                  ->comment('Nilai indeks CSI / SAW');
            $table->string('status_hasil', 50)->nullable()
                  ->comment('Kategori hasil: Sangat Puas, Puas, Cukup, Tidak Puas, Sangat Tidak Puas');
            $table->timestamps();

            // Foreign key ke tabel kuesioner
            $table->foreign('kuesioner_id')
                  ->references('id')
                  ->on('kuesioner')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Foreign key ke tabel periode_evaluasi
            $table->foreign('periode_id')
                  ->references('id')
                  ->on('periode_evaluasi')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Index
            $table->index(['kuesioner_id', 'periode_id']);
        });
    }

    /**
     * Hapus tabel hasil_evaluasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_evaluasi');
    }
};
