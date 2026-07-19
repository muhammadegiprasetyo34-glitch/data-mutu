@foreach($pertanyaanList as $p)
    @php
        $answersForQ = $allJawaban->where('pertanyaan_id', $p->id);
        $totalAnswers = $answersForQ->count();
        $skalaMax = $p->skala_max ?? 5;
        $isLikert = $p->tipe_pertanyaan === 'likert';
        $isTeks = in_array($p->tipe_pertanyaan, ['teks', 'teks_singkat']);
        $isPilihanGanda = $p->tipe_pertanyaan === 'pilihan_ganda';
        $isCheckbox = $p->tipe_pertanyaan === 'checkbox';

        // For likert / numeric: check if there are actual numeric values
        $numericAnswers = $answersForQ->whereNotNull('nilai_jawaban')->where('nilai_jawaban', '>', 0);
        $hasNumeric = $numericAnswers->count() > 0;

        // For text and choices
        $textAnswers = $answersForQ->pluck('teks_jawaban')->filter()->values();
        $hasText = $textAnswers->count() > 0;
        
        // For Checkbox, it might be comma separated or JSON, but usually stored as text or multiple records.
        // Assuming comma separated string or multiple records. Let's just group by teks_jawaban.
        $choicesList = [];
        if ($isCheckbox) {
            foreach($textAnswers as $ta) {
                $parts = array_map('trim', explode(',', $ta));
                foreach($parts as $part) {
                    if (!empty($part)) $choicesList[] = $part;
                }
            }
            $groupedChoices = collect($choicesList)->countBy()->sortByDesc(fn($v) => $v);
        } else {
            $groupedChoices = $textAnswers->countBy()->sortByDesc(fn($v) => $v);
        }
    @endphp

    <div class="border border-slate-100 dark:border-slate-700/50 rounded-xl overflow-hidden">
        {{-- Question header --}}
        <div class="bg-slate-50/80 dark:bg-slate-800/30 px-4 py-3 border-b border-slate-100 dark:border-slate-700/50">
            <p class="text-sm font-bold text-slate-800 dark:text-slate-200">
                {{ $loop->iteration }}. {{ $p->teks_pertanyaan }}
            </p>
            <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5 font-medium">
                {{ $totalAnswers }} jawaban
                @if($isLikert) · Skala 1–{{ $skalaMax }} @endif
                @if($isTeks) · Jawaban Teks @endif
            </p>
        </div>

        <div class="p-4">
            @if($isPilihanGanda && $hasText)
                {{-- ── PILIHAN GANDA (PIE CHART) ── --}}
                @php
                    $chartId = 'chart_' . $p->id . '_' . uniqid();
                    $labels = $groupedChoices->keys()->toJson();
                    $data = $groupedChoices->values()->toJson();
                @endphp
                <div class="flex flex-col sm:flex-row items-center gap-6">
                    <div class="w-40 h-40 flex-shrink-0 relative flex justify-center items-center">
                        <canvas id="{{ $chartId }}"></canvas>
                    </div>
                    <div class="flex-1">
                        <ul class="space-y-2">
                            @php $colors = ['#3b82f6', '#ef4444', '#f59e0b', '#10b981', '#8b5cf6', '#ec4899', '#64748b']; @endphp
                            @foreach($groupedChoices as $label => $count)
                            @php 
                                $pct = $totalAnswers > 0 ? round(($count / $totalAnswers) * 100, 1) : 0; 
                                $color = $colors[$loop->index % count($colors)];
                            @endphp
                            <li class="flex items-center justify-between text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full" style="background-color: {{ $color }};"></span>
                                    <span class="text-slate-700 dark:text-slate-300">{{ $label }}</span>
                                </div>
                                <span class="font-bold text-slate-500 dark:text-slate-400">{{ $pct }}%</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        new Chart(document.getElementById('{{ $chartId }}'), {
                            type: 'pie',
                            data: {
                                labels: {!! $labels !!},
                                datasets: [{
                                    data: {!! $data !!},
                                    backgroundColor: ['#3b82f6', '#ef4444', '#f59e0b', '#10b981', '#8b5cf6', '#ec4899', '#64748b'],
                                    borderWidth: 1,
                                    borderColor: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff'
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: { display: false },
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                let label = context.label || '';
                                                let value = context.raw || 0;
                                                let total = context.chart._metasets[context.datasetIndex].total;
                                                let percentage = total > 0 ? Math.round((value / total) * 1000) / 10 : 0;
                                                if (label) { label += ': '; }
                                                label += value + ' (' + percentage + '%)';
                                                return label;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    });
                </script>

            @elseif($isCheckbox && $hasText)
                {{-- ── CHECKBOX (HTML BAR CHART) ── --}}
                @php
                    $maxCheckboxCount = $groupedChoices->max() ?: 1;
                @endphp

                <div class="space-y-2.5">
                    @foreach($groupedChoices as $text => $count)
                        @php
                            // Count total responses to calculate percentage
                            $checkboxPct = $totalAnswers > 0 ? round(($count / $totalAnswers) * 100, 1) : 0;
                            $barWidth = $maxCheckboxCount > 0 ? round(($count / $maxCheckboxCount) * 100) : 0;
                        @endphp
                        <div class="flex items-center gap-3">
                            <div class="w-40 sm:w-56 flex-shrink-0 text-right truncate" title="{{ $text }}">
                                <span class="text-xs font-medium text-slate-700 dark:text-slate-300">{{ Str::limit($text, 40) }}</span>
                            </div>
                            <div class="flex-1 bg-slate-100 dark:bg-slate-700/40 rounded-full h-5 overflow-hidden relative">
                                <div class="h-full bg-blue-500 dark:bg-blue-600 rounded-full flex items-center justify-end pr-2 transition-all duration-500"
                                     style="width: {{ $barWidth }}%; min-width: {{ $count > 0 ? '2.5rem' : '0' }}">
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 w-24 tabular-nums">
                                {{ $count }} ({{ $checkboxPct }}%)
                            </span>
                        </div>
                    @endforeach
                </div>

            @elseif($isLikert && $hasNumeric)
                {{-- ── LIKERT / NUMERIC DISTRIBUTION ── --}}
                @php
                    $distribution = [];
                    for ($i = 1; $i <= $skalaMax; $i++) {
                        $distribution[$i] = $numericAnswers->where('nilai_jawaban', $i)->count();
                    }
                    $maxCount = max($distribution) ?: 1;

                    // Labels for common scales
                    $scaleLabels = match($skalaMax) {
                        5 => [1 => 'Sangat Buruk', 2 => 'Buruk', 3 => 'Cukup', 4 => 'Baik', 5 => 'Sangat Baik'],
                        4 => [1 => 'Tidak Puas', 2 => 'Kurang Puas', 3 => 'Puas', 4 => 'Sangat Puas'],
                        default => [],
                    };

                    $barColors = match($skalaMax) {
                        5 => [1 => 'bg-red-500', 2 => 'bg-orange-500', 3 => 'bg-amber-500', 4 => 'bg-blue-500', 5 => 'bg-emerald-500'],
                        4 => [1 => 'bg-red-500', 2 => 'bg-amber-500', 3 => 'bg-blue-500', 4 => 'bg-emerald-500'],
                        default => [],
                    };
                @endphp

                <div class="space-y-2.5">
                    @for($i = $skalaMax; $i >= 1; $i--)
                        @php
                            $count = $distribution[$i];
                            $pct = $totalAnswers > 0 ? round(($count / $totalAnswers) * 100, 1) : 0;
                            $barWidth = $maxCount > 0 ? round(($count / $maxCount) * 100) : 0;
                            $label = $scaleLabels[$i] ?? "Nilai $i";
                            $color = $barColors[$i] ?? 'bg-blue-500';
                        @endphp
                        <div class="flex items-center gap-3">
                            <div class="w-24 sm:w-32 flex-shrink-0 text-right">
                                <span class="text-xs font-bold text-slate-700 dark:text-slate-300">{{ $i }}</span>
                                <span class="text-[10px] text-slate-400 dark:text-slate-500 ml-1 hidden sm:inline">({{ $label }})</span>
                            </div>
                            <div class="flex-1 bg-slate-100 dark:bg-slate-700/40 rounded-full h-5 overflow-hidden relative">
                                <div class="h-full {{ $color }} rounded-full flex items-center justify-end pr-2 transition-all duration-500"
                                     style="width: {{ $barWidth }}%; min-width: {{ $count > 0 ? '2.5rem' : '0' }}">
                                    @if($count > 0)
                                        <span class="text-[10px] font-extrabold text-white drop-shadow-sm">{{ $count }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 w-12 text-right tabular-nums">{{ $pct }}%</span>
                        </div>
                    @endfor
                </div>

                {{-- Average & stats --}}
                @php
                    $nilaiList = $numericAnswers->pluck('nilai_jawaban');
                    $avg = $nilaiList->count() > 0 ? round($nilaiList->avg(), 2) : 0;
                    $avgPct = $skalaMax > 0 ? round(($avg / $skalaMax) * 100, 1) : 0;
                    $avgColor = $avgPct >= 80 ? 'text-emerald-700 bg-emerald-50 border-emerald-200 dark:text-emerald-400 dark:bg-emerald-950/30 dark:border-emerald-800/30'
                        : ($avgPct >= 60 ? 'text-amber-700 bg-amber-50 border-amber-200 dark:text-amber-400 dark:bg-amber-950/30 dark:border-amber-800/30'
                        : 'text-red-700 bg-red-50 border-red-200 dark:text-red-400 dark:bg-red-950/30 dark:border-red-800/30');
                @endphp
                <div class="mt-4 pt-3 border-t border-slate-100 dark:border-slate-700/50 flex flex-wrap items-center gap-4">
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide">Rata-rata:</span>
                        <span class="font-black text-base px-2.5 py-0.5 rounded-lg border {{ $avgColor }}">
                            {{ number_format($avg, 2) }}
                        </span>
                        <span class="text-[10px] text-slate-400 dark:text-slate-500">/ {{ $skalaMax }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wide">Bobot:</span>
                        <span class="font-black text-sm px-2.5 py-0.5 rounded-lg border {{ $avgColor }}">
                            {{ $avgPct }}%
                        </span>
                    </div>
                </div>

            @elseif($isTeks && $hasText)
                {{-- ── TEXT RESPONSES (grouped with frequency) ── --}}
                @php
                    $groupedText = $textAnswers->countBy()->sortByDesc(fn($v) => $v);
                    $maxTextCount = $groupedText->max() ?: 1;
                @endphp

                <div class="space-y-2">
                    @foreach($groupedText as $text => $count)
                        @php
                            $textPct = $totalAnswers > 0 ? round(($count / $totalAnswers) * 100, 1) : 0;
                            $textBarWidth = $maxTextCount > 0 ? round(($count / $maxTextCount) * 100) : 0;
                        @endphp
                        <div class="flex items-center gap-3">
                            <div class="w-40 sm:w-56 flex-shrink-0 text-right truncate" title="{{ $text }}">
                                <span class="text-xs font-medium text-slate-700 dark:text-slate-300">{{ Str::limit($text, 40) }}</span>
                            </div>
                            <div class="flex-1 bg-slate-100 dark:bg-slate-700/40 rounded-full h-5 overflow-hidden">
                                <div class="h-full bg-blue-500 dark:bg-blue-600 rounded-full flex items-center justify-end pr-2 transition-all duration-500"
                                     style="width: {{ $textBarWidth }}%; min-width: {{ $count > 0 ? '2.5rem' : '0' }}">
                                    <span class="text-[10px] font-extrabold text-white drop-shadow-sm">{{ $count }}</span>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 w-14 text-right tabular-nums">{{ $count }} ({{ $textPct }}%)</span>
                        </div>
                    @endforeach
                </div>

            @else
                <p class="text-xs text-slate-400 dark:text-slate-500 italic py-2">Belum ada jawaban untuk pertanyaan ini.</p>
            @endif
        </div>
    </div>
@endforeach
