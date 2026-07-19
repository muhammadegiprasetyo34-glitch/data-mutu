<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JawabanKuesioner extends Model
{
    use HasFactory;

    protected $table = 'jawaban_kuesioner';

    /**
     * Atribut yang boleh diisi massal.
     * karyawan_dinilai_id: FK ke responden (karyawan yang dinilai), nullable.
     */
    protected $fillable = [
        'kuesioner_id',
        'pertanyaan_id',
        'responden_id',
        'karyawan_dinilai_id',
        'nilai_jawaban',
        'teks_jawaban',
        'pilihan_id',
    ];

    /**
     * Relasi: Jawaban milik satu kuesioner.
     */
    public function kuesioner()
    {
        return $this->belongsTo(Kuesioner::class);
    }

    /**
     * Relasi: Jawaban milik satu pertanyaan.
     */
    public function pertanyaan()
    {
        return $this->belongsTo(Pertanyaan::class);
    }

    /**
     * Relasi: Jawaban milik satu responden (yang mengisi).
     */
    public function responden()
    {
        return $this->belongsTo(Responden::class);
    }

    /**
     * Relasi: Karyawan yang dinilai (nullable, hanya Kinerja Karyawan).
     */
    public function karyawanDinilai()
    {
        return $this->belongsTo(Responden::class, 'karyawan_dinilai_id');
    }

    /**
     * Relasi: Pilihan yang dipilih (nullable, hanya pilihan_ganda/checkbox).
     */
    public function pilihan()
    {
        return $this->belongsTo(PilihanPertanyaan::class, 'pilihan_id');
    }
}
