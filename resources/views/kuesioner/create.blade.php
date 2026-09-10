@extends('layouts.admin')
@section('title', 'Tambah Kuesioner | SIDAMU')
@section('page_title', 'Tambah Kuesioner Baru')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('kuesioner.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600 transition-colors">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg">
            <p class="font-semibold mb-1">Terdapat kesalahan pada input:</p>
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ── TABS ── --}}
    <div class="flex border-b border-slate-200 mb-6">
        <button type="button" id="tab-manual" onclick="switchTab('manual')" class="px-6 py-3 font-semibold text-sm border-b-2 border-indigo-600 text-indigo-600 transition-colors">
            <i class="fa-solid fa-pen-to-square mr-2"></i> Buat Manual
        </button>
        <button type="button" id="tab-import" onclick="switchTab('import')" class="px-6 py-3 font-semibold text-sm border-b-2 border-transparent text-slate-500 hover:text-slate-700 transition-colors">
            <i class="fa-solid fa-file-import mr-2"></i> Import File
        </button>
    </div>

    {{-- ============================================================ --}}
    {{-- PANEL MANUAL                                                 --}}
    {{-- ============================================================ --}}
    <div id="panel-manual">
        <form action="{{ route('kuesioner.store') }}" method="POST" id="main-form">
        @csrf

    {{-- ── HEADER KUESIONER (Google Forms style) ── --}}
    <div class="bg-white rounded-2xl shadow-sm border-t-8 border-indigo-600 border border-slate-200 p-6 mb-4">
        <div class="mb-4">
            <input type="text" name="judul_kuesioner" required placeholder="Judul Kuesioner"
                class="w-full text-2xl font-bold border-0 border-b-2 border-slate-200 focus:border-indigo-500 outline-none pb-2 text-slate-800 bg-transparent transition-colors"
                value="{{ old('judul_kuesioner') }}">
        </div>
        <div class="mb-4">
            <label class="block text-xs font-semibold text-slate-500 mb-1">Kata Pengantar Kuesioner (Opsional)</label>
            <textarea name="kata_pengantar" rows="3" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 outline-none" placeholder="Masukkan kata pengantar khusus untuk kuesioner ini jika ada...">{{ old('kata_pengantar') }}</textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Periode Evaluasi <span class="text-red-500">*</span></label>
                <select name="periode_id" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 outline-none">
                    <option value="">-- Pilih Periode --</option>
                    @foreach($periodeList as $p)
                        <option value="{{ $p->id }}" {{ old('periode_id') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_periode }} – Smt {{ $p->semester ?? '' }} {{ $p->tahun_akademik }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Jenis Evaluasi <span class="text-red-500">*</span></label>
                <select name="jenis_evaluasi" id="jenis_evaluasi_select" onchange="checkJenisEvaluasi('manual')" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 outline-none">
                    <option value="">-- Pilih Jenis --</option>
                    @foreach($jenisEvaluasi as $key => $label)
                        <option value="{{ $key }}" {{ old('jenis_evaluasi') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- KHUSUS KINERJA KARYAWAN --}}
        <div id="karyawan-section-manual" class="hidden mt-4 p-4 bg-indigo-50 border border-indigo-100 rounded-xl">
            <label class="block text-xs font-semibold text-indigo-800 mb-2">Target Penilaian (Khusus Kinerja Karyawan)</label>
            <div class="flex gap-4 mb-3">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="mode_karyawan" value="semua" checked onclick="togglePilihKaryawan('manual', false)" class="accent-indigo-600">
                    <span class="text-sm text-slate-700">Semua Tenaga Kependidikan</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" name="mode_karyawan" value="pilih" onclick="togglePilihKaryawan('manual', true)" class="accent-indigo-600">
                    <span class="text-sm text-slate-700">Pilih Karyawan Spesifik</span>
                </label>
            </div>
            <select name="karyawan_id" id="karyawan_id_manual" disabled class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-100 outline-none disabled:bg-slate-100 disabled:text-slate-400">
                <option value="">-- Pilih Karyawan --</option>
                @foreach($daftarKaryawan as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_karyawan ?: $k->nama_lengkap }} ({{ $k->unit_kerja }})</option>
                @endforeach
            </select>
        </div>

        <div id="metode-badge" class="mt-3 hidden">
            <span class="inline-flex items-center gap-2 text-xs font-semibold px-3 py-1.5 rounded-full" id="metode-badge-inner">
                <i class="fa-solid fa-calculator"></i> <span id="metode-text">—</span>
            </span>
        </div>

        {{-- KHUSUS TUGAS AKHIR --}}
        <div id="dosen-section-manual" class="hidden mt-4 p-4 bg-purple-50 border border-purple-100 rounded-xl">
            <label class="block text-xs font-semibold text-purple-800 mb-2">Daftar Dosen Pembimbing (Khusus Tugas Akhir)</label>
            <p class="text-xs text-purple-600 mb-2">Masukkan nama-nama dosen (pisahkan dengan baris baru / Enter). Nama ini akan muncul sebagai pilihan dropdown pada pertanyaan dosen pembimbing.</p>
            <textarea name="daftar_dosen" rows="4" class="w-full px-3 py-2 bg-white border border-purple-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-200 outline-none" placeholder="Contoh:&#10;Sri Restu, M.Kom.&#10;Nency, M.Kom.">{{ old('daftar_dosen') }}</textarea>
        </div>
    </div>

    {{-- ── DAFTAR PERTANYAAN ── --}}
    <div id="pertanyaan-container" class="space-y-3">
        {{-- Pertanyaan diinject oleh JS --}}
    </div>

    {{-- ── TOMBOL TAMBAH PERTANYAAN ── --}}
    <div class="flex justify-center mt-4">
        <button type="button" onclick="tambahPertanyaan()"
            class="inline-flex items-center gap-2 bg-white border-2 border-dashed border-indigo-300 hover:border-indigo-500 text-indigo-600 font-semibold px-6 py-3 rounded-2xl transition-all hover:bg-indigo-50 shadow-sm">
            <i class="fa-solid fa-plus-circle text-lg"></i> Tambah Pertanyaan
        </button>
    </div>

    {{-- ── SUBMIT ── --}}
        <div class="flex justify-end mt-6 pb-8">
            <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/30 transition-all hover:-translate-y-0.5">
                <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Kuesioner
            </button>
        </div>
        </form>
    </div>

    {{-- ============================================================ --}}
    {{-- PANEL IMPORT                                                 --}}
    {{-- ============================================================ --}}
    <div id="panel-import" class="hidden">
        <form action="{{ route('kuesioner.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="mb-5">
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-bold text-slate-700">File Pertanyaan <span class="text-red-500">*</span></label>
                    <a href="{{ route('kuesioner.template') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-800 bg-emerald-50 px-3 py-1 rounded-full transition-colors">
                        <i class="fa-solid fa-download mr-1"></i> Download Template Excel
                    </a>
                </div>
                <input type="file" name="file_excel" accept=".xlsx,.xls,.csv,.doc,.docx" required
                    class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-colors">
                <p class="text-xs text-slate-400 mt-2"><i class="fa-solid fa-circle-info mr-1"></i> Mendukung format Excel (.xlsx) dan Word (.docx).</p>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1">Judul Kuesioner <span class="text-red-500">*</span></label>
                <input type="text" name="judul_kuesioner" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 outline-none">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-1">Kata Pengantar Kuesioner (Opsional)</label>
                <textarea name="kata_pengantar" rows="3" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 outline-none" placeholder="Masukkan kata pengantar khusus untuk kuesioner ini jika ada..."></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Periode Evaluasi <span class="text-red-500">*</span></label>
                    <select name="periode_id" required class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-100 focus:border-indigo-400 outline-none">
                        <option value="">-- Pilih Periode --</option>
                        @foreach($periodeList as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_periode }} – Smt {{ $p->semester ?? '' }} {{ $p->tahun_akademik }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-1">Jenis Evaluasi <span class="text-red-500">*</span></label>
                    <input type="hidden" name="jenis_evaluasi" value="Kinerja Karyawan">
                    <div class="w-full px-4 py-2 bg-amber-50 border border-amber-200 text-amber-700 font-semibold rounded-lg text-sm flex items-center gap-2 cursor-not-allowed">
                        <i class="fa-solid fa-lock"></i> Khusus Kinerja Karyawan (Tendik)
                    </div>
                </div>
            </div>

            {{-- KHUSUS KINERJA KARYAWAN --}}
            <div id="karyawan-section-import" class="mb-4 p-4 bg-amber-50/50 border border-amber-200 rounded-xl">
                <label class="block text-xs font-semibold text-indigo-800 mb-2">Target Penilaian (Khusus Kinerja Karyawan)</label>
                <div class="flex gap-4 mb-3">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="mode_karyawan" value="semua" checked onclick="togglePilihKaryawan('import', false)" class="accent-indigo-600">
                        <span class="text-sm text-slate-700">Semua Tenaga Kependidikan</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="mode_karyawan" value="pilih" onclick="togglePilihKaryawan('import', true)" class="accent-indigo-600">
                        <span class="text-sm text-slate-700">Pilih Karyawan Spesifik</span>
                    </label>
                </div>
                <select name="karyawan_id" id="karyawan_id_import" disabled class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-100 outline-none disabled:bg-slate-100 disabled:text-slate-400">
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach($daftarKaryawan as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_karyawan ?: $k->nama_lengkap }} ({{ $k->unit_kerja }})</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mt-6">
                <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/30 transition-all">
                    <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Upload & Proses Import
                </button>
            </div>
        </div>
        </form>
    </div>
