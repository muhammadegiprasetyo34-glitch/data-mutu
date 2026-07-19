<?php

namespace App\Http\Controllers;

use App\Models\JawabanKuesioner;
use App\Models\Kuesioner;
use App\Models\Responden;
use App\Models\Pertanyaan;

class AnalisisController extends Controller
{
    /**
     * =================================
     * SKALA LIKERT – TUGAS AKHIR
     * Rumus: (Total Skor / Skor Maksimum) × 100%
     * =================================
     */
    public function likertTA()
    {
        // Ambil semua kuesioner bertipe Tugas Akhir
        $kuesionerList = Kuesioner::where('jenis_evaluasi', 'Tugas Akhir')
            ->where('metode_hitung', 'Skala Likert')
            ->with(['pertanyaan'])
            ->get();

        $dataPertanyaan = collect();
        $totalSkor = 0;
        $totalSkorMaks = 0;
        $totalRespon = 0;

        foreach ($kuesionerList as $kuesioner) {
            foreach ($kuesioner->pertanyaan as $pertanyaan) {
                // Cari semua jawaban kuesioner untuk pertanyaan ini
                $jawabanList = JawabanKuesioner::where('pertanyaan_id', $pertanyaan->id)
                    ->whereNotNull('nilai_jawaban')
                    ->get();

                if ($jawabanList->isNotEmpty()) {
                    $skorPertanyaan = $jawabanList->sum('nilai_jawaban');
                    $responPertanyaan = $jawabanList->count();
                    $skalaMax = $pertanyaan->skala_max ?: 5;
                    $skorMaksPertanyaan = $responPertanyaan * $skalaMax;

                    $totalSkor += $skorPertanyaan;
                    $totalSkorMaks += $skorMaksPertanyaan;
                    $totalRespon += $responPertanyaan;

                    $rataRata = $skorPertanyaan / $responPertanyaan;
                    $persentase = ($skorPertanyaan / $skorMaksPertanyaan) * 100;

                    $dataPertanyaan->push((object) [
                        'teks' => $pertanyaan->teks_pertanyaan,
                        'kuesioner' => $kuesioner->judul_kuesioner,
                        'rata_rata' => round($rataRata, 2),
                        'persentase' => round($persentase, 1),
                        'total_respon' => $responPertanyaan,
                        'skala_max' => $skalaMax
                    ]);
                }
            }
        }

        $data = null;
        if ($totalRespon > 0) {
            $rataRataGlobal = $totalSkor / $totalRespon;
            $persentaseGlobal = ($totalSkor / $totalSkorMaks) * 100;
            
            $kuesionerIds = $kuesionerList->pluck('id');
            $totalResponden = JawabanKuesioner::whereHas('pertanyaan', function($q) use ($kuesionerIds) {
                $q->whereIn('kuesioner_id', $kuesionerIds);
            })->pluck('responden_id')->unique()->count();

            $data = (object) [
                'rata_rata'       => round($rataRataGlobal, 2),
                'persentase'      => round($persentaseGlobal, 1),
                'total_skor'      => $totalSkor,
                'skor_maks'       => $totalSkorMaks,
                'total_jawaban'   => $totalRespon,
                'total_responden' => $totalResponden,
            ];
        }

        return view('analisis.likert_ta', compact('data', 'dataPertanyaan'));
    }

    /**
     * =================================
     * SKALA LIKERT – EVALUASI UMUM (BEBAS)
     * Rumus: (Total Skor / Skor Maksimum) × 100%
     * =================================
     */
    public function likertUmum()
    {
        // Ambil semua kuesioner bertipe Evaluasi Umum
        $kuesionerList = Kuesioner::where('jenis_evaluasi', 'Evaluasi Umum')
            ->where('metode_hitung', 'Skala Likert')
            ->with(['pertanyaan'])
            ->get();

        $dataPertanyaan = collect();
        $totalSkor = 0;
        $totalSkorMaks = 0;
        $totalRespon = 0;

        foreach ($kuesionerList as $kuesioner) {
            foreach ($kuesioner->pertanyaan as $pertanyaan) {
                // Cari semua jawaban kuesioner untuk pertanyaan ini
                $jawabanList = JawabanKuesioner::where('pertanyaan_id', $pertanyaan->id)
                    ->whereNotNull('nilai_jawaban')
                    ->get();

                if ($jawabanList->isNotEmpty()) {
                    $skorPertanyaan = $jawabanList->sum('nilai_jawaban');
                    $responPertanyaan = $jawabanList->count();
                    $skalaMax = $pertanyaan->skala_max ?: 5;
                    $skorMaksPertanyaan = $responPertanyaan * $skalaMax;

                    $totalSkor += $skorPertanyaan;
                    $totalSkorMaks += $skorMaksPertanyaan;
                    $totalRespon += $responPertanyaan;

                    $rataRata = $skorPertanyaan / $responPertanyaan;
                    $persentase = ($skorPertanyaan / $skorMaksPertanyaan) * 100;

                    $dataPertanyaan->push((object) [
                        'teks' => $pertanyaan->teks_pertanyaan,
                        'kuesioner' => $kuesioner->judul_kuesioner,
                        'rata_rata' => round($rataRata, 2),
                        'persentase' => round($persentase, 1),
                        'total_respon' => $responPertanyaan,
                        'skala_max' => $skalaMax
                    ]);
                }
            }
        }

        $ringkasan = null;
        if ($totalRespon > 0) {
            $rataRataGlobal = $totalSkor / $totalRespon;
            $persentaseGlobal = ($totalSkor / $totalSkorMaks) * 100;
            
            $kuesionerIds = $kuesionerList->pluck('id');
            $totalResponden = JawabanKuesioner::whereHas('pertanyaan', function($q) use ($kuesionerIds) {
                $q->whereIn('kuesioner_id', $kuesionerIds);
            })->pluck('responden_id')->unique()->count();

            $ringkasan = (object) [
                'rata_rata' => round($rataRataGlobal, 2),
                'persentase' => round($persentaseGlobal, 1),
                'total_skor' => $totalSkor,
                'skor_maks' => $totalSkorMaks,
                'total_jawaban' => $totalRespon,
                'total_responden' => $totalResponden,
            ];
        }

        return view('analisis.likert_umum', compact('ringkasan', 'dataPertanyaan'));
    }

