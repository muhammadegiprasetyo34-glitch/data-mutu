<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kuesioner', function (Blueprint $table) {
            $table->dropColumn('target_responden');
        });
    }

    public function down(): void
    {
        Schema::table('kuesioner', function (Blueprint $table) {
            $table->enum('target_responden', ['mahasiswa', 'dosen', 'tenaga kependidikan', 'semua'])->default('semua')->after('jenis_evaluasi')->comment('Target responden yang diizinkan mengisi kuesioner ini');
        });
    }
};