</div>

{{-- ── TYPE PICKER MODAL ── --}}
<div id="type-picker-overlay" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center" onclick="closeTypePicker()">
    <div class="bg-white rounded-2xl shadow-2xl w-80 max-h-[80vh] overflow-y-auto" onclick="event.stopPropagation()">
        <div class="p-4 border-b border-slate-100">
            <h3 class="font-bold text-slate-800">Pilih Tipe Pertanyaan</h3>
        </div>
        <div id="type-picker-list" class="p-2"></div>
    </div>
</div>

<script>
const TIPE_CONFIG = {
    judul_bagian:  { label: 'Judul / Pembatas Bagian',icon: 'fa-heading',              color: 'rose',    hasPilihan: false, hasBobot: false },
    teks_singkat:  { label: 'Jawaban Singkat',      icon: 'fa-minus',              color: 'blue',    hasPilihan: false, hasBobot: true  },
    teks:          { label: 'Paragraf',              icon: 'fa-align-left',         color: 'blue',    hasPilihan: false, hasBobot: true  },
    pilihan_ganda: { label: 'Pilihan Ganda',         icon: 'fa-circle-dot',         color: 'emerald', hasPilihan: true,  hasBobot: true  },
    checkbox:      { label: 'Kotak Centang',         icon: 'fa-square-check',       color: 'amber',   hasPilihan: true,  hasBobot: true  },
    dropdown:      { label: 'Drop-down',             icon: 'fa-chevron-circle-down',color: 'purple',  hasPilihan: true,  hasBobot: true  },
    likert:        { label: 'Skala Linier',          icon: 'fa-sliders',            color: 'teal',    hasPilihan: false, hasBobot: false },
    rating:        { label: 'Rating Bintang',        icon: 'fa-star',               color: 'yellow',  hasPilihan: false, hasBobot: false },
};

