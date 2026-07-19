<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom karyawan_id ke tabel kuesioner.
     * Digunakan untuk kuesioner Kinerja Karyawan agar setiap karyawan
     * memiliki kuesioner sendiri (penilaian per individu).
     *
     * karyawan_id = FK ke tabel responden (jenis_responden = 'tenaga_kependidikan')
     * Nullable: kuesioner jenis lain tidak butuh relasi ini.
     */
    public function up(): void
    {
        Schema::table('kuesioner', function (Blueprint $table) {
            $table->unsignedBigInteger('karyawan_id')->nullable()->after('periode_id')
                  ->comment('FK ke responden (tenaga kependidikan) yang dinilai via kuesioner ini');

            $table->foreign('karyawan_id')
                  ->references('id')
                  ->on('responden')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Hapus kolom karyawan_id dari kuesioner.
     */
    public function down(): void
    {
        Schema::table('kuesioner', function (Blueprint $table) {
            $table->dropForeign(['karyawan_id']);
            $table->dropColumn('karyawan_id');
        });
    }
};
