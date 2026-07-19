@extends('layouts.admin')

@section('title', 'Hitung Hasil Evaluasi | SIDAMU')
@section('page_title', 'Hitung & Simpan Hasil Evaluasi')

@section('content')

<!-- Info Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8 animate-fade-up">

    <!-- Tentang Fitur -->
    <div class="bg-gradient-to-br from-purple-600 to-indigo-600 rounded-[2rem] p-6 text-white shadow-lg shadow-purple-500/20">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa-solid fa-calculator text-lg"></i>
            </div>
            <span class="text-sm font-bold">Tentang Fitur</span>
        </div>
        <p class="text-sm opacity-80 leading-relaxed">Pilih kuesioner yang sudah memiliki jawaban, lalu sistem akan menghitung & menyimpan hasil evaluasi secara otomatis.</p>
    </div>

    <!-- Skala Likert -->
    <div class="glass-panel p-6 animate-fade-up delay-100">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-500/20 rounded-xl flex items-center justify-center text-blue-600 dark:text-blue-400 shrink-0">
                <i class="fa-solid fa-chart-bar text-lg"></i>
            </div>
            <span class="text-sm font-bold text-slate-700 dark:text-white">Skala Likert</span>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Menghitung rata-rata skor jawaban dan mengkonversi ke persentase kepuasan berdasarkan skala 1–5.</p>
    </div>

    <!-- CSI / SAW -->
    <div class="glass-panel p-6 animate-fade-up delay-200">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-500/20 rounded-xl flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0">
                <i class="fa-solid fa-circle-check text-lg"></i>
            </div>
            <span class="text-sm font-bold text-slate-700 dark:text-white">CSI / SAW</span>
        </div>
        <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">CSI menghitung Customer Satisfaction Index (0–100%), SAW menghasilkan perangkingan multi-kriteria.</p>
    </div>
</div>

