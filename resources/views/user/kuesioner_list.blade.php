@extends('layouts.user')

@section('title', 'Kuesioner Aktif | SIDAMU')
@section('page_title', 'Daftar Kuesioner')

@section('content')
@php
    $total    = $belumIsi + $sudahIsi;
    $pct      = $total > 0 ? round(($sudahIsi / $total) * 100) : 0;

    $gradients = [
        'PMB'              => ['from' => '#3b82f6', 'to' => '#6366f1', 'icon' => 'fa-user-graduate'],
        'PKKMB'            => ['from' => '#8b5cf6', 'to' => '#ec4899', 'icon' => 'fa-people-group'],
        'Tugas Akhir'      => ['from' => '#f59e0b', 'to' => '#ef4444', 'icon' => 'fa-scroll'],
        'Kinerja Karyawan' => ['from' => '#10b981', 'to' => '#0891b2', 'icon' => 'fa-briefcase'],
    ];
@endphp

{{-- ════════════════════════════════════════════════════
     HERO SECTION WITH GLASSMORPHISM BACKGROUND
════════════════════════════════════════════════════ --}}
<div class="relative rounded-3xl overflow-hidden mb-8 fade-in-up" style="min-height: 200px;">

    {{-- Gradient background --}}
    <div class="absolute inset-0 rounded-3xl" style="background: linear-gradient(135deg, #0f766e 0%, #0891b2 50%, #7c3aed 100%);"></div>

    {{-- Decorative circles (Non-animated, no heavy blur filters) --}}
    <div class="absolute top-0 right-0 w-72 h-72 rounded-full opacity-20 pointer-events-none"
         style="background: radial-gradient(circle, #5eead4, transparent);"></div>
    <div class="absolute bottom-0 left-0 w-56 h-56 rounded-full opacity-10 pointer-events-none"
         style="background: radial-gradient(circle, #818cf8, transparent);"></div>

    {{-- Content --}}
    <div class="relative z-10 p-8 md:p-10 flex flex-col md:flex-row md:items-center gap-6">

        <div class="flex-1">
            <div class="inline-flex items-center gap-2 mb-3 px-3 py-1.5 rounded-full text-xs font-bold text-white"
                 style="background: rgba(255,255,255,0.15); backdrop-filter: blur(8px); border: 1px solid rgba(255,255,255,0.2);">
                <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                Evaluasi Mutu Aktif
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-white mb-2">Daftar Kuesioner</h1>
            <p class="text-white/70 text-sm leading-relaxed max-w-lg">
                Isi semua kuesioner yang tersedia untuk Anda. Setiap responden <strong class="text-white">hanya dapat mengisi satu kali</strong> per kuesioner.
            </p>
        </div>

        {{-- Stats glass cards --}}
        <div class="flex gap-3 shrink-0">
            <div class="text-center px-5 py-4 rounded-2xl text-white"
                 style="background: rgba(255,255,255,0.15); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.2);">
                <p class="text-3xl font-extrabold">{{ $belumIsi }}</p>
                <p class="text-[11px] text-white/70 font-semibold mt-0.5">Belum Diisi</p>
            </div>
            <div class="text-center px-5 py-4 rounded-2xl text-white"
                 style="background: rgba(255,255,255,0.15); backdrop-filter: blur(12px); border: 1px solid rgba(255,255,255,0.2);">
                <p class="text-3xl font-extrabold text-emerald-300">{{ $sudahIsi }}</p>
                <p class="text-[11px] text-white/70 font-semibold mt-0.5">Selesai</p>
            </div>
        </div>
    </div>

    {{-- Progress bar at bottom --}}
    <div class="relative z-10 px-8 pb-6">
        <div class="flex justify-between text-xs text-white/60 mb-1.5">
            <span>Progress Pengisian</span>
            <span class="font-bold text-white">{{ $pct }}%</span>
        </div>
        <div class="w-full h-2 rounded-full" style="background: rgba(255,255,255,0.2);">
            <div class="h-2 rounded-full transition-all duration-1000"
                 style="width: {{ $pct }}%; background: linear-gradient(90deg, #34d399, #22d3ee);"></div>
        </div>
    </div>
</div>

