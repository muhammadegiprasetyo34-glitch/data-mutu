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
    public function up()
    {
        Schema::table('kuesioner', function (Blueprint $table) {
            $table->text('kata_pengantar')->nullable()->after('judul_kuesioner');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('kuesioner', function (Blueprint $table) {
            $table->dropColumn('kata_pengantar');
        });
    }
};