    /**
     * =================================
     * CSI – PMB & PKKMB
     * Customer Satisfaction Index
     * Rumus: CSI = (Total Skor / (Responden × Pertanyaan × Skor Maks)) × 100%
     * =================================
     */
    public function csiPMB()
    {
        $kuesionerList = Kuesioner::where('jenis_evaluasi', 'PMB & PKKMB')
            ->where('metode_hitung', 'CSI')
            ->with('periodeEvaluasi')
            ->get();

        $hasil = collect();

        foreach ($kuesionerList as $k) {
            $jawaban = JawabanKuesioner::where('kuesioner_id', $k->id)
                ->whereNotNull('nilai_jawaban')
                ->get();

            if ($jawaban->isEmpty()) continue;

            $totalResponden  = $jawaban->pluck('responden_id')->unique()->count();
            $totalNilai      = $jawaban->sum('nilai_jawaban');
            $jumlahJawaban   = $jawaban->count();
            $totalPertanyaan = $jawaban->pluck('pertanyaan_id')->unique()->count();
            $nilaiMaks       = 5;
            
            // Gunakan jumlah jawaban aktual untuk pembagi (lebih presisi jika ada data kosong)
            $pembagi         = $jumlahJawaban * $nilaiMaks;

            if ($pembagi <= 0) continue;

            $csi = round(($totalNilai / $pembagi) * 100, 2);

            $hasil->push([
                'judul'            => $k->judul_kuesioner,
                'periode'          => $k->periodeEvaluasi->nama_periode ?? '-',
                'tahun'            => $k->periodeEvaluasi->tahun_akademik ?? '-',
                'total_responden'  => $totalResponden,
                'total_pertanyaan' => $totalPertanyaan,
                'total_nilai'      => $totalNilai,
                'pembagi'          => $pembagi,
                'csi'              => $csi,
                'kategori'         => $this->kategoriCSI($csi),
            ]);
        }

        $avgCsi = $hasil->isNotEmpty() ? round($hasil->avg('csi'), 2) : 0;

        return view('analisis.csi_pmb', compact('hasil', 'avgCsi'));
    }

