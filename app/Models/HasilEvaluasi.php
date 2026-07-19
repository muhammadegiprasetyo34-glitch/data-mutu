<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilEvaluasi extends Model
{
    use HasFactory;

    protected $table = 'hasil_evaluasi';

    /**
     * Atribut yang boleh diisi massal.
     * Sesuai Desain File Table Hasil Evaluasi (Tabel 4.8 Skripsi)
     */
    protected $fillable = [
        'kuesioner_id',
        'periode_id',
        'total_responden',
        'rata_rata',
        'indeks_csi',
        'status_hasil',
    ];

    /**
     * Relasi: Hasil evaluasi milik satu kuesioner.
     */
    public function kuesioner()
    {
        return $this->belongsTo(Kuesioner::class);
    }

    /**
     * Relasi: Hasil evaluasi milik satu periode evaluasi.
     */
    public function periodeEvaluasi()
    {
        return $this->belongsTo(PeriodeEvaluasi::class, 'periode_id');
    }
}
