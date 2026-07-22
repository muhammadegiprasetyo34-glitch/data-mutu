@extends('layouts.admin')

@section('title', 'SAW - Kinerja Karyawan | SIDAMU')
@section('page_title', 'Simple Additive Weighting (SAW)')

@section('content')

{{-- Header Info Kuesioner --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-sm text-slate-500 mt-1">
            Metode perankingan kinerja Tenaga Kependidikan berdasarkan penilaian responden.
        </p>
        @if($kuesionerInfo)
            <span class="inline-flex items-center gap-1.5 mt-2 text-xs font-semibold bg-amber-100 text-amber-700 px-3 py-1 rounded-full border border-amber-200">
                <i class="fa-solid fa-file-lines"></i>
                {{ $kuesionerInfo->judul_kuesioner }}
            </span>
        @endif
    </div>
    <a href="{{ url('/analisis') }}"
       class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-800 bg-white border border-slate-200 px-4 py-2 rounded-xl transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

@if($ranking->isEmpty())
    {{-- Empty State --}}
    <div class="glass-panel rounded-2xl border border-slate-100 p-16 text-center">
        <div class="w-16 h-16 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-chart-column text-3xl text-amber-300"></i>
        </div>
        <p class="text-slate-600 font-semibold mb-1">Belum Ada Data SAW</p>
        <p class="text-sm text-slate-400">Pastikan sudah ada kuesioner <strong>Kinerja Karyawan</strong> dengan metode <strong>SAW</strong> dan sudah ada jawaban responden.</p>
    </div>

@else

{{-- ── LANGKAH 1: Matriks Keputusan ── --}}
<div class="glass-panel rounded-2xl border border-slate-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center gap-3">
        <div class="w-8 h-8 bg-slate-200 text-slate-600 rounded-xl flex items-center justify-center font-bold text-sm">1</div>
        <div>
            <h3 class="text-sm font-bold text-slate-800">Matriks Keputusan (X)</h3>
            <p class="text-xs text-slate-400">Nilai mentah jawaban tiap responden per kriteria</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left whitespace-nowrap">
            <thead class="bg-amber-50 text-amber-800 text-xs font-bold uppercase tracking-wider border-b border-amber-100">
                <tr>
                    <th class="px-4 py-3 w-8">No</th>
                    <th class="px-4 py-3 min-w-[180px]">Responden (Alternatif)</th>
                    @foreach($kriteria as $i => $k)
                        <th class="px-3 py-3 text-center whitespace-nowrap" title="{{ $k->teks_pertanyaan }}">
                            C{{ $i + 1 }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($normalisasi as $idx => $row)
                <tr class="hover:bg-amber-50/30 transition-colors">
                    <td class="px-4 py-3 text-xs text-slate-400 font-bold">{{ $idx + 1 }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-700">{{ $row['nama'] }}</td>
                    @foreach($row['skor_asli'] as $skor)
                        <td class="px-3 py-3 text-center font-mono text-slate-700">{{ $skor }}</td>
                    @endforeach
                </tr>
                @endforeach
                {{-- Baris Max --}}
                <tr class="bg-amber-100/60 border-t-2 border-amber-200">
                    <td colspan="2" class="px-4 py-3 text-xs font-bold text-amber-700 uppercase">Max per Kriteria</td>
                    @foreach($maxRow as $max)
                        <td class="px-3 py-3 text-center font-bold font-mono text-amber-700">{{ $max }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>
    </div>
    {{-- Legenda Kriteria --}}
    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/40">
        <p class="text-xs font-bold text-slate-500 mb-2 uppercase tracking-wider">Keterangan Kriteria:</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
            @foreach($kriteria as $i => $k)
                <div class="flex gap-2 text-xs text-slate-600">
                    <span class="font-bold text-amber-600 shrink-0">C{{ $i + 1 }}:</span>
                    <span class="leading-snug">{{ Str::limit($k->teks_pertanyaan, 70) }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ── LANGKAH 2: Normalisasi ── --}}
<div class="glass-panel rounded-2xl border border-slate-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center gap-3">
        <div class="w-8 h-8 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center font-bold text-sm">2</div>
        <div>
            <h3 class="text-sm font-bold text-slate-800">Matriks Normalisasi (R)</h3>
            <p class="text-xs text-slate-400">
                Rumus benefit: <span class="font-mono bg-blue-50 text-blue-700 px-1.5 py-0.5 rounded">R<sub>ij</sub> = X<sub>ij</sub> / max(X<sub>*j</sub>)</span>
                &nbsp;·&nbsp; Bobot seragam: <span class="font-mono bg-blue-50 text-blue-700 px-1.5 py-0.5 rounded">W<sub>j</sub> = 1/{{ $kriteria->count() }} = {{ $bobot }}</span>
            </p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left whitespace-nowrap">
            <thead class="bg-blue-50 text-blue-800 text-xs font-bold uppercase tracking-wider border-b border-blue-100">
                <tr>
                    <th class="px-4 py-3 w-8">No</th>
                    <th class="px-4 py-3 min-w-[180px]">Responden (Alternatif)</th>
                    @foreach($kriteria as $i => $k)
                        <th class="px-3 py-3 text-center">R<sub>{{ $i+1 }}</sub></th>
                    @endforeach
                    <th class="px-4 py-3 text-center bg-blue-100/80">V<sub>i</sub></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($normalisasi as $idx => $row)
                <tr class="hover:bg-blue-50/30 transition-colors">
                    <td class="px-4 py-3 text-xs text-slate-400 font-bold">{{ $idx + 1 }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-700">{{ $row['nama'] }}</td>
                    @foreach($row['skor_norm'] as $norm)
                        <td class="px-3 py-3 text-center font-mono text-slate-600 text-xs">{{ number_format($norm, 4) }}</td>
                    @endforeach
                    <td class="px-4 py-3 text-center font-bold font-mono text-blue-700 bg-blue-50/50">
                        {{ number_format($row['vi'], 4) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ── LANGKAH 3: Ranking Akhir ── --}}
<div class="glass-panel rounded-2xl border border-slate-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center gap-3">
        <div class="w-8 h-8 bg-emerald-100 text-emerald-700 rounded-xl flex items-center justify-center font-bold text-sm">3</div>
        <div>
            <h3 class="text-sm font-bold text-slate-800">Hasil Perankingan (V<sub>i</sub>)</h3>
            <p class="text-xs text-slate-400">Diurutkan dari nilai preferensi tertinggi ke terendah</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left whitespace-nowrap">
            <thead class="bg-emerald-50 text-emerald-800 text-xs font-bold uppercase tracking-wider border-b border-emerald-100">
                <tr>
                    <th class="px-4 py-3 text-center w-20">Peringkat</th>
                    <th class="px-4 py-3">Nama Karyawan</th>
                    <th class="px-4 py-3 text-center">Nilai Preferensi (V<sub>i</sub>)</th>
                    <th class="px-4 py-3 text-center">Visualisasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($ranking as $idx => $r)
                @php
                    $badgeClass = match($idx) {
                        0 => 'bg-yellow-100 text-yellow-700 border-yellow-300',
                        1 => 'bg-slate-100 text-slate-600 border-slate-200',
                        2 => 'bg-orange-100 text-orange-600 border-orange-200',
                        default => 'bg-white text-slate-400 border-slate-100',
                    };
                    $pct = $ranking->first()['vi'] > 0
                        ? round(($r['vi'] / $ranking->first()['vi']) * 100, 1)
                        : 0;
                @endphp
                <tr class="hover:bg-emerald-50/30 transition-colors">
                    <td class="px-4 py-4 text-center">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                            @if($idx === 0)<i class="fa-solid fa-trophy text-[10px]"></i>@endif
                            #{{ $idx + 1 }}
                        </span>
                    </td>
                    <td class="px-4 py-4 font-semibold text-slate-800">{{ $r['nama'] }}</td>
                    <td class="px-4 py-4 text-center font-mono font-bold text-emerald-700 text-base">
                        {{ number_format($r['vi'], 4) }}
                    </td>
                    <td class="px-4 py-4 min-w-[160px]">
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-emerald-600"
                                     style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="text-xs font-bold text-slate-500 w-10 text-right">{{ $pct }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ── Chart Bar ── --}}
<div class="glass-panel rounded-2xl border border-slate-100 p-6">
    <h3 class="text-sm font-bold text-slate-800 mb-1">
        <i class="fa-solid fa-chart-column text-amber-500 mr-2"></i>
        Grafik Nilai Preferensi (V<sub>i</sub>)
    </h3>
    <p class="text-xs text-slate-400 mb-5">Perbandingan nilai akhir SAW seluruh karyawan</p>
    <div class="relative h-72">
        <canvas id="chartSAW"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartSAW'), {
    type: 'bar',
    data: {
        labels: [@foreach($ranking as $r)"{{ $r['nama'] }}",@endforeach],
        datasets: [{
            label: 'Nilai Preferensi Vi',
            data:  [@foreach($ranking as $r){{ $r['vi'] }},@endforeach],
            backgroundColor: (ctx) => {
                const colors = ['rgba(234,179,8,0.85)', 'rgba(100,116,139,0.75)', 'rgba(234,88,12,0.75)'];
                return colors[ctx.dataIndex] ?? 'rgba(16,185,129,0.7)';
            },
            borderRadius: 8,
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: false,
        scales: {
            y: { min: 0, max: 1, ticks: { color: '#94a3b8' },
                 title: { display: true, text: 'Nilai Preferensi (0–1)', font: { weight: '600' } } },
            x: { ticks: { color: '#64748b' } }
        },
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => ` Vi = ${ctx.parsed.y.toFixed(4)}`
                }
            }
        }
    }
});
</script>

{{-- ── PANDUAN INTERPRETASI HASIL ── --}}
<div class="mt-8">

    {{-- Judul Panduan --}}
    <div class="flex items-center gap-3 mb-5">
        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-md shadow-indigo-200">
            <i class="fa-solid fa-book-open text-white text-sm"></i>
        </div>
        <div>
            <h2 class="text-base font-bold text-slate-800">Panduan Interpretasi Hasil</h2>
            <p class="text-xs text-slate-400">Penjelasan metode Simple Additive Weighting (SAW) dan cara membaca hasil analisis</p>
        </div>
    </div>

    {{-- Grid 2 kolom: Teori & Tahapan --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">

        {{-- Kartu: Tentang Metode SAW --}}
        <div class="bg-white rounded-2xl border border-indigo-100 overflow-hidden shadow-sm">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-5 py-4">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-lightbulb"></i>
                    Apa itu Metode SAW?
                </h3>
            </div>
            <div class="p-5 space-y-3 text-sm text-slate-600 leading-relaxed">
                <p>
                    <strong class="text-indigo-700">Simple Additive Weighting (SAW)</strong> adalah metode pengambilan keputusan
                    multi-kriteria yang digunakan untuk menentukan peringkat alternatif berdasarkan jumlah
                    tertimbang dari nilai-nilai kriteria yang telah dinormalisasi.
                </p>
                <p>
                    Dalam konteks ini, setiap <strong>Tenaga Kependidikan</strong> berperan sebagai
                    <em>alternatif</em>, dan setiap <strong>pertanyaan kuesioner</strong> berperan sebagai
                    <em>kriteria penilaian</em>.
                </p>
                <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4 mt-2">
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-2">Asumsi Metode</p>
                    <ul class="space-y-1.5 text-xs text-indigo-800">
                        <li class="flex gap-2"><i class="fa-solid fa-check text-indigo-500 mt-0.5 shrink-0"></i>Semua kriteria bersifat <strong>benefit</strong> (semakin tinggi semakin baik)</li>
                        <li class="flex gap-2"><i class="fa-solid fa-check text-indigo-500 mt-0.5 shrink-0"></i>Bobot setiap kriteria diasumsikan <strong>seragam / sama rata</strong></li>
                        <li class="flex gap-2"><i class="fa-solid fa-check text-indigo-500 mt-0.5 shrink-0"></i>Skala penilaian menggunakan Likert <strong>1–5</strong></li>
                        <li class="flex gap-2"><i class="fa-solid fa-check text-indigo-500 mt-0.5 shrink-0"></i>Nilai preferensi V<sub>i</sub> berada dalam rentang <strong>0–1</strong></li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Kartu: Tahapan Normalisasi SAW --}}
        <div class="bg-white rounded-2xl border border-amber-100 overflow-hidden shadow-sm">
            <div class="bg-gradient-to-r from-amber-500 to-orange-500 px-5 py-4">
                <h3 class="text-sm font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-list-ol"></i>
                    Tahapan Normalisasi SAW
                </h3>
            </div>
            <div class="p-5 space-y-4">

                {{-- Tahap 1 --}}
                <div class="flex gap-3">
                    <div class="w-7 h-7 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">1</div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">Bangun Matriks Keputusan (X)</p>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                            Kumpulkan nilai jawaban tiap responden (alternatif) untuk setiap pertanyaan (kriteria).
                            Hasilnya adalah matriks <em>m × n</em> di mana <em>m</em> = jumlah responden dan
                            <em>n</em> = jumlah pertanyaan.
                        </p>
                        <div class="mt-2 font-mono text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-600 inline-block">
                            X[i][j] = nilai jawaban responden-i pada kriteria-j
                        </div>
                    </div>
                </div>

                {{-- Tahap 2 --}}
                <div class="flex gap-3">
                    <div class="w-7 h-7 bg-amber-100 text-amber-700 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">2</div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">Tentukan Max per Kriteria</p>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                            Untuk setiap kolom kriteria, cari nilai tertinggi dari semua alternatif.
                            Nilai ini menjadi <em>pembagi normalisasi</em>.
                        </p>
                        <div class="mt-2 font-mono text-xs bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 text-amber-700 inline-block">
                            max<sub>j</sub> = max(X[1][j], X[2][j], ..., X[m][j])
                        </div>
                    </div>
                </div>

                {{-- Tahap 3 --}}
                <div class="flex gap-3">
                    <div class="w-7 h-7 bg-blue-100 text-blue-700 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">3</div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">Normalisasi Matriks (R)</p>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                            Bagi setiap nilai dengan nilai maksimum kolomnya. Karena semua kriteria bersifat
                            <em>benefit</em>, nilai yang lebih besar lebih disukai.
                        </p>
                        <div class="mt-2 font-mono text-xs bg-blue-50 border border-blue-200 rounded-lg px-3 py-2 text-blue-700 inline-block">
                            R[i][j] = X[i][j] / max<sub>j</sub> &nbsp;→&nbsp; R ∈ [0, 1]
                        </div>
                    </div>
                </div>

                {{-- Tahap 4 --}}
                <div class="flex gap-3">
                    <div class="w-7 h-7 bg-purple-100 text-purple-700 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">4</div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">Tentukan Bobot (W)</p>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                            Bobot setiap kriteria diasumsikan <strong>sama rata</strong>. Dengan
                            <strong>{{ $kriteria->count() }} kriteria</strong>, setiap kriteria mendapat bobot:
                        </p>
                        <div class="mt-2 font-mono text-xs bg-purple-50 border border-purple-200 rounded-lg px-3 py-2 text-purple-700 inline-block">
                            W<sub>j</sub> = 1 / {{ $kriteria->count() }} = <strong>{{ $bobot }}</strong> &nbsp;(tiap kriteria)
                        </div>
                    </div>
                </div>

                {{-- Tahap 5 --}}
                <div class="flex gap-3">
                    <div class="w-7 h-7 bg-emerald-100 text-emerald-700 rounded-lg flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">5</div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">Hitung Nilai Preferensi (V<sub>i</sub>)</p>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                            Jumlahkan hasil perkalian bobot dengan nilai normalisasi tiap kriteria.
                            Semakin besar V<sub>i</sub>, semakin tinggi peringkat alternatif tersebut.
                        </p>
                        <div class="mt-2 font-mono text-xs bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-2 text-emerald-700 inline-block">
                            V<sub>i</sub> = Σ (W<sub>j</sub> × R[i][j])
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>{{-- end grid --}}

    {{-- Tabel Interpretasi Nilai Vi --}}
    <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm mb-6">
        <div class="bg-gradient-to-r from-emerald-500 to-teal-500 px-5 py-4">
            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-table-cells-large"></i>
                Tabel Interpretasi Nilai Preferensi (V<sub>i</sub>)
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                        <th class="px-5 py-3 text-center w-44">Rentang Nilai V<sub>i</sub></th>
                        <th class="px-5 py-3">Kategori Kinerja</th>
                        <th class="px-5 py-3">Keterangan</th>
                        <th class="px-5 py-3 text-center">Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <tr class="hover:bg-emerald-50/30">
                        <td class="px-5 py-4 text-center">
                            <span class="font-mono font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-200">0.85 – 1.00</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1.5 font-bold text-emerald-700">
                                <i class="fa-solid fa-trophy text-yellow-500"></i> Sangat Baik
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-500 text-xs leading-relaxed">
                            Kinerja sangat memuaskan. Responden menilai hampir sempurna di semua kriteria penilaian.
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="text-xs bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-full font-semibold border border-emerald-200">Pertahankan</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-blue-50/30">
                        <td class="px-5 py-4 text-center">
                            <span class="font-mono font-bold text-blue-700 bg-blue-50 px-3 py-1 rounded-lg border border-blue-200">0.70 – 0.84</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1.5 font-bold text-blue-700">
                                <i class="fa-solid fa-thumbs-up"></i> Baik
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-500 text-xs leading-relaxed">
                            Kinerja baik secara keseluruhan. Masih ada beberapa kriteria yang dapat ditingkatkan.
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="text-xs bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full font-semibold border border-blue-200">Tingkatkan</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-yellow-50/30">
                        <td class="px-5 py-4 text-center">
                            <span class="font-mono font-bold text-yellow-700 bg-yellow-50 px-3 py-1 rounded-lg border border-yellow-200">0.55 – 0.69</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1.5 font-bold text-yellow-700">
                                <i class="fa-solid fa-minus-circle"></i> Cukup
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-500 text-xs leading-relaxed">
                            Kinerja cukup, namun terdapat kesenjangan yang perlu mendapat perhatian dari manajemen.
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="text-xs bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-full font-semibold border border-yellow-200">Evaluasi</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-orange-50/30">
                        <td class="px-5 py-4 text-center">
                            <span class="font-mono font-bold text-orange-700 bg-orange-50 px-3 py-1 rounded-lg border border-orange-200">0.40 – 0.54</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1.5 font-bold text-orange-700">
                                <i class="fa-solid fa-triangle-exclamation"></i> Kurang
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-500 text-xs leading-relaxed">
                            Kinerja di bawah rata-rata. Diperlukan pembinaan dan pendampingan secara terstruktur.
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="text-xs bg-orange-100 text-orange-700 px-2.5 py-1 rounded-full font-semibold border border-orange-200">Pembinaan</span>
                        </td>
                    </tr>
                    <tr class="hover:bg-red-50/30">
                        <td class="px-5 py-4 text-center">
                            <span class="font-mono font-bold text-red-700 bg-red-50 px-3 py-1 rounded-lg border border-red-200">0.00 – 0.39</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1.5 font-bold text-red-700">
                                <i class="fa-solid fa-circle-xmark"></i> Sangat Kurang
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-500 text-xs leading-relaxed">
                            Kinerja sangat rendah. Memerlukan intervensi khusus dan rencana perbaikan segera.
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="text-xs bg-red-100 text-red-700 px-2.5 py-1 rounded-full font-semibold border border-red-200">Intervensi</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Contoh Perhitungan Manual --}}
    <div class="bg-white rounded-2xl border border-purple-100 overflow-hidden shadow-sm">
        <div class="bg-gradient-to-r from-purple-600 to-indigo-600 px-5 py-4">
            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-calculator"></i>
                Contoh Perhitungan Manual
            </h3>
            <p class="text-xs text-purple-200 mt-0.5">Ilustrasi langkah-langkah SAW dengan data contoh (3 alternatif, 2 kriteria)</p>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                {{-- Contoh: Matriks X --}}
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                        <span class="w-5 h-5 bg-slate-200 text-slate-600 rounded font-bold text-[10px] flex items-center justify-center">1</span>
                        Matriks X (Asli)
                    </p>
                    <div class="overflow-hidden rounded-xl border border-slate-200 text-xs">
                        <table class="w-full text-center whitespace-nowrap">
                            <thead class="bg-slate-100 text-slate-600 font-bold">
                                <tr><th class="py-2 px-3">Alt.</th><th class="py-2 px-3">C1</th><th class="py-2 px-3">C2</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-mono">
                                <tr><td class="py-2 px-3 font-semibold text-slate-600">A1</td><td class="py-2 px-3">4</td><td class="py-2 px-3">5</td></tr>
                                <tr><td class="py-2 px-3 font-semibold text-slate-600">A2</td><td class="py-2 px-3">5</td><td class="py-2 px-3">3</td></tr>
                                <tr><td class="py-2 px-3 font-semibold text-slate-600">A3</td><td class="py-2 px-3">3</td><td class="py-2 px-3">4</td></tr>
                                <tr class="bg-amber-50 text-amber-700 font-bold"><td class="py-2 px-3">Max</td><td class="py-2 px-3">5</td><td class="py-2 px-3">5</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Contoh: Matriks R --}}
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                        <span class="w-5 h-5 bg-blue-100 text-blue-700 rounded font-bold text-[10px] flex items-center justify-center">3</span>
                        Normalisasi R = X / Max
                    </p>
                    <div class="overflow-hidden rounded-xl border border-blue-100 text-xs">
                        <table class="w-full text-center whitespace-nowrap">
                            <thead class="bg-blue-50 text-blue-700 font-bold">
                                <tr><th class="py-2 px-3">Alt.</th><th class="py-2 px-3">R1</th><th class="py-2 px-3">R2</th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-mono">
                                <tr><td class="py-2 px-3 font-semibold text-slate-600">A1</td><td class="py-2 px-3">4/5 = 0.8</td><td class="py-2 px-3">5/5 = 1.0</td></tr>
                                <tr><td class="py-2 px-3 font-semibold text-slate-600">A2</td><td class="py-2 px-3">5/5 = 1.0</td><td class="py-2 px-3">3/5 = 0.6</td></tr>
                                <tr><td class="py-2 px-3 font-semibold text-slate-600">A3</td><td class="py-2 px-3">3/5 = 0.6</td><td class="py-2 px-3">4/5 = 0.8</td></tr>
                                <tr class="bg-purple-50 text-purple-700 font-bold"><td class="py-2 px-3" colspan="3">W = 1/2 = 0.5</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Contoh: Hasil Vi --}}
                <div>
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                        <span class="w-5 h-5 bg-emerald-100 text-emerald-700 rounded font-bold text-[10px] flex items-center justify-center">5</span>
                        Nilai V<sub>i</sub> = Σ(W × R)
                    </p>
                    <div class="overflow-hidden rounded-xl border border-emerald-100 text-xs">
                        <table class="w-full text-center whitespace-nowrap">
                            <thead class="bg-emerald-50 text-emerald-700 font-bold">
                                <tr><th class="py-2 px-3">Alt.</th><th class="py-2 px-3">Perhitungan</th><th class="py-2 px-3">V<sub>i</sub></th></tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                                <tr>
                                    <td class="py-2 px-2 font-semibold text-slate-600">A1</td>
                                    <td class="py-2 px-2 text-slate-500">0.5×0.8 + 0.5×1.0</td>
                                    <td class="py-2 px-2 font-bold text-emerald-700">0.9000</td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-2 font-semibold text-slate-600">A2</td>
                                    <td class="py-2 px-2 text-slate-500">0.5×1.0 + 0.5×0.6</td>
                                    <td class="py-2 px-2 font-bold text-emerald-700">0.8000</td>
                                </tr>
                                <tr>
                                    <td class="py-2 px-2 font-semibold text-slate-600">A3</td>
                                    <td class="py-2 px-2 text-slate-500">0.5×0.6 + 0.5×0.8</td>
                                    <td class="py-2 px-2 font-bold text-emerald-700">0.7000</td>
                                </tr>
                                <tr class="bg-yellow-50">
                                    <td colspan="3" class="py-2 px-2 font-bold text-yellow-700">
                                        <i class="fa-solid fa-trophy text-[10px]"></i> Peringkat: A1 > A2 > A3
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            {{-- Catatan penting --}}
            <div class="mt-5 bg-slate-50 border border-slate-200 rounded-xl p-4">
                <p class="text-xs font-bold text-slate-600 mb-2 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-info text-slate-400"></i>
                    Catatan Penting dalam Membaca Hasil
                </p>
                <ul class="space-y-1.5 text-xs text-slate-500 leading-relaxed">
                    <li class="flex gap-2"><i class="fa-solid fa-chevron-right text-slate-300 mt-0.5 shrink-0 text-[10px]"></i>
                        Nilai V<sub>i</sub> = 1.0000 berarti alternatif tersebut mendapat nilai maksimum di <strong>semua kriteria</strong>.
                    </li>
                    <li class="flex gap-2"><i class="fa-solid fa-chevron-right text-slate-300 mt-0.5 shrink-0 text-[10px]"></i>
                        Perbedaan kecil antar V<sub>i</sub> (misal 0.8500 vs 0.8300) bisa sangat berarti — peringkat tetap dilihat dari urutan nilai, bukan dari selisihnya.
                    </li>
                    <li class="flex gap-2"><i class="fa-solid fa-chevron-right text-slate-300 mt-0.5 shrink-0 text-[10px]"></i>
                        Hasil perankingan SAW bergantung pada <strong>jumlah responden</strong>. Semakin banyak responden, semakin representatif hasilnya.
                    </li>
                    <li class="flex gap-2"><i class="fa-solid fa-chevron-right text-slate-300 mt-0.5 shrink-0 text-[10px]"></i>
                        Sistem menggunakan <strong>bobot seragam</strong> (semua kriteria dianggap sama penting). Untuk bobot yang berbeda per kriteria, diperlukan penetapan bobot secara eksplisit oleh pimpinan LPM.
                    </li>
                </ul>
            </div>
        </div>
    </div>

</div>{{-- end panduan --}}

@endif
@endsection
