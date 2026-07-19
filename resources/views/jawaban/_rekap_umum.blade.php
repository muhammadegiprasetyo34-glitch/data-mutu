@php
    $allJawaban = $kuesioner->jawabanKuesioner;
    $pertanyaanList = $allJawaban->pluck('pertanyaan')->unique('id')->sortBy('urutan')->values();
    $totalRespondenGabungan = $allJawaban->unique('responden_id')->count();

    // ── Calculate Final Likert Result (Umum) ──
    $likertQuestions = $pertanyaanList->filter(function($p) use ($allJawaban) {
        $hasScores = $allJawaban->where('pertanyaan_id', $p->id)->whereNotNull('nilai_jawaban')->count() > 0;
        return in_array($p->tipe_pertanyaan, ['likert', 'rating', 'pilihan_ganda', 'checkbox', 'dropdown']) && $hasScores;
    });
    $hasLikert = $likertQuestions->count() > 0;
    
    $akhirRataRata = 0;
    $akhirPersentase = 0;
    $akhirKategori = '-';
    $akhirKategoriColor = '';

    if ($hasLikert) {
        $totalAllJawaban = 0;
        $totalAllNilai = 0;
        $totalAllNilaiMaks = 0;

        foreach ($likertQuestions as $p) {
            $qAnswers = $allJawaban->where('pertanyaan_id', $p->id)->whereNotNull('nilai_jawaban');
            $jmlJawaban = $qAnswers->count();
            
            // Tentukan skala maksimal dari data jawaban jika melebihi 5
            $maxSkala = $p->skala_max ?? 5;
            $highestAnswer = $qAnswers->max('nilai_jawaban') ?? 5;
            if ($highestAnswer > $maxSkala) $maxSkala = $highestAnswer;
            
            $totalNilai = $qAnswers->sum('nilai_jawaban');
            $totalNilaiMaks = $jmlJawaban * $maxSkala;
            
            $totalAllJawaban += $jmlJawaban;
            $totalAllNilai += $totalNilai;
            $totalAllNilaiMaks += $totalNilaiMaks;
        }

        $akhirRataRata = $totalAllJawaban > 0 ? $totalAllNilai / $totalAllJawaban : 0;
        $akhirPersentase = $totalAllNilaiMaks > 0 ? ($totalAllNilai / $totalAllNilaiMaks) * 100 : 0;
        if ($akhirPersentase >= 80) { $akhirKategori = 'Sangat Baik'; $akhirKategoriColor = 'bg-emerald-500 text-white border-emerald-600'; }
        elseif ($akhirPersentase >= 60) { $akhirKategori = 'Baik'; $akhirKategoriColor = 'bg-blue-500 text-white border-blue-600'; }
        elseif ($akhirPersentase >= 40) { $akhirKategori = 'Netral'; $akhirKategoriColor = 'bg-amber-500 text-white border-amber-600'; }
        elseif ($akhirPersentase >= 20) { $akhirKategori = 'Kurang Baik'; $akhirKategoriColor = 'bg-orange-500 text-white border-orange-600'; }
        else { $akhirKategori = 'Sangat Tidak Baik'; $akhirKategoriColor = 'bg-red-500 text-white border-red-600'; }
    }
@endphp

<div class="p-5 bg-slate-50/50 dark:bg-slate-800/20" x-data="{ tab: 'gabungan' }">
    {{-- Tabs Navigation --}}
    <div class="flex flex-wrap gap-2 mb-6 border-b border-slate-200 dark:border-slate-700 overflow-x-auto">
        <button @click="tab = 'gabungan'" 
                :class="tab === 'gabungan' ? 'border-b-2 border-slate-600 text-slate-700 dark:border-slate-400 dark:text-slate-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-chart-pie"></i> Rekap Gabungan
        </button>
        <button @click="tab = 'individu'" 
                :class="tab === 'individu' ? 'border-b-2 border-slate-600 text-slate-700 dark:border-slate-400 dark:text-slate-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-users"></i> Detail Individu
        </button>
    </div>

    {{-- ===== TAB: REKAP GABUNGAN ===== --}}
    <div x-show="tab === 'gabungan'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mb-6 border border-slate-200 dark:border-slate-700/50 rounded-xl bg-white dark:bg-slate-800/40 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-slate-100 to-gray-50 dark:from-slate-800 dark:to-slate-700/50 px-5 py-3 border-b border-slate-200 dark:border-slate-700/50 flex items-center justify-between">
            <h4 class="font-bold text-slate-700 dark:text-slate-300 text-sm flex items-center gap-2">
                <i class="fa-solid fa-chart-bar text-slate-500 dark:text-slate-400"></i>
                Rekap Gabungan Seluruh Responden
            </h4>
            <span class="text-[10px] font-bold text-slate-600 dark:text-slate-300 bg-slate-200 dark:bg-slate-600 px-2.5 py-1 rounded-full">
                {{ $totalRespondenGabungan }} Responden
            </span>
        </div>

        <div class="p-5 space-y-5">
            @if($hasLikert)
            <div class="flex flex-col md:flex-row items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl mb-4">
                <div class="mb-3 md:mb-0">
                    <h5 class="text-sm font-bold text-slate-700 dark:text-slate-300">Hasil Akhir (Keseluruhan)</h5>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Berdasarkan perhitungan rata-rata skor semua responden</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-center">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-bold mb-1">Rata-rata</span>
                        <span class="font-mono text-lg font-bold text-slate-700 dark:text-slate-300">{{ number_format($akhirRataRata, 2) }}</span>
                    </div>
                    <div class="w-px h-8 bg-slate-200 dark:bg-slate-700"></div>
                    <div class="text-center">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-bold mb-1">Persentase</span>
                        <span class="font-mono text-lg font-bold text-slate-700 dark:text-slate-300">{{ number_format($akhirPersentase, 2) }}%</span>
                    </div>
                    <div class="w-px h-8 bg-slate-200 dark:bg-slate-700"></div>
                    <div class="text-center">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 font-bold mb-1">Kategori</span>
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

    {{-- ===== TAB: DETAIL INDIVIDU ===== --}}
    <div x-cloak x-show="tab === 'individu'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="border border-slate-200 dark:border-slate-700/50 rounded-xl bg-white dark:bg-slate-800/40 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-slate-100 to-gray-50 dark:from-slate-800 dark:to-slate-700/50 px-5 py-3 border-b border-slate-200 dark:border-slate-700/50">
            <h4 class="font-bold text-slate-700 dark:text-slate-300 text-sm flex items-center gap-2">
                <i class="fa-solid fa-users text-slate-500 dark:text-slate-400"></i>
                Detail Jawaban Responden (Umum)
            </h4>
        </div>
        
        @include('jawaban._rekap_table')
        
    </div>
</div>