const COLOR_CLASS = {
    rose:    'text-rose-600 bg-rose-50 border-rose-200',
    blue:    'text-blue-600 bg-blue-50 border-blue-200',
    emerald: 'text-emerald-600 bg-emerald-50 border-emerald-200',
    amber:   'text-amber-600 bg-amber-50 border-amber-200',
    purple:  'text-purple-600 bg-purple-50 border-purple-200',
    teal:    'text-teal-600 bg-teal-50 border-teal-200',
    yellow:  'text-yellow-600 bg-yellow-50 border-yellow-200',
};

// ── STATE ───────────────────────────────────────────────────────────────────
let qCount   = 0;
let pickerTarget = null;
let pCounters = {};

// ── METODE BADGE ────────────────────────────────────────────────────────────
const metodeMap = {
    'PMB & PKKMB':      { label: 'CSI (Customer Satisfaction Index)', cls: 'text-purple-700 bg-purple-100 border border-purple-200' },
    'Tugas Akhir':      { label: 'Skala Likert',                      cls: 'text-blue-700 bg-blue-100 border border-blue-200'       },
    'Kinerja Karyawan': { label: 'SAW (Simple Additive Weighting)',   cls: 'text-amber-700 bg-amber-100 border border-amber-200'    },
    'Evaluasi Umum':    { label: 'Skala Likert (Umum)',               cls: 'text-blue-700 bg-blue-100 border border-blue-200'       },
};
const metodeDefault = { label: 'Skala Likert', cls: 'text-teal-700 bg-teal-100 border border-teal-200' };