{{-- ════════════════════════════════════════════════════
     KUESIONER CARDS (GLASSMORPHISM)
════════════════════════════════════════════════════ --}}

@if($kuesioner->isEmpty())
    {{-- Empty State --}}
    <div class="relative  glass-panel  rounded-3xl overflow-hidden p-16 text-center fade-in-up border border-slate-100  -sm">
        <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-5"
             style="background: rgba(148,163,184,0.15);">
            <i class="fa-solid fa-box-open text-4xl text-slate-300"></i>
        </div>
        <h3 class="text-xl font-bold text-slate-700 mb-2">Belum Ada Kuesioner</h3>
        <p class="text-slate-500 text-sm">Tidak ada kuesioner aktif yang ditugaskan untuk Anda saat ini.</p>
    </div>

@else

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 fade-in-up delay-100">
        @foreach($kuesioner as $idx => $k)
        @php
            $sudah = $k->is_filled ?? false;
            $grad  = $gradients[$k->jenis_evaluasi] ?? ['from' => '#64748b', 'to' => '#334155', 'icon' => 'fa-clipboard'];
        @endphp

        <div class="group relative rounded-3xl overflow-hidden flex flex-col transition-all duration-500
                    {{ $sudah ? '' : 'hover:-translate-y-2 hover:shadow-2xl' }} fade-in-up"
             style="animation-delay: {{ $idx * 80 }}ms;
                    background: {{ $sudah ? '#f0fdf4' : '#ffffff' }};
                    border: 1px solid {{ $sudah ? '#a7f3d0' : '#f1f5f9' }};
                    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">

            {{-- Gradient top strip --}}
            <div class="h-1.5 w-full shrink-0"
                 style="background: {{ $sudah ? 'linear-gradient(90deg,#34d399,#22d3ee)' : 'linear-gradient(90deg,'.$grad['from'].','.$grad['to'].')' }};"></div>

            {{-- Card glow on hover (only for unfilled) --}}
            @if(!$sudah)
            <div class="absolute inset-0 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"
                 style="background: linear-gradient(135deg, {{ $grad['from'] }}08, {{ $grad['to'] }}12);"></div>
            @endif

            {{-- DONE badge --}}
            @if($sudah)
            <div class="absolute top-5 right-5 z-20">
                <span class="inline-flex items-center gap-1.5 text-[10px] font-bold px-2.5 py-1 rounded-full text-white shadow-lg"
                      style="background: linear-gradient(135deg, #10b981, #059669);">
                    <i class="fa-solid fa-check"></i> Sudah Diisi
                </span>
            </div>
            @endif

            <div class="p-6 flex-1">
                {{-- Icon circle with gradient --}}
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-5 shadow-lg transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3"
                     style="background: {{ $sudah ? 'linear-gradient(135deg,#34d399,#059669)' : 'linear-gradient(135deg,'.$grad['from'].','.$grad['to'].')' }};">
                    <i class="fa-solid {{ $sudah ? 'fa-clipboard-check' : $grad['icon'] }} text-white text-xl"></i>
                </div>

                {{-- Jenis badge --}}
                <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest px-2.5 py-1 rounded-full mb-3"
                      style="background: {{ $grad['from'] }}18; color: {{ $grad['from'] }};">
                    {{ $k->jenis_evaluasi }}
                </span>

                {{-- Title --}}
                <h3 class="text-base font-bold text-slate-800 leading-snug mb-4 line-clamp-2">
                    {{ $k->judul_kuesioner }}
                </h3>

                {{-- Meta info --}}
                <div class="space-y-2 mb-4">
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <div class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0"
                             style="background: {{ $grad['from'] }}15;">
                            <i class="fa-solid fa-calculator text-[10px]" style="color: {{ $grad['from'] }};"></i>
                        </div>
                        <span class="font-medium">{{ $k->metode_hitung }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <div class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0"
                             style="background: {{ $grad['from'] }}15;">
                            <i class="fa-regular fa-calendar text-[10px]" style="color: {{ $grad['from'] }};"></i>
                        </div>
                        <span class="font-medium">{{ $k->periodeEvaluasi->nama_periode ?? 'Tanpa Periode' }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <div class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0"
                             style="background: {{ $grad['from'] }}15;">
                            <i class="fa-solid fa-list-ol text-[10px]" style="color: {{ $grad['from'] }};"></i>
                        </div>
                        <span class="font-medium">{{ $k->pertanyaan->count() }} Pertanyaan</span>
                    </div>

                    {{-- Tampilkan nama karyawan yang dinilai (Kinerja Karyawan) --}}
                    @if(isset($k->assigned_responden) && $k->jenis_evaluasi === 'Kinerja Karyawan' && !$k->karyawan_id)
                    <div class="flex items-center gap-2 text-xs mt-1 bg-emerald-50/50 p-2 rounded-xl border border-emerald-100/50">
                        <div class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0 bg-emerald-100">
                            <i class="fa-solid fa-user text-[10px] text-emerald-600"></i>
                        </div>
                        <span class="font-bold text-emerald-700">
                            Menilai: {{ $k->assigned_responden->nama_karyawan ?: $k->assigned_responden->nama_lengkap }}
                            @if($k->assigned_responden->unit_kerja)
                                <span class="font-normal text-emerald-600/80">({{ $k->assigned_responden->unit_kerja }})</span>
                            @endif
                        </span>
                    </div>
                    @elseif($k->karyawan)
                    <div class="flex items-center gap-2 text-xs mt-1">
                        <div class="w-6 h-6 rounded-lg flex items-center justify-center shrink-0 bg-emerald-100">
                            <i class="fa-solid fa-user text-[10px] text-emerald-600"></i>
                        </div>
                        <span class="font-bold text-emerald-700">
                            Menilai: {{ $k->karyawan->nama_karyawan ?: $k->karyawan->nama_lengkap }}
                            @if($k->karyawan->unit_kerja)
                                <span class="font-normal text-slate-400">({{ $k->karyawan->unit_kerja }})</span>
                            @endif
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- CTA / Done Button --}}
            <div class="px-6 pb-6">
                @if($sudah)
                    <div class="w-full py-3 rounded-2xl flex items-center justify-center gap-2 text-sm font-bold text-emerald-700 cursor-not-allowed"
                         style="background: rgba(52,211,153,0.15); border: 1.5px solid rgba(52,211,153,0.3);">
                        <i class="fa-solid fa-circle-check text-emerald-500"></i>
                        Telah Selesai Diisi
                    </div>
                    <p class="text-center text-[10px] text-slate-400 mt-2">
                        <i class="fa-solid fa-lock text-[9px] mr-0.5"></i> Semua karyawan terdaftar telah dinilai
                    </p>
                @else
                    @php
                        $tombolText = 'Mulai Mengisi';
                    @endphp
                    <a href="{{ route('user.kuesioner.isi', ['id' => $k->id, 'r' => $k->current_responden_id ?? '']) }}"
                       class="group/btn relative w-full py-3 rounded-2xl flex items-center justify-center gap-2 text-sm font-bold text-white transition-all duration-300 overflow-hidden shadow-lg"
                       style="background: linear-gradient(135deg, {{ $grad['from'] }}, {{ $grad['to'] }}); box-shadow: 0 4px 15px {{ $grad['from'] }}40;">
                        {{-- Shine effect on hover --}}
                        <div class="absolute inset-0 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"
                             style="background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent);"></div>
                        <span class="relative">{{ $tombolText }}</span>
                        <i class="fa-solid fa-arrow-right text-xs relative group-hover/btn:translate-x-1 transition-transform"></i>
                    </a>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- All done state --}}
    @if($belumIsi === 0 && $sudahIsi > 0)
    <div class="mt-8 p-6 rounded-3xl text-center fade-in-up delay-200 bg-emerald-50 border border-emerald-100 shadow-sm">
        <div class="w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3"
             style="background: linear-gradient(135deg, #10b981, #059669);">
            <i class="fa-solid fa-trophy text-white text-xl"></i>
        </div>
        <h3 class="text-base font-bold text-emerald-800 mb-1">🎉 Semua Kuesioner Selesai!</h3>
        <p class="text-sm text-emerald-700">Terima kasih atas partisipasi Anda. Jawaban Anda sangat berarti untuk peningkatan mutu layanan kampus.</p>
    </div>
    @endif

@endif

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

@endsection
