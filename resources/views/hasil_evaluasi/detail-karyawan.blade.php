@extends('layouts.admin')

@section('title', 'Daftar Karyawan Dievaluasi | SIDAMU')
@section('page_title', 'Daftar Karyawan Dievaluasi')

@section('content')

<div class="mb-6">
    <a href="{{ route('hasil-evaluasi.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-purple-600 font-semibold transition-colors">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Hasil Evaluasi
    </a>
</div>

<div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-200 mb-8 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-purple-50 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>
    
    <div class="relative z-10 flex flex-col md:flex-row gap-8 items-start md:items-center justify-between">
        <div class="flex-1">
            <div class="flex items-center gap-3 mb-2">
                <span class="px-3 py-1 bg-purple-100 text-purple-700 text-xs font-bold rounded-lg uppercase tracking-wider">
                    {{ $kuesioner->jenis_evaluasi }}
                </span>
                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-lg uppercase tracking-wider">
                    {{ $kuesioner->metode_hitung }}
                </span>
            </div>
            <h2 class="text-2xl font-black text-slate-800 mb-2">{{ $kuesioner->judul_kuesioner }}</h2>
            <p class="text-slate-500 text-sm">Pilih karyawan di bawah ini untuk mencetak laporan PDF evaluasi kinerjanya secara spesifik.</p>
        </div>
        
        <div class="flex flex-col gap-3 shrink-0">
            <div class="flex items-center gap-3 px-5 py-3 bg-slate-50 rounded-2xl border border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-white shadow-sm flex items-center justify-center text-slate-400">
                    <i class="fa-solid fa-users text-lg"></i>
                </div>
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Karyawan</p>
                    <p class="text-xl font-black text-slate-800">{{ count($sawData) }} <span class="text-sm font-medium text-slate-500">Orang</span></p>
                </div>
            </div>
            
            <a href="{{ route('hasil-evaluasi.cetak-semua-tendik', $hasilEvaluasi->id) }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold px-5 py-2.5 rounded-xl transition-all shadow-sm hover:-translate-y-0.5 w-full">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Cetak Rekap Ranking</span>
            </a>
        </div>
    </div>
</div>

<div class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm">
    <table class="w-full text-left" style="border-collapse: separate; border-spacing: 0;">
        <thead>
            <tr class="bg-slate-50 border-b border-slate-200">
                <th class="px-6 py-4 w-16 text-center text-xs uppercase tracking-widest text-slate-400 font-bold">Rank</th>
                <th class="px-6 py-4 text-xs uppercase tracking-widest text-slate-400 font-bold">Nama Karyawan</th>
                <th class="px-6 py-4 text-center text-xs uppercase tracking-widest text-slate-400 font-bold">Total Responden</th>
                <th class="px-6 py-4 text-center text-xs uppercase tracking-widest text-slate-400 font-bold">Nilai Akhir (Vi)</th>
                <th class="px-6 py-4 text-center text-xs uppercase tracking-widest text-slate-400 font-bold w-32">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sawData as $karyawanId => $data)
            @php
                $vi = $data['totalWeighted'];
                $viColor = $vi >= 0.8 ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : ($vi >= 0.6 ? 'text-amber-700 bg-amber-50 border-amber-200' : 'text-red-700 bg-red-50 border-red-200');
                $rankIcon = match($data['rank']) {
                    1 => '<i class="fa-solid fa-medal text-yellow-500 text-lg drop-shadow-sm"></i>',
                    2 => '<i class="fa-solid fa-medal text-slate-400 text-lg drop-shadow-sm"></i>',
                    3 => '<i class="fa-solid fa-medal text-amber-700 text-lg drop-shadow-sm"></i>',
                    default => '<span class="text-slate-500 font-bold text-base">'.$data['rank'].'</span>'
                };
            @endphp
            <tr class="border-b border-slate-100 transition-colors hover:bg-slate-50 group">
                <td class="px-6 py-4 text-center">
                    {!! $rankIcon !!}
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <span class="font-bold text-slate-700 uppercase">{{ $data['nama'] }}</span>
                    </div>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-600 bg-white border border-slate-200 px-3 py-1 rounded-lg">
                        <i class="fa-regular fa-user text-blue-400 text-xs"></i> {{ $data['penilaiCount'] }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <span class="inline-flex px-3 py-1.5 rounded-xl border font-black text-sm {{ $viColor }}">
                        {{ number_format($vi, 4) }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('hasil-evaluasi.cetak-tendik', ['id' => $kuesioner->id, 'karyawan_id' => $karyawanId]) }}" 
                       target="_blank"
                       class="inline-flex items-center gap-2 bg-white border border-slate-300 hover:border-emerald-400 hover:bg-emerald-50 text-slate-600 hover:text-emerald-700 text-xs font-bold px-4 py-2 rounded-xl shadow-sm transition-all group/btn"
                       title="Cetak PDF">
                        <i class="fa-solid fa-print group-hover/btn:scale-110 transition-transform"></i>
                        Cetak
                    </a>
                    <a href="{{ route('hasil-evaluasi.preview-kirim', [$hasilEvaluasi->id, $karyawanId]) }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white rounded-lg text-xs font-semibold transition-colors group/btn"
                       title="Review & Kirim">
                        <i class="fa-solid fa-paper-plane group-hover/btn:scale-110 transition-transform"></i>
                        Kirim
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                    Tidak ada data karyawan yang dievaluasi pada kuesioner ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
