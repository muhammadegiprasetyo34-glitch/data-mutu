<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel users.
     * Sesuai Class Diagram Skripsi: Kelas Users
     * - id, name, username, email, password, role_id
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('id');
            $table->string('name', 255)->comment('Nama lengkap pengguna');
            $table->string('username', 100)->unique()->comment('Username untuk login');
            $table->string('email', 255)->unique()->comment('Alamat email pengguna');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->comment('Password terenkripsi');
            $table->unsignedBigInteger('role_id')->nullable()
                  ->comment('FK ke tabel roles');
            $table->rememberToken();
            $table->timestamps();

            // Foreign key ke tabel roles
            $table->foreign('role_id')
                  ->references('id')
                  ->on('roles')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
        });
    }

    /**
     * Hapus tabel users.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
