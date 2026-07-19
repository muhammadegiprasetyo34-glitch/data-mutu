<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodeEvaluasi extends Model
{
    use HasFactory;

    protected $table = 'periode_evaluasi';

    /**
     * Atribut yang boleh diisi massal.
     * Sesuai Desain File Table Periode Evaluasi (Tabel 4.4 Skripsi)
     */
    protected $fillable = [
        'nama_periode',
        'semester',
        'tahun_akademik',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_aktif',
    ];

    /**
     * Casting atribut.
     */
    protected $casts = [
        'tanggal_mulai'   => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    /**
     * Relasi: Satu periode memiliki banyak kuesioner.
     */
    public function kuesioner()
    {
        return $this->hasMany(Kuesioner::class, 'periode_id');
    }

    /**
     * Relasi: Satu periode memiliki banyak hasil evaluasi.
     */
    public function hasilEvaluasi()
    {
        return $this->hasMany(HasilEvaluasi::class, 'periode_id');
    }
}
