@extends('layouts.admin')

@section('title', 'Hasil Evaluasi Mutu | SIDAMU')
@section('page_title', 'Laporan Hasil Evaluasi')

@section('content')

{{-- ══════════════════════════════════════════
     SUMMARY CARDS
══════════════════════════════════════════ --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8 animate-fade-up">

    {{-- Total Laporan --}}
    <div class="relative rounded-[2rem] p-6 text-white overflow-hidden shadow-xl shadow-purple-500/20"
         style="background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%);">
        <div class="absolute -top-6 -right-6 w-28 h-28 rounded-full bg-white/10 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-20 h-20 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="flex items-start justify-between mb-4">
            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                <i class="fa-solid fa-chart-pie text-xl"></i>
            </div>
            <span class="text-[10px] font-bold bg-white/20 px-3 py-1 rounded-full uppercase tracking-wider">Total</span>
        </div>
        <p class="text-5xl font-extrabold tracking-tight">{{ $hasilEvaluasi->total() }}</p>
        <p class="text-sm font-medium opacity-80 mt-2">Laporan Evaluasi</p>
    </div>

    {{-- Total Responden --}}
    <div class="relative rounded-[2rem] p-6 overflow-hidden border shadow-sm animate-fade-up delay-100"
         style="background: rgba(255,255,255,0.65); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-color: rgba(255,255,255,0.7);">
        <div class="dark-card" style="display:none;background:rgba(69, 69, 70, 0.6);"></div>
        <div class="flex items-start justify-between mb-4">
            <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600">
                <i class="fa-regular fa-user text-xl"></i>
            </div>
            <span class="text-[10px] font-bold bg-slate-100 text-slate-500 px-3 py-1 rounded-full uppercase tracking-wider">Responden</span>
        </div>
        <p class="text-5xl font-extrabold text-slate-800 tracking-tight">{{ number_format($totalResponden) }}</p>
        <p class="text-sm font-medium text-slate-500 mt-2">Total Partisipan</p>
    </div>

    {{-- Rata-rata CSI --}}
    <div class="relative rounded-[2rem] p-6 overflow-hidden border shadow-sm animate-fade-up delay-200"
         style="background: rgba(255,255,255,0.65); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-color: rgba(255,255,255,0.7);">
        <div class="flex items-start justify-between mb-4">
            <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600">
                <i class="fa-solid fa-star-half-stroke text-xl"></i>
            </div>
            <span class="text-[10px] font-bold bg-slate-100 text-slate-500 px-3 py-1 rounded-full uppercase tracking-wider">Avg CSI</span>
        </div>
        <p class="text-5xl font-extrabold text-slate-800 tracking-tight">
            {{ $avgCsi ? number_format($avgCsi, 2) . '%' : '—' }}
        </p>
        <p class="text-sm font-medium text-slate-500 mt-2">Rata-rata Indeks Kepuasan</p>
    </div>

</div>

{{-- ══════════════════════════════════════════
     TABLE CARD
══════════════════════════════════════════ --}}
<div class="animate-fade-up delay-100 rounded-[2rem] overflow-hidden border shadow-md"
     style="background: rgba(255,255,255,0.75); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-color: rgba(255,255,255,0.8);">

    {{-- Table Topbar --}}
    <div class="px-6 py-5 flex flex-col sm:flex-row sm:items-center gap-4 border-b"
         style="border-color: rgba(255,255,255,0.5); background: rgba(255,255,255,0.3);">
        <div class="flex items-center gap-3 flex-1">
            <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 shrink-0">
                <i class="fa-solid fa-chart-line text-sm"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-800">Riwayat Hasil Evaluasi</h3>
                <p class="text-xs text-slate-500">Daftar seluruh laporan evaluasi mutu yang telah dihitung</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            @if(Auth::user()->role && in_array(Auth::user()->role->name, ['admin', 'superadmin']))
            <a href="{{ route('hasil-evaluasi.create') }}"
               class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-bold px-5 py-2.5 rounded-2xl transition-all shadow-lg shadow-purple-500/25 hover:-translate-y-0.5">
                <i class="fa-solid fa-calculator"></i>
                <span class="hidden sm:inline">Hitung Hasil Baru</span>
            </a>
            @endif
            <a href="{{ route('hasil-evaluasi.cetak') }}" target="_blank"
               class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold px-5 py-2.5 rounded-2xl transition-all hover:-translate-y-0.5">
                <i class="fa-solid fa-print"></i>
                <span class="hidden sm:inline">Cetak PDF</span>
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('hasil-evaluasi.index') }}"
          class="px-6 py-3.5 flex flex-wrap items-center gap-3 border-b"
          style="border-color: rgba(203,213,225,0.3); background: rgba(248,250,252,0.5);">
        <div class="relative">
            <select name="periode_id"
                class="text-sm bg-white border border-slate-200 text-slate-700 rounded-xl px-3 py-2.5 pr-8 focus:outline-none focus:ring-2 focus:ring-purple-300 appearance-none font-medium shadow-sm">
                <option value="">Semua Periode</option>
                @foreach($listPeriode as $p)
                    <option value="{{ $p->id }}" {{ request('periode_id') == $p->id ? 'selected' : '' }}>
                        {{ $p->nama_periode }}
                    </option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-slate-400">
                <i class="fa-solid fa-chevron-down text-[10px]"></i>
            </div>
        </div>
        <div class="relative">
            <select name="jenis_evaluasi"
                class="text-sm bg-white border border-slate-200 text-slate-700 rounded-xl px-3 py-2.5 pr-8 focus:outline-none focus:ring-2 focus:ring-purple-300 appearance-none font-medium shadow-sm">
                <option value="">Semua Jenis</option>
                @foreach($listJenis as $j)
                    <option value="{{ $j }}" {{ request('jenis_evaluasi') == $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
            <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-slate-400">
                <i class="fa-solid fa-chevron-down text-[10px]"></i>
            </div>
        </div>
        <button type="submit"
            class="inline-flex items-center gap-1.5 text-sm bg-purple-600 hover:bg-purple-700 text-white font-bold px-5 py-2.5 rounded-xl transition-all shadow-sm">
            <i class="fa-solid fa-filter text-xs"></i> Filter
        </button>
        @if(request()->hasAny(['periode_id', 'jenis_evaluasi']))
            <a href="{{ route('hasil-evaluasi.index') }}"
               class="text-sm text-slate-500 hover:text-slate-700 font-semibold flex items-center gap-1.5 px-3 py-2.5 rounded-xl hover:bg-slate-100 transition-colors">
                <i class="fa-solid fa-xmark text-xs"></i> Reset
            </a>
        @endif
    </form>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left whitespace-nowrap" style="border-collapse: separate; border-spacing: 0;">
            <thead>
                <tr style="background: rgba(248,250,252,0.8); border-bottom: 1px solid rgba(203,213,225,0.4);">
                    <th class="px-6 py-4 w-12 text-center text-[11px] uppercase tracking-widest text-slate-400 font-bold">No</th>
                    <th class="px-6 py-4 text-[11px] uppercase tracking-widest text-slate-400 font-bold">Kuesioner</th>
                    <th class="px-6 py-4 text-center text-[11px] uppercase tracking-widest text-slate-400 font-bold">Periode</th>
                    <th class="px-6 py-4 text-center text-[11px] uppercase tracking-widest text-slate-400 font-bold">Metode</th>
                    <th class="px-6 py-4 text-center text-[11px] uppercase tracking-widest text-slate-400 font-bold">Responden</th>
                    <th class="px-6 py-4 text-center text-[11px] uppercase tracking-widest text-slate-400 font-bold">Nilai Indeks</th>
                    <th class="px-6 py-4 text-center text-[11px] uppercase tracking-widest text-slate-400 font-bold">Status Mutu</th>
                    <th class="px-6 py-4 text-center text-[11px] uppercase tracking-widest text-slate-400 font-bold w-20">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hasilEvaluasi as $i => $h)
                @php
                    $status = strtolower($h->status_hasil);
                    
                    // Fallback jika status_hasil masih '-' atau 'Telah Dihitung (SAW)'
                    if (($status === '-' || $status === 'telah dihitung (saw)') && ($h->indeks_csi || $h->rata_rata)) {
                        $persentase = $h->indeks_csi ?? (($h->rata_rata / 5) * 100);
                        if ($persentase >= 81) $status = 'sangat baik';
                        elseif ($persentase >= 66) $status = 'baik';
                        elseif ($persentase >= 51) $status = 'cukup';
                        elseif ($persentase >= 35) $status = 'kurang';
                        else $status = 'sangat kurang';
                    }

                    $badgeClass = match(true) {
                        in_array($status, ['sangat puas', 'sangat baik'])  => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                        in_array($status, ['puas', 'baik', 'cukup puas', 'cukup', 'sedang']) => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                        in_array($status, ['kurang puas', 'kurang', 'perlu perbaikan', 'rendah', 'tidak puas', 'sangat kurang']) => 'bg-red-100 text-red-700 border-red-200',
                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                    };
                    $dotClass = match(true) {
                        in_array($status, ['sangat puas', 'sangat baik']) => 'bg-emerald-500',
                        in_array($status, ['puas', 'baik', 'cukup puas', 'cukup', 'sedang']) => 'bg-yellow-500',
                        in_array($status, ['kurang puas', 'kurang', 'perlu perbaikan', 'rendah', 'tidak puas', 'sangat kurang']) => 'bg-red-500',
                        default => 'bg-red-500',
                    };
                    $metodeColor = match($h->kuesioner->metode_hitung ?? '') {
                        'CSI'          => 'bg-purple-100 text-purple-700',
                        'Skala Likert' => 'bg-blue-100 text-blue-700',
                        'SAW'          => 'bg-amber-100 text-amber-700',
                        default        => 'bg-slate-100 text-slate-600',
                    };
                    $progressVal = $h->indeks_csi ?? ($h->rata_rata ? ($h->rata_rata / 5) * 100 : 0);
                    $progressVal = min(100, round($progressVal));
                @endphp
                <tr class="border-b transition-colors hover:bg-white/50 group"
                    style="border-color: rgba(203,213,225,0.25);">
                    {{-- No --}}
                    <td class="px-6 py-4 text-center">
                        <span class="text-xs font-bold text-slate-400">{{ $hasilEvaluasi->firstItem() + $i }}</span>
                    </td>
                    {{-- Kuesioner --}}
                    <td class="px-6 py-4 max-w-[260px]">
                        <p class="font-semibold text-slate-800 leading-snug truncate">{{ $h->kuesioner->judul_kuesioner ?? '—' }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $h->kuesioner->jenis_evaluasi ?? '' }}</p>
                    </td>
                    {{-- Periode --}}
                    <td class="px-6 py-4 text-center">
                        <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg whitespace-nowrap">
                            {{ $h->periodeEvaluasi->nama_periode ?? '—' }}
                        </span>
                    </td>
                    {{-- Metode --}}
                    <td class="px-6 py-4 text-center">
                        <span class="text-xs font-bold px-2.5 py-1 rounded-lg {{ $metodeColor }}">
                            {{ $h->kuesioner->metode_hitung ?? '—' }}
                        </span>
                    </td>
                    {{-- Responden --}}
                    <td class="px-6 py-4 text-center">
                        <div class="inline-flex items-center gap-1.5">
                            <i class="fa-regular fa-user text-blue-400 text-xs"></i>
                            <span class="font-bold text-slate-700">{{ number_format($h->total_responden) }}</span>
                        </div>
                    </td>
                    {{-- Nilai Indeks --}}
                    <td class="px-6 py-4 text-center min-w-[140px]">
                        @if($h->indeks_csi)
                            <p class="font-extrabold text-base text-slate-800">{{ number_format($h->indeks_csi, 2) }}<span class="text-xs font-semibold text-slate-400">%</span></p>
                            <p class="text-[10px] text-slate-400 mb-1">Rata-rata Skor</p>
                        @elseif($h->rata_rata)
                            @php $persen = number_format(($h->rata_rata / 5) * 100, 2); @endphp
                            <p class="font-extrabold text-base text-slate-800">{{ $persen }}<span class="text-xs font-semibold text-slate-400">%</span></p>
                            <p class="text-[10px] text-slate-400 mb-1">Rata-rata Skor</p>
                        @else
                            <span class="text-slate-400">—</span>
                        @endif
                        @if($progressVal > 0)
                            <div class="w-full bg-slate-100 rounded-full h-1.5 mt-1">
                                <div class="h-1.5 rounded-full transition-all duration-700 {{ $dotClass }}" style="width: {{ $progressVal }}%"></div>
                            </div>
                        @endif
                    </td>
                    {{-- Status --}}
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $badgeClass }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }} inline-block"></span>
                            {{ strtoupper($status) }}
                        </span>
                    </td>
                    {{-- Aksi --}}
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            @if(($h->kuesioner->metode_hitung ?? '') === 'SAW')
                                <a href="{{ route('hasil-evaluasi.detail-karyawan', $h->id) }}"
                                   class="w-9 h-9 inline-flex items-center justify-center text-emerald-500 hover:text-white hover:bg-emerald-600 bg-emerald-50 border border-emerald-100 rounded-xl transition-all"
                                   title="Daftar Evaluasi Karyawan">
                                    <i class="fa-solid fa-users text-xs"></i>
                                </a>
                            @endif
                            <a href="{{ route('hasil-evaluasi.cetak-detail', $h->id) }}" target="_blank"
                               class="w-9 h-9 inline-flex items-center justify-center text-blue-500 hover:text-white hover:bg-blue-600 bg-blue-50 border border-blue-100 rounded-xl transition-all"
                               title="Cetak Rincian PDF (Keseluruhan)">
                                <i class="fa-solid fa-file-pdf text-xs"></i>
                            </a>
                            @if(stripos($h->kuesioner->jenis_evaluasi ?? '', 'Tugas Akhir') !== false)
                            <a href="{{ route('hasil-evaluasi.cetak-dosen-ta', $h->id) }}" target="_blank"
                               class="w-9 h-9 inline-flex items-center justify-center text-purple-500 hover:text-white hover:bg-purple-600 bg-purple-50 border border-purple-100 rounded-xl transition-all"
                               title="Cetak Penilaian Dosen TA (PDF)">
                                <i class="fa-solid fa-user-tie text-xs"></i>
                            </a>
                            @endif
                            @if(Auth::user()->role && in_array(Auth::user()->role->name, ['admin', 'superadmin']))
                            <form action="{{ route('hasil-evaluasi.destroy', $h->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus riwayat hasil evaluasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="w-9 h-9 inline-flex items-center justify-center text-red-400 hover:text-white hover:bg-red-500 bg-red-50 border border-red-100 rounded-xl transition-all"
                                    title="Hapus">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                {{-- Empty State --}}
                <tr>
                    <td colspan="8" class="px-6 py-24 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mb-5">
                                <i class="fa-solid fa-chart-line text-3xl text-slate-300"></i>
                            </div>
                            <p class="text-lg font-bold text-slate-700 mb-2">Belum Ada Riwayat Evaluasi</p>
                            @if(Auth::user()->role && in_array(Auth::user()->role->name, ['admin', 'superadmin']))
                            <p class="text-sm text-slate-400 mb-6 max-w-sm">Klik tombol <strong>"Hitung Hasil Baru"</strong> untuk mulai menghitung evaluasi mutu dari jawaban yang telah dikumpulkan.</p>
                            <a href="{{ route('hasil-evaluasi.create') }}"
                               class="inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-bold px-6 py-3 rounded-2xl transition-all shadow-lg shadow-purple-500/25 hover:-translate-y-1">
                                <i class="fa-solid fa-calculator"></i> Hitung Sekarang
                            </a>
                            @else
                            <p class="text-sm text-slate-400 max-w-sm">Belum ada laporan evaluasi yang dihitung oleh Admin.</p>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($hasilEvaluasi->hasPages())
    <div class="px-6 py-4 flex items-center justify-between border-t"
         style="border-color: rgba(203,213,225,0.3); background: rgba(248,250,252,0.5);">
        <p class="text-xs text-slate-500 font-medium">
            Menampilkan <span class="font-bold text-slate-700">{{ $hasilEvaluasi->firstItem() }}–{{ $hasilEvaluasi->lastItem() }}</span>
            dari <span class="font-bold text-slate-700">{{ $hasilEvaluasi->total() }}</span> laporan
        </p>
        {{ $hasilEvaluasi->withQueryString()->links() }}
    </div>
    @endif

</div>

@endsection
