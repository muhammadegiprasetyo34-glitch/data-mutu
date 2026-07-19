@extends('layouts.admin')

@section('title', 'Data Jawaban | SIDAMU')
@section('page_title', 'Data Jawaban Kuesioner')

@section('content')

{{-- ===== HEADER STATS ===== --}}
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">
            Menampilkan <span class="font-bold text-slate-800 dark:text-slate-200">{{ $kuesionerDenganJawaban->total() }}</span> kuesioner memiliki jawaban ·
            <span class="font-bold text-blue-600 dark:text-blue-400">{{ number_format($totalJawaban) }}</span> total jawaban masuk
        </p>
    </div>
    @if($totalJawaban > 0)
    <form action="{{ route('jawaban.destroy-all') }}" method="POST"
          onsubmit="return confirm('PERINGATAN: Hapus SEMUA data jawaban secara permanen? Aksi ini tidak dapat dibatalkan.');">
        @csrf @method('DELETE')
        <button type="submit"
            class="bg-red-500 hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-750 text-white px-4 py-2 rounded-xl text-sm font-semibold shadow-sm shadow-red-200 dark:shadow-none transition-all flex items-center gap-2">
            <i class="fa-solid fa-trash-can"></i> Hapus Semua Data
        </button>
    </form>
    @endif
</div>

{{-- ===== ACCORDION PER KUESIONER ===== --}}
<div class="w-full space-y-4">
@forelse($kuesionerDenganJawaban as $k)

@php
    // Kelompokkan jawaban per responden
    $jawabanPerResponden = $k->jawabanKuesioner->groupBy('responden_id');
    $jumlahResponden     = $jawabanPerResponden->count();
    $jumlahJawaban       = $k->total_jawaban;

    $jenisBadgeColor = match($k->jenis_evaluasi) {
        'PMB & PKKMB'      => 'bg-cyan-100 text-cyan-700 border-cyan-200 dark:bg-cyan-950/30 dark:text-cyan-400 dark:border-cyan-800/30',
        'Tugas Akhir'      => 'bg-purple-100 text-purple-700 border-purple-200 dark:bg-purple-950/30 dark:text-purple-400 dark:border-purple-800/30',
        'Kinerja Karyawan' => 'bg-emerald-100 text-emerald-700 border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-800/30',
        default            => 'bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-800/40 dark:text-slate-400 dark:border-slate-700/50',
    };
    $metodeBadgeColor = match(true) {
        str_contains($k->metode_hitung, 'CSI')   => 'bg-orange-100 text-orange-700 dark:bg-orange-950/30 dark:text-orange-400',
        str_contains($k->metode_hitung, 'SAW')   => 'bg-amber-100 text-amber-700 dark:bg-amber-950/30 dark:text-amber-400',
        str_contains($k->metode_hitung, 'Likert')=> 'bg-blue-100 text-blue-700 dark:bg-blue-950/30 dark:text-blue-400',
        default                                   => 'bg-slate-100 text-slate-600 dark:bg-slate-800/40 dark:text-slate-400',
    };
    // Nomor baris berdasarkan halaman
    $rowNum = ($kuesionerDenganJawaban->currentPage() - 1) * $kuesionerDenganJawaban->perPage() + $loop->iteration;

    // Hitung Skor Akhir jika metode adalah Likert atau CSI
    $scoreHtml = '';
    if (str_contains($k->metode_hitung, 'Likert') || str_contains($k->metode_hitung, 'CSI')) {
        $likertQuestions = $k->jawabanKuesioner->pluck('pertanyaan')->unique('id')->where('tipe_pertanyaan', '!=', 'teks');
        if ($likertQuestions->count() > 0) {
            $totalNilai = 0;
            $totalNilaiMaks = 0;
            foreach ($likertQuestions as $p) {
                $qAnswers = $k->jawabanKuesioner->where('pertanyaan_id', $p->id)->whereNotNull('nilai_jawaban')->where('nilai_jawaban', '>', 0);
                $jmlJawaban = $qAnswers->count();
                $maxSkala = $p->skala_max ?? 5;
                $totalNilai += $qAnswers->sum('nilai_jawaban');
                $totalNilaiMaks += ($jmlJawaban * $maxSkala);
            }
            
            if ($totalNilaiMaks > 0) {
                $persentase = ($totalNilai / $totalNilaiMaks) * 100;
                $kategori = ''; $color = '';
                
                if (str_contains($k->metode_hitung, 'CSI')) {
                    if ($persentase >= 81) { $kategori = 'Sangat Memuaskan'; $color = 'text-emerald-700 bg-emerald-50 border-emerald-200 dark:text-emerald-300 dark:bg-emerald-950/40 dark:border-emerald-800/50'; }
                    elseif ($persentase >= 66) { $kategori = 'Memuaskan'; $color = 'text-blue-700 bg-blue-50 border-blue-200 dark:text-blue-300 dark:bg-blue-950/40 dark:border-blue-800/50'; }
                    elseif ($persentase >= 51) { $kategori = 'Cukup Memuaskan'; $color = 'text-amber-700 bg-amber-50 border-amber-200 dark:text-amber-300 dark:bg-amber-950/40 dark:border-amber-800/50'; }
                    elseif ($persentase >= 35) { $kategori = 'Kurang Memuaskan'; $color = 'text-orange-700 bg-orange-50 border-orange-200 dark:text-orange-300 dark:bg-orange-950/40 dark:border-orange-800/50'; }
                    else { $kategori = 'Tidak Memuaskan'; $color = 'text-red-700 bg-red-50 border-red-200 dark:text-red-300 dark:bg-red-950/40 dark:border-red-800/50'; }
                } else {
                    if ($persentase >= 84.04) { $kategori = 'Sangat Baik'; $color = 'text-emerald-700 bg-emerald-50 border-emerald-200 dark:text-emerald-300 dark:bg-emerald-950/40 dark:border-emerald-800/50'; }
                    elseif ($persentase >= 68.03) { $kategori = 'Baik'; $color = 'text-blue-700 bg-blue-50 border-blue-200 dark:text-blue-300 dark:bg-blue-950/40 dark:border-blue-800/50'; }
                    elseif ($persentase >= 52.02) { $kategori = 'Netral'; $color = 'text-amber-700 bg-amber-50 border-amber-200 dark:text-amber-300 dark:bg-amber-950/40 dark:border-amber-800/50'; }
                    elseif ($persentase >= 36.01) { $kategori = 'Kurang Baik'; $color = 'text-orange-700 bg-orange-50 border-orange-200 dark:text-orange-300 dark:bg-orange-950/40 dark:border-orange-800/50'; }
                    else { $kategori = 'Sangat Tidak Baik'; $color = 'text-red-700 bg-red-50 border-red-200 dark:text-red-300 dark:bg-red-950/40 dark:border-red-800/50'; }
                }
                
                $scoreHtml = '<div class="hidden sm:flex flex-col items-center px-3 py-1.5 rounded-xl border ' . $color . '"><span class="text-lg font-extrabold">' . number_format($persentase, 2) . '%</span><span class="text-[9px] font-semibold uppercase tracking-wide truncate max-w-[100px] text-center">' . $kategori . '</span></div>';
            }
        }
    } elseif (str_contains($k->metode_hitung, 'SAW')) {
        $scoreHtml = '<div class="hidden sm:flex flex-col items-center px-3 py-1.5 rounded-xl border text-purple-700 bg-purple-50 border-purple-200 dark:text-purple-300 dark:bg-purple-950/40 dark:border-purple-800/50"><span class="text-lg font-extrabold"><i class="fa-solid fa-ranking-star"></i></span><span class="text-[9px] font-semibold uppercase tracking-wide">Peringkat</span></div>';
    }