<!-- Form Card -->
<div class="glass-panel overflow-hidden animate-fade-up delay-100">

    <!-- Card Header -->
    <div class="px-8 py-5 border-b border-white/30 dark:border-slate-700/30 flex items-center gap-3">
        <div class="w-10 h-10 bg-purple-100 dark:bg-purple-500/20 rounded-xl flex items-center justify-center text-purple-600 dark:text-purple-400 shrink-0">
            <i class="fa-solid fa-calculator"></i>
        </div>
        <div>
            <h3 class="text-base font-bold text-slate-800 dark:text-white">Form Perhitungan Evaluasi</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Hanya kuesioner yang sudah memiliki jawaban yang ditampilkan</p>
        </div>
    </div>

    <!-- Card Body -->
    <div class="p-8">

        {{-- Flash Error --}}
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50/80 dark:bg-red-500/10 border border-red-200/50 dark:border-red-500/30 rounded-2xl flex items-center gap-3">
                <div class="w-9 h-9 bg-red-100 dark:bg-red-500/20 rounded-full flex items-center justify-center text-red-500 shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <p class="text-sm text-red-700 dark:text-red-400 font-medium">{{ session('error') }}</p>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50/80 dark:bg-red-500/10 border border-red-200/50 dark:border-red-500/30 rounded-2xl">
                <div class="flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-triangle-exclamation text-red-500"></i>
                    <span class="text-sm font-bold text-red-700 dark:text-red-400">Terjadi Kesalahan</span>
                </div>
                <ul class="text-sm text-red-600 dark:text-red-400 list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('hasil-evaluasi.store') }}" method="POST" id="formHitung">
            @csrf

            @if($kuesioner->isEmpty())
                {{-- Empty State --}}
                <div class="text-center py-16">
                    <div class="w-20 h-20 bg-white/30 dark:bg-slate-700/30 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-inbox text-3xl text-slate-400 dark:text-slate-500"></i>
                    </div>
                    <h4 class="text-base font-bold text-slate-700 dark:text-slate-300 mb-2">Tidak Ada Kuesioner Tersedia</h4>
                    <p class="text-sm text-slate-500 dark:text-slate-400 max-w-sm mx-auto">Belum ada kuesioner yang memiliki data jawaban. Pastikan responden sudah mengisi kuesioner terlebih dahulu.</p>
                    <a href="{{ route('kuesioner.index') }}" class="mt-6 inline-flex items-center gap-2 text-sm text-brand-600 dark:text-brand-400 hover:text-brand-700 dark:hover:text-brand-300 font-semibold">
                        <i class="fa-solid fa-arrow-left text-xs"></i> Kelola Kuesioner
                    </a>
                </div>
            @else
                {{-- Kuesioner Selector --}}
                <div class="mb-6">
                    <label for="kuesioner_id" class="block text-sm font-bold text-slate-700 dark:text-slate-200 mb-2">
                        Pilih Kuesioner <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select name="kuesioner_id" id="kuesioner_id" required
                            class="w-full appearance-none bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm border border-white/60 dark:border-slate-600/50 text-slate-800 dark:text-white text-sm rounded-2xl px-4 py-3.5 pr-10 focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-purple-400 transition-all"
                            onchange="updatePreview(this)">
                            <option value="">— Pilih Kuesioner —</option>
                            @foreach($kuesioner as $k)
                                <option value="{{ $k->id }}"
                                    data-periode="{{ $k->periodeEvaluasi->nama_periode ?? '-' }}"
                                    data-metode="{{ $k->metode_hitung }}"
                                    data-jenis="{{ $k->jenis_evaluasi }}">
                                    {{ $k->judul_kuesioner }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-info text-brand-500"></i>
                        Hanya kuesioner yang sudah memiliki jawaban yang ditampilkan
                    </p>
                </div>

                {{-- Preview Info Card --}}
                <div id="previewCard" class="hidden mb-8 p-5 bg-purple-50/80 dark:bg-purple-900/20 border border-purple-200/50 dark:border-purple-500/30 rounded-2xl backdrop-blur-sm">
                    <p class="text-xs font-bold text-purple-600 dark:text-purple-400 uppercase tracking-wider mb-4">
                        <i class="fa-solid fa-eye mr-1.5"></i>Informasi Kuesioner Dipilih
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl p-3 border border-white/50 dark:border-slate-700/50">
                            <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider mb-1">Periode Evaluasi</p>
                            <p id="previewPeriode" class="text-sm font-bold text-slate-700 dark:text-white">-</p>
                        </div>
                        <div class="bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl p-3 border border-white/50 dark:border-slate-700/50">
                            <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider mb-1">Jenis Evaluasi</p>
                            <p id="previewJenis" class="text-sm font-bold text-slate-700 dark:text-white">-</p>
                        </div>
                        <div class="bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl p-3 border border-white/50 dark:border-slate-700/50">
                            <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider mb-1">Metode Perhitungan</p>
                            <span id="previewMetode" class="inline-block text-sm font-bold px-3 py-1 rounded-full bg-purple-100 dark:bg-purple-500/20 text-purple-700 dark:text-purple-400">-</span>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex flex-col sm:flex-row items-center gap-3 pt-6 border-t border-white/30 dark:border-slate-700/30">
                    <button type="submit" id="btnHitung"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-purple-600 hover:bg-purple-700 active:scale-95 text-white font-bold px-8 py-3.5 rounded-2xl transition-all shadow-lg shadow-purple-500/25 disabled:opacity-60">
                        <i class="fa-solid fa-calculator" id="iconHitung"></i>
                        <span id="textHitung">Hitung & Simpan ke Database</span>
                    </button>
                    <a href="{{ route('hasil-evaluasi.index') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white/50 dark:bg-slate-700/50 backdrop-blur-sm hover:bg-white/80 dark:hover:bg-slate-600/80 border border-white/60 dark:border-slate-600/50 text-slate-600 dark:text-slate-300 font-bold px-6 py-3.5 rounded-2xl transition-all">
                        <i class="fa-solid fa-arrow-left text-sm"></i> Kembali
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>

<!-- Panduan Interpretasi Hasil -->
<div class="mt-6 glass-panel overflow-hidden animate-fade-up delay-200">
    <div class="px-8 py-4 border-b border-white/30 dark:border-slate-700/30">
        <h3 class="text-sm font-bold text-slate-700 dark:text-white flex items-center gap-2">
            <i class="fa-solid fa-circle-info text-brand-500"></i>
            Panduan Interpretasi Hasil
        </h3>
    </div>
    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- CSI -->
        <div>
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-4">Customer Satisfaction Index (CSI)</p>
            <div class="space-y-2.5">
                @foreach([
                    ['≥ 81%',  'Sangat Puas',  'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400'],
                    ['66–80%', 'Puas',         'bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400'],
                    ['51–65%', 'Cukup Puas',   'bg-yellow-100 dark:bg-yellow-500/20 text-yellow-700 dark:text-yellow-400'],
                    ['35–50%', 'Kurang Puas',  'bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400'],
                    ['< 35%',  'Tidak Puas',   'bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400'],
                ] as [$range, $label, $cls])
                <div class="flex items-center justify-between bg-white/30 dark:bg-slate-700/30 px-4 py-2.5 rounded-xl border border-white/40 dark:border-slate-700/40">
                    <span class="text-xs text-slate-600 dark:text-slate-300 font-mono font-semibold">{{ $range }}</span>
                    <span class="text-xs px-3 py-1 rounded-full font-bold {{ $cls }}">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>
        <!-- Skala Likert -->
        <div>
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-4">Skala Likert (Rata-rata)</p>
            <div class="space-y-2.5">
                @foreach([
                    ['≥ 4.2',   'Sangat Baik',   'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400'],
                    ['3.4–4.1', 'Baik',           'bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400'],
                    ['2.6–3.3', 'Cukup',          'bg-yellow-100 dark:bg-yellow-500/20 text-yellow-700 dark:text-yellow-400'],
                    ['1.8–2.5', 'Kurang',         'bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400'],
                    ['< 1.8',   'Sangat Kurang',  'bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400'],
                ] as [$range, $label, $cls])
                <div class="flex items-center justify-between bg-white/30 dark:bg-slate-700/30 px-4 py-2.5 rounded-xl border border-white/40 dark:border-slate-700/40">
                    <span class="text-xs text-slate-600 dark:text-slate-300 font-mono font-semibold">{{ $range }}</span>
                    <span class="text-xs px-3 py-1 rounded-full font-bold {{ $cls }}">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>
        <!-- SAW (Simple Additive Weighting) -->
        <div>
            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-4">Simple Additive Weighting (SAW)</p>
            <div class="space-y-2.5">
                @foreach([
                    ['≥ 0.81',   'Sangat Baik',   'bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400'],
                    ['0.66–0.80', 'Baik',           'bg-blue-100 dark:bg-blue-500/20 text-blue-700 dark:text-blue-400'],
                    ['0.51–0.65', 'Cukup',          'bg-yellow-100 dark:bg-yellow-500/20 text-yellow-700 dark:text-yellow-400'],
                    ['0.35–0.50', 'Kurang',         'bg-orange-100 dark:bg-orange-500/20 text-orange-700 dark:text-orange-400'],
                    ['< 0.35',    'Sangat Kurang',  'bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400'],
                ] as [$range, $label, $cls])
                <div class="flex items-center justify-between bg-white/30 dark:bg-slate-700/30 px-4 py-2.5 rounded-xl border border-white/40 dark:border-slate-700/40">
                    <span class="text-xs text-slate-600 dark:text-slate-300 font-mono font-semibold">{{ $range }}</span>
                    <span class="text-xs px-3 py-1 rounded-full font-bold {{ $cls }}">{{ $label }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
function updatePreview(select) {
    const card = document.getElementById('previewCard');
    const opt  = select.options[select.selectedIndex];
    if (!select.value) { card.classList.add('hidden'); return; }
    document.getElementById('previewPeriode').textContent = opt.dataset.periode || '-';
    document.getElementById('previewJenis').textContent   = opt.dataset.jenis   || '-';
    document.getElementById('previewMetode').textContent  = opt.dataset.metode  || '-';
    card.classList.remove('hidden');
}

document.getElementById('formHitung')?.addEventListener('submit', function () {
    const btn  = document.getElementById('btnHitung');
    const icon = document.getElementById('iconHitung');
    const text = document.getElementById('textHitung');
    btn.disabled = true;
    icon.className = 'fa-solid fa-spinner fa-spin';
    text.textContent = 'Menghitung...';
});
</script>
@endsection
