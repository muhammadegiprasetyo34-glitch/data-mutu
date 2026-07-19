<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
    use HasFactory;

    protected $table = 'pertanyaan';

    /**
     * Tipe pertanyaan yang didukung sistem.
     */
    const TIPE_LIKERT        = 'likert';        // Skala angka 1-N
    const TIPE_TEKS          = 'teks';          // Isian teks bebas / esai
    const TIPE_PILIHAN_GANDA = 'pilihan_ganda'; // Satu pilihan (radio), ada bobot
    const TIPE_CHECKBOX      = 'checkbox';      // Multi pilih, ada bobot per pilihan

    /**
     * Atribut yang boleh diisi massal.
     */
    protected $fillable = [
        'kuesioner_id',
        'teks_pertanyaan',
        'tipe_pertanyaan',
        'skala_max',
        'urutan',
    ];

    /**
     * Cek apakah tipe pertanyaan ini memiliki pilihan (pilihan_ganda / checkbox).
     */
    public function hasPilihan(): bool
    {
        return in_array($this->tipe_pertanyaan, [self::TIPE_PILIHAN_GANDA, self::TIPE_CHECKBOX]);
    }

    /**
     * Relasi: Pertanyaan milik satu kuesioner.
     */
    public function kuesioner()
    {
        return $this->belongsTo(Kuesioner::class);
    }

    /**
     * Relasi: Satu pertanyaan memiliki banyak jawaban.
     */
    public function jawabanKuesioner()
    {
        return $this->hasMany(JawabanKuesioner::class);
    }

    /**
     * Relasi: Satu pertanyaan memiliki banyak pilihan (untuk pilihan_ganda/checkbox).
     */
    public function pilihan()
    {
        return $this->hasMany(PilihanPertanyaan::class)->orderBy('urutan');
    }
}
