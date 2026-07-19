<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * No-op: Perubahan ini sudah diterapkan secara manual via partial migration run.
     * Kolom karyawan_dinilai_id sudah ada, unique constraint lama sudah di-drop.
     * Lihat migration 000002 untuk FK dan unique constraint baru.
     */
    public function up(): void
    {
        // Sudah diterapkan
    }

    public function down(): void
    {
        // Tidak perlu rollback
    }
};