function checkJenisEvaluasi(mode) {
    if (mode === 'import') return; // Import is always Kinerja Karyawan

    const select = document.getElementById('jenis_evaluasi_select');
    const karSection = document.getElementById('karyawan-section-manual');
    const dosenSection = document.getElementById('dosen-section-manual');
    
    // Toggle Karyawan Section
    if (select.value === 'Kinerja Karyawan') {
        karSection.classList.remove('hidden');
    } else {
        karSection.classList.add('hidden');
    }

    // Toggle Dosen Section
    if (dosenSection) {
        if (select.value === 'Tugas Akhir') {
            dosenSection.classList.remove('hidden');
        } else {
            dosenSection.classList.add('hidden');
        }
    }

    // Toggle Metode Badge (hanya di manual)
    const badge = document.getElementById('metode-badge');
    const inner = document.getElementById('metode-badge-inner');
    const text  = document.getElementById('metode-text');
    const meta  = metodeMap[select.value] || (select.value ? metodeDefault : null);
    if (meta) {
        badge.classList.remove('hidden');
        inner.className = 'inline-flex items-center gap-2 text-xs font-semibold px-3 py-1.5 rounded-full ' + meta.cls;
        text.textContent = meta.label;
    } else {
        badge.classList.add('hidden');
    }
}

function togglePilihKaryawan(mode, isPilih) {
    const select = document.getElementById(mode === 'manual' ? 'karyawan_id_manual' : 'karyawan_id_import');
    select.disabled = !isPilih;
    if (!isPilih) select.value = '';
}

function switchTab(tab) {
    const tabManual = document.getElementById('tab-manual');
    const tabImport = document.getElementById('tab-import');
    const pnlManual = document.getElementById('panel-manual');
    const pnlImport = document.getElementById('panel-import');

    if (tab === 'manual') {
        tabManual.className = 'px-6 py-3 font-semibold text-sm border-b-2 border-indigo-600 text-indigo-600 transition-colors';
        tabImport.className = 'px-6 py-3 font-semibold text-sm border-b-2 border-transparent text-slate-500 hover:text-slate-700 transition-colors';
        pnlManual.classList.remove('hidden');
        pnlImport.classList.add('hidden');
    } else {
        tabImport.className = 'px-6 py-3 font-semibold text-sm border-b-2 border-indigo-600 text-indigo-600 transition-colors';
        tabManual.className = 'px-6 py-3 font-semibold text-sm border-b-2 border-transparent text-slate-500 hover:text-slate-700 transition-colors';
        pnlImport.classList.remove('hidden');
        pnlManual.classList.add('hidden');
    }
}

// Inisialisasi awal
document.addEventListener('DOMContentLoaded', () => {
    checkJenisEvaluasi('manual');
    tambahPertanyaan();
});

// ── TYPE PICKER ─────────────────────────────────────────────────────────────
function openTypePicker(idx) {
    pickerTarget = idx;
    const list = document.getElementById('type-picker-list');
    list.innerHTML = Object.entries(TIPE_CONFIG).map(([key, cfg]) => `
        <button type="button" onclick="applyType('${key}')"
            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-50 transition-colors text-left group">
            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-sm ${COLOR_CLASS[cfg.color]} border">
                <i class="fa-solid ${cfg.icon}"></i>
            </span>
            <span class="text-sm font-medium text-slate-700 group-hover:text-slate-900">${cfg.label}</span>
        </button>
    `).join('');
    document.getElementById('type-picker-overlay').classList.remove('hidden');
    document.getElementById('type-picker-overlay').classList.add('flex');
}

