<?php

namespace App\Http\Controllers;

use App\Models\HasilEvaluasi;
use App\Models\Kuesioner;
use App\Models\JawabanKuesioner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\KirimLaporanKaryawan;

class HasilEvaluasiController extends Controller
{
    /**
     * Tampilkan daftar riwayat hasil evaluasi.
     */
    public function index(Request $request)
    {
        $query = HasilEvaluasi::with(['kuesioner', 'periodeEvaluasi']);

        // Filter berdasarkan Periode
        if ($request->filled('periode_id')) {
            $query->where('periode_id', $request->periode_id);
        }

        // Filter berdasarkan Jenis Evaluasi (dari kuesioner)
        if ($request->filled('jenis_evaluasi')) {
            $query->whereHas('kuesioner', function ($q) use ($request) {
                $q->where('jenis_evaluasi', $request->jenis_evaluasi);
            });
        }

        $hasilEvaluasi = $query->orderBy('created_at', 'desc')->paginate(10); // Menambahkan pagination
        $hasilEvaluasi->appends($request->all());

        // Hitung Summary (Ringkasan Data untuk Header Laporan)
        $totalKuesioner = $query->count();
        $totalResponden = $query->sum('total_responden');
        $avgCsi = $query->whereNotNull('indeks_csi')->avg('indeks_csi');

        // Mengambil daftar periode untuk dropdown filter
        $listPeriode = \App\Models\PeriodeEvaluasi::orderBy('created_at', 'desc')->get();
        // Mengambil jenis evaluasi unik untuk filter
        $listJenis = \App\Models\Kuesioner::select('jenis_evaluasi')->distinct()->pluck('jenis_evaluasi');

        return view('hasil_evaluasi.index', compact(
            'hasilEvaluasi', 'totalKuesioner', 'totalResponden', 'avgCsi', 'listPeriode', 'listJenis'
        ));
    }

    /**
     * Form untuk menghitung dan menyimpan hasil evaluasi baru.
     */
    public function create()
    {
        // Hanya tampilkan kuesioner yang punya jawaban
        $kuesioner = Kuesioner::whereHas('jawabanKuesioner')
            ->with('periodeEvaluasi')
            ->get();

        return view('hasil_evaluasi.create', compact('kuesioner'));
    }

