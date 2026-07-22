@extends('layouts.admin')

@section('title', 'CSI - PMB & PKKMB | SIDAMU')
@section('page_title', 'Customer Satisfaction Index (CSI)')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-slate-500">
        Analisis tingkat kepuasan mahasiswa terhadap layanan PMB & PKKMB menggunakan metode Customer Satisfaction Index.
    </p>
    <a href="{{ url('/analisis') }}"
       class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-800 bg-white border border-slate-200 px-4 py-2 rounded-xl transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

@if($hasil->isEmpty())
    <div class="glass-panel rounded-2xl border border-slate-100 p-16 text-center">
        <div class="w-16 h-16 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-chart-pie text-3xl text-emerald-300"></i>
        </div>
        <p class="text-slate-600 font-semibold mb-1">Belum Ada Data CSI</p>
        <p class="text-sm text-slate-400">Pastikan sudah ada kuesioner <strong>PMB & PKKMB</strong> dengan metode <strong>CSI</strong> dan sudah ada jawaban responden.</p>
    </div>

@else

{{-- ── Ringkasan CSI ── --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <div class="glass-panel p-5 border border-slate-100 rounded-2xl">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Kuesioner</p>
        <p class="text-3xl font-extrabold text-slate-800">{{ $hasil->count() }}</p>
        <p class="text-xs text-slate-400 mt-1">PMB & PKKMB</p>
    </div>
    <div class="glass-panel p-5 border border-slate-100 rounded-2xl">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Rata-rata CSI</p>
        <p class="text-3xl font-extrabold text-emerald-600">{{ $avgCsi }}%</p>
        <p class="text-xs text-slate-400 mt-1">Dari seluruh kuesioner</p>
    </div>
    <div class="glass-panel p-5 border border-slate-100 rounded-2xl">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Rumus CSI</p>
        <p class="text-xs font-mono text-slate-600 mt-2 leading-relaxed">
            CSI = (ΣSkor / (n × p × 5)) × 100%<br>
            <span class="text-slate-400">n=responden, p=pertanyaan</span>
        </p>
    </div>
</div>

{{-- ── Tabel Detail per Kuesioner ── --}}
<div class="glass-panel rounded-2xl border border-slate-100 overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60">
        <h3 class="text-sm font-bold text-slate-800">
            <i class="fa-solid fa-table text-emerald-500 mr-2"></i>
            Detail Perhitungan CSI per Kuesioner
        </h3>
        <p class="text-xs text-slate-400 mt-0.5">Rumus: CSI = (Total Skor / (n × p × 5)) × 100%</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left whitespace-nowrap">
            <thead class="bg-emerald-50 text-emerald-800 text-xs font-bold uppercase tracking-wider border-b border-emerald-100">
                <tr>
                    <th class="px-4 py-3">Judul Kuesioner</th>
                    <th class="px-4 py-3 text-center">Tahun</th>
                    <th class="px-4 py-3 text-center">Responden (n)</th>
                    <th class="px-4 py-3 text-center">Pertanyaan (p)</th>
                    <th class="px-4 py-3 text-center">Total Skor</th>
                    <th class="px-4 py-3 text-center">Pembagi (n×p×5)</th>
                    <th class="px-4 py-3 text-center">CSI (%)</th>
                    <th class="px-4 py-3 text-center">Kategori</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($hasil as $h)
                @php
                    $kategoriColor = match($h['kategori']) {
                        'Sangat Puas' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        'Puas'        => 'bg-blue-100 text-blue-700 border-blue-200',
                        'Cukup Puas' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                        'Kurang Puas'=> 'bg-orange-100 text-orange-700 border-orange-200',
                        default       => 'bg-red-100 text-red-700 border-red-200',
                    };
                @endphp
                <tr class="hover:bg-emerald-50/30 transition-colors">
                    <td class="px-4 py-4 font-semibold text-slate-800 max-w-[220px]">
                        <p class="truncate">{{ $h['judul'] }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $h['periode'] }}</p>
                    </td>
                    <td class="px-4 py-4 text-center text-slate-600">{{ $h['tahun'] }}</td>
                    <td class="px-4 py-4 text-center font-mono font-bold text-slate-700">{{ $h['total_responden'] }}</td>
                    <td class="px-4 py-4 text-center font-mono font-bold text-slate-700">{{ $h['total_pertanyaan'] }}</td>
                    <td class="px-4 py-4 text-center font-mono text-slate-600">{{ $h['total_nilai'] }}</td>
                    <td class="px-4 py-4 text-center font-mono text-slate-500">{{ $h['pembagi'] }}</td>
                    <td class="px-4 py-4 text-center">
                        <span class="text-lg font-extrabold text-emerald-700">{{ $h['csi'] }}%</span>
                        <div class="w-full bg-slate-100 rounded-full h-1.5 mt-1.5 overflow-hidden">
                            <div class="h-full bg-emerald-400 rounded-full" style="width: {{ min($h['csi'], 100) }}%"></div>
                        </div>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $kategoriColor }}">
                            {{ $h['kategori'] }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
            {{-- Baris rata-rata --}}
            <tfoot>
                <tr class="bg-emerald-100/50 border-t-2 border-emerald-200">
                    <td colspan="6" class="px-4 py-3 text-sm font-bold text-emerald-700 uppercase tracking-wide">Rata-rata CSI Keseluruhan</td>
                    <td class="px-4 py-3 text-center text-xl font-extrabold text-emerald-700">{{ $avgCsi }}%</td>
                    <td class="px-4 py-3 text-center">
                        @php
                            $katAvg = $avgCsi >= 81 ? 'Sangat Puas'
                                   : ($avgCsi >= 66 ? 'Puas'
                                   : ($avgCsi >= 51 ? 'Cukup Puas'
                                   : ($avgCsi >= 35 ? 'Kurang Puas' : 'Tidak Puas')));
                            $katColor = match($katAvg) {
                                'Sangat Puas' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'Puas'        => 'bg-blue-100 text-blue-700 border-blue-200',
                                'Cukup Puas'  => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                'Kurang Puas' => 'bg-orange-100 text-orange-700 border-orange-200',
                                default       => 'bg-red-100 text-red-700 border-red-200',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $katColor }}">
                            {{ $katAvg }}
                        </span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

