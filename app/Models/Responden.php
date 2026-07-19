<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Responden extends Model
{
    use HasFactory;

    protected $table = 'responden';

    /**
     * Atribut yang boleh diisi massal.
     * Mendukung dua kelompok: mahasiswa dan tenaga kependidikan.
     */
    protected $fillable = [
        'nim',
        'nik_pegawai',
        'nama_lengkap',
        'program_studi',
        'unit_kerja',
        'nama_karyawan',
        'karyawan_dinilai_id',
        'email',
        'no_whatsapp',
        'jenis_responden',
        'status_validasi',
    ];

    /**
     * Kelompok tenaga kependidikan berdasarkan jenis_responden.
     */
    public function isTenagaKependidikan(): bool
    {
        return $this->jenis_responden === 'tenaga_kependidikan';
    }

    /**
     * Identifier unik responden: NIM untuk mahasiswa, NIK untuk tendik.
     */
    public function getIdentifierAttribute(): string
    {
        return $this->jenis_responden === 'tenaga_kependidikan'
            ? ($this->nik_pegawai ?? '-')
            : ($this->nim ?? '-');
    }

    /**
     * Relasi: Satu responden memiliki banyak jawaban kuesioner.
     */
    public function jawabanKuesioner()
    {
        return $this->hasMany(JawabanKuesioner::class);
    }

    /**
     * Relasi: Karyawan yang akan dinilai oleh tendik ini.
     * (hanya berlaku untuk jenis_responden = tenaga_kependidikan)
     */
    public function karyawanDinilai()
    {
        return $this->belongsTo(Responden::class, 'karyawan_dinilai_id');
    }
}
