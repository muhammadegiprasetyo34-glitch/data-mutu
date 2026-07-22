<?php
    $allJawaban = $kuesioner->jawabanKuesioner;
    $pertanyaanList = $allJawaban->pluck('pertanyaan')->unique('id')->sortBy('urutan')->values();
    $totalRespondenGabungan = $allJawaban->unique('responden_id')->count();

    // ── FIX: Group jawaban by karyawan_dinilai_id (the actual evaluated employee) ──
    $jawabanPerKaryawan = $allJawaban->groupBy(function($jawaban) {
        return $jawaban->karyawan_dinilai_id ?: 'unknown';
    });

    $pertanyaanLikert = $pertanyaanList->filter(function($p) use ($allJawaban) {
        $hasScores = $allJawaban->where('pertanyaan_id', $p->id)->whereNotNull('nilai_jawaban')->count() > 0;
        return in_array($p->tipe_pertanyaan, ['likert', 'rating', 'pilihan_ganda', 'checkbox', 'dropdown']) && $hasScores;
    });
    $pertanyaanTeks = $pertanyaanList->whereIn('tipe_pertanyaan', ['teks', 'teks_singkat']);

    // ── SAW Calculation ──
    // Step 1: Collect per-karyawan average scores for each criterion
    $sawData = [];
    foreach ($jawabanPerKaryawan as $karyawanId => $jawabanList) {
        $karyawanRecord = \App\Models\Responden::find($karyawanId);
        $namaKaryawan = $karyawanRecord
            ? ($karyawanRecord->nama_karyawan ?: $karyawanRecord->nama_lengkap)
            : 'Tidak Diketahui';

        $scores = [];
        foreach ($pertanyaanLikert as $p) {
            $vals = $jawabanList->where('pertanyaan_id', $p->id)->whereNotNull('nilai_jawaban');
            $avg = $vals->count() > 0 ? $vals->avg('nilai_jawaban') : 0;
            $scores[$p->id] = round($avg, 4);
        }

        $sawData[$karyawanId] = [
            'nama' => $namaKaryawan,
            'record' => $karyawanRecord,
            'scores' => $scores,
            'penilaiCount' => $jawabanList->unique('responden_id')->count(),
        ];
    }

    // Step 2: Determine max value per criterion (for benefit normalization)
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

    // Step 3: Normalize and calculate weighted scores
    // Equal weight for all criteria
    $jumlahKriteria = $pertanyaanLikert->count();
    $bobot = $jumlahKriteria > 0 ? round(1 / $jumlahKriteria, 6) : 0;

    foreach ($sawData as $karyawanId => &$data) {
        $normalizedScores = [];
        $totalWeighted = 0;
        foreach ($pertanyaanLikert as $p) {
            $norm = $maxPerCriteria[$p->id] > 0
                ? round($data['scores'][$p->id] / $maxPerCriteria[$p->id], 4)
                : 0;
            $normalizedScores[$p->id] = $norm;
            $totalWeighted += $norm * $bobot;
        }
        $data['normalized'] = $normalizedScores;
        $data['totalWeighted'] = round($totalWeighted, 4);
    }
    unset($data);

    // Step 4: Rank by total weighted score
    uasort($sawData, fn($a, $b) => $b['totalWeighted'] <=> $a['totalWeighted']);
    $rank = 1;
    foreach ($sawData as &$data) {
        $data['rank'] = $rank++;
    }
    unset($data);

    // Step 5: Group by Predikat Kinerja for Sebaran
    $sebaranKinerja = [
        'Sangat Baik' => ['rentang' => '84.01% - 100%', 'karyawan' => []],
        'Baik' => ['rentang' => '68.01% - 84.00%', 'karyawan' => []],
        'Cukup' => ['rentang' => '52.01% - 68.00%', 'karyawan' => []],
        'Perlu Perbaikan' => ['rentang' => '36.01% - 52.00%', 'karyawan' => []],
        'Sangat Kurang' => ['rentang' => '20.00% - 36.00%', 'karyawan' => []],
    ];

    $totalKaryawan = count($sawData);

    foreach ($sawData as $karyawanId => $data) {
        $persentase = round($data['totalWeighted'] * 100, 2);
        if ($persentase > 84) {
            $sebaranKinerja['Sangat Baik']['karyawan'][] = ['nama' => $data['nama'], 'persentase' => $persentase];
        } elseif ($persentase > 68) {
            $sebaranKinerja['Baik']['karyawan'][] = ['nama' => $data['nama'], 'persentase' => $persentase];
        } elseif ($persentase > 52) {
            $sebaranKinerja['Cukup']['karyawan'][] = ['nama' => $data['nama'], 'persentase' => $persentase];
        } elseif ($persentase > 36) {
            $sebaranKinerja['Perlu Perbaikan']['karyawan'][] = ['nama' => $data['nama'], 'persentase' => $persentase];
        } else {
            $sebaranKinerja['Sangat Kurang']['karyawan'][] = ['nama' => $data['nama'], 'persentase' => $persentase];
        }
    }
