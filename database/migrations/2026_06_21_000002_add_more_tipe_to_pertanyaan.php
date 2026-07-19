<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambah tipe pertanyaan baru:
     *   - teks_singkat : Jawaban singkat (satu baris)
     *   - dropdown     : Drop-down (pilihan tunggal dari daftar)
     *   - rating       : Rating bintang (1–5)
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE pertanyaan MODIFY COLUMN tipe_pertanyaan ENUM(
            'likert',
            'teks',
            'teks_singkat',
            'pilihan_ganda',
            'checkbox',
            'dropdown',
            'rating'
        ) NOT NULL DEFAULT 'likert' COMMENT 'Tipe jawaban: likert/teks/teks_singkat/pilihan_ganda/checkbox/dropdown/rating'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pertanyaan MODIFY COLUMN tipe_pertanyaan ENUM(
            'likert','teks','pilihan_ganda','checkbox'
        ) NOT NULL DEFAULT 'likert'");
    }
};
