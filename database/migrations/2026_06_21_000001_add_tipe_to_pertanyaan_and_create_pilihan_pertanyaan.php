<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Tambah tipe pertanyaan baru dan buat tabel pilihan_pertanyaan.
     *
     * Tipe pertanyaan yang didukung:
     *   - likert        : Skala angka 1-N (sudah ada)
     *   - teks          : Isian teks bebas/esai (sudah ada)
     *   - pilihan_ganda : Satu pilihan (radio), setiap pilihan punya bobot
     *   - checkbox      : Multi pilih (checkbox), setiap pilihan punya bobot
     */
    public function up(): void
    {
        // ── 1. Update kolom enum tipe_pertanyaan ──────────────────────────
        // MySQL: ubah enum dengan ALTER TABLE (tidak bisa pakai ->change() langsung pada enum)
        DB::statement("ALTER TABLE pertanyaan MODIFY COLUMN tipe_pertanyaan ENUM('likert','teks','pilihan_ganda','checkbox') NOT NULL DEFAULT 'likert' COMMENT 'Tipe jawaban: likert, teks, pilihan_ganda, checkbox'");

        // ── 2. Buat tabel pilihan_pertanyaan ──────────────────────────────
        Schema::create('pilihan_pertanyaan', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->bigIncrements('id');
            $table->unsignedBigInteger('pertanyaan_id')
                  ->comment('FK ke tabel pertanyaan');
            $table->string('teks_pilihan', 500)
                  ->comment('Teks label pilihan jawaban');
            $table->decimal('bobot', 8, 2)->default(0)
                  ->comment('Bobot / nilai numerik pilihan ini');
            $table->tinyInteger('urutan')->unsigned()->default(1)
                  ->comment('Urutan tampil pilihan');
            $table->timestamps();

            $table->foreign('pertanyaan_id')
                  ->references('id')
                  ->on('pertanyaan')
                  ->onUpdate('cascade')
                  ->onDelete('cascade');

            $table->index(['pertanyaan_id', 'urutan']);
        });

        // ── 3. Kolom pilihan_id di jawaban_kuesioner ──────────────────────
        // Untuk menyimpan pilihan yang dipilih responden (nullable karena hanya untuk
        // tipe pilihan_ganda dan checkbox)
        Schema::table('jawaban_kuesioner', function (Blueprint $table) {
            $table->unsignedBigInteger('pilihan_id')
                  ->nullable()
                  ->after('teks_jawaban')
                  ->comment('FK ke pilihan_pertanyaan, untuk tipe pilihan_ganda/checkbox');

            $table->foreign('pilihan_id')
                  ->references('id')
                  ->on('pilihan_pertanyaan')
                  ->onUpdate('cascade')
                  ->onDelete('set null');
        });

        // ── 4. Hapus unique constraint lama (tidak berlaku untuk checkbox) ─
        // Untuk checkbox, 1 responden bisa memilih BANYAK pilihan pada 1 pertanyaan
        // Jadi constraint (responden_id, pertanyaan_id) perlu dihapus.
        // Kita ganti dengan constraint yang lebih spesifik.
        try {
            Schema::table('jawaban_kuesioner', function (Blueprint $table) {
                $table->dropUnique('jawaban_responden_pertanyaan_unique');
            });
        } catch (\Exception $e) {
            // constraint mungkin sudah tidak ada, lewati
        }

        // Tambah unique yang baru: (responden_id, pertanyaan_id, pilihan_id)
        // Ini membolehkan multi-row untuk checkbox (beda pilihan_id),
        // tapi tetap cegah duplikat jawaban yang sama persis.
        DB::statement("ALTER TABLE jawaban_kuesioner ADD UNIQUE KEY `jawaban_unik` (`responden_id`, `pertanyaan_id`, `pilihan_id`)");
    }

    public function down(): void
    {
        // Hapus unique baru
        try {
            Schema::table('jawaban_kuesioner', function (Blueprint $table) {
                $table->dropUnique('jawaban_unik');
            });
        } catch (\Exception $e) {}

        // Kembalikan unique lama
        Schema::table('jawaban_kuesioner', function (Blueprint $table) {
            $table->unique(['responden_id', 'pertanyaan_id'], 'jawaban_responden_pertanyaan_unique');
        });

        Schema::table('jawaban_kuesioner', function (Blueprint $table) {
            $table->dropForeign(['pilihan_id']);
            $table->dropColumn('pilihan_id');
        });

        Schema::dropIfExists('pilihan_pertanyaan');

        // Kembalikan enum ke semula
        DB::statement("ALTER TABLE pertanyaan MODIFY COLUMN tipe_pertanyaan ENUM('likert','teks') NOT NULL DEFAULT 'likert'");
    }
};