?>

<div class="p-5 bg-slate-50/50 dark:bg-slate-800/20" x-data="{ tab: 'gabungan' }">
    {{-- Info Metode --}}
    <div class="mb-5 p-3 bg-amber-50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-800/30 rounded-xl flex items-start gap-3">
        <i class="fa-solid fa-scale-balanced text-amber-600 dark:text-amber-400 mt-0.5"></i>
        <div class="text-xs text-amber-800 dark:text-amber-300">
            <p class="font-bold mb-0.5">Metode: SAW (Simple Additive Weighting)</p>
            <p>Bobot setiap kriteria: <strong>{{ number_format($bobot * 100, 2) }}%</strong> ({{ $jumlahKriteria }} kriteria, bobot sama rata). Semua kriteria bertipe <em>benefit</em> (semakin tinggi semakin baik).</p>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <div class="flex flex-wrap gap-2 mb-6 border-b border-slate-200 dark:border-slate-700 overflow-x-auto">
        <button @click="tab = 'gabungan'" 
                :class="tab === 'gabungan' ? 'border-b-2 border-amber-600 text-amber-700 dark:border-amber-400 dark:text-amber-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-chart-pie"></i> Rekap Gabungan
        </button>
        <button @click="tab = 'hasil'" 
                :class="tab === 'hasil' ? 'border-b-2 border-emerald-600 text-emerald-700 dark:border-emerald-400 dark:text-emerald-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-table-list"></i> Hasil Akhir (SAW)
        </button>
        <button @click="tab = 'individu'" 
                :class="tab === 'individu' ? 'border-b-2 border-blue-600 text-blue-700 dark:border-blue-400 dark:text-blue-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-users"></i> Detail Individu
        </button>
        <button @click="tab = 'sebaran'" 
                :class="tab === 'sebaran' ? 'border-b-2 border-purple-600 text-purple-700 dark:border-purple-400 dark:text-purple-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-chart-pie"></i> Sebaran Predikat
        </button>
    </div>

    {{-- ===== TAB: REKAP GABUNGAN ===== --}}
    <div x-show="tab === 'gabungan'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mb-6 border border-amber-200 dark:border-amber-800/30 rounded-xl bg-white dark:bg-slate-800/40 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-950/30 dark:to-orange-950/20 px-5 py-3 border-b border-amber-200 dark:border-amber-800/30 flex items-center justify-between">
            <h4 class="font-bold text-amber-800 dark:text-amber-300 text-sm flex items-center gap-2">
                <i class="fa-solid fa-chart-bar text-amber-600 dark:text-amber-400"></i>
                Rekap Gabungan Seluruh Responden
            </h4>
            <span class="text-[10px] font-bold text-amber-600 dark:text-amber-400 bg-amber-100 dark:bg-amber-950/40 px-2.5 py-1 rounded-full">
                {{ $totalRespondenGabungan }} Responden
            </span>
        </div>

        <div class="p-5 space-y-5">
            @include('jawaban._rekap_gabungan_charts')
        </div>
    </div>

    {{-- ===== TAB: HASIL AKHIR SAW ===== --}}
    <div x-cloak x-show="tab === 'hasil'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        {{-- ===== TABEL 1: Rata-rata Skor Mentah per Karyawan ===== --}}
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 border-b-2 border-slate-200">
                        <th class="px-4 py-3 border-r border-slate-200 sticky left-0 bg-slate-100 z-10 min-w-[200px] shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                            <span class="block text-[10px] text-emerald-600 uppercase tracking-wide mb-0.5">Karyawan (Dinilai)</span>
                            Nama Karyawan
                        </th>
                        @foreach($pertanyaanLikert as $p)
                            <th class="px-3 py-3 border-r border-slate-200 text-center min-w-[70px]" title="{{ $p->teks_pertanyaan }}">
                                <span class="text-[10px] text-slate-400 block mb-0.5">C{{ $loop->iteration }}</span>
                                <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                            </th>
                        @endforeach
                        <th class="px-3 py-3 text-center min-w-[70px] bg-blue-50 text-blue-700">
                            <span class="block text-[10px] uppercase tracking-wide mb-0.5">Responden (Penilai)</span>
                            Jumlah
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($sawData as $karyawanId => $data)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-4 py-2.5 border-r border-slate-200 sticky left-0 bg-white group-hover:bg-slate-50/80 font-bold text-slate-700 z-10 shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                            <i class="fa-solid fa-user-check text-emerald-500 mr-1 text-[10px]"></i>
                            {{ $data['nama'] }}
                        </td>
                        @foreach($pertanyaanLikert as $p)
                            <td class="px-3 py-2.5 border-r border-slate-200 text-center">
                                @php $val = $data['scores'][$p->id] ?? 0; @endphp
                                <span class="inline-flex items-center justify-center w-8 h-6 rounded-md {{ $val >= 4 ? 'bg-emerald-50 text-emerald-700' : ($val >= 3 ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-600') }} font-extrabold text-sm">
                                    {{ number_format($val, 2) }}
                                </span>
                            </td>
                        @endforeach
                        <td class="px-3 py-2.5 text-center bg-blue-50/50">
                            @php
                                $jawabanList = $jawabanPerKaryawan[$karyawanId] ?? collect();
                                $penilaiNames = $jawabanList->map(fn($j) => $j->responden->nama_lengkap ?? '-')->unique()->implode(', ');
                            @endphp
                            <span class="font-bold text-blue-700 cursor-help" title="{{ $penilaiNames }}">{{ $data['penilaiCount'] }} Orang</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                {{-- Max row --}}
                <tfoot>
                    <tr class="bg-indigo-50 font-bold text-indigo-800 border-t-2 border-indigo-200">
                        <td class="px-4 py-2 border-r border-indigo-200 sticky left-0 bg-indigo-100 z-10 shadow-[2px_0_5px_rgba(0,0,0,0.05)] uppercase tracking-wider text-[10px]">
                            Nilai Maksimum (Max)
                        </td>
                        @foreach($pertanyaanLikert as $p)
                            <td class="px-3 py-2 border-r border-indigo-200 text-center text-sm">
                                {{ number_format($maxPerCriteria[$p->id], 2) }}
                            </td>
                        @endforeach
                        <td class="bg-slate-50"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- ===== TABEL 2: Matriks Normalisasi ===== --}}
    <div class="mb-6 border border-teal-200 rounded-xl bg-white shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-teal-50 to-emerald-50 px-5 py-3 border-b border-teal-200">
            <h4 class="font-bold text-teal-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-divide text-teal-600"></i>
                Tabel 2 — Matriks Normalisasi (R = Xij / Max)
            </h4>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 border-b-2 border-slate-200">
                        <th class="px-4 py-3 border-r border-slate-200 sticky left-0 bg-slate-100 z-10 min-w-[200px] shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                            <span class="block text-[10px] text-emerald-600 uppercase tracking-wide mb-0.5">Karyawan (Dinilai)</span>
                            Nama Karyawan
                        </th>
                        @foreach($pertanyaanLikert as $p)
                            <th class="px-3 py-3 border-r border-slate-200 text-center min-w-[70px]" title="{{ $p->teks_pertanyaan }}">
                                <span class="text-[10px] text-slate-400 block mb-0.5">C{{ $loop->iteration }}</span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($sawData as $karyawanId => $data)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-4 py-2.5 border-r border-slate-200 sticky left-0 bg-white group-hover:bg-slate-50/80 font-bold text-slate-700 z-10 shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                            {{ $data['nama'] }}
                        </td>
                        @foreach($pertanyaanLikert as $p)
                            @php $norm = $data['normalized'][$p->id] ?? 0; @endphp
                            <td class="px-3 py-2.5 border-r border-slate-200 text-center">
                                <span class="font-mono font-semibold {{ $norm >= 0.8 ? 'text-emerald-700' : ($norm >= 0.6 ? 'text-amber-700' : 'text-red-600') }}">
                                    {{ number_format($norm, 4) }}
                                </span>
                            </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== TABEL 3: Hasil Perangkingan SAW ===== --}}
    <div class="mb-6 border border-emerald-200 rounded-xl bg-white shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-50 to-green-50 px-5 py-3 border-b border-emerald-200">
            <h4 class="font-bold text-emerald-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-ranking-star text-emerald-600"></i>
                Tabel 3 — Perangkingan SAW (Vi = Σ Wj × Rij)
            </h4>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 border-b-2 border-slate-200">
                        <th class="px-4 py-3 border-r border-slate-200 text-center w-12">Rank</th>
                        <th class="px-4 py-3 border-r border-slate-200 min-w-[200px]">
                            <span class="block text-[10px] text-emerald-600 uppercase tracking-wide mb-0.5">Karyawan (Dinilai)</span>
                            Nama Karyawan
                        </th>
                        @foreach($pertanyaanLikert as $p)
                            <th class="px-3 py-3 border-r border-slate-200 text-center min-w-[80px]" title="W × R untuk {{ $p->teks_pertanyaan }}">
                                <span class="text-[10px] text-slate-400 block mb-0.5">W×R (C{{ $loop->iteration }})</span>
                            </th>
                        @endforeach
                        <th class="px-4 py-3 text-center min-w-[90px] bg-emerald-50 text-emerald-700 font-extrabold">
                            Total (Vi)
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($sawData as $karyawanId => $data)
                    @php
                        $rankBg = match($data['rank']) {
                            1 => 'bg-amber-50/50',
                            2 => 'bg-slate-50/50',
                            3 => 'bg-orange-50/30',
                            default => '',
                        };
                        $rankIcon = match($data['rank']) {
                            1 => '🥇',
                            2 => '🥈',
                            3 => '🥉',
                            default => $data['rank'],
                        };
                    @endphp
                    <tr class="{{ $rankBg }} hover:bg-slate-50/80 transition-colors group">
                        <td class="px-4 py-3 border-r border-slate-200 text-center">
                            <span class="text-lg">{{ $rankIcon }}</span>
                        </td>
                        <td class="px-4 py-3 border-r border-slate-200 font-bold text-slate-800">
                            <i class="fa-solid fa-user-check text-emerald-500 mr-1 text-[10px]"></i>
                            {{ $data['nama'] }}
                        </td>
                        @foreach($pertanyaanLikert as $p)
                            @php $wr = ($data['normalized'][$p->id] ?? 0) * $bobot; @endphp
                            <td class="px-3 py-3 border-r border-slate-200 text-center">
                                <span class="font-mono text-slate-600">{{ number_format($wr, 4) }}</span>
                            </td>
                        @endforeach
                        <td class="px-4 py-3 text-center bg-emerald-50/50">
                            @php
                                $vi = $data['totalWeighted'];
                                $viColor = $vi >= 0.8 ? 'text-emerald-700 bg-emerald-100 border-emerald-300'
                                    : ($vi >= 0.6 ? 'text-amber-700 bg-amber-100 border-amber-300'
                                    : 'text-red-700 bg-red-100 border-red-300');
                            @endphp
                            <span class="font-black text-sm px-3 py-1 rounded-full border {{ $viColor }}">
                                {{ number_format($vi, 4) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                {{-- Bobot row --}}
                <tfoot>
                    <tr class="bg-slate-100 border-t-2 border-slate-300">
                        <td colspan="2" class="px-4 py-2 text-right font-bold text-slate-600 uppercase tracking-wider text-[10px]">
                            Bobot (Wj)
                        </td>
                        @foreach($pertanyaanLikert as $p)
                            <td class="px-3 py-2 border-r border-slate-200 text-center font-mono font-semibold text-slate-600">
                                {{ number_format($bobot, 4) }}
                            </td>
                        @endforeach
                        <td class="bg-slate-50"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- ===== TAB: DETAIL INDIVIDU ===== --}}
    <div x-cloak x-show="tab === 'individu'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        
        @foreach($sawData as $karyawanId => $data)
    @php
        $jawabanList = $jawabanPerKaryawan[$karyawanId] ?? collect();
        $jawabanPerPenilai = $jawabanList->groupBy('responden_id');
    @endphp

    <div class="mb-4 border border-slate-200 rounded-xl bg-white shadow-sm overflow-hidden">
        <button type="button"
            onclick="toggleDetail('detail-tendik-{{ $kuesioner->id }}-{{ $karyawanId }}')"
            class="w-full bg-gradient-to-r from-slate-50 to-slate-100 px-5 py-3 border-b border-slate-200 flex items-center justify-between hover:bg-slate-100 transition-colors">
            <h4 class="font-bold text-slate-700 text-xs flex items-center gap-2">
                <i class="fa-solid fa-user-check text-emerald-600"></i>
                <span class="text-[10px] text-emerald-600 uppercase tracking-wide">Karyawan Dinilai:</span>
                <span class="text-emerald-800 text-sm uppercase">{{ $data['nama'] }}</span>
                <span class="text-[10px] font-semibold text-slate-500 bg-slate-200 px-2 py-0.5 rounded-full ml-2">{{ $data['penilaiCount'] }} Responden (Penilai)</span>
                @php
                    $vi = $data['totalWeighted'];
                    $viColor = $vi >= 0.8 ? 'text-emerald-700 bg-emerald-100 border-emerald-300' : ($vi >= 0.6 ? 'text-amber-700 bg-amber-100 border-amber-300' : 'text-red-700 bg-red-100 border-red-300');
                @endphp
                <span class="text-[10px] font-black {{ $viColor }} px-2 py-0.5 rounded-full border ml-2">Nilai Akhir: {{ number_format($vi, 4) }} (Rank {{ $data['rank'] }})</span>
            </h4>
            <i class="fa-solid fa-chevron-down text-slate-400 text-xs transition-transform ml-4"></i>
        </button>

        <div id="detail-tendik-{{ $kuesioner->id }}-{{ $karyawanId }}" class="hidden">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-xs text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-50 text-slate-600 border-b-2 border-slate-200">
                            <th class="px-4 py-3 border-r border-slate-200 sticky left-0 bg-slate-100 z-10 min-w-[200px] shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                                <span class="block text-[10px] text-blue-600 uppercase tracking-wide mb-0.5">Responden (Penilai)</span>
                                Nama Lengkap
                            </th>
                            @foreach($pertanyaanLikert as $p)
                                <th class="px-3 py-3 border-r border-slate-200 text-center min-w-[60px]" title="{{ $p->teks_pertanyaan }}">
                                    <span class="text-[10px] text-slate-400 block mb-0.5">C{{ $loop->iteration }}</span>
                                    <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                                </th>
                            @endforeach
                            @foreach($pertanyaanTeks as $p)
                                <th class="px-4 py-3 border-r border-slate-200 min-w-[200px]">
                                    <span class="text-[10px] text-slate-400 block mb-0.5">Teks</span>
                                    {{ Str::limit($p->teks_pertanyaan, 30) }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($jawabanPerPenilai as $penilaiId => $jPenilai)
                            @php $penilai = $jPenilai->first()->responden; @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors group">
                                <td class="px-4 py-2 border-r border-slate-200 sticky left-0 bg-white group-hover:bg-slate-50/80 font-bold text-slate-700 z-10 shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                                    {{ $penilai->nama_lengkap ?? '-' }}
                                </td>
                                @foreach($pertanyaanLikert as $p)
                                    @php $ans = $jPenilai->firstWhere('pertanyaan_id', $p->id); @endphp
                                    <td class="px-3 py-2 border-r border-slate-200 text-center">
                                        @if($ans && $ans->nilai_jawaban)
                                            <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-blue-50 text-blue-700 font-extrabold text-sm">
                                                {{ $ans->nilai_jawaban }}
                                            </span>
                                        @else
                                            <span class="text-slate-300">-</span>
                                        @endif
                                    </td>
                                @endforeach
                                @foreach($pertanyaanTeks as $p)
                                    @php $ans = $jPenilai->firstWhere('pertanyaan_id', $p->id); @endphp
                                    <td class="px-4 py-2 border-r border-slate-200 text-slate-500 max-w-[200px] truncate" title="{{ $ans ? $ans->teks_jawaban : '' }}">
                                        @if($ans && $ans->teks_jawaban)
                                            <i class="fa-regular fa-comment-dots mr-1 opacity-50"></i>{{ $ans->teks_jawaban }}
                                        @else
                                            <span class="text-slate-300 italic">Kosong</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endforeach
    </div>

    {{-- ===== TAB: SEBARAN PREDIKAT ===== --}}
    <div x-cloak x-show="tab === 'sebaran'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="mb-6 border border-purple-200 rounded-xl bg-white shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-purple-50 to-fuchsia-50 px-5 py-3 border-b border-purple-200">
                <h4 class="font-bold text-purple-800 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-layer-group text-purple-600"></i>
                    Tabel 3. Sebaran Predikat Kinerja
                </h4>
            </div>
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-sm text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-50 text-slate-700 border-b-2 border-slate-200">
                            <th class="px-4 py-3 border-r border-slate-200 text-center font-bold">Rentang Nilai Indeks (%)</th>
                            <th class="px-4 py-3 border-r border-slate-200 text-center font-bold">Predikat Kinerja</th>
                            <th class="px-4 py-3 border-r border-slate-200 text-center font-bold">Jumlah Karyawan (N)</th>
                            <th class="px-4 py-3 border-r border-slate-200 font-bold">Nama Karyawan</th>
                            <th class="px-4 py-3 text-center font-bold">Persentase (%)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($sebaranKinerja as $predikat => $data)
                            @php
                                $count = count($data['karyawan']);
                                $persentaseKelompok = $totalKaryawan > 0 ? round(($count / $totalKaryawan) * 100, 2) : 0;
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-4 py-3 border-r border-slate-200 text-center font-mono">{{ $data['rentang'] }}</td>
                                <td class="px-4 py-3 border-r border-slate-200 text-center font-semibold text-slate-800">{{ $predikat }}</td>
                                <td class="px-4 py-3 border-r border-slate-200 text-center font-bold text-purple-700">{{ $count }}</td>
                                <td class="px-4 py-3 border-r border-slate-200">
                                    @if($count > 0)
                                        <ol class="list-decimal list-inside text-slate-700 space-y-1">
                                            @foreach($data['karyawan'] as $k)
                                                <li>{{ $k['nama'] }} (<span class="font-semibold">{{ $k['persentase'] }}%</span>)</li>
                                            @endforeach
                                        </ol>
                                    @else
                                        <span class="text-slate-400 italic">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center font-bold text-slate-700">{{ $persentaseKelompok }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-slate-100 font-bold text-slate-800 border-t-2 border-slate-300">
                            <td colspan="2" class="px-4 py-3 text-left uppercase tracking-wider">TOTAL</td>
                            <td class="px-4 py-3 text-center text-purple-800">{{ $totalKaryawan }}</td>
                            <td class="px-4 py-3 border-r border-slate-200"></td>
                            <td class="px-4 py-3 text-center">100%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar {
    height: 8px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
