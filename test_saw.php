<?php
$periodeAktif = \App\Models\PeriodeEvaluasi::where('status_aktif', 'aktif')->first();
$kuesionerList = \App\Models\Kuesioner::where('jenis_evaluasi', 'Kinerja Karyawan')
    ->where('metode_hitung', 'SAW')
    ->where('periode_id', $periodeAktif->id ?? 0)
    ->get();

$kuesionerIds = $kuesionerList->pluck('id');
$semuaJawaban = \App\Models\JawabanKuesioner::whereIn('kuesioner_id', $kuesionerIds)
    ->whereNotNull('nilai_jawaban')
    ->get();

$karyawanIds = $semuaJawaban->pluck('karyawan_dinilai_id')->unique()->filter()->values();

if ($karyawanIds->isEmpty()) {
    $karyawanIds = collect($kuesionerList->pluck('karyawan_id'))->unique()->filter()->values();
}

$allPertanyaan = \App\Models\Pertanyaan::whereIn('kuesioner_id', $kuesionerIds)
    ->where('tipe_pertanyaan', 'likert')
    ->get();

// Group criteria by teks_pertanyaan
$kriteriaUnik = collect();
foreach($allPertanyaan as $p) {
    if (!$kriteriaUnik->contains('teks_pertanyaan', $p->teks_pertanyaan)) {
        $kriteriaUnik->push((object)[
            'id' => md5($p->teks_pertanyaan), // virtual ID
            'teks_pertanyaan' => $p->teks_pertanyaan,
            'urutan' => $p->urutan
        ]);
    }
}
$kriteriaUnik = $kriteriaUnik->sortBy('urutan')->values();

echo "Kriteria Count: " . $kriteriaUnik->count() . PHP_EOL;
echo "Karyawan Count: " . $karyawanIds->count() . PHP_EOL;

$matriks = [];
foreach ($karyawanIds as $kId) {
    foreach ($kriteriaUnik as $krit) {
        $matchingPertanyaanIds = $allPertanyaan->where('teks_pertanyaan', $krit->teks_pertanyaan)->pluck('id');
        
        $avgScore = $semuaJawaban
            ->where('karyawan_dinilai_id', $kId)
            ->whereIn('pertanyaan_id', $matchingPertanyaanIds)
            ->avg('nilai_jawaban') ?: 0;
            
        $matriks[$kId][$krit->id] = round((float)$avgScore, 2);
    }
}

print_r($matriks);
