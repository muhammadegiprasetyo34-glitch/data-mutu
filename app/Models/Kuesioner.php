<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kuesioner extends Model
{
    use HasFactory;

    protected $table = 'kuesioner';

    /**
     * Atribut yang boleh diisi massal.
     * Sesuai Desain File Table Kuesioner (Tabel 4.5 Skripsi)
     */
    protected $fillable = [
        'periode_id',
        'karyawan_id',
        'judul_kuesioner',
        'jenis_evaluasi',
        'metode_hitung',
        'status',
        'daftar_dosen',
        'kata_pengantar',
    ];

    /**
     * Relasi: Kuesioner milik satu periode evaluasi.
     */
    public function periodeEvaluasi()
    {
        return $this->belongsTo(PeriodeEvaluasi::class, 'periode_id');
    }

    /**
     * Relasi: Kuesioner ini menilai satu karyawan (tenaga kependidikan).
     * Null untuk kuesioner jenis lain.
     */
    public function karyawan()
    {
        return $this->belongsTo(Responden::class, 'karyawan_id');
    }

    /**
     * Relasi: Satu kuesioner memiliki banyak pertanyaan.
     */
    public function pertanyaan()
    {
        return $this->hasMany(Pertanyaan::class)->orderBy('urutan');
    }

    /**
     * Relasi: Satu kuesioner memiliki banyak jawaban.
     */
    public function jawabanKuesioner()
    {
        return $this->hasMany(JawabanKuesioner::class);
    }

    /**
     * Relasi: Satu kuesioner memiliki banyak hasil evaluasi.
     */
    public function hasilEvaluasi()
    {
        return $this->hasMany(HasilEvaluasi::class);
    }
}
