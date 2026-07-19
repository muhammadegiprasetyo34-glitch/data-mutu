<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambah kolom khusus untuk tenaga kependidikan dan buat nim/program_studi
     * nullable agar bisa diisi hanya oleh kelompok mahasiswa.
     * Kolom email ditambah untuk semua responden (login identifier).
     * Menggunakan raw SQL agar tidak butuh doctrine/dbal.
     */
    public function up(): void
    {
        Schema::table('responden', function (Blueprint $table) {
            // Kolom khusus Tenaga Kependidikan
            $table->string('nik_pegawai', 30)->nullable()->after('nim')
                  ->comment('NIK Pegawai untuk tenaga kependidikan');
            $table->string('unit_kerja', 150)->nullable()->after('program_studi')
                  ->comment('Unit kerja untuk tenaga kependidikan');
            $table->string('nama_karyawan', 255)->nullable()->after('unit_kerja')
                  ->comment('Nama karyawan yang ditambahkan admin');
            $table->string('email', 255)->nullable()->after('nama_karyawan')
                  ->comment('Email responden untuk login');
        });

        // Ubah nim & program_studi menjadi nullable via raw SQL (tanpa doctrine/dbal)
        DB::statement('ALTER TABLE `responden` MODIFY `nim` varchar(20) NULL COMMENT \'Nomor Induk Mahasiswa\'');
        DB::statement('ALTER TABLE `responden` MODIFY `program_studi` varchar(100) NULL COMMENT \'Program studi responden\'');
    }

    /**
     * Rollback: hapus kolom yang ditambahkan.
     */
    public function down(): void
    {
        Schema::table('responden', function (Blueprint $table) {
            $table->dropColumn(['nik_pegawai', 'unit_kerja', 'nama_karyawan', 'email']);
        });

        // Kembalikan nim & program_studi ke NOT NULL
        DB::statement('ALTER TABLE `responden` MODIFY `nim` varchar(20) NOT NULL COMMENT \'Nomor Induk Mahasiswa\'');
        DB::statement('ALTER TABLE `responden` MODIFY `program_studi` varchar(100) NOT NULL COMMENT \'Program studi responden\'');
    }
};