function closeTypePicker() {
    document.getElementById('type-picker-overlay').classList.add('hidden');
    document.getElementById('type-picker-overlay').classList.remove('flex');
    pickerTarget = null;
}

function applyType(tipe) {
    if (pickerTarget === null) return;
    const item = document.getElementById('q-item-' + pickerTarget);
    if (!item) return;
    item.dataset.tipe = tipe;
    refreshQuestionUI(pickerTarget, tipe);
    closeTypePicker();
}

// ── QUESTION BUILDER ────────────────────────────────────────────────────────
function tambahPertanyaan() {
    const idx = qCount++;
    const container = document.getElementById('pertanyaan-container');
    const div = document.createElement('div');
    div.id = 'q-item-' + idx;
    div.dataset.tipe = 'pilihan_ganda';
    div.className = 'bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden group transition-all hover:shadow-md hover:border-indigo-200';
    div.innerHTML = buildQuestionHTML(idx, 'pilihan_ganda');
    container.appendChild(div);
    pCounters[idx] = 2;
}

function buildQuestionHTML(idx, tipe) {
    const cfg = TIPE_CONFIG[tipe];
    const colorCls = COLOR_CLASS[cfg.color];
    const hasPilihan = cfg.hasPilihan;
    const hasBobot   = cfg.hasBobot;

    let inputSection = '';
    if (tipe === 'likert') {
        inputSection = `
        <div class="px-5 pb-4">
            <div class="flex items-center gap-3 flex-wrap">
                <span class="text-xs text-slate-500 font-medium">Skala dari</span>
                <select name="pertanyaan[${idx}][skala_min]" class="px-2 py-1 border border-slate-200 rounded-lg text-sm bg-white w-14 text-center">
                    <option value="1" selected>1</option><option value="0">0</option>
                </select>
                <span class="text-xs text-slate-500 font-medium">hingga</span>
                <select name="pertanyaan[${idx}][skala_max]" class="px-2 py-1 border border-slate-200 rounded-lg text-sm bg-white w-14 text-center">
                    <option value="3">3</option><option value="4">4</option><option value="5" selected>5</option>
                    <option value="7">7</option><option value="10">10</option>
                </select>
            </div>
            <div class="flex gap-4 mt-3">
                <div><label class="text-xs text-slate-500">Label awal</label>
                     <input type="text" name="pertanyaan[${idx}][label_min]" placeholder="Sangat Tidak Puas" class="w-full mt-1 px-3 py-1.5 border border-slate-200 rounded-lg text-sm focus:border-indigo-400 outline-none"></div>
                <div><label class="text-xs text-slate-500">Label akhir</label>
                     <input type="text" name="pertanyaan[${idx}][label_max]" placeholder="Sangat Puas" class="w-full mt-1 px-3 py-1.5 border border-slate-200 rounded-lg text-sm focus:border-indigo-400 outline-none"></div>
            </div>
        </div>`;
    } else if (tipe === 'rating') {
        inputSection = `
        <div class="px-5 pb-4 flex items-center gap-3">
            <span class="text-xs text-slate-500 font-medium">Jumlah bintang</span>
            <select name="pertanyaan[${idx}][skala_max]" class="px-2 py-1 border border-slate-200 rounded-lg text-sm bg-white w-16 text-center">
                <option value="3">3</option><option value="4">4</option><option value="5" selected>5</option>
            </select>
            <div class="flex gap-1 text-yellow-400 text-xl">
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
            </div>
        </div>`;
    } else if (tipe === 'teks_singkat') {
        inputSection = `
        <div class="px-5 pb-4">
            <div class="h-8 border-b border-slate-300 w-64 text-xs text-slate-400 flex items-end pb-1">Jawaban singkat responden</div>
            ${hasBobot ? bobotDefaultHTML(idx) : ''}
        </div>`;
    } else if (tipe === 'teks') {
        inputSection = `
        <div class="px-5 pb-4">
            <div class="h-16 border-b border-slate-300 w-full text-xs text-slate-400 flex items-end pb-1">Jawaban paragraf responden</div>
            ${hasBobot ? bobotDefaultHTML(idx) : ''}
        </div>`;
    } else if (tipe === 'judul_bagian') {
        inputSection = `
        <div class="px-5 pb-4">
            <div class="p-3 bg-rose-50 border border-rose-100 rounded-lg text-rose-700 text-xs text-center font-medium">
                <i class="fa-solid fa-heading mr-1"></i> Bagian ini hanya akan menampilkan teks tebal sebagai judul atau pembatas antar pertanyaan (tidak ada input untuk dijawab).
            </div>
        </div>`;
    } else if (hasPilihan) {
        // pilihan_ganda, checkbox, dropdown
        const icon = tipe === 'checkbox' ? 'fa-square' : tipe === 'dropdown' ? 'fa-list' : 'fa-circle';
        const pRows = [0, 1].map(r => buildPilihanRow(idx, r, tipe, icon)).join('');
        inputSection = `
        <div class="px-5 pb-4" id="pilihan-wrap-${idx}">
            <div id="pilihan-list-${idx}" class="space-y-2 mb-3">${pRows}</div>
            <div class="flex flex-wrap items-center gap-4 mt-1">
                <button type="button" onclick="tambahPilihan(${idx}, '${tipe}')"
                    class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> Tambah Pilihan
                </button>
                <button type="button" onclick="autofillSumbar(${idx}, '${tipe}')"
                    class="text-xs font-semibold text-teal-600 hover:text-teal-800 flex items-center gap-1 bg-teal-50 hover:bg-teal-100 border border-teal-200 px-3 py-1 rounded-full transition-colors">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Auto-fill Kota/Kab Sumbar
                </button>
            </div>
        </div>`;
    }

    return `
    <input type="hidden" name="pertanyaan[${idx}][tipe]" value="${tipe}">
    <div class="border-l-4 border-indigo-500 rounded-l-none">
    <div class="flex items-start gap-3 p-5 pb-3">
        <div class="flex-1">
            <textarea name="pertanyaan[${idx}][teks]" rows="2" required
                class="w-full text-base font-medium border-0 border-b border-slate-200 focus:border-indigo-400 outline-none resize-none bg-transparent text-slate-800 pb-1"
                placeholder="Pertanyaan ${idx + 1}"
                onInput="this.style.height='auto';this.style.height=this.scrollHeight+'px'"></textarea>
        </div>
        <div class="shrink-0 flex items-center gap-2">
            <button type="button" onclick="openTypePicker(${idx})"
                class="flex items-center gap-2 px-3 py-1.5 text-xs font-semibold rounded-lg border ${colorCls} hover:opacity-80 transition-opacity whitespace-nowrap">
                <i class="fa-solid ${cfg.icon}"></i> ${cfg.label}
            </button>
            <button type="button" onclick="hapusQ(${idx})" class="text-slate-300 hover:text-red-500 transition-colors p-1">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        </div>
    </div>
    ${inputSection}
    </div>`;
}