@endphp

<div class="glass-panel rounded-2xl border border-gray-100 dark:border-slate-700/50 overflow-hidden group shadow-sm w-full">

    {{-- ── Kuesioner Header (klik untuk expand) ── --}}
    <div onclick="toggleAccordion('acc-{{ $k->id }}')"
        class="cursor-pointer w-full flex items-center justify-between p-5 text-left hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition-colors">

        <div class="flex items-center gap-4 min-w-0">
            {{-- Nomor --}}
            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-950/40 dark:text-blue-400 text-sm font-extrabold flex items-center justify-center flex-shrink-0">
                {{ $rowNum }}
            </div>

            {{-- Info Kuesioner --}}
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="text-sm font-extrabold text-slate-800 dark:text-slate-200 truncate">
                        {{ $k->judul_kuesioner }}
                    </span>
                    @if($k->karyawan)
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200 dark:bg-emerald-950/30 dark:text-emerald-400 dark:border-emerald-800/30 flex-shrink-0">
                            <i class="fa-solid fa-user text-[9px]"></i>
                            {{ $k->karyawan->nama_karyawan ?: $k->karyawan->nama_lengkap }}
                        </span>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $jenisBadgeColor }}">
                        {{ $k->jenis_evaluasi }}
                    </span>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $metodeBadgeColor }}">
                        {{ $k->metode_hitung }}
                    </span>
                    <span class="text-[10px] text-slate-400 dark:text-slate-500 font-medium">
                        <i class="fa-regular fa-calendar mr-1"></i>
                        {{ $k->periodeEvaluasi->nama_periode ?? '-' }}
                        {{ $k->periodeEvaluasi->tahun_akademik ?? '' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Stats + Toggle icon --}}
        <div class="flex items-center gap-4 flex-shrink-0 ml-4">
            {!! $scoreHtml !!}
            {{-- Stat: Responden --}}
            <div class="hidden sm:flex flex-col items-center px-3 py-1.5 bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 rounded-xl border border-blue-100 dark:border-blue-900/30">
                <span class="text-lg font-extrabold">{{ $jumlahResponden }}</span>
                <span class="text-[9px] text-blue-500 dark:text-blue-450 font-semibold uppercase tracking-wide">Responden</span>
            </div>
            {{-- Stat: Jawaban --}}
            <div class="hidden sm:flex flex-col items-center px-3 py-1.5 bg-slate-50 text-slate-700 dark:bg-slate-800/40 dark:text-slate-300 rounded-xl border border-slate-100 dark:border-slate-700/50">
                <span class="text-lg font-extrabold">{{ $jumlahJawaban }}</span>
                <span class="text-[9px] text-slate-500 dark:text-slate-450 font-semibold uppercase tracking-wide">Jawaban</span>
            </div>

            {{-- Hapus per kuesioner --}}
            <form action="{{ route('jawaban.destroy-by-kuesioner', $k->id) }}" method="POST" class="inline"
                  onsubmit="event.stopPropagation(); return confirm('Hapus semua jawaban untuk kuesioner ini?');">
                @csrf @method('DELETE')
                <button type="submit"
                    class="text-red-400 hover:text-red-650 dark:text-red-400 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-950/30 p-1.5 rounded-lg transition-colors"
                    title="Hapus jawaban kuesioner ini">
                    <i class="fa-solid fa-trash-can text-xs"></i>
                </button>
            </form>

            {{-- Chevron --}}
            <div id="chevron-{{ $k->id }}" class="text-slate-400 dark:text-slate-500 transition-transform duration-300">
                <i class="fa-solid fa-chevron-down text-sm"></i>
            </div>
        </div>
    </div>

    {{-- ── Accordion Content ── --}}
    <div id="acc-{{ $k->id }}" class="hidden border-t border-slate-100 dark:border-slate-700/50">

        {{-- Sub-header --}}
        <div class="px-5 py-3 bg-slate-50/50 dark:bg-slate-800/30 flex items-center justify-between border-b border-slate-100 dark:border-slate-700/50">
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400">
                <i class="fa-solid fa-users mr-1 text-blue-400 dark:text-blue-500"></i>
                {{ $jumlahResponden }} responden telah mengisi kuesioner ini
            </p>
            <a href="{{ route('kuesioner.show', $k->id) }}"
               class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1">
                <i class="fa-solid fa-chart-pie text-xs"></i> Lihat Analisis
            </a>
        </div>

        @if(str_contains($k->jenis_evaluasi, 'Kinerja') || str_contains($k->judul_kuesioner, 'Kinerja'))
            @include('jawaban._rekap_kinerja', ['kuesioner' => $k])
        @elseif(str_contains($k->jenis_evaluasi, 'PMB') || str_contains($k->judul_kuesioner, 'PMB') || str_contains($k->judul_kuesioner, 'PKKMB'))
            @include('jawaban._rekap_pmb', ['kuesioner' => $k, 'jawabanPerResponden' => $jawabanPerResponden])
        @elseif(str_contains($k->jenis_evaluasi, 'Tugas Akhir') || str_contains($k->judul_kuesioner, 'Tugas Akhir'))
            @include('jawaban._rekap_ta', ['kuesioner' => $k, 'jawabanPerResponden' => $jawabanPerResponden])
        @else
            @include('jawaban._rekap_umum', ['kuesioner' => $k, 'jawabanPerResponden' => $jawabanPerResponden])
        @endif
    </div>
