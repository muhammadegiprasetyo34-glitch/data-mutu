<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom semester ke tabel periode_evaluasi.
     * Poin revisi #2: periode evaluasi harus memiliki informasi semester.
     */
    public function up(): void
    {
        Schema::table('periode_evaluasi', function (Blueprint $table) {
            $table->enum('semester', ['Ganjil', 'Genap', 'Pendek'])
                  ->default('Ganjil')
                  ->after('nama_periode')
                  ->comment('Semester akademik: Ganjil, Genap, atau Pendek');
        });
    }

    public function down(): void
    {
        Schema::table('periode_evaluasi', function (Blueprint $table) {
            $table->dropColumn('semester');
        });
    }
};
