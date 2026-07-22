@php
    $allJawaban = $kuesioner->jawabanKuesioner;
    $pertanyaanList = $allJawaban->pluck('pertanyaan')->unique('id')->sortBy('urutan')->values();
    $totalRespondenGabungan = $allJawaban->unique('responden_id')->count();

    // ── Calculate Final CSI Result ──
    $likertQuestions = $pertanyaanList->filter(function($p) use ($allJawaban) {
        $hasScores = $allJawaban->where('pertanyaan_id', $p->id)->whereNotNull('nilai_jawaban')->count() > 0;
        return in_array($p->tipe_pertanyaan, ['likert', 'rating', 'pilihan_ganda', 'checkbox', 'dropdown']) && $hasScores;
    });
    $hasLikert = $likertQuestions->count() > 0;
    
    $tableData = [];
    $totalAllJawaban = 0;
    $totalAllNilai = 0;
    $totalAllNilaiMaks = 0;
    $akhirPersentase = 0;
    $akhirKategori = '-';
    $akhirKategoriColor = '';

    if ($hasLikert) {
        foreach ($likertQuestions as $p) {
            $qAnswers = $allJawaban->where('pertanyaan_id', $p->id)->whereNotNull('nilai_jawaban');
            $jmlJawaban = $qAnswers->count();
            
            // Tentukan skala maksimal dari data jawaban jika melebihi 5
            $maxSkala = $p->skala_max ?? 5;
            $highestAnswer = $qAnswers->max('nilai_jawaban') ?? 5;
            if ($highestAnswer > $maxSkala) $maxSkala = $highestAnswer;
            
            $totalNilai = $qAnswers->sum('nilai_jawaban');
            $totalNilaiMaks = $jmlJawaban * $maxSkala;
            $persentase = $totalNilaiMaks > 0 ? ($totalNilai / $totalNilaiMaks) * 100 : 0;
            
            $kategori = '';
            $kategoriColor = '';
            if ($persentase >= 81) { $kategori = 'Sangat Memuaskan'; $kategoriColor = 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300'; }
            elseif ($persentase >= 66) { $kategori = 'Memuaskan'; $kategoriColor = 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300'; }
            elseif ($persentase >= 51) { $kategori = 'Cukup Memuaskan'; $kategoriColor = 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300'; }
            elseif ($persentase >= 35) { $kategori = 'Kurang Memuaskan'; $kategoriColor = 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-300'; }
            else { $kategori = 'Tidak Memuaskan'; $kategoriColor = 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300'; }
            
            $tableData[] = [
                'pertanyaan' => $p->teks_pertanyaan,
                'jmlJawaban' => $jmlJawaban,
                'totalNilai' => $totalNilai,
                'totalNilaiMaks' => $totalNilaiMaks,
                'persentase' => $persentase,
                'kategori' => $kategori,
                'kategoriColor' => $kategoriColor
            ];
            
            $totalAllJawaban += $jmlJawaban;
            $totalAllNilai += $totalNilai;
            $totalAllNilaiMaks += $totalNilaiMaks;
        }

        $akhirPersentase = $totalAllNilaiMaks > 0 ? ($totalAllNilai / $totalAllNilaiMaks) * 100 : 0;
        if ($akhirPersentase >= 81) { $akhirKategori = 'Sangat Memuaskan'; $akhirKategoriColor = 'bg-emerald-500 text-white border-emerald-600'; }
        elseif ($akhirPersentase >= 66) { $akhirKategori = 'Memuaskan'; $akhirKategoriColor = 'bg-blue-500 text-white border-blue-600'; }
        elseif ($akhirPersentase >= 51) { $akhirKategori = 'Cukup Memuaskan'; $akhirKategoriColor = 'bg-amber-500 text-white border-amber-600'; }
        elseif ($akhirPersentase >= 35) { $akhirKategori = 'Kurang Memuaskan'; $akhirKategoriColor = 'bg-orange-500 text-white border-orange-600'; }
        else { $akhirKategori = 'Tidak Memuaskan'; $akhirKategoriColor = 'bg-red-500 text-white border-red-600'; }
    }
@endphp

<div class="p-5 bg-slate-50/50 dark:bg-slate-800/20" x-data="{ tab: 'gabungan' }">
    {{-- Info Metode --}}
    <div class="mb-5 p-3 bg-orange-50 dark:bg-orange-950/20 border border-orange-200 dark:border-orange-800/30 rounded-xl flex items-start gap-3">
        <i class="fa-solid fa-percent text-orange-600 dark:text-orange-400 mt-0.5"></i>
        <div class="text-xs text-orange-800 dark:text-orange-300">
            <p class="font-bold mb-0.5">Metode: CSI (Customer Satisfaction Index)</p>
            <p>Metode CSI mengukur tingkat kepuasan layanan secara keseluruhan untuk kegiatan PMB dan PKKMB. Perhitungan dilakukan dengan membandingkan <strong>Total Skor Jawaban Aktual</strong> dengan <strong>Total Skor Maksimal</strong> yang mungkin didapatkan. Rumus CSI = (Total Skor / Skor Maksimal) × 100%. Hasil direpresentasikan dalam bentuk persentase, di mana skor yang mendekati 100% menunjukkan tingkat kepuasan layanan yang "Sangat Memuaskan".</p>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <div class="flex flex-wrap gap-2 mb-6 border-b border-slate-200 dark:border-slate-700 overflow-x-auto">
        <button @click="tab = 'gabungan'" 
                :class="tab === 'gabungan' ? 'border-b-2 border-orange-600 text-orange-700 dark:border-orange-400 dark:text-orange-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-chart-pie"></i> Rekap Gabungan
        </button>
        <button @click="tab = 'hasil'" 
                :class="tab === 'hasil' ? 'border-b-2 border-emerald-600 text-emerald-700 dark:border-emerald-400 dark:text-emerald-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-table-list"></i> Hasil Akhir (CSI)
        </button>
        <button @click="tab = 'individu'" 
                :class="tab === 'individu' ? 'border-b-2 border-orange-600 text-orange-700 dark:border-orange-400 dark:text-orange-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-users"></i> Detail Individu
        </button>
    </div>

    {{-- ===== TAB: REKAP GABUNGAN ===== --}}
    <div x-show="tab === 'gabungan'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mb-6 border border-orange-200 dark:border-orange-800/30 rounded-xl bg-white dark:bg-slate-800/40 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-orange-50 to-amber-50 dark:from-orange-950/30 dark:to-amber-950/20 px-5 py-3 border-b border-orange-200 dark:border-orange-800/30 flex items-center justify-between">
            <h4 class="font-bold text-orange-800 dark:text-orange-300 text-sm flex items-center gap-2">
                <i class="fa-solid fa-chart-bar text-orange-600 dark:text-orange-400"></i>
                Rekap Gabungan Seluruh Responden
            </h4>
            <span class="text-[10px] font-bold text-orange-600 dark:text-orange-400 bg-orange-100 dark:bg-orange-950/40 px-2.5 py-1 rounded-full">
                {{ $totalRespondenGabungan }} Responden
            </span>
        </div>

        <div class="p-5 space-y-5">
            @if($hasLikert)
            <div class="flex flex-col md:flex-row items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl mb-4">
                <div class="mb-3 md:mb-0">
                    <h5 class="text-sm font-bold text-slate-700 dark:text-slate-300">Hasil Akhir CSI (Keseluruhan)</h5>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Berdasarkan perhitungan Customer Satisfaction Index</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-center">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-bold mb-1">Nilai CSI</span>
                        <span class="font-mono text-lg font-bold text-slate-700 dark:text-slate-300">{{ number_format($akhirPersentase, 2) }}%</span>
                    </div>
                    <div class="w-px h-8 bg-slate-200 dark:bg-slate-700"></div>
                    <div class="text-center">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-bold mb-1">Kategori Kepuasan</span>
                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-lg shadow-sm border {{ $akhirKategoriColor }}">
                            {{ $akhirKategori }}
                        </span>
                    </div>
                </div>
            </div>
            @endif

            @include('jawaban._rekap_gabungan_charts')
        </div>
    </div>

    {{-- ===== TAB: HASIL AKHIR CSI ===== --}}
    <div x-cloak x-show="tab === 'hasil'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">

        @if($hasLikert)
        <div class="border border-emerald-200 dark:border-emerald-800/30 rounded-xl bg-white dark:bg-slate-800/40 shadow-sm overflow-x-auto">
            <div class="bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-950/20 dark:to-teal-950/20 px-5 py-3 border-b border-emerald-200 dark:border-emerald-800/30">
                <h4 class="font-bold text-emerald-800 dark:text-emerald-300 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-percent text-emerald-600 dark:text-emerald-400"></i>
                    Hasil Akhir Customer Satisfaction Index (CSI)
                </h4>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 font-bold border-b border-slate-200 dark:border-slate-700/50 uppercase">
                    <tr>
                        <th class="px-4 py-3 min-w-[200px]">Indikator / Pertanyaan</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50">Total Jawaban</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50">Total Skor Aktual</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50">Total Skor Maks</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50 bg-orange-50/50 dark:bg-orange-900/10">Nilai CSI (%)</th>
                        <th class="px-4 py-3 text-center border-l border-slate-200 dark:border-slate-700/50">Kategori Kepuasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    @foreach($tableData as $idx => $d)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-4 py-3 font-medium border-r border-slate-100 dark:border-slate-700/50">
                            {{ $idx+1 }}. {{ Str::limit($d['pertanyaan'], 80) }}
                        </td>
                        <td class="px-3 py-3 text-center font-bold border-l border-slate-100 dark:border-slate-700/50">{{ $d['jmlJawaban'] }}</td>
                        <td class="px-3 py-3 text-center font-bold text-blue-600 dark:text-blue-400 border-l border-slate-100 dark:border-slate-700/50">{{ $d['totalNilai'] }}</td>
                        <td class="px-3 py-3 text-center border-l border-slate-100 dark:border-slate-700/50">{{ $d['totalNilaiMaks'] }}</td>
                        <td class="px-3 py-3 text-center font-bold border-l border-slate-100 dark:border-slate-700/50 bg-orange-50/30 dark:bg-orange-900/10">{{ number_format($d['persentase'], 2) }}%</td>
                        <td class="px-4 py-3 text-center border-l border-slate-100 dark:border-slate-700/50">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold whitespace-nowrap {{ $d['kategoriColor'] }}">{{ $d['kategori'] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-100/80 dark:bg-slate-800 border-t-2 border-slate-200 dark:border-slate-600 font-bold text-slate-800 dark:text-slate-200">
                    <tr>
                        <td class="px-4 py-4 text-right">AKHIR (NILAI CSI KESELURUHAN)</td>
                        <td class="px-3 py-4 text-center border-l border-slate-200 dark:border-slate-700/50">{{ $totalAllJawaban }}</td>
                        <td class="px-3 py-4 text-center text-blue-700 dark:text-blue-400 border-l border-slate-200 dark:border-slate-700/50 bg-blue-100/50 dark:bg-blue-900/20">{{ $totalAllNilai }}</td>
                        <td class="px-3 py-4 text-center border-l border-slate-200 dark:border-slate-700/50">{{ $totalAllNilaiMaks }}</td>
                        <td class="px-3 py-4 text-center text-orange-700 dark:text-orange-400 border-l border-slate-200 dark:border-slate-700/50 bg-orange-100/50 dark:bg-orange-900/20 text-lg">{{ number_format($akhirPersentase, 2) }}%</td>
                        <td class="px-4 py-4 text-center border-l border-slate-200 dark:border-slate-700/50">
                            <span class="px-3 py-1.5 rounded-lg text-sm shadow-sm whitespace-nowrap {{ $akhirKategoriColor }}">{{ $akhirKategori }}</span>
                        </td>
                    </tr>
                </tfoot>
            </table>
            </div>
        </div>
        @else
            <div class="text-center p-10 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-200 dark:border-slate-700">
                <i class="fa-solid fa-square-poll-horizontal text-4xl text-slate-300 dark:text-slate-600 mb-3 block"></i>
                <p class="text-slate-500 dark:text-slate-400 font-medium">Tidak ada pertanyaan berbobot skor pada kuesioner ini.</p>
            </div>
        @endif
    </div>

    {{-- ===== TAB: DETAIL INDIVIDU ===== --}}
    <div x-cloak x-show="tab === 'individu'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="border border-slate-200 dark:border-slate-700/50 rounded-xl bg-white dark:bg-slate-800/40 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-orange-50 to-amber-50 dark:from-orange-950/20 dark:to-amber-950/20 px-5 py-3 border-b border-orange-200 dark:border-orange-800/30">
            <h4 class="font-bold text-orange-800 dark:text-orange-300 text-sm flex items-center gap-2">
                <i class="fa-solid fa-users text-orange-600 dark:text-orange-400"></i>
                Detail Jawaban Per Responden (Evaluasi PMB & PKKMB)
            </h4>
        </div>
        
        @include('jawaban._rekap_table')
        
    </div>
</div>
