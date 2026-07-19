@extends('layouts.admin')

@section('title', 'Detail Kuesioner | SIDAMU')
@section('page_title', 'Detail & Hasil Kuesioner')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6 flex flex-wrap justify-between items-center gap-4">
        <a href="{{ route('kuesioner.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
        <a href="{{ route('kuesioner.export', $kuesioner->id) }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
            <i class="fa-solid fa-file-excel"></i> Download Laporan Excel
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Info Card -->
        <div class="md:col-span-2 glass-panel p-6">
            <h2 class="text-xl font-extrabold text-slate-800 mb-4">{{ $kuesioner->judul_kuesioner }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Periode Akademik</p>
                    <p class="text-sm font-medium text-slate-700">
                        {{ $kuesioner->periodeEvaluasi->nama_periode ?? '-' }} 
                        (Smt {{ $kuesioner->periodeEvaluasi->semester ?? '-' }} {{ $kuesioner->periodeEvaluasi->tahun_akademik ?? '-' }})
                    </p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Jenis Evaluasi</p>
                    <p class="text-sm font-medium text-slate-700">{{ $kuesioner->jenis_evaluasi }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Metode Hitung</p>
                    <span class="inline-flex px-2 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-md">
                        {{ $kuesioner->metode_hitung }}
                    </span>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Status</p>
                    @if($kuesioner->status == 'aktif')
                        <span class="text-green-600 font-bold text-sm"><i class="fa-solid fa-circle text-[8px] mr-1"></i> AKTIF</span>
                    @else
                        <span class="text-slate-400 font-bold text-sm"><i class="fa-solid fa-circle text-[8px] mr-1"></i> DRAFT</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stat Card -->
        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-2xl shadow-sm border border-blue-800 p-6 text-white flex flex-col justify-center items-center text-center">
            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center mb-3">
                <i class="fa-solid fa-users text-xl"></i>
            </div>
            <p class="text-sm font-medium text-blue-100 mb-1">Total Responden</p>
            <h3 class="text-4xl font-bold">{{ $totalResponden }}</h3>
            <p class="text-xs text-blue-200 mt-2">Orang yang telah mengisi</p>
        </div>
    </div>

    <!-- Pertanyaan List -->
    <div class="glass-panel overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50">
            <h3 class="text-lg font-extrabold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-list-ol text-slate-400"></i> Daftar Pertanyaan Kuesioner ({{ $pertanyaan->count() }})
            </h3>
        </div>
        <div class="p-0">
            @if($pertanyaan->count() > 0)
                <ul class="divide-y divide-slate-100">
                    @foreach($pertanyaan as $idx => $p)
                        <li class="p-5 table-row transition-colors">
                            <div class="flex items-start gap-4">
                                <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ $idx + 1 }}
                                </div>
                                <div class="flex-1">
                                    <div class="text-sm font-medium text-slate-800 mb-2">
                                        @php
                                            $teks = e($p->teks_pertanyaan);
                                            $teks = preg_replace('/([a-z0-9])(Deskripsi:|Keterangan:)/i', '$1 <br> $2', $teks);
                                            $teks = preg_replace('/(Deskripsi:|Keterangan:)\s*/i', '<span class="font-bold text-slate-600 text-[12px] block mt-1"><i class="fa-solid fa-circle-info mr-1 opacity-70"></i> $1</span><span class="text-slate-500 text-[12px] font-normal block leading-relaxed">', $teks, -1, $count);
                                            if ($count > 0) {
                                                $teks .= '</span>';
                                            }
                                        @endphp
                                        {!! nl2br($teks) !!}
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-slate-100 text-slate-600">
                                            <i class="fa-solid fa-tags text-slate-400"></i> Tipe: {{ ucfirst($p->tipe_pertanyaan) }}
                                        </span>
                                        @if($p->tipe_pertanyaan === 'likert')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-600">
                                                <i class="fa-solid fa-ruler-horizontal text-indigo-400"></i> Skala Maks: {{ $p->skala_max }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="p-10 text-center text-slate-500">
                    <i class="fa-regular fa-folder-open text-4xl mb-3 text-slate-300"></i>
                    <p>Kuesioner ini belum memiliki pertanyaan.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
