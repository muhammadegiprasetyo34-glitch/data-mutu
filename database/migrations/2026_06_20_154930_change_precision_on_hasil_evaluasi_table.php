<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE hasil_evaluasi MODIFY rata_rata DECIMAL(8,4) DEFAULT 0");
        DB::statement("ALTER TABLE hasil_evaluasi MODIFY indeks_csi DECIMAL(8,4) NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE hasil_evaluasi MODIFY rata_rata DECIMAL(5,2) DEFAULT 0");
        DB::statement("ALTER TABLE hasil_evaluasi MODIFY indeks_csi DECIMAL(5,2) NULL");
    }
};