{{-- ── Chart CSI ── --}}
<div class="glass-panel rounded-2xl border border-slate-100 p-6">
    <h3 class="text-sm font-bold text-slate-800 mb-1">
        <i class="fa-solid fa-chart-bar text-emerald-500 mr-2"></i>
        Grafik CSI per Kuesioner
    </h3>
    <p class="text-xs text-slate-400 mb-5">Perbandingan nilai CSI antar kuesioner PMB & PKKMB</p>
    <div class="relative h-72">
        <canvas id="csiChart"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('csiChart'), {
    type: 'bar',
    data: {
        labels: [@foreach($hasil as $h)"{{ Str::limit($h['judul'], 30) }} ({{ $h['tahun'] }})",@endforeach],
        datasets: [{
            label: 'CSI (%)',
            data:  [@foreach($hasil as $h){{ $h['csi'] }},@endforeach],
            backgroundColor: 'rgba(16, 185, 129, 0.8)',
            borderColor:     'rgb(5, 150, 105)',
            borderRadius: 8,
            borderWidth: 0,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: false,
        scales: {
            y: {
                min: 0, max: 100,
                ticks: { color: '#94a3b8', callback: v => v + '%' },
                title: { display: true, text: 'Indeks CSI (%)', font: { weight: '600' } }
            },
            x: { ticks: { color: '#64748b' } }
        },
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: { label: ctx => ` CSI: ${ctx.parsed.y}%` }
            }
        }
    }
});
</script>

@endif
@endsection