</div>

@empty
<div class="glass-panel rounded-2xl border border-gray-100 dark:border-slate-700/50 p-16 text-center shadow-sm w-full">
    <i class="fa-solid fa-inbox text-5xl text-slate-200 dark:text-slate-700 mb-4 block"></i>
    <h3 class="text-lg font-bold text-slate-500 dark:text-slate-400 mb-1">Belum Ada Jawaban</h3>
    <p class="text-sm text-slate-400 dark:text-slate-500 font-medium">Belum ada responden yang mengisi kuesioner apapun.</p>
</div>
@endforelse
</div>

@if($kuesionerDenganJawaban->hasPages())
<div class="mt-6 flex items-center justify-between">
    <p class="text-xs text-slate-500 dark:text-slate-450 font-medium">
        Menampilkan <span class="font-bold text-slate-700 dark:text-slate-300">{{ $kuesionerDenganJawaban->firstItem() }}&ndash;{{ $kuesionerDenganJawaban->lastItem() }}</span>
        dari <span class="font-bold text-slate-700 dark:text-slate-300">{{ $kuesionerDenganJawaban->total() }}</span> kuesioner
    </p>
    {{ $kuesionerDenganJawaban->withQueryString()->links() }}
</div>
@endif

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function toggleAccordion(id) {
    const content  = document.getElementById(id);
    const kuesionerId = id.replace('acc-', '');
    const chevron  = document.getElementById('chevron-' + kuesionerId);

    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        if (chevron) chevron.style.transform = 'rotate(180deg)';
    } else {
        content.classList.add('hidden');
        if (chevron) chevron.style.transform = 'rotate(0deg)';
    }
}

function toggleDetail(id) {
    const row = document.getElementById(id);
    if (!row) return;
    row.classList.toggle('hidden');
}
</script>

@endsection
