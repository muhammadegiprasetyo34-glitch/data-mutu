<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom skala_max ke tabel pertanyaan.
     * Poin revisi #10: tipe jawaban bisa < 5 atau > 5.
     * Menggunakan pendekatan kolom skala_max agar backward compatible.
     */
    public function up(): void
    {
        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->tinyInteger('skala_max')->unsigned()->default(5)
                  ->after('tipe_pertanyaan')
                  ->comment('Skala maksimum untuk jawaban likert (misal: 3, 4, 5, 7, 10). Default 5.');
        });
    }

    public function down(): void
    {
        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->dropColumn('skala_max');
        });
    }
};
