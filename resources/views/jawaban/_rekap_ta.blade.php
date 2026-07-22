@php
    // ── Collect all answers for this questionnaire ──
    $allJawaban = $kuesioner->jawabanKuesioner;
    $pertanyaanList = $allJawaban->pluck('pertanyaan')->unique('id')->sortBy('urutan')->values();
    $totalRespondenGabungan = $allJawaban->unique('responden_id')->count();

    // ── Calculate Final Likert Result ──
    $likertQuestions = $pertanyaanList->filter(function($p) use ($allJawaban) {
        $hasScores = $allJawaban->where('pertanyaan_id', $p->id)->whereNotNull('nilai_jawaban')->count() > 0;
        return in_array($p->tipe_pertanyaan, ['likert', 'rating', 'pilihan_ganda', 'checkbox', 'dropdown']) && $hasScores;
    });
    $hasLikert = $likertQuestions->count() > 0;
    
    $tableData = [];
    $totalAllSkor = [1=>0, 2=>0, 3=>0, 4=>0, 5=>0];
    $totalAllJawaban = 0;
    $totalAllNilai = 0;
    $totalAllNilaiMaks = 0;
    $akhirRataRata = 0;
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
            
            $skorCount = [];
            $totalNilaiSkor = [];
            $totalNilai = 0;
            
            for ($i = 1; $i <= 5; $i++) {
                $count = $qAnswers->where('nilai_jawaban', $i)->count();
                $skorCount[$i] = $count;
                $totalNilaiSkor[$i] = $count * $i;
                $totalAllSkor[$i] += $count;
            }
            
            $totalNilai = $qAnswers->sum('nilai_jawaban');
            $totalNilaiMaks = $jmlJawaban * $maxSkala;
            $rataRata = $jmlJawaban > 0 ? $totalNilai / $jmlJawaban : 0;
            $persentase = $totalNilaiMaks > 0 ? ($totalNilai / $totalNilaiMaks) * 100 : 0;
            
            $kategori = '';
            $kategoriColor = '';
            if ($persentase >= 84.04) { $kategori = 'Sangat Baik'; $kategoriColor = 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300'; }
            elseif ($persentase >= 68.03) { $kategori = 'Baik'; $kategoriColor = 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300'; }
            elseif ($persentase >= 52.02) { $kategori = 'Netral'; $kategoriColor = 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300'; }
            elseif ($persentase >= 36.01) { $kategori = 'Kurang Baik'; $kategoriColor = 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-300'; }
            else { $kategori = 'Sangat Tidak Baik'; $kategoriColor = 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300'; }
            
            $tableData[] = [
                'pertanyaan' => $p->teks_pertanyaan,
                'skorCount' => $skorCount,
                'jmlJawaban' => $jmlJawaban,
                'totalNilaiSkor' => $totalNilaiSkor,
                'totalNilai' => $totalNilai,
                'totalNilaiMaks' => $totalNilaiMaks,
                'rataRata' => $rataRata,
                'persentase' => $persentase,
                'kategori' => $kategori,
                'kategoriColor' => $kategoriColor
            ];
            
            $totalAllJawaban += $jmlJawaban;
            $totalAllNilai += $totalNilai;
            $totalAllNilaiMaks += $totalNilaiMaks;
        }

        $akhirRataRata = $totalAllJawaban > 0 ? $totalAllNilai / $totalAllJawaban : 0;
        $akhirPersentase = $totalAllNilaiMaks > 0 ? ($totalAllNilai / $totalAllNilaiMaks) * 100 : 0;
        if ($akhirPersentase >= 84.04) { $akhirKategori = 'Sangat Baik'; $akhirKategoriColor = 'bg-emerald-500 text-white border-emerald-600'; }
        elseif ($akhirPersentase >= 68.03) { $akhirKategori = 'Baik'; $akhirKategoriColor = 'bg-blue-500 text-white border-blue-600'; }
        elseif ($akhirPersentase >= 52.02) { $akhirKategori = 'Netral'; $akhirKategoriColor = 'bg-amber-500 text-white border-amber-600'; }
        elseif ($akhirPersentase >= 36.01) { $akhirKategori = 'Kurang Baik'; $akhirKategoriColor = 'bg-orange-500 text-white border-orange-600'; }
        else { $akhirKategori = 'Sangat Tidak Baik'; $akhirKategoriColor = 'bg-red-500 text-white border-red-600'; }
    }
@endphp

<div class="p-5 bg-slate-50/50 dark:bg-slate-800/20" x-data="{ tab: 'gabungan' }">
    {{-- Info Metode & Rumus --}}
    <div class="mb-5 grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="p-4 bg-blue-50 dark:bg-blue-950/20 border border-blue-200 dark:border-blue-800/30 rounded-xl flex items-start gap-3">
            <i class="fa-solid fa-list-check text-blue-600 dark:text-blue-400 mt-1 text-lg"></i>
            <div class="text-xs text-blue-800 dark:text-blue-300">
                <p class="font-bold mb-1 text-sm">Metode: Skala Likert</p>
                <p class="leading-relaxed">Metode Skala Likert digunakan untuk mengukur persepsi, sikap, atau pendapat mahasiswa terhadap pelayanan akademik maupun bimbingan Tugas Akhir. Setiap pertanyaan diukur menggunakan rating skala bertingkat (misalnya dari rentang 1-4 atau 1-5). Semakin tinggi bobot persentase yang diraih, maka semakin positif penilaian responden.</p>
            </div>
        </div>
        
        <div class="p-4 bg-emerald-50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-800/30 rounded-xl flex items-start gap-3">
            <i class="fa-solid fa-calculator text-emerald-600 dark:text-emerald-400 mt-1 text-lg"></i>
            <div class="text-xs text-emerald-800 dark:text-emerald-300 w-full">
                <p class="font-bold mb-2 text-sm">Rumus Perhitungan Skala Likert</p>
                <div class="bg-white/60 dark:bg-slate-900/40 p-2.5 rounded-lg border border-emerald-100 dark:border-emerald-800/50 space-y-1.5 font-mono text-[11px]">
                    <p><span class="font-bold text-emerald-700 dark:text-emerald-400">Total Nilai (T)</span> = Σ (Frekuensi Jawaban × Bobot Nilai)</p>
                    <p><span class="font-bold text-emerald-700 dark:text-emerald-400">Nilai Maksimal</span> = Jumlah Responden × Skala Tertinggi</p>
                    <p><span class="font-bold text-emerald-700 dark:text-emerald-400">Persentase (%)</span> = (Total Nilai / Nilai Maksimal) × 100%</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <div class="flex flex-wrap gap-2 mb-6 border-b border-slate-200 dark:border-slate-700 overflow-x-auto">
        <button @click="tab = 'gabungan'" 
                :class="tab === 'gabungan' ? 'border-b-2 border-blue-600 text-blue-700 dark:border-blue-400 dark:text-blue-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-chart-pie"></i> Rekap Gabungan
        </button>
        <button @click="tab = 'hasil'" 
                :class="tab === 'hasil' ? 'border-b-2 border-emerald-600 text-emerald-700 dark:border-emerald-400 dark:text-emerald-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-table-list"></i> Hasil Akhir Likert
        </button>
        <button @click="tab = 'dosen'" 
                :class="tab === 'dosen' ? 'border-b-2 border-purple-600 text-purple-700 dark:border-purple-400 dark:text-purple-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-chalkboard-user"></i> Penilaian Dosen
        </button>
        <button @click="tab = 'individu'" 
                :class="tab === 'individu' ? 'border-b-2 border-indigo-600 text-indigo-700 dark:border-indigo-400 dark:text-indigo-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-users"></i> Detail Individu
        </button>
        <button @click="tab = 'wisuda'" 
                :class="tab === 'wisuda' ? 'border-b-2 border-pink-600 text-pink-700 dark:border-pink-400 dark:text-pink-400 font-bold' : 'text-slate-500 dark:text-slate-400 font-medium hover:text-slate-700 dark:hover:text-slate-300 border-b-2 border-transparent'"
                class="px-4 py-2.5 text-sm transition-colors flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-graduation-cap"></i> Penilaian Wisuda
        </button>
    </div>

    {{-- ===== TAB: REKAP GABUNGAN ===== --}}
    <div x-show="tab === 'gabungan'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="mb-6 border border-indigo-200 dark:border-indigo-800/30 rounded-xl bg-white dark:bg-slate-800/40 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-50 to-blue-50 dark:from-indigo-950/30 dark:to-blue-950/20 px-5 py-3 border-b border-indigo-200 dark:border-indigo-800/30 flex items-center justify-between">
            <h4 class="font-bold text-indigo-800 dark:text-indigo-300 text-sm flex items-center gap-2">
                <i class="fa-solid fa-chart-bar text-indigo-600 dark:text-indigo-400"></i>
                Rekap Gabungan Seluruh Responden
            </h4>
            <span class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 bg-indigo-100 dark:bg-indigo-950/40 px-2.5 py-1 rounded-full">
                {{ $totalRespondenGabungan }} Responden
            </span>
        </div>

        <div class="p-5 space-y-5">
            @if($hasLikert)
            <div class="flex flex-col md:flex-row items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-xl mb-4">
                <div class="mb-3 md:mb-0">
                    <h5 class="text-sm font-bold text-slate-700 dark:text-slate-300">Hasil Akhir Evaluasi (Keseluruhan)</h5>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Berdasarkan perhitungan nilai Likert dari semua responden</p>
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

    {{-- ===== TAB: HASIL AKHIR LIKERT ===== --}}
    <div x-cloak x-show="tab === 'hasil'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">

        @if($hasLikert)
        <div class="border border-emerald-200 dark:border-emerald-800/30 rounded-xl bg-white dark:bg-slate-800/40 shadow-sm overflow-x-auto">
            <div class="bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-950/20 dark:to-teal-950/20 px-5 py-3 border-b border-emerald-200 dark:border-emerald-800/30">
                <h4 class="font-bold text-emerald-800 dark:text-emerald-300 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-table text-emerald-600 dark:text-emerald-400"></i>
                    Hasil Akhir Perhitungan Metode Skala Likert
                </h4>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left whitespace-nowrap">
                <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 font-bold border-b border-slate-200 dark:border-slate-700/50 uppercase">
                    <tr>
                        <th class="px-4 py-3 min-w-[200px]">Indikator / Pertanyaan</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50" colspan="5">Jml Skor (1-5)</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50">Tot Jwb</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50" colspan="5">Tot Nilai Skor (1-5)</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50 bg-blue-50/50 dark:bg-blue-900/10">Tot Nilai</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50">Maks</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50">Rata-rata</th>
                        <th class="px-3 py-3 text-center border-l border-slate-200 dark:border-slate-700/50 bg-yellow-50/50 dark:bg-yellow-900/10">Persentase</th>
                        <th class="px-4 py-3 text-center border-l border-slate-200 dark:border-slate-700/50">Kategori</th>
                    </tr>
                    <tr class="text-[10px] bg-slate-100/50 dark:bg-slate-800/80">
                        <th class="px-4 py-2 border-r border-slate-200 dark:border-slate-700/50"></th>
                        @for($i=1; $i<=5; $i++) <th class="px-2 py-2 text-center">{{$i}}</th> @endfor
                        <th class="px-2 py-2 border-l border-slate-200 dark:border-slate-700/50 text-center">N</th>
                        @for($i=1; $i<=5; $i++) <th class="px-2 py-2 text-center border-l border-slate-200 dark:border-slate-700/50">{{$i}}</th> @endfor
                        <th class="px-2 py-2 border-l border-slate-200 dark:border-slate-700/50"></th>
                        <th class="px-2 py-2 border-l border-slate-200 dark:border-slate-700/50"></th>
                        <th class="px-2 py-2 border-l border-slate-200 dark:border-slate-700/50"></th>
                        <th class="px-2 py-2 border-l border-slate-200 dark:border-slate-700/50"></th>
                        <th class="px-2 py-2 border-l border-slate-200 dark:border-slate-700/50"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                    @foreach($tableData as $idx => $d)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                        <td class="px-4 py-3 font-medium border-r border-slate-100 dark:border-slate-700/50">
                            {{ $idx+1 }}. {{ Str::limit($d['pertanyaan'], 80) }}
                        </td>
                        @for($i=1; $i<=5; $i++) <td class="px-2 py-3 text-center">{{ $d['skorCount'][$i] }}</td> @endfor
                        <td class="px-2 py-3 text-center font-bold border-l border-slate-100 dark:border-slate-700/50">{{ $d['jmlJawaban'] }}</td>
                        @for($i=1; $i<=5; $i++) <td class="px-2 py-3 text-center border-l border-slate-100 dark:border-slate-700/50">{{ $d['totalNilaiSkor'][$i] }}</td> @endfor
                        <td class="px-2 py-3 text-center font-bold border-l border-slate-100 dark:border-slate-700/50 bg-blue-50/30 dark:bg-blue-900/10">{{ $d['totalNilai'] }}</td>
                        <td class="px-2 py-3 text-center border-l border-slate-100 dark:border-slate-700/50">{{ $d['totalNilaiMaks'] }}</td>
                        <td class="px-2 py-3 text-center border-l border-slate-100 dark:border-slate-700/50">{{ number_format($d['rataRata'], 2) }}</td>
                        <td class="px-2 py-3 text-center font-bold border-l border-slate-100 dark:border-slate-700/50 bg-yellow-50/30 dark:bg-yellow-900/10">{{ number_format($d['persentase'], 2) }}%</td>
                        <td class="px-4 py-3 text-center border-l border-slate-100 dark:border-slate-700/50">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold whitespace-nowrap {{ $d['kategoriColor'] }}">{{ $d['kategori'] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-100/80 dark:bg-slate-800 border-t-2 border-slate-200 dark:border-slate-600 font-bold text-slate-800 dark:text-slate-200">
                    <tr>
                        <td class="px-4 py-4 text-right">AKHIR (KESELURUHAN)</td>
                        @for($i=1; $i<=5; $i++) <td class="px-2 py-4 text-center text-slate-500 dark:text-slate-400">{{ $totalAllSkor[$i] }}</td> @endfor
                        <td class="px-2 py-4 text-center border-l border-slate-200 dark:border-slate-700/50">{{ $totalAllJawaban }}</td>
                        <td colspan="5" class="px-2 py-4 border-l border-slate-200 dark:border-slate-700/50"></td>
                        <td class="px-2 py-4 text-center text-blue-700 dark:text-blue-400 border-l border-slate-200 dark:border-slate-700/50 bg-blue-100/50 dark:bg-blue-900/20">{{ $totalAllNilai }}</td>
                        <td class="px-2 py-4 text-center border-l border-slate-200 dark:border-slate-700/50">{{ $totalAllNilaiMaks }}</td>
                        <td class="px-2 py-4 text-center border-l border-slate-200 dark:border-slate-700/50">{{ number_format($akhirRataRata, 2) }}</td>
                        <td class="px-2 py-4 text-center text-yellow-700 dark:text-yellow-400 border-l border-slate-200 dark:border-slate-700/50 bg-yellow-100/50 dark:bg-yellow-900/20 text-sm">{{ number_format($akhirPersentase, 2) }}%</td>
                        <td class="px-4 py-4 text-center border-l border-slate-200 dark:border-slate-700/50">
                            <span class="px-3 py-1.5 rounded-lg text-xs shadow-sm whitespace-nowrap {{ $akhirKategoriColor }}">{{ $akhirKategori }}</span>
                        </td>
                    </tr>
                </tfoot>
            </table>
            </div>
        </div>
        @else
            <div class="text-center p-10 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-200 dark:border-slate-700">
                <i class="fa-solid fa-square-poll-horizontal text-4xl text-slate-300 dark:text-slate-600 mb-3 block"></i>
                <p class="text-slate-500 dark:text-slate-400 font-medium">Tidak ada pertanyaan dengan tipe Skala Likert pada kuesioner ini.</p>
            </div>
        @endif
    </div>

    {{-- ===== TAB: PENILAIAN DOSEN ===== --}}
    <div x-cloak x-show="tab === 'dosen'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        @php
            // ── Konfigurasi urutan pertanyaan dosen ──
            $urutanPembimbing1 = [4, 5, 6, 7, 8];
            $urutanPembimbing2 = [9, 10, 11, 12, 13];

            // ── Map pertanyaan_id ke urutan ──
            $allPertanyaan = $kuesioner->pertanyaan()->orderBy('urutan')->get();
            $pembimbing1Ids = $allPertanyaan->whereIn('urutan', $urutanPembimbing1)->pluck('id')->toArray();
            $pembimbing2Ids = $allPertanyaan->whereIn('urutan', $urutanPembimbing2)->pluck('id')->toArray();

            // ID pertanyaan "Nama Dosen Pembimbing I" (urutan 4) dan "Nama Dosen Pembimbing II" (urutan 9)
            $namaDosenP1Question = $allPertanyaan->firstWhere('urutan', 4);
            $namaDosenP2Question = $allPertanyaan->firstWhere('urutan', 9);

            // ── Group jawaban per responden ──
            $jawabanGrouped = $allJawaban->groupBy('responden_id');

            $dosenData = []; // ['nama_dosen' => ['tipe' => 'Pembimbing I/II', 'scores' => [...], ...]]

            foreach ($jawabanGrouped as $respondenId => $jawabanResponden) {
                $responden = $jawabanResponden->first()->responden;

                // ── Ambil nama Dosen Pembimbing I ──
                $namaP1 = null;
                if ($namaDosenP1Question) {
                    $jawabanNamaP1 = $jawabanResponden->firstWhere('pertanyaan_id', $namaDosenP1Question->id);
                    if ($jawabanNamaP1) {
                        $namaP1 = trim($jawabanNamaP1->teks_jawaban ?? '');
                    }
                }
                if (empty($namaP1)) $namaP1 = 'Dosen Pembimbing I (Belum diisi)';

                // ── Ambil nama Dosen Pembimbing II ──
                $namaP2 = null;
                if ($namaDosenP2Question) {
                    $jawabanNamaP2 = $jawabanResponden->firstWhere('pertanyaan_id', $namaDosenP2Question->id);
                    if ($jawabanNamaP2) {
                        $namaP2 = trim($jawabanNamaP2->teks_jawaban ?? '');
                    }
                }
                if (empty($namaP2)) $namaP2 = 'Dosen Pembimbing II (Belum diisi)';

                // ── Hitung skor Pembimbing I (pertanyaan urutan 4-8, hanya yang punya nilai numerik) ──
                $scoresP1 = $jawabanResponden->whereIn('pertanyaan_id', $pembimbing1Ids)
                    ->whereNotNull('nilai_jawaban')
                    ->pluck('nilai_jawaban')
                    ->map(fn($v) => floatval($v))
                    ->filter(fn($v) => $v > 0);

                if ($scoresP1->isNotEmpty()) {
                    $key1 = $namaP1;
                    if (!isset($dosenData[$key1])) {
                        $dosenData[$key1] = [
                            'tipe' => 'Pembimbing I',
                            'allScores' => collect(),
                            'jumlahResponden' => 0,
                            'pertanyaanIds' => $pembimbing1Ids,
                        ];
                    }
                    $dosenData[$key1]['allScores'] = $dosenData[$key1]['allScores']->concat($scoresP1);
                    $dosenData[$key1]['jumlahResponden']++;
                }

                // ── Hitung skor Pembimbing II (pertanyaan urutan 9-12, hanya yang punya nilai numerik) ──
                $scoresP2 = $jawabanResponden->whereIn('pertanyaan_id', $pembimbing2Ids)
                    ->whereNotNull('nilai_jawaban')
                    ->pluck('nilai_jawaban')
                    ->map(fn($v) => floatval($v))
                    ->filter(fn($v) => $v > 0);

                if ($scoresP2->isNotEmpty()) {
                    $key2 = $namaP2;
                    if (!isset($dosenData[$key2])) {
                        $dosenData[$key2] = [
                            'tipe' => 'Pembimbing II',
                            'allScores' => collect(),
                            'jumlahResponden' => 0,
                            'pertanyaanIds' => $pembimbing2Ids,
                        ];
                    }
                    $dosenData[$key2]['allScores'] = $dosenData[$key2]['allScores']->concat($scoresP2);
                    $dosenData[$key2]['jumlahResponden']++;
                }
            }

            // ── Hitung final per dosen ──
            $dosenResults = [];
            foreach ($dosenData as $nama => $data) {
                $totalNilai = $data['allScores']->sum();
                $totalJawaban = $data['allScores']->count();
                $skalaMax = 5;
                $totalMaks = $totalJawaban * $skalaMax;
                $rataRata = $totalJawaban > 0 ? $totalNilai / $totalJawaban : 0;
                $persentase = $totalMaks > 0 ? ($totalNilai / $totalMaks) * 100 : 0;

                $kategori = '';
                $kategoriColor = '';
                $kategoriIcon = '';
                
                // Kategori dan Icon berdasarkan persentase
                if ($persentase >= 84.04) { $kategori = 'Sangat Baik'; $kategoriIcon = 'fa-star'; }
                elseif ($persentase >= 68.03) { $kategori = 'Baik'; $kategoriIcon = 'fa-thumbs-up'; }
                elseif ($persentase >= 52.02) { $kategori = 'Netral'; $kategoriIcon = 'fa-minus'; }
                elseif ($persentase >= 36.01) { $kategori = 'Kurang Baik'; $kategoriIcon = 'fa-thumbs-down'; }
                else { $kategori = 'Sangat Tidak Baik'; $kategoriIcon = 'fa-circle-xmark'; }
                
                // Warna Card fix berdasarkan Tipe (Permintaan User: P1 Hijau, P2 Biru)
                if ($data['tipe'] === 'Pembimbing I') {
                    $kategoriColor = 'from-emerald-500 to-green-500';
                } else {
                    $kategoriColor = 'from-blue-500 to-blue-600';
                }

                $dosenResults[] = [
                    'nama' => $nama,
                    'tipe' => $data['tipe'],
                    'jumlahResponden' => $data['jumlahResponden'],
                    'totalJawaban' => $totalJawaban,
                    'totalNilai' => $totalNilai,
                    'totalMaks' => $totalMaks,
                    'rataRata' => $rataRata,
                    'persentase' => $persentase,
                    'kategori' => $kategori,
                    'kategoriColor' => $kategoriColor,
                    'kategoriIcon' => $kategoriIcon,
                    'pertanyaanIds' => $data['pertanyaanIds'],
                    'allScores' => $data['allScores'],
                ];
            }

            // Urutkan: Pembimbing I dulu, lalu Pembimbing II
            usort($dosenResults, function($a, $b) {
                if ($a['tipe'] !== $b['tipe']) return $a['tipe'] === 'Pembimbing I' ? -1 : 1;
                return $b['persentase'] <=> $a['persentase'];
            });
        @endphp

        @if(count($dosenResults) > 0)
            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                @foreach($dosenResults as $dosen)
                <div class="border border-slate-200 dark:border-slate-700/50 rounded-2xl bg-white dark:bg-slate-800/40 shadow-sm overflow-hidden">
                    {{-- Header --}}
                    <div class="bg-gradient-to-r {{ $dosen['kategoriColor'] }} px-5 py-4 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-widest text-white/70 mb-1">
                                    <i class="fa-solid fa-user-tie mr-1"></i> {{ $dosen['tipe'] }}
                                </p>
                                <h4 class="text-lg font-extrabold">{{ $dosen['nama'] }}</h4>
                            </div>
                            <div class="text-right">
                                <p class="text-3xl font-black">{{ number_format($dosen['persentase'], 1) }}%</p>
                                <p class="text-[10px] font-bold text-white/80 uppercase mt-0.5">
                                    <i class="fa-solid {{ $dosen['kategoriIcon'] }} mr-1"></i> {{ $dosen['kategori'] }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Stats --}}
                    <div class="p-5">
                        <div class="grid grid-cols-3 gap-3 mb-4">
                            <div class="text-center p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Rata-rata</p>
                                <p class="text-lg font-bold text-slate-800 dark:text-slate-200 font-mono">{{ number_format($dosen['rataRata'], 2) }}</p>
                            </div>
                            <div class="text-center p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Responden</p>
                                <p class="text-lg font-bold text-slate-800 dark:text-slate-200">{{ $dosen['jumlahResponden'] }}</p>
                            </div>
                            <div class="text-center p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Total Jwb</p>
                                <p class="text-lg font-bold text-slate-800 dark:text-slate-200">{{ $dosen['totalJawaban'] }}</p>
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        <div class="mb-4">
                            <div class="flex justify-between text-[10px] font-bold text-slate-500 mb-1.5">
                                <span>Skor: {{ $dosen['totalNilai'] }} / {{ $dosen['totalMaks'] }}</span>
                                <span>{{ number_format($dosen['persentase'], 2) }}%</span>
                            </div>
                            <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-gradient-to-r {{ $dosen['kategoriColor'] }} h-2.5 rounded-full transition-all duration-500" style="width: {{ min($dosen['persentase'], 100) }}%"></div>
                            </div>
                        </div>

                        {{-- Per-question breakdown --}}
                        <div class="space-y-2">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">
                                <i class="fa-solid fa-list-ol mr-1"></i> Detail Per Indikator
                            </p>
                            @foreach($dosen['pertanyaanIds'] as $pId)
                                @php
                                    $pertanyaanObj = $allPertanyaan->firstWhere('id', $pId);
                                    if (!$pertanyaanObj || !in_array($pertanyaanObj->tipe_pertanyaan, ['likert', 'rating', 'pilihan_ganda', 'dropdown'])) continue;
                                    
                                    $qJawaban = $allJawaban->where('pertanyaan_id', $pId)->whereNotNull('nilai_jawaban');
                                    $qCount = $qJawaban->count();
                                    $qSum = $qJawaban->sum('nilai_jawaban');
                                    $qMax = $qCount * 5;
                                    $qPct = $qMax > 0 ? ($qSum / $qMax) * 100 : 0;
                                    
                                    // Parse judul pertanyaan (hanya ambil baris pertama)
                                    $teksQ = $pertanyaanObj->teks_pertanyaan;
                                    if (preg_match('/^(.*?)(?:\s+-\s+Deskripsi:|\s+Deskripsi:|\n)(.*)$/isu', $teksQ, $mQ)) {
                                        $teksQ = trim($mQ[1]);
                                    }
                                    // Hapus "Nama Dosen Pembimbing X: ..." dari teks
                                    $teksQ = preg_replace('/Nama Dosen Pembimbing\s+(I{1,2})\s*:\s*\S*/u', '', $teksQ);
                                    $teksQ = trim($teksQ);
                                    if (empty($teksQ)) $teksQ = Str::limit($pertanyaanObj->teks_pertanyaan, 60);
                                @endphp
                                <div class="flex items-center gap-3">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs text-slate-600 dark:text-slate-400 truncate" title="{{ $teksQ }}">{{ Str::limit($teksQ, 55) }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <div class="w-24 bg-slate-200 dark:bg-slate-700 rounded-full h-1.5 overflow-hidden">
                                            <div class="bg-gradient-to-r {{ $dosen['kategoriColor'] }} h-1.5 rounded-full" style="width: {{ min($qPct, 100) }}%"></div>
                                        </div>
                                        <span class="text-[10px] font-bold text-slate-500 w-12 text-right">{{ number_format($qPct, 1) }}%</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Comparison Table --}}
            <div class="border border-purple-200 dark:border-purple-800/30 rounded-xl bg-white dark:bg-slate-800/40 shadow-sm overflow-x-auto">
                <div class="bg-gradient-to-r from-purple-50 to-violet-50 dark:from-purple-950/20 dark:to-violet-950/20 px-5 py-3 border-b border-purple-200 dark:border-purple-800/30">
                    <h4 class="font-bold text-purple-800 dark:text-purple-300 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-scale-balanced text-purple-600 dark:text-purple-400"></i>
                        Tabel Perbandingan Penilaian Dosen Pembimbing
                    </h4>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left whitespace-nowrap">
                    <thead class="bg-slate-50 dark:bg-slate-800 text-slate-500 dark:text-slate-400 font-bold border-b border-slate-200 dark:border-slate-700/50 uppercase">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Dosen</th>
                            <th class="px-4 py-3 text-center">Tipe</th>
                            <th class="px-3 py-3 text-center">Responden</th>
                            <th class="px-3 py-3 text-center">Rata-rata</th>
                            <th class="px-3 py-3 text-center">Persentase</th>
                            <th class="px-4 py-3 text-center">Kategori</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-slate-700 dark:text-slate-300">
                        @foreach($dosenResults as $idx => $dosen)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-4 py-3 font-bold text-slate-400">{{ $idx + 1 }}</td>
                            <td class="px-4 py-3 font-bold">{{ $dosen['nama'] }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $dosen['tipe'] === 'Pembimbing I' ? 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300' : 'bg-violet-100 text-violet-700 dark:bg-violet-900/40 dark:text-violet-300' }}">
                                    {{ $dosen['tipe'] }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-center font-mono">{{ $dosen['jumlahResponden'] }}</td>
                            <td class="px-3 py-3 text-center font-mono font-bold">{{ number_format($dosen['rataRata'], 2) }}</td>
                            <td class="px-3 py-3 text-center font-mono font-bold">{{ number_format($dosen['persentase'], 2) }}%</td>
                            <td class="px-4 py-3 text-center">
                                @php
                                    $tblKatColor = match(true) {
                                        $dosen['persentase'] >= 84.04 => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300',
                                        $dosen['persentase'] >= 68.03 => 'bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300',
                                        $dosen['persentase'] >= 52.02 => 'bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300',
                                        $dosen['persentase'] >= 36.01 => 'bg-orange-100 text-orange-800 dark:bg-orange-900/50 dark:text-orange-300',
                                        default => 'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold whitespace-nowrap {{ $tblKatColor }}">{{ $dosen['kategori'] }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        @else
            <div class="text-center p-10 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-200 dark:border-slate-700">
                <i class="fa-solid fa-chalkboard-user text-4xl text-slate-300 dark:text-slate-600 mb-3 block"></i>
                <p class="text-slate-500 dark:text-slate-400 font-medium">Belum ada data penilaian dosen pembimbing. Data akan muncul setelah responden mengisi kuesioner.</p>
            </div>
        @endif
    </div>

    {{-- ===== TAB: PENILAIAN WISUDA ===== --}}
    <div x-cloak x-show="tab === 'wisuda'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        @php
            // ── Konfigurasi urutan pertanyaan wisuda ──
            $urutanWisuda = range(16, 26);
            $allPertanyaan = $kuesioner->pertanyaan()->orderBy('urutan')->get();
            $wisudaIds = $allPertanyaan->whereIn('urutan', $urutanWisuda)->pluck('id')->toArray();
            
            $jawabanGrouped = $allJawaban->groupBy('responden_id');
            $wisudaScores = collect();
            $jumlahRespondenWisuda = 0;
            
            foreach ($jawabanGrouped as $respondenId => $jawabanResponden) {
                $scores = $jawabanResponden->whereIn('pertanyaan_id', $wisudaIds)
                    ->whereNotNull('nilai_jawaban')
                    ->pluck('nilai_jawaban')
                    ->map(fn($v) => floatval($v))
                    ->filter(fn($v) => $v > 0);
                    
                if ($scores->isNotEmpty()) {
                    $wisudaScores = $wisudaScores->concat($scores);
                    $jumlahRespondenWisuda++;
                }
            }
            
            $totalNilaiWisuda = $wisudaScores->sum();
            $totalJawabanWisuda = $wisudaScores->count();
            $skalaMax = 5;
            $totalMaksWisuda = $totalJawabanWisuda * $skalaMax;
            $rataRataWisuda = $totalJawabanWisuda > 0 ? $totalNilaiWisuda / $totalJawabanWisuda : 0;
            $persentaseWisuda = $totalMaksWisuda > 0 ? ($totalNilaiWisuda / $totalMaksWisuda) * 100 : 0;

            $kategoriWisuda = '';
            $kategoriColorWisuda = '';
            $kategoriIconWisuda = '';
            if ($persentaseWisuda >= 84.04) { $kategoriWisuda = 'Sangat Baik'; $kategoriColorWisuda = 'from-emerald-500 to-green-500'; $kategoriIconWisuda = 'fa-star'; }
            elseif ($persentaseWisuda >= 68.03) { $kategoriWisuda = 'Baik'; $kategoriColorWisuda = 'from-blue-500 to-cyan-500'; $kategoriIconWisuda = 'fa-thumbs-up'; }
            elseif ($persentaseWisuda >= 52.02) { $kategoriWisuda = 'Netral'; $kategoriColorWisuda = 'from-amber-500 to-yellow-500'; $kategoriIconWisuda = 'fa-minus'; }
            elseif ($persentaseWisuda >= 36.01) { $kategoriWisuda = 'Kurang Baik'; $kategoriColorWisuda = 'from-orange-500 to-red-400'; $kategoriIconWisuda = 'fa-thumbs-down'; }
            else { $kategoriWisuda = 'Sangat Tidak Baik'; $kategoriColorWisuda = 'from-red-500 to-rose-600'; $kategoriIconWisuda = 'fa-circle-xmark'; }
        @endphp

        @if($totalJawabanWisuda > 0)
            <div class="max-w-3xl mx-auto border border-slate-200 dark:border-slate-700/50 rounded-2xl bg-white dark:bg-slate-800/40 shadow-sm overflow-hidden mb-6">
                {{-- Header --}}
                <div class="bg-gradient-to-r {{ $kategoriColorWisuda }} px-6 py-5 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-white/70 mb-1">
                                <i class="fa-solid fa-graduation-cap mr-1"></i> Evaluasi
                            </p>
                            <h4 class="text-xl font-extrabold">Pelaksanaan Wisuda</h4>
                        </div>
                        <div class="text-right">
                            <p class="text-4xl font-black">{{ number_format($persentaseWisuda, 1) }}%</p>
                            <p class="text-[10px] font-bold text-white/80 uppercase mt-1">
                                <i class="fa-solid {{ $kategoriIconWisuda }} mr-1"></i> {{ $kategoriWisuda }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Stats --}}
                <div class="p-6">
                    <div class="grid grid-cols-3 gap-4 mb-5">
                        <div class="text-center p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Rata-rata</p>
                            <p class="text-xl font-bold text-slate-800 dark:text-slate-200 font-mono">{{ number_format($rataRataWisuda, 2) }}</p>
                        </div>
                        <div class="text-center p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Responden</p>
                            <p class="text-xl font-bold text-slate-800 dark:text-slate-200">{{ $jumlahRespondenWisuda }}</p>
                        </div>
                        <div class="text-center p-3 bg-slate-50 dark:bg-slate-800/50 rounded-xl">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Total Jwb</p>
                            <p class="text-xl font-bold text-slate-800 dark:text-slate-200">{{ $totalJawabanWisuda }}</p>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="mb-6">
                        <div class="flex justify-between text-xs font-bold text-slate-500 mb-2">
                            <span>Total Skor: {{ $totalNilaiWisuda }} / {{ $totalMaksWisuda }}</span>
                            <span>{{ number_format($persentaseWisuda, 2) }}%</span>
                        </div>
                        <div class="w-full bg-slate-200 dark:bg-slate-700 rounded-full h-3 overflow-hidden">
                            <div class="bg-gradient-to-r {{ $kategoriColorWisuda }} h-3 rounded-full transition-all duration-500" style="width: {{ min($persentaseWisuda, 100) }}%"></div>
                        </div>
                    </div>

                    {{-- Per-question breakdown --}}
                    <div class="space-y-3">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 border-b border-slate-100 dark:border-slate-700 pb-2">
                            <i class="fa-solid fa-list-check mr-1"></i> Detail Per Indikator (No. 16 - 26)
                        </p>
                        @foreach($wisudaIds as $pId)
                            @php
                                $pertanyaanObj = $allPertanyaan->firstWhere('id', $pId);
                                if (!$pertanyaanObj) continue;
                                
                                $qJawaban = $allJawaban->where('pertanyaan_id', $pId)->whereNotNull('nilai_jawaban');
                                $qCount = $qJawaban->count();
                                $qSum = $qJawaban->sum('nilai_jawaban');
                                $qMax = $qCount * 5;
                                $qPct = $qMax > 0 ? ($qSum / $qMax) * 100 : 0;
                                
                                $teksQ = $pertanyaanObj->teks_pertanyaan;
                                if (preg_match('/^(.*?)(?:\s+-\s+Deskripsi:|\s+Deskripsi:|\n)(.*)$/isu', $teksQ, $mQ)) {
                                    $teksQ = trim($mQ[1]);
                                }
                                $teksQ = trim($teksQ);
                                if (empty($teksQ)) $teksQ = Str::limit($pertanyaanObj->teks_pertanyaan, 60);
                            @endphp
                            <div class="flex items-center gap-4">
                                <div class="w-6 h-6 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 flex items-center justify-center text-[10px] font-bold shrink-0">
                                    {{ $pertanyaanObj->urutan }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-slate-600 dark:text-slate-300 truncate" title="{{ $teksQ }}">{{ Str::limit($teksQ, 70) }}</p>
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <div class="w-32 bg-slate-200 dark:bg-slate-700 rounded-full h-2 overflow-hidden">
                                        <div class="bg-gradient-to-r {{ $kategoriColorWisuda }} h-2 rounded-full" style="width: {{ min($qPct, 100) }}%"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-500 w-14 text-right">{{ number_format($qPct, 1) }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div class="text-center p-10 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-200 dark:border-slate-700">
                <i class="fa-solid fa-graduation-cap text-4xl text-slate-300 dark:text-slate-600 mb-3 block"></i>
                <p class="text-slate-500 dark:text-slate-400 font-medium">Belum ada data evaluasi pelaksanaan wisuda. Data akan muncul setelah responden mengisi kuesioner.</p>
            </div>
        @endif
    </div>

    {{-- ===== TAB: DETAIL INDIVIDU ===== --}}
    <div x-cloak x-show="tab === 'individu'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="border border-slate-200 dark:border-slate-700/50 rounded-xl bg-white dark:bg-slate-800/40 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-950/20 dark:to-indigo-950/20 px-5 py-3 border-b border-blue-200 dark:border-blue-800/30">
            <h4 class="font-bold text-blue-800 dark:text-blue-300 text-sm flex items-center gap-2">
                <i class="fa-solid fa-users text-blue-600 dark:text-blue-400"></i>
                Detail Jawaban Per Responden (Evaluasi Tugas Akhir)
            </h4>
        </div>

        @include('jawaban._rekap_table')

    </div>
</div>
