<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PilihanPertanyaan extends Model
{
    use HasFactory;

    protected $table = 'pilihan_pertanyaan';

    /**
     * Atribut yang boleh diisi massal.
     */
    protected $fillable = [
        'pertanyaan_id',
        'teks_pilihan',
        'bobot',
        'urutan',
    ];

    protected $casts = [
        'bobot'  => 'float',
        'urutan' => 'integer',
    ];

    /**
     * Relasi: Pilihan ini milik satu pertanyaan.
     */
    public function pertanyaan()
    {
        return $this->belongsTo(Pertanyaan::class);
    }

    /**
     * Relasi: Pilihan ini bisa muncul di banyak jawaban kuesioner.
     */
    public function jawabanKuesioner()
    {
        return $this->hasMany(JawabanKuesioner::class, 'pilihan_id');
    }
}