    /**
     * =================================
     * SAW – KINERJA KARYAWAN
     * Simple Additive Weighting
     *
     * Tahap:
     * 1. Matriks Keputusan X[i][j] = skor responden-i pada kriteria-j
     * 2. Normalisasi Benefit: R[i][j] = X[i][j] / max(X[*][j])
     * 3. Bobot seragam: Wj = 1 / jumlah_kriteria
     * 4. Nilai preferensi: Vi = Σ(Wj × R[i][j])
     * 5. Ranking: urutkan Vi terbesar → terkecil
     * =================================
     */
    public function sawKaryawan()
    {
        $periodeAktif = \App\Models\PeriodeEvaluasi::where('status_aktif', 'aktif')->first();

        $kuesionerList = Kuesioner::where('jenis_evaluasi', 'Kinerja Karyawan')
            ->where('metode_hitung', 'SAW')
            ->where('periode_id', $periodeAktif->id ?? 0)
            ->get();

        $kuesionerIds = $kuesionerList->pluck('id');
        $semuaJawaban = JawabanKuesioner::whereIn('kuesioner_id', $kuesionerIds)
            ->whereNotNull('nilai_jawaban')
            ->get();

        $normalisasi   = collect();
        $ranking       = collect();
        $kriteria      = collect();
        $kuesionerInfo = $kuesionerList->first(); // Just for generic info
        $bobot         = 0;
        $maxRow        = [];

        if ($kuesionerList->isNotEmpty() && $semuaJawaban->isNotEmpty()) {
            
            // Kriteria = gabungan semua pertanyaan unik dari seluruh kuesioner terpilih
            $allPertanyaan = Pertanyaan::whereIn('kuesioner_id', $kuesionerIds)
                ->where('tipe_pertanyaan', 'likert')
                ->get();

            // Group criteria by teks_pertanyaan
            $kriteriaUnik = collect();
            foreach($allPertanyaan as $p) {
                if (!$kriteriaUnik->contains('teks_pertanyaan', $p->teks_pertanyaan)) {
                    $kriteriaUnik->push((object)[
                        'id' => md5($p->teks_pertanyaan),
                        'teks_pertanyaan' => $p->teks_pertanyaan,
                        'urutan' => $p->urutan
                    ]);
                }
            }
            $kriteria = $kriteriaUnik->sortBy('urutan')->values();

            if ($kriteria->isNotEmpty()) {
                // Alternatif = karyawan yang dinilai
                $karyawanIds = $semuaJawaban->pluck('karyawan_dinilai_id')
                    ->unique()
                    ->filter()
                    ->values();

                if ($karyawanIds->isEmpty()) {
                    $karyawanIds = collect($kuesionerList->pluck('karyawan_id'))->unique()->filter()->values();
                }

                // Matriks Keputusan X[i][j] (Rata-rata penilaian per karyawan)
                $matriks = [];
                foreach ($karyawanIds as $kId) {
                    foreach ($kriteria as $krit) {
                        $matchingPertanyaanIds = $allPertanyaan->where('teks_pertanyaan', $krit->teks_pertanyaan)->pluck('id');
                        
                        $avgScore = $semuaJawaban
                            ->where('karyawan_dinilai_id', $kId)
                            ->whereIn('pertanyaan_id', $matchingPertanyaanIds)
                            ->avg('nilai_jawaban') ?: 0;
                            
                        $matriks[$kId][$krit->id] = round((float)$avgScore, 2);
                    }
                }

                // Max per Kriteria
                $maxPerKriteria = [];
                foreach ($kriteria as $krit) {
                    $col = array_map(fn($row) => $row[$krit->id], $matriks);
                    $maxPerKriteria[$krit->id] = max($col) ?: 1;
                }
                $maxRow = $kriteria->map(fn($krit) => $maxPerKriteria[$krit->id])->values()->toArray();

                // Normalisasi R[i][j] = X[i][j] / max(X[*][j])
                $matriksNorm = [];
                foreach ($karyawanIds as $kId) {
                    foreach ($kriteria as $krit) {
                        $matriksNorm[$kId][$krit->id] = $maxPerKriteria[$krit->id] > 0
                            ? round($matriks[$kId][$krit->id] / $maxPerKriteria[$krit->id], 4)
                            : 0;
                    }
                }

                // Bobot Seragam Wj = 1/m
                $m     = $kriteria->count();
                $bobot = $m > 0 ? round(1 / $m, 4) : 0;

                // Nilai Preferensi Vi
                $karyawanMap = Responden::whereIn('id', $karyawanIds->all())->get()->keyBy('id');

                foreach ($karyawanIds as $kId) {
                    $vi = 0;
                    foreach ($kriteria as $krit) {
                        $vi += $bobot * $matriksNorm[$kId][$krit->id];
                    }

                    $karyawanObj = $karyawanMap->get($kId);
                    $namaKaryawan = $karyawanObj ? ($karyawanObj->nama_karyawan ?: $karyawanObj->nama_lengkap) : "ID#$kId";

                    $normalisasi->push([
                        'responden_id' => $kId,
                        'nama'         => $namaKaryawan,
                        'skor_asli'    => $kriteria->map(fn($krit) => $matriks[$kId][$krit->id])->toArray(),
                        'skor_norm'    => $kriteria->map(fn($krit) => $matriksNorm[$kId][$krit->id])->toArray(),
                        'vi'           => round($vi, 4),
                    ]);
                }

                $ranking = $normalisasi->sortByDesc('vi')->values();
            }
        }

        return view('analisis.saw_karyawan', compact(
            'ranking', 'normalisasi', 'kriteria', 'kuesionerInfo', 'bobot', 'maxRow'
        ));
    }

    /**
     * Kategorisasi CSI berdasarkan nilai indeks.
     */
    private function kategoriCSI(float $csi): string
    {
        return match(true) {
            $csi >= 81 => 'Sangat Puas',
            $csi >= 66 => 'Puas',
            $csi >= 51 => 'Cukup Puas',
            $csi >= 35 => 'Kurang Puas',
            default    => 'Tidak Puas',
        };
    }
}