function bobotDefaultHTML(idx) {
    return `
    <div class="mt-3 flex items-center gap-2">
        <label class="text-xs font-semibold text-slate-500">Bobot default jawaban ini:</label>
        <input type="number" name="pertanyaan[${idx}][bobot_default]" value="" placeholder="0" min="0" step="0.01"
            class="w-20 px-2 py-1 border border-slate-200 rounded-lg text-sm text-center focus:border-indigo-400 outline-none">
        <span class="text-xs text-slate-400">(Opsional, kosongkan jika tidak ada bobot)</span>
    </div>`;
}

function buildPilihanRow(pIdx, rowIdx, tipe, icon) {
    return `
    <div class="pilihan-row flex items-center gap-2 group/row">
        <span class="text-slate-300 text-sm"><i class="fa-${tipe==='checkbox'?'regular':'solid'} ${icon}"></i></span>
        <input type="text" name="pertanyaan[${pIdx}][pilihan][${rowIdx}][teks]"
            class="flex-1 px-3 py-1.5 border-0 border-b border-slate-200 focus:border-indigo-400 outline-none text-sm bg-transparent"
            placeholder="Pilihan ${rowIdx + 1}">
        <div class="flex items-center gap-1 shrink-0">
            <span class="text-xs text-slate-400 font-medium">Bobot</span>
            <input type="number" name="pertanyaan[${pIdx}][pilihan][${rowIdx}][bobot]"
                class="w-16 px-2 py-1 border border-slate-200 rounded-lg text-xs text-center focus:border-indigo-400 outline-none"
                value="" placeholder="0" step="0.01" min="0">
        </div>
        <button type="button" onclick="hapusPilihan(this, ${pIdx})"
            class="text-slate-200 hover:text-red-400 transition-colors opacity-0 group-hover/row:opacity-100 p-1">
            <i class="fa-solid fa-times text-xs"></i>
        </button>
    </div>`;
}

