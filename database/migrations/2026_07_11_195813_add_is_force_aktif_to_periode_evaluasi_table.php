<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('periode_evaluasi', function (Blueprint $table) {
            $table->boolean('is_force_aktif')->default(false)->after('status_aktif');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('periode_evaluasi', function (Blueprint $table) {
            $table->dropColumn('is_force_aktif');
        });
    }
};
