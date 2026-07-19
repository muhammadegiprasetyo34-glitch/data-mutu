<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambahkan kolom karyawan_dinilai_id ke tabel responden.
     * Kolom ini menyimpan FK ke responden.id karyawan yang AKAN DINILAI oleh
     * responden (tendik) yang bersangkutan.
     *
     * Setelah migrasi, script seeder juga dijalankan untuk mengisi data
     * existing berdasarkan kecocokan nama_karyawan ↔ nama_lengkap.
     */
    public function up(): void
    {
        Schema::table('responden', function (Blueprint $table) {
            $table->unsignedBigInteger('karyawan_dinilai_id')
                  ->nullable()
                  ->after('nama_karyawan')
                  ->comment('FK ke responden.id: karyawan yang dinilai oleh tendik ini');

            // Tidak pakai foreign key constraint karena responden bisa saja
            // belum terdaftar. Referential integrity dijaga di level aplikasi.
        });

        // ── Auto-populate berdasarkan nama_karyawan yang sudah ada ──────────
        // Ambil semua tendik yang punya nama_karyawan
        $tendikList = DB::table('responden')
            ->where('jenis_responden', 'tenaga_kependidikan')
            ->whereNotNull('nama_karyawan')
            ->whereNull('karyawan_dinilai_id')
            ->get(['id', 'nama_karyawan']);

        foreach ($tendikList as $tendik) {
            $namaCari = trim($tendik->nama_karyawan);
            if (empty($namaCari)) continue;

            // Cari karyawan berdasarkan nama_lengkap atau nama_karyawan (case-insensitive)
            $target = DB::table('responden')
                ->where('jenis_responden', 'tenaga_kependidikan')
                ->where(function ($q) use ($namaCari) {
                    $q->whereRaw('LOWER(nama_lengkap) = ?', [strtolower($namaCari)])
                      ->orWhereRaw('LOWER(nama_karyawan) = ?', [strtolower($namaCari)]);
                })
                ->first(['id']);

            if ($target) {
                DB::table('responden')
                    ->where('id', $tendik->id)
                    ->update(['karyawan_dinilai_id' => $target->id]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('responden', function (Blueprint $table) {
            $table->dropColumn('karyawan_dinilai_id');
        });
    }
};
