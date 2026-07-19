<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Perbaiki state: tambah FK dan unique constraint yang belum terbuat,
     * dan re-add karyawan_id ke tabel kuesioner (yang ter-rollback).
     */
    public function up(): void
    {
        $driver = config('database.default');
        $foreignKeys = [];
        $indexes = [];

        if ($driver === 'mysql') {
            $databaseName = DB::connection()->getDatabaseName();
            
            // Cek foreign keys yang ada
            $foreignKeysResult = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.TABLE_CONSTRAINTS 
                WHERE CONSTRAINT_TYPE = 'FOREIGN KEY' 
                  AND TABLE_SCHEMA = ?
                  AND TABLE_NAME = 'jawaban_kuesioner'
            ", [$databaseName]);
            $foreignKeys = array_column($foreignKeysResult, 'CONSTRAINT_NAME');

            // Cek indexes / unique yang ada
            $indexesResult = DB::select("
                SELECT INDEX_NAME 
                FROM information_schema.STATISTICS 
                WHERE TABLE_SCHEMA = ?
                  AND TABLE_NAME = 'jawaban_kuesioner'
            ", [$databaseName]);
            $indexes = array_column($indexesResult, 'INDEX_NAME');
        }

        // 1a. First drop foreign keys safely if they exist
        Schema::table('jawaban_kuesioner', function (Blueprint $table) use ($foreignKeys) {
            if (in_array('jawaban_kuesioner_responden_id_foreign', $foreignKeys)) {
                $table->dropForeign('jawaban_kuesioner_responden_id_foreign');
            }
            if (in_array('jawaban_kuesioner_pertanyaan_id_foreign', $foreignKeys)) {
                $table->dropForeign('jawaban_kuesioner_pertanyaan_id_foreign');
            }
            if (in_array('jawaban_kuesioner_karyawan_dinilai_id_foreign', $foreignKeys)) {
                $table->dropForeign('jawaban_kuesioner_karyawan_dinilai_id_foreign');
            }
        });

        // 1b. Now drop unique indices safely if they exist
        Schema::table('jawaban_kuesioner', function (Blueprint $table) use ($indexes) {
            if (in_array('jawaban_responden_pertanyaan_unique', $indexes)) {
                $table->dropUnique('jawaban_responden_pertanyaan_unique');
            }
            if (in_array('jawaban_resp_pert_kary_unique', $indexes)) {
                $table->dropUnique('jawaban_resp_pert_kary_unique');
            }
        });



        // 2. Re-create FK & unique constraints
        Schema::table('jawaban_kuesioner', function (Blueprint $table) {
            $table->foreign('responden_id')
                  ->references('id')->on('responden')
                  ->onUpdate('cascade')->onDelete('cascade');

            $table->foreign('pertanyaan_id')
                  ->references('id')->on('pertanyaan')
                  ->onUpdate('cascade')->onDelete('cascade');

            // Cek jika kolom karyawan_dinilai_id belum ada, buat dulu
            if (!Schema::hasColumn('jawaban_kuesioner', 'karyawan_dinilai_id')) {
                $table->unsignedBigInteger('karyawan_dinilai_id')->nullable()->after('responden_id');
            }
        });

        Schema::table('jawaban_kuesioner', function (Blueprint $table) {
            $table->foreign('karyawan_dinilai_id')
                  ->references('id')->on('responden')
                  ->onUpdate('cascade')->onDelete('set null');

            $table->unique(
                ['responden_id', 'pertanyaan_id', 'karyawan_dinilai_id'],
                'jawaban_resp_pert_kary_unique'
            );
        });

        // 3. Re-add karyawan_id ke kuesioner (yang ter-rollback)
        if (!Schema::hasColumn('kuesioner', 'karyawan_id')) {
            Schema::table('kuesioner', function (Blueprint $table) {
                $table->unsignedBigInteger('karyawan_id')
                      ->nullable()
                      ->after('periode_id')
                      ->comment('FK ke responden (karyawan yang dinilai oleh tendik)');

                $table->foreign('karyawan_id')
                      ->references('id')->on('responden')
                      ->onUpdate('cascade')->onDelete('set null');
            });
        }
    }

    public function down(): void

    {
        Schema::table('jawaban_kuesioner', function (Blueprint $table) {
            $table->dropUnique('jawaban_resp_pert_kary_unique');
            $table->dropForeign(['karyawan_dinilai_id']);
            $table->dropForeign(['responden_id']);
            $table->dropForeign(['pertanyaan_id']);
        });

        if (Schema::hasColumn('kuesioner', 'karyawan_id')) {
            Schema::table('kuesioner', function (Blueprint $table) {
                $table->dropForeign(['karyawan_id']);
                $table->dropColumn('karyawan_id');
            });
        }
    }
};
