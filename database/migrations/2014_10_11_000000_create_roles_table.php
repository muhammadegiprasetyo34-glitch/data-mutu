<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel roles.
     * Sesuai Class Diagram Skripsi: Kelas Roles
     * - id, name, display_name, description
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('id');
            $table->string('name', 50)->unique()
                  ->comment('Kode role, misal: admin, responden, pimpinan');
            $table->string('display_name', 100)
                  ->comment('Nama tampilan role, misal: Admin/LPM, Responden, Pimpinan');
            $table->text('description')->nullable()
                  ->comment('Keterangan atau deskripsi role');
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel roles.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