    /**
     * Cetak laporan hasil evaluasi (PDF).
     * Poin #14: nama rekap hasil + tambah kategori.
     * Poin #15: tampilkan tahun akademik yang sedang berjalan.
     */
    public function cetak()
    {
        $hasilEvaluasi = HasilEvaluasi::with(['kuesioner.periodeEvaluasi', 'periodeEvaluasi'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Ambil tahun akademik aktif (dari periode yang sedang aktif)
        $periodeAktif  = \App\Models\PeriodeEvaluasi::where('status_aktif', 'aktif')->latest()->first();
        $tahunAkademik = $periodeAktif ? $periodeAktif->tahun_akademik : date('Y') . '/' . (date('Y') + 1);

        return view('hasil_evaluasi.cetak', compact('hasilEvaluasi', 'tahunAkademik'));
    }

    /**
     * Cetak laporan rincian evaluasi per kuesioner (PDF).
     */
    public function cetakDetail($id)
    {
        $hasilEvaluasi = HasilEvaluasi::with(['kuesioner.periodeEvaluasi', 'kuesioner.pertanyaan'])->findOrFail($id);
        
        $kuesioner = $hasilEvaluasi->kuesioner;
        
        // Ambil semua jawaban numerik untuk kuesioner ini
        $jawabanList = JawabanKuesioner::where('kuesioner_id', $kuesioner->id)
            ->whereNotNull('nilai_jawaban')
            ->get();

        $dataPertanyaan = collect();
        $totalResponden = $jawabanList->pluck('responden_id')->unique()->count();
        
        $totalSkorSeluruh = 0;
        $totalMaksSeluruh = 0;

        // Hitung statistik per butir pertanyaan
        foreach ($kuesioner->pertanyaan as $pertanyaan) {
            // Hanya proses tipe pertanyaan yang dinilai (scored)
            if (!in_array($pertanyaan->tipe_pertanyaan, ['likert', 'rating', 'pilihan_ganda', 'checkbox', 'dropdown'])) {
                continue;
            }

            $jawabanPertanyaan = $jawabanList->where('pertanyaan_id', $pertanyaan->id)->where('nilai_jawaban', '>', 0);
            
            // Hanya masukkan pertanyaan yang benar-benar memiliki jawaban berupa nilai numerik valid
            if ($jawabanPertanyaan->isNotEmpty()) {
                $skorPertanyaan = $jawabanPertanyaan->sum('nilai_jawaban');
                $responPertanyaan = $jawabanPertanyaan->count();
                $skalaMax = $pertanyaan->skala_max ?: 5;
                $skorMaksPertanyaan = $responPertanyaan * $skalaMax;
                
                $rataRata = $skorPertanyaan / $responPertanyaan;
                $persentase = ($skorPertanyaan / $skorMaksPertanyaan) * 100;
                
                $dataPertanyaan->push((object) [
                    'teks' => $pertanyaan->teks_pertanyaan,
                    'rata_rata' => round($rataRata, 2),
                    'persentase' => round($persentase, 2),
                    'skala_max' => $skalaMax
                ]);

                $totalSkorSeluruh += $skorPertanyaan;
                $totalMaksSeluruh += $skorMaksPertanyaan;
            }
        }

        // Hitung persentase akhir secara dinamis agar selalu akurat dengan data detail
        $persentaseAkhir = $totalMaksSeluruh > 0 ? ($totalSkorSeluruh / $totalMaksSeluruh) * 100 : 0;
        
        // Update model properties for the view
        $hasilEvaluasi->indeks_csi_dinamis = $persentaseAkhir;
        $hasilEvaluasi->rata_rata_dinamis = $totalSkorSeluruh > 0 ? ($totalSkorSeluruh / max(1, $dataPertanyaan->count())) : 0;

        // Tentukan fallback status hasil jika '-'
        $status_akhir = $hasilEvaluasi->status_hasil;
        if (($status_akhir === '-' || $status_akhir === 'Telah Dihitung (SAW)' || true)) { // Always use dynamic for cetakDetail to ensure accuracy
            if ($persentaseAkhir >= 81) $status_akhir = 'SANGAT MEMUASKAN';
            elseif ($persentaseAkhir >= 66) $status_akhir = 'MEMUASKAN';
            elseif ($persentaseAkhir >= 51) $status_akhir = 'CUKUP MEMUASKAN';
            elseif ($persentaseAkhir >= 35) $status_akhir = 'KURANG MEMUASKAN';
            else $status_akhir = 'TIDAK MEMUASKAN';
            
            // Jika bukan CSI, gunakan terminologi Likert standar
            if (strtolower($kuesioner->metode_hitung) !== 'csi') {
                if ($persentaseAkhir >= 81) $status_akhir = 'SANGAT BAIK';
                elseif ($persentaseAkhir >= 66) $status_akhir = 'BAIK';
                elseif ($persentaseAkhir >= 51) $status_akhir = 'CUKUP';
                elseif ($persentaseAkhir >= 35) $status_akhir = 'KURANG';
                else $status_akhir = 'SANGAT KURANG';
            }
        }
        
        $hasilEvaluasi->status_dinamis = strtoupper($status_akhir);
        $hasilEvaluasi->total_responden_aktual = $totalResponden;
        $hasilEvaluasi->total_karyawan_dinilai = $jawabanList->pluck('karyawan_dinilai_id')->filter()->unique()->count();

        return view('hasil_evaluasi.cetak-detail', compact('hasilEvaluasi', 'dataPertanyaan'));
    }

    /**
     * Cetak laporan rincian evaluasi dosen pembimbing TA (PDF).
     */
    public function cetakDosenTA($id)
    {
        $hasilEvaluasi = HasilEvaluasi::with(['kuesioner.periodeEvaluasi', 'kuesioner.pertanyaan', 'kuesioner.jawabanKuesioner.responden'])->findOrFail($id);
        $kuesioner = $hasilEvaluasi->kuesioner;
        
        return view('hasil_evaluasi.cetak-dosen-ta', compact('hasilEvaluasi', 'kuesioner'));
    }

    /**
     * Tampilkan halaman daftar karyawan khusus untuk evaluasi SAW
     */
    public function detailKaryawan($id)
    {
        $hasilEvaluasi = HasilEvaluasi::with(['kuesioner.periodeEvaluasi', 'kuesioner.pertanyaan'])->findOrFail($id);
        $kuesioner = $hasilEvaluasi->kuesioner;

        if ($kuesioner->metode_hitung !== 'SAW') {
            return back()->with('error', 'Halaman ini khusus untuk metode SAW (Kinerja Karyawan).');
        }

        // Ambil semua jawaban
        $allJawaban = JawabanKuesioner::where('kuesioner_id', $kuesioner->id)
            ->whereNotNull('nilai_jawaban')
            ->get();

        $pertanyaanList = $kuesioner->pertanyaan->sortBy('urutan')->values();
        $pertanyaanLikert = $pertanyaanList->filter(function($p) {
            return in_array($p->tipe_pertanyaan, ['likert', 'rating', 'pilihan_ganda', 'checkbox', 'dropdown']);
        });

        // 1. Group by karyawan
        $jawabanPerKaryawan = $allJawaban->groupBy(function($jawaban) {
            return $jawaban->karyawan_dinilai_id ?: 'unknown';
        });

        // 2. Hitung rata-rata tiap kriteria per karyawan
        $sawData = [];
        foreach ($jawabanPerKaryawan as $kId => $jawabanList) {
            $karyawanRecord = \App\Models\Responden::find($kId);
            $namaKaryawan = $karyawanRecord 
                ? ($karyawanRecord->nama_karyawan ?: ($karyawanRecord->nama_lengkap ?? 'Tidak Diketahui')) 
                : 'Tidak Diketahui';

            $scores = [];
            foreach ($pertanyaanLikert as $p) {
                $vals = $jawabanList->where('pertanyaan_id', $p->id);
                $avg = $vals->count() > 0 ? $vals->avg('nilai_jawaban') : 0;
                $scores[$p->id] = round($avg, 4);
            }
            $sawData[$kId] = [
                'nama' => $namaKaryawan,
                'scores' => $scores,
                'penilaiCount' => $jawabanList->unique('responden_id')->count(),
            ];
        }

        // 3. Cari nilai Max per kriteria
        $maxPerCriteria = [];
        foreach ($pertanyaanLikert as $p) {
            $maxVal = 0;
            foreach ($sawData as $data) {
                if (($data['scores'][$p->id] ?? 0) > $maxVal) {
                    $maxVal = $data['scores'][$p->id];
                }
            }
            $maxPerCriteria[$p->id] = $maxVal > 0 ? $maxVal : 1;
        }

        // 4. Normalisasi dan hitung total (Vi)
        $jumlahKriteria = $pertanyaanLikert->count();
        $bobot = $jumlahKriteria > 0 ? round(1 / $jumlahKriteria, 6) : 0;

        foreach ($sawData as $kId => &$data) {
            $totalWeighted = 0;
            foreach ($pertanyaanLikert as $p) {
                $norm = $maxPerCriteria[$p->id] > 0 ? round($data['scores'][$p->id] / $maxPerCriteria[$p->id], 4) : 0;
                $totalWeighted += $norm * $bobot;
            }
            $data['totalWeighted'] = round($totalWeighted, 4);
        }
        unset($data);

        // 5. Ranking
        uasort($sawData, fn($a, $b) => $b['totalWeighted'] <=> $a['totalWeighted']);
        $rank = 1;
        foreach ($sawData as &$data) {
            $data['rank'] = $rank++;
        }
        unset($data);

        return view('hasil_evaluasi.detail-karyawan', compact('hasilEvaluasi', 'kuesioner', 'sawData'));
    }

    /**
     * Cetak laporan kinerja untuk SEMUA karyawan (Tendik).
     */
    public function cetakSemuaTendik($id)
    {
        // Coba cari berdasarkan ID HasilEvaluasi, fallback ke kuesioner_id
        $hasilEvaluasi = HasilEvaluasi::with(['kuesioner.periodeEvaluasi', 'kuesioner.pertanyaan'])->find($id);
        if (!$hasilEvaluasi) {
            $hasilEvaluasi = HasilEvaluasi::with(['kuesioner.periodeEvaluasi', 'kuesioner.pertanyaan'])
                ->where('kuesioner_id', $id)->first();
        }
        if (!$hasilEvaluasi) {
            abort(404, 'Data hasil evaluasi tidak ditemukan.');
        }
        $kuesioner = $hasilEvaluasi->kuesioner;

        if ($kuesioner->metode_hitung !== 'SAW') {
            return back()->with('error', 'Halaman ini khusus untuk metode SAW (Kinerja Karyawan).');
        }

        // Ambil semua jawaban
        $allJawaban = JawabanKuesioner::where('kuesioner_id', $kuesioner->id)
            ->whereNotNull('nilai_jawaban')
            ->get();

        $pertanyaanList = $kuesioner->pertanyaan->sortBy('urutan')->values();
        $pertanyaanLikert = $pertanyaanList->filter(function($p) {
            return in_array($p->tipe_pertanyaan, ['likert', 'rating', 'pilihan_ganda', 'checkbox', 'dropdown']);
        });

        // 1. Group by karyawan
        $jawabanPerKaryawan = $allJawaban->groupBy(function($jawaban) {
            return $jawaban->karyawan_dinilai_id ?: 'unknown';
        });

        // 2. Hitung rata-rata tiap kriteria per karyawan
        $sawData = [];
        foreach ($jawabanPerKaryawan as $kId => $jawabanList) {
            $karyawanRecord = \App\Models\Responden::find($kId);
            $namaKaryawan = $karyawanRecord 
                ? ($karyawanRecord->nama_karyawan ?: ($karyawanRecord->nama_lengkap ?? 'Tidak Diketahui')) 
                : 'Tidak Diketahui';

            $scores = [];
            foreach ($pertanyaanLikert as $p) {
                $vals = $jawabanList->where('pertanyaan_id', $p->id);
                $avg = $vals->count() > 0 ? $vals->avg('nilai_jawaban') : 0;
                $scores[$p->id] = round($avg, 4);
            }
            $sawData[$kId] = [
                'nama' => $namaKaryawan,
                'scores' => $scores,
                'penilaiCount' => $jawabanList->unique('responden_id')->count(),
            ];
        }

        // 3. Cari nilai Max per kriteria
        $maxPerCriteria = [];
        foreach ($pertanyaanLikert as $p) {
            $maxVal = 0;
            foreach ($sawData as $data) {
                if (($data['scores'][$p->id] ?? 0) > $maxVal) {
                    $maxVal = $data['scores'][$p->id];
                }
            }
            $maxPerCriteria[$p->id] = $maxVal > 0 ? $maxVal : 1;
        }

        // 4. Normalisasi dan hitung total (Vi)
        $jumlahKriteria = $pertanyaanLikert->count();
        $bobot = $jumlahKriteria > 0 ? round(1 / $jumlahKriteria, 6) : 0;

        foreach ($sawData as $kId => &$data) {
            $totalWeighted = 0;
            foreach ($pertanyaanLikert as $p) {
                $norm = $maxPerCriteria[$p->id] > 0 ? round($data['scores'][$p->id] / $maxPerCriteria[$p->id], 4) : 0;
                $totalWeighted += $norm * $bobot;
            }
            $data['totalWeighted'] = round($totalWeighted, 4);
        }
        unset($data);

        // 5. Ranking
        uasort($sawData, fn($a, $b) => $b['totalWeighted'] <=> $a['totalWeighted']);
        $rank = 1;
        foreach ($sawData as &$data) {
            $data['rank'] = $rank++;
        }
        unset($data);

        return view('hasil_evaluasi.cetak-semua-tendik', compact('hasilEvaluasi', 'kuesioner', 'sawData'));
    }

    /**
     * Cetak laporan kinerja untuk satu karyawan spesifik (Tendik).
     */
    public function cetakTendik($kuesioner_id, $karyawan_id)
    {
        $kuesioner = Kuesioner::with(['periodeEvaluasi', 'pertanyaan'])->findOrFail($kuesioner_id);
        
        // Ambil semua jawaban untuk SAW calculation
        $allJawaban = JawabanKuesioner::where('kuesioner_id', $kuesioner->id)
            ->whereNotNull('nilai_jawaban')
            ->get();

        if ($allJawaban->isEmpty()) {
            return back()->with('error', 'Belum ada data evaluasi.');
        }

        $pertanyaanList = $kuesioner->pertanyaan->sortBy('urutan')->values();
        $pertanyaanLikert = $pertanyaanList->filter(function($p) {
            return in_array($p->tipe_pertanyaan, ['likert', 'rating', 'pilihan_ganda', 'checkbox', 'dropdown']);
        });

        // 1. Group by karyawan
        $jawabanPerKaryawan = $allJawaban->groupBy(function($jawaban) {
            return $jawaban->karyawan_dinilai_id ?: 'unknown';
        });

        // 2. Hitung rata-rata tiap kriteria per karyawan
        $sawData = [];
        foreach ($jawabanPerKaryawan as $kId => $jawabanList) {
            $scores = [];
            foreach ($pertanyaanLikert as $p) {
                $vals = $jawabanList->where('pertanyaan_id', $p->id);
                $avg = $vals->count() > 0 ? $vals->avg('nilai_jawaban') : 0;
                $scores[$p->id] = round($avg, 4);
            }
            $sawData[$kId] = [
                'scores' => $scores,
                'penilaiCount' => $jawabanList->unique('responden_id')->count(),
            ];
        }

        // 3. Cari nilai Max
        $maxPerCriteria = [];
        foreach ($pertanyaanLikert as $p) {
            $maxVal = 0;
            foreach ($sawData as $data) {
                if (($data['scores'][$p->id] ?? 0) > $maxVal) {
                    $maxVal = $data['scores'][$p->id];
                }
            }
            $maxPerCriteria[$p->id] = $maxVal > 0 ? $maxVal : 1;
        }

        // 4. Normalisasi dan hitung total (Vi)
        $jumlahKriteria = $pertanyaanLikert->count();
        $bobot = $jumlahKriteria > 0 ? round(1 / $jumlahKriteria, 6) : 0;

        foreach ($sawData as $kId => &$data) {
            $normalizedScores = [];
            $totalWeighted = 0;
            foreach ($pertanyaanLikert as $p) {
                $norm = $maxPerCriteria[$p->id] > 0 ? round($data['scores'][$p->id] / $maxPerCriteria[$p->id], 4) : 0;
                $normalizedScores[$p->id] = $norm;
                $totalWeighted += $norm * $bobot;
            }
            $data['normalized'] = $normalizedScores;
            $data['totalWeighted'] = round($totalWeighted, 4);
        }
        unset($data);

        // 5. Ranking
        uasort($sawData, fn($a, $b) => $b['totalWeighted'] <=> $a['totalWeighted']);
        $rank = 1;
        foreach ($sawData as &$data) {
            $data['rank'] = $rank++;
        }
        unset($data);

        // Validasi apakah karyawan yang dicari ada
        if (!isset($sawData[$karyawan_id])) {
            return back()->with('error', 'Data evaluasi untuk karyawan ini tidak ditemukan.');
        }

        $karyawanData = $sawData[$karyawan_id];
        $karyawanRecord = \App\Models\Responden::find($karyawan_id);
        
        $vi = $karyawanData['totalWeighted'];
        if ($vi >= 0.8) $status_akhir = 'SANGAT BAIK';
        elseif ($vi >= 0.6) $status_akhir = 'BAIK';
        elseif ($vi >= 0.4) $status_akhir = 'CUKUP';
        elseif ($vi >= 0.2) $status_akhir = 'KURANG';
        else $status_akhir = 'SANGAT KURANG';
        
        // Buat mock objek HasilEvaluasi agar view tetap kompatibel tanpa harus menyimpannya ke DB
        $hasilEvaluasi = new HasilEvaluasi();
        $hasilEvaluasi->kuesioner = $kuesioner;
        $hasilEvaluasi->periodeEvaluasi = $kuesioner->periodeEvaluasi;
        $hasilEvaluasi->status_dinamis = $status_akhir;
        $hasilEvaluasi->total_responden_aktual = $karyawanData['penilaiCount'];

        return view('hasil_evaluasi.cetak-tendik', compact('hasilEvaluasi', 'karyawanData', 'karyawanRecord', 'pertanyaanLikert'));
    }

    /**
     * Proses hitung dan simpan ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kuesioner_id' => 'required|exists:kuesioner,id'
        ]);

        $kuesioner = Kuesioner::with('pertanyaan')->findOrFail($request->kuesioner_id);
        
        // Hanya ambil tipe pertanyaan berskala (scored)
        $scoredPertanyaanTypes = ['likert', 'rating', 'pilihan_ganda', 'checkbox', 'dropdown'];
        $scoredPertanyaanIds = $kuesioner->pertanyaan->whereIn('tipe_pertanyaan', $scoredPertanyaanTypes)->pluck('id');

        // Ambil jawaban kuesioner tersebut (hanya jawaban numerik valid > 0 dari pertanyaan berskala)
        $jawaban = JawabanKuesioner::where('kuesioner_id', $kuesioner->id)
            ->whereIn('pertanyaan_id', $scoredPertanyaanIds)
            ->whereNotNull('nilai_jawaban')
            ->where('nilai_jawaban', '>', 0)
            ->get();

        if ($jawaban->isEmpty()) {
            return back()->with('error', 'Belum ada jawaban berskala (berbobot nilai) untuk kuesioner ini.');
        }

        // Untuk total responden kita gunakan seluruh responden yang mengisi kuesioner (bukan hanya yang menjawab soal berskala)
        // Agar pembagi (Total Maks) tidak salah jika ada yang skip soal.
        $totalResponden = JawabanKuesioner::where('kuesioner_id', $kuesioner->id)->pluck('responden_id')->unique()->count();
        
        $totalSkor      = $jawaban->sum('nilai_jawaban');
        $jumlahJawaban  = $jawaban->count();
        $rataRata       = $totalSkor / max(1, $jumlahJawaban);

        $indeks_csi   = null;
        $status_hasil = '-';

        // Hitung berdasarkan metode hitung
        if ($kuesioner->metode_hitung === 'CSI') {
            $pertanyaanSkala = $kuesioner->pertanyaan->whereIn('tipe_pertanyaan', $scoredPertanyaanTypes);
            $totalMaxPerResponden = $pertanyaanSkala->sum(function($p) { return $p->skala_max ?: 5; });

            if ($totalMaxPerResponden > 0 && $totalResponden > 0) {
                $skorMaksimumTotal = $totalMaxPerResponden * $totalResponden;
                $indeks_csi = ($totalSkor / $skorMaksimumTotal) * 100;
            } elseif ($jumlahJawaban > 0) {
                $indeks_csi = ($totalSkor / ($jumlahJawaban * 5)) * 100;
            }

            if ($indeks_csi >= 81) $status_hasil = 'SANGAT MEMUASKAN';
            elseif ($indeks_csi >= 66) $status_hasil = 'MEMUASKAN';
            elseif ($indeks_csi >= 51) $status_hasil = 'CUKUP MEMUASKAN';
            elseif ($indeks_csi >= 35) $status_hasil = 'KURANG MEMUASKAN';
            else $status_hasil = 'TIDAK MEMUASKAN';

        } elseif ($kuesioner->metode_hitung === 'Skala Likert') {
            $pertanyaanSkala = $kuesioner->pertanyaan->whereIn('tipe_pertanyaan', $scoredPertanyaanTypes);
            $totalMaxPerResponden = $pertanyaanSkala->sum(function($p) { return $p->skala_max ?: 5; });

            if ($totalMaxPerResponden > 0 && $totalResponden > 0) {
                $skorMaksimumTotal = $totalMaxPerResponden * $totalResponden;
                $indeks_csi = ($totalSkor / $skorMaksimumTotal) * 100;
            } else {
                $indeks_csi = ($totalSkor / ($jumlahJawaban * 5)) * 100;
            }
            
            if ($indeks_csi >= 81) $status_hasil = 'SANGAT BAIK';
            elseif ($indeks_csi >= 66) $status_hasil = 'BAIK';
            elseif ($indeks_csi >= 51) $status_hasil = 'CUKUP';
            elseif ($indeks_csi >= 35) $status_hasil = 'KURANG';
            else $status_hasil = 'SANGAT KURANG';

        } elseif ($kuesioner->metode_hitung === 'SAW') {
            $persentase = ($rataRata / 5) * 100;
            if ($persentase >= 81) $status_hasil = 'SANGAT BAIK';
            elseif ($persentase >= 66) $status_hasil = 'BAIK';
            elseif ($persentase >= 51) $status_hasil = 'CUKUP';
            elseif ($persentase >= 35) $status_hasil = 'KURANG';
            else $status_hasil = 'SANGAT KURANG';
        }

        // Cek apakah sudah pernah dihitung sebelumnya untuk kuesioner ini
        $hasilEvaluasi = HasilEvaluasi::updateOrCreate(
            [
                'kuesioner_id' => $kuesioner->id,
                'periode_id'   => $kuesioner->periode_id,
            ],
            [
                'total_responden' => $totalResponden,
                'rata_rata'       => round($rataRata, 4),
                'indeks_csi'      => $indeks_csi ? round($indeks_csi, 4) : null,
                'status_hasil'    => $status_hasil,
            ]
        );

        return redirect()->route('hasil-evaluasi.index')
            ->with('success', 'Data hasil evaluasi berhasil dihitung dan disimpan.');
    }

    /**
     * Hapus riwayat hasil evaluasi.
     */
    public function destroy($id)
    {
        HasilEvaluasi::findOrFail($id)->delete();
        return redirect()->route('hasil-evaluasi.index')
            ->with('success', 'Riwayat hasil evaluasi berhasil dihapus.');
    }
    /**
     * Preview sebelum kirim via WA / Email
     */
    public function previewKirim($id, $karyawan_id)
    {
        $hasilEvaluasi = HasilEvaluasi::with('kuesioner')->findOrFail($id);
        $karyawan = \App\Models\Responden::findOrFail($karyawan_id);
        
        // Generate secure link for the report
        // Gunakan format singkat: {kuesioner_id}-{karyawan_id}-{signature}
        $signature = substr(md5($hasilEvaluasi->kuesioner_id . '-' . $karyawan_id . '-' . config('app.key')), 0, 10);
        $hash = $hasilEvaluasi->kuesioner_id . '-' . $karyawan_id . '-' . $signature;
        $downloadLink = route('laporan-karyawan.download', $hash);
        
        $pesanTeks = "Halo Bapak/Ibu " . ($karyawan->nama_karyawan ?: $karyawan->nama_lengkap) . ",\n\nBerikut tautan unduh Laporan Hasil Evaluasi Anda:\n" . $downloadLink;
        
        return view('hasil_evaluasi.preview-kirim', compact('hasilEvaluasi', 'karyawan', 'pesanTeks', 'downloadLink'));
    }

    /**
     * Simpan update email / no WA sebelum dikirim
     */
    public function updateKontakKirim(Request $request, $id, $karyawan_id)
    {
        $request->validate([
            'email' => 'nullable|email',
            'no_whatsapp' => 'nullable|string'
        ]);

        $karyawan = \App\Models\Responden::findOrFail($karyawan_id);
        $karyawan->email = $request->email;
        
        // Bersihkan no_whatsapp (hapus karakter selain angka)
        $wa = preg_replace('/[^0-9]/', '', $request->no_whatsapp);
        if ($wa && substr($wa, 0, 1) == '0') {
            $wa = '62' . substr($wa, 1);
        }
        $karyawan->no_whatsapp = $wa;
        $karyawan->save();

        return back()->with('success', 'Kontak berhasil diperbarui.');
    }

    /**
     * Unduh laporan publik (Tanpa login, menggunakan link terenkripsi)
     */
    public function downloadLaporanPublik($hash)
    {
        $parts = explode('-', $hash);
        if (count($parts) !== 3) {
            abort(404, 'Link tidak valid.');
        }

        $kuesioner_id = $parts[0];
        $karyawan_id = $parts[1];
        $signature = $parts[2];

        $expected = substr(md5($kuesioner_id . '-' . $karyawan_id . '-' . config('app.key')), 0, 10);
        
        if ($signature !== $expected) {
            abort(404, 'Link tidak valid atau telah kadaluarsa.');
        }

        // Panggil method cetakTendik secara internal
        return $this->cetakTendik($kuesioner_id, $karyawan_id);
    }

    /**
     * Kirim email langsung menggunakan SMTP
     */
    public function kirimEmailLangsung($id, $karyawan_id)
    {
        $hasilEvaluasi = HasilEvaluasi::findOrFail($id);
        $karyawan = \App\Models\Responden::findOrFail($karyawan_id);

        if (!$karyawan->email) {
            return back()->with('error', 'Karyawan tidak memiliki alamat email yang valid.');
        }

        $signature = substr(md5($hasilEvaluasi->kuesioner_id . '-' . $karyawan_id . '-' . config('app.key')), 0, 10);
        $hash = $hasilEvaluasi->kuesioner_id . '-' . $karyawan_id . '-' . $signature;
        $downloadLink = route('laporan-karyawan.download', $hash);
        
        $pesanTeks = "Halo Bapak/Ibu " . ($karyawan->nama_karyawan ?: $karyawan->nama_lengkap) . ",\n\nBerikut tautan unduh Laporan Hasil Evaluasi Anda:\n<a href=\"" . $downloadLink . "\">" . $downloadLink . "</a>";

        try {
            Mail::to($karyawan->email)->send(new KirimLaporanKaryawan($karyawan, $pesanTeks));
            return back()->with('success', 'Email berhasil dikirim secara otomatis!');
        } catch (\Exception $e) {
            Log::error('Error sending email: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim email. Pastikan pengaturan App Password Gmail Anda sudah benar.');
        }
    }
}