function tambahPilihan(pIdx, tipe) {
    const list  = document.getElementById('pilihan-list-' + pIdx);
    const count = list.querySelectorAll('.pilihan-row').length;
    if (!pCounters[pIdx]) pCounters[pIdx] = count;
    const rowIdx = pCounters[pIdx]++;
    const icon   = tipe === 'checkbox' ? 'fa-square' : tipe === 'dropdown' ? 'fa-list' : 'fa-circle';
    const div    = document.createElement('div');
    div.innerHTML = buildPilihanRow(pIdx, rowIdx, tipe, icon);
    list.appendChild(div.firstElementChild);
}

function hapusPilihan(btn, pIdx) {
    const row  = btn.closest('.pilihan-row');
    const list = row.parentElement;
    if (list.querySelectorAll('.pilihan-row').length > 1) row.remove();
}

function autofillSumbar(pIdx, tipe) {
    const list = document.getElementById('pilihan-list-' + pIdx);
    list.innerHTML = ''; // bersihkan pilihan yang ada
    pCounters[pIdx] = 0; // reset counter
    
    const sumbar = [
        "Kabupaten Agam",
        "Kabupaten Dharmasraya",
        "Kabupaten Kepulauan Mentawai",
        "Kabupaten Lima Puluh Kota",
        "Kabupaten Padang Pariaman",
        "Kabupaten Pasaman",
        "Kabupaten Pasaman Barat",
        "Kabupaten Pesisir Selatan",
        "Kabupaten Sijunjung",
        "Kabupaten Solok",
        "Kabupaten Solok Selatan",
        "Kabupaten Tanah Datar",
        "Kota Padang",
        "Kota Bukittinggi",
        "Kota Padang Panjang",
        "Kota Pariaman",
        "Kota Payakumbuh",
        "Kota Sawahlunto",
        "Kota Solok"
    ];
    
    const icon = tipe === 'checkbox' ? 'fa-square' : tipe === 'dropdown' ? 'fa-list' : 'fa-circle';
    
    sumbar.forEach(kota => {
        const rowIdx = pCounters[pIdx]++;
        const html = buildPilihanRow(pIdx, rowIdx, tipe, icon);
        
        const div = document.createElement('div');
        div.innerHTML = html;
        const newRow = div.firstElementChild;
        
        const input = newRow.querySelector('input[type="text"]');
        if (input) input.value = kota;
        
        list.appendChild(newRow);
    });
}

function refreshQuestionUI(idx, newTipe) {
    const item = document.getElementById('q-item-' + idx);
    if (!item) return;
    
    // Simpan teks pertanyaan yang sudah diketik
    const textarea = item.querySelector(`textarea[name="pertanyaan[${idx}][teks]"]`);
    const savedText = textarea ? textarea.value : '';
    
    item.dataset.tipe = newTipe;
    item.innerHTML    = buildQuestionHTML(idx, newTipe);
    
    // Kembalikan teks pertanyaan
    const newTextarea = item.querySelector(`textarea[name="pertanyaan[${idx}][teks]"]`);
    if (newTextarea) {
        newTextarea.value = savedText;
        // Trigger resize
        newTextarea.style.height = 'auto';
        newTextarea.style.height = (newTextarea.scrollHeight) + 'px';
    }
    
    pCounters[idx]    = 2;
}

function hapusQ(idx) {
    const el = document.getElementById('q-item-' + idx);
    if (el) el.remove();
}

// Event listener di-handle di DOMContentLoaded di atas
</script>
@endsection
