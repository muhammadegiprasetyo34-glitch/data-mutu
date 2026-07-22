@extends('layouts.admin')

@section('title', 'Skala Likert - Evaluasi Umum | SIDAMU')
@section('page_title', 'Analisis Skala Likert (Umum)')

@section('content')
<div class="space-y-6">
    {{-- Header Panel --}}
    <div class="glass-panel rounded-2xl border border-gray-100 p-6 flex flex-col md:flex-row justify-between items-start md:items-center bg-white/70 backdrop-blur-md gap-4 shadow-sm">
        <div>
            <h3 class="text-xl font-extrabold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-chart-line text-indigo-600"></i>
                Analisis Kuesioner Evaluasi Umum
            </h3>
            <p class="text-sm text-gray-500 mt-1">Laporan rekapitulasi kepuasan responden kuesioner umum berbasis Skala Likert.</p>
        </div>
        <a href="{{ url('/analisis') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-semibold transition-all flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Menu
        </a>
    </div>

    @if(empty($ringkasan))
        {{-- Empty State --}}
        <div class="glass-panel rounded-2xl border border-gray-100 p-12 text-center bg-white/70 backdrop-blur-md shadow-sm">
            <div class="w-20 h-20 bg-indigo-50 text-indigo-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-4 animate-bounce">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <h4 class="text-lg font-bold text-gray-800">Belum Ada Data Jawaban</h4>
            <p class="text-gray-500 max-w-md mx-auto mt-2 text-sm">
                Kuesioner bertipe Evaluasi Umum belum diisi oleh responden atau belum ada jawaban berskala angka yang masuk.
            </p>
        </div>
    @else
        {{-- Metrik Utama Ringkasan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Persentase Kepuasan --}}
            <div class="glass-panel rounded-2xl border border-gray-100 p-6 bg-gradient-to-br from-indigo-500 to-blue-600 text-white shadow-md relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 opacity-10 text-9xl">
                    <i class="fa-solid fa-percent"></i>
                </div>
                <p class="text-indigo-100 text-xs font-bold uppercase tracking-wider">Persentase Kepuasan</p>
                <div class="flex items-baseline gap-2 mt-4">
                    <span class="text-5xl font-black">{{ $ringkasan->persentase }}%</span>
                </div>
                <div class="w-full bg-white/20 rounded-full h-2 mt-6">
                    <div class="bg-white h-2 rounded-full transition-all duration-500" style="width: {{ $ringkasan->persentase }}%"></div>
                </div>
                <p class="text-xs text-indigo-100 mt-3 flex items-center gap-1">
                    <i class="fa-solid fa-circle-info"></i> Skor Aktual: {{ $ringkasan->total_skor }} dari maks {{ $ringkasan->skor_maks }}
                </p>
            </div>

            {{-- Rata-Rata Skor --}}
            <div class="glass-panel rounded-2xl border border-gray-100 p-6 bg-white/80 backdrop-blur-md shadow-sm relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 opacity-5 text-8xl text-indigo-600">
                    <i class="fa-solid fa-star"></i>
                </div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Rata-Rata Skor Jawaban</p>
                <div class="flex items-baseline gap-2 mt-4">
                    <span class="text-5xl font-black text-gray-800">{{ $ringkasan->rata_rata }}</span>
                    <span class="text-gray-400 text-sm font-semibold">/ 5.0</span>
                </div>
                <div class="mt-6 flex items-center gap-1.5">
                    @php
                        $stars = round($ringkasan->rata_rata);
                    @endphp
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $stars)
                            <i class="fa-solid fa-star text-amber-400 text-lg"></i>
                        @else
                            <i class="fa-regular fa-star text-gray-300 text-lg"></i>
                        @endif
                    @endfor
                    <span class="text-xs font-bold text-indigo-600 ml-1 bg-indigo-50 px-2 py-0.5 rounded-full">
                        {{ $ringkasan->rata_rata >= 4.0 ? 'Sangat Baik' : ($ringkasan->rata_rata >= 3.0 ? 'Baik' : 'Cukup') }}
                    </span>
                </div>
                <p class="text-xs text-gray-500 mt-3">Rata-rata tertimbang seluruh butir instrumen.</p>
            </div>

            {{-- Total Partisipasi --}}
            <div class="glass-panel rounded-2xl border border-gray-100 p-6 bg-white/80 backdrop-blur-md shadow-sm relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 opacity-5 text-8xl text-indigo-600">
                    <i class="fa-solid fa-users"></i>
                </div>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-wider">Total Partisipasi Responden</p>
                <div class="flex items-baseline gap-2 mt-4">
                    <span class="text-5xl font-black text-gray-800">{{ number_format($ringkasan->total_responden) }}</span>
                    <span class="text-gray-400 text-sm font-semibold">Orang</span>
                </div>
                <div class="w-full bg-slate-100 rounded-full h-2 mt-6">
                    <div class="bg-indigo-500 h-2 rounded-full" style="width: 100%"></div>
                </div>
                <p class="text-xs text-gray-500 mt-3 flex items-center gap-1">
                    <i class="fa-solid fa-check-double text-emerald-500"></i> Terkumpul dari total {{ number_format($ringkasan->total_jawaban) }} butir jawaban.
                </p>
            </div>
        </div>

        {{-- Tabel Analisis Butir Pertanyaan --}}
        <div class="glass-panel rounded-2xl border border-gray-100 bg-white/80 backdrop-blur-md shadow-sm overflow-hidden mt-6">
            <div class="p-5 border-b border-gray-100 bg-slate-50/50 flex items-center justify-between">
                <h4 class="font-extrabold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-indigo-600"></i>
                    Detail Kepuasan Per Butir Pertanyaan
                </h4>
                <span class="text-xs font-bold bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full">
                    Total {{ $dataPertanyaan->count() }} Pertanyaan
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm whitespace-nowrap">
                    <thead>
                        <tr class="bg-slate-50 border-b border-gray-100 text-slate-500 font-bold">
                            <th class="p-4 w-12 text-center">No</th>
                            <th class="p-4">Pertanyaan & Kuesioner</th>
                            <th class="p-4 text-center">Responden</th>
                            <th class="p-4 text-center">Rata-Rata Skor</th>
                            <th class="p-4 text-center">Skor Maksimal</th>
                            <th class="p-4">Persentase & Visualisasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700 font-medium">
                        @foreach($dataPertanyaan->sortByDesc('rata_rata')->values() as $index => $item)
                            <tr class="hover:bg-indigo-50/30 transition-colors">
                                <td class="p-4 text-center text-slate-400 font-bold">{{ $index + 1 }}</td>
                                <td class="p-4 max-w-md">
                                    <p class="font-bold text-gray-800 leading-relaxed">{{ $item->teks }}</p>
                                    <span class="text-[11px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded mt-1.5 inline-block font-semibold">
                                        📁 Kuesioner: {{ $item->kuesioner }}
                                    </span>
                                </td>
                                <td class="p-4 text-center text-gray-600 font-semibold">{{ $item->total_respon }}</td>
                                <td class="p-4 text-center font-bold text-gray-800 text-base">
                                    {{ $item->rata_rata }}
                                    <span class="text-xs text-slate-400 font-normal">/{{ $item->skala_max }}</span>
                                </td>
                                <td class="p-4 text-center text-slate-500 font-semibold">{{ $item->skala_max }}</td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-24 bg-slate-100 rounded-full h-2">
                                            <div class="h-2 rounded-full transition-all duration-300 {{ $item->persentase >= 80 ? 'bg-emerald-500' : ($item->persentase >= 60 ? 'bg-indigo-500' : 'bg-amber-500') }}" 
                                                style="width: {{ $item->persentase }}%"></div>
                                        </div>
                                        <span class="font-black {{ $item->persentase >= 80 ? 'text-emerald-600' : ($item->persentase >= 60 ? 'text-indigo-600' : 'text-amber-600') }}">
                                            {{ $item->persentase }}%
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
