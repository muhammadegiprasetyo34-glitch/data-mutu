<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel jawaban_kuesioner.
     * Sesuai Desain File Table Jawaban Kuesioner di Skripsi (Tabel 4.7):
     * - id, kuesioner_id, pertanyaan_id, responden_id, nilai_jawaban, teks_jawaban
     */
    public function up(): void
    {
        Schema::create('jawaban_kuesioner', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('kuesioner_id')
                  ->comment('FK ke tabel kuesioner');
            $table->unsignedBigInteger('pertanyaan_id')
                  ->comment('FK ke tabel pertanyaan');
            $table->unsignedBigInteger('responden_id')
                  ->comment('FK ke tabel responden');
            $table->tinyInteger('nilai_jawaban')->unsigned()->nullable()
                  ->comment('Nilai jawaban skala Likert (1-5), null jika tipe teks');
            $table->text('teks_jawaban')->nullable()
                  ->comment('Jawaban teks untuk pertanyaan terbuka');
            $table->timestamps();

            // Foreign key ke tabel kuesioner
            $table->foreign('kuesioner_id')
                  ->references('id')
                  ->on('kuesioner')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Foreign key ke tabel pertanyaan
            $table->foreign('pertanyaan_id')
                  ->references('id')
                  ->on('pertanyaan')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Foreign key ke tabel responden
            $table->foreign('responden_id')
                  ->references('id')
                  ->on('responden')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Unique constraint: 1 responden hanya bisa jawab 1 pertanyaan sekali
            $table->unique(
                ['responden_id', 'pertanyaan_id'],
                'jawaban_responden_pertanyaan_unique'
            );

            // Index untuk query analisis
            $table->index('nilai_jawaban');
        });
    }

    /**
     * Hapus tabel jawaban_kuesioner.
     */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_kuesioner');
    }
};
