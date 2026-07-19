<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel pertanyaan.
     * Sesuai Desain File Table Pertanyaan di Skripsi (Tabel 4.6):
     * - id, kuesioner_id, teks_pertanyaan, tipe_pertanyaan, urutan
     */
    public function up(): void
    {
        Schema::create('pertanyaan', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('kuesioner_id')
                  ->comment('FK ke tabel kuesioner');
            $table->string('teks_pertanyaan', 500)
                  ->comment('Isi teks pertanyaan kuesioner');
            $table->enum('tipe_pertanyaan', ['likert', 'teks'])
                  ->default('likert')
                  ->comment('Tipe jawaban: likert (skala 1-5) atau teks (isian)');
            $table->tinyInteger('urutan')->unsigned()->default(1)
                  ->comment('Urutan tampil pertanyaan dalam kuesioner');
            $table->timestamps();

            // Foreign key ke tabel kuesioner
            $table->foreign('kuesioner_id')
                  ->references('id')
                  ->on('kuesioner')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            // Index untuk sorting
            $table->index(['kuesioner_id', 'urutan']);
        });
    }

    /**
     * Hapus tabel pertanyaan.
     */
    public function down(): void
    {
        Schema::dropIfExists('pertanyaan');
    }
};
