<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pertanyaan Kuesioner</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; overflow-x: hidden; }
        .fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(30px); }
        .delay-100 { animation-delay: 0.1s; } .delay-200 { animation-delay: 0.2s; }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
        .glass-panel { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.8); }
    </style>
</head>
<body class="text-slate-800 p-4 md:p-10 min-h-screen relative">

    <div class="fixed top-[-10%] right-[-5%] w-[40rem] h-[40rem] bg-indigo-100 rounded-full mix-blend-multiply filter blur-[100px] opacity-60 pointer-events-none z-0"></div>

    <div class="max-w-7xl mx-auto space-y-8 relative z-10 fade-in-up">

        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('kuesioner.index') }}" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors duration-300">
                <span class="w-8 h-8 rounded-full bg-white shadow-sm flex items-center justify-center mr-3 hover:-translate-x-1 transition-transform">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </span>
                Kembali ke Daftar Kuesioner
            </a>
        </div>

        @if(session('success'))
            <div class="glass-panel border-l-4 border-emerald-500 text-emerald-800 p-5 rounded-2xl shadow-sm flex items-center justify-between fade-in-up">
                <p class="font-medium">{{ session('success') }}</p>
                <button onclick="this.parentElement.style.display='none'" class="text-emerald-500 font-bold text-xl">&times;</button>
            </div>
        @endif
        @if ($errors->any())
            <div class="glass-panel border-l-4 border-red-500 text-red-800 p-5 rounded-2xl shadow-sm fade-in-up">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <!-- Header Info Kuesioner -->
        <div class="bg-gradient-to-br from-indigo-900 to-slate-900 rounded-3xl p-8 md:p-10 shadow-2xl text-white flex items-center justify-between relative overflow-hidden fade-in-up delay-100">
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-white opacity-5 rounded-full blur-2xl"></div>
            <div class="relative z-10">
                <div class="text-indigo-300 text-sm font-semibold tracking-widest uppercase mb-2">Penyusunan Soal</div>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight mb-3">{{ $kuesioner->judul_kuesioner }}</h1>
                <div class="flex items-center gap-4 text-slate-300 text-sm">
                    <span class="bg-white/10 px-3 py-1 rounded-full">Metode: {{ strtoupper($kuesioner->metode_hitung) }}</span>
                    <span class="bg-white/10 px-3 py-1 rounded-full">Periode: {{ $kuesioner->periodeEvaluasi->nama_periode ?? '-' }}</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8 fade-in-up delay-200">
            
            <!-- BAGIAN KIRI: Form Tambah Pertanyaan -->
            <div class="w-full lg:w-1/3">
                <div class="glass-panel rounded-3xl p-8 shadow-xl border border-white sticky top-10">
                    <h3 class="text-xl font-extrabold text-slate-800 mb-2 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Buat Pertanyaan Baru
                    </h3>
                    <p id="insert-position-label" class="text-xs text-slate-400 mb-6 hidden">
                        <i class="fa-solid fa-arrow-down mr-1"></i>
                        <span id="insert-position-text"></span>
                        <button type="button" onclick="clearInsertPosition()" class="ml-2 text-red-400 hover:text-red-600 font-bold">✕ Batal</button>
                    </p>
                    <form id="form-pertanyaan" action="{{ route('pertanyaan.store', $kuesioner->id) }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="insert_after" id="insert-after-input" value="">
                        <div id="pertanyaan-container" class="-mx-4 md:mx-0">
                            <!-- Pertanyaan diinject oleh JS -->
                        </div>
                        <button type="submit" class="w-full py-3.5 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/30 transition-all duration-300 transform hover:-translate-y-1">
                            Simpan ke Daftar
                        </button>
                    </form>
                </div>
            </div>

            <!-- BAGIAN KANAN: Daftar Pertanyaan yang Sudah Ada -->
            <div class="w-full lg:w-2/3 space-y-4">
                @if($pertanyaan->isEmpty())
                    <div class="glass-panel rounded-3xl p-12 text-center flex flex-col items-center justify-center border-dashed border-2 border-slate-300">
                        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center text-slate-300 mb-4">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-700">Belum Ada Pertanyaan</h4>
                        <p class="text-slate-500 mt-2">Silakan mulai menambahkan pertanyaan melalui form di samping.</p>
                    </div>
                @else
                    @foreach($pertanyaan as $index => $p)
                        {{-- Tombol sisipkan sebelum pertanyaan pertama --}}
                        @if($index === 0)
                            <div class="flex items-center gap-2 group/insert">
                                <div class="flex-1 h-px bg-slate-200 group-hover/insert:bg-emerald-300 transition-colors"></div>
                                <button type="button" onclick="setInsertPosition(0, 'Disisipkan di awal (sebelum No. 1)')" 
                                    class="flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-semibold text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 border border-transparent hover:border-emerald-200 rounded-full transition-all opacity-0 group-hover/insert:opacity-100" title="Sisipkan soal di awal">
                                    <i class="fa-solid fa-plus text-[9px]"></i> Sisipkan di sini
                                </button>
                                <div class="flex-1 h-px bg-slate-200 group-hover/insert:bg-emerald-300 transition-colors"></div>
                            </div>
                        @endif

                        <div class="glass-panel rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow border-l-4 border-indigo-500 flex flex-col sm:flex-row gap-4 justify-between items-start group">
                            <div class="flex gap-4 w-full">
                                <div class="w-10 h-10 shrink-0 bg-indigo-100 text-indigo-700 font-bold rounded-full flex items-center justify-center">
                                    {{ $index + 1 }}
                                </div>
                                <div class="flex-1">
                                    <div class="text-lg font-medium text-slate-800 mb-2 leading-snug">
                                        @php
                                            $teks = e($p->teks_pertanyaan);
                                            $teks = preg_replace('/([a-z0-9])(Deskripsi:|Keterangan:)/i', '$1 <br> $2', $teks);
                                            $teks = preg_replace('/(Deskripsi:|Keterangan:)\s*/i', '<span class="font-bold text-slate-600 text-[14px] block mt-2 mb-1"><i class="fa-solid fa-circle-info mr-1 opacity-70"></i> $1</span><span class="text-slate-500 text-[14px] font-normal block leading-relaxed">', $teks, -1, $count);
                                            if ($count > 0) {
                                                $teks .= '</span>';
                                            }
                                        @endphp
                                        {!! nl2br($teks) !!}
                                    </div>
                                    <div class="flex items-center gap-2 mt-3">
                                        <div class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-600 rounded-full text-xs font-semibold uppercase tracking-wider">
                                            @if($p->tipe_pertanyaan == 'likert' || $p->tipe_pertanyaan == 'rating')
                                                {{ ucfirst($p->tipe_pertanyaan) }} 1–{{ $p->skala_max ?? 5 }}
                                            @else
                                                {{ str_replace('_', ' ', strtoupper($p->tipe_pertanyaan)) }}
                                            @endif
                                        </div>
                                    </div>

                                    @if($p->pilihan->isNotEmpty())
                                        <div class="mt-4 pl-4 border-l-2 border-indigo-100 space-y-2">
                                            @foreach($p->pilihan as $pil)
                                                <div class="flex items-center gap-2 text-sm text-slate-600">
                                                    @if($p->tipe_pertanyaan === 'checkbox')
                                                        <i class="fa-regular fa-square text-slate-300"></i>
                                                    @elseif($p->tipe_pertanyaan === 'pilihan_ganda')
                                                        <i class="fa-regular fa-circle text-slate-300"></i>
                                                    @else
                                                        <i class="fa-solid fa-caret-right text-slate-300"></i>
                                                    @endif
                                                    <span class="flex-1">{{ $pil->teks_pilihan }}</span>
                                                    @if($pil->bobot > 0 && $pil->teks_pilihan !== '_default_')
                                                        <span class="text-xs font-medium bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full border border-emerald-100">Bobot: {{ $pil->bobot }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="shrink-0 mt-4 sm:mt-0 sm:opacity-0 group-hover:opacity-100 transition-opacity flex items-center gap-2">
                                <a href="{{ route('pertanyaan.edit', $p->id) }}" class="p-2.5 bg-indigo-50 hover:bg-indigo-500 text-indigo-500 hover:text-white rounded-xl transition-colors shadow-sm" title="Edit Pertanyaan">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('pertanyaan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin menghapus pertanyaan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2.5 bg-rose-50 hover:bg-rose-500 text-rose-500 hover:text-white rounded-xl transition-colors shadow-sm" title="Hapus Pertanyaan">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Tombol sisipkan setelah pertanyaan ini --}}
                        <div class="flex items-center gap-2 group/insert">
                            <div class="flex-1 h-px bg-slate-200 group-hover/insert:bg-emerald-300 transition-colors"></div>
                            <button type="button" onclick="setInsertPosition({{ $p->urutan }}, 'Disisipkan setelah No. {{ $index + 1 }}')" 
                                class="flex items-center gap-1.5 px-3 py-1.5 text-[11px] font-semibold text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 border border-transparent hover:border-emerald-200 rounded-full transition-all opacity-0 group-hover/insert:opacity-100" title="Sisipkan soal setelah No. {{ $index + 1 }}">
                                <i class="fa-solid fa-plus text-[9px]"></i> Sisipkan di sini
                            </button>
                            <div class="flex-1 h-px bg-slate-200 group-hover/insert:bg-emerald-300 transition-colors"></div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    {{-- TYPE PICKER MODAL --}}
    <div id="type-picker-overlay" class="fixed inset-0 bg-black/40 z-50 hidden items-center justify-center" onclick="closeTypePicker()">
        <div class="bg-white rounded-2xl shadow-2xl w-80 max-h-[80vh] overflow-y-auto" onclick="event.stopPropagation()">
            <div class="p-4 border-b border-slate-100">
                <h3 class="font-bold text-slate-800">Pilih Tipe Pertanyaan</h3>
            </div>
            <div id="type-picker-list" class="p-2"></div>
        </div>
    </div>

</body>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

let pickerTarget = null;
let pCounters = {};

document.addEventListener('DOMContentLoaded', () => {
    initSingleQuestion();
});

function initSingleQuestion() {
    const idx = 0;
    const container = document.getElementById('pertanyaan-container');
    const div = document.createElement('div');
    div.id = 'q-item-' + idx;
    div.dataset.tipe = 'pilihan_ganda';
    div.className = 'bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden group transition-all hover:shadow-md hover:border-indigo-200';
    div.innerHTML = buildQuestionHTML(idx, 'pilihan_ganda');
    container.appendChild(div);
    pCounters[idx] = 2;
}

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
        newTextarea.style.height = 'auto';
        newTextarea.style.height = (newTextarea.scrollHeight) + 'px';
    }
    
    pCounters[idx]    = 2;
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
        </div>`;
    } else if (tipe === 'rating') {
        inputSection = `
        <div class="px-5 pb-4 flex items-center gap-3">
            <span class="text-xs text-slate-500 font-medium">Jumlah bintang</span>
            <select name="pertanyaan[${idx}][skala_max]" class="px-2 py-1 border border-slate-200 rounded-lg text-sm bg-white w-16 text-center">
                <option value="3">3</option><option value="4">4</option><option value="5" selected>5</option>
            </select>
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
                placeholder="Tulis Pertanyaan..."
                onInput="this.style.height='auto';this.style.height=this.scrollHeight+'px'"></textarea>
        </div>
        <div class="shrink-0 flex items-center gap-2">
            <button type="button" onclick="openTypePicker(${idx})"
                class="flex items-center gap-2 px-3 py-1.5 text-xs font-semibold rounded-lg border ${colorCls} hover:opacity-80 transition-opacity whitespace-nowrap">
                <i class="fa-solid ${cfg.icon}"></i> ${cfg.label}
            </button>
        </div>
    </div>
    ${inputSection}
    </div>`;
}

function bobotDefaultHTML(idx) {
    return `
    <div class="mt-3 flex items-center gap-2">
        <label class="text-xs font-semibold text-slate-500">Bobot default:</label>
        <input type="number" name="pertanyaan[${idx}][bobot_default]" value="" placeholder="0" min="0" step="0.01"
            class="w-20 px-2 py-1 border border-slate-200 rounded-lg text-sm text-center focus:border-indigo-400 outline-none">
    </div>`;
}

function buildPilihanRow(pIdx, rowIdx, tipe, icon) {
    return `
    <div class="pilihan-row flex items-center gap-2 group/row">
        <span class="text-slate-300 text-sm"><i class="fa-${tipe==='checkbox'?'regular':'solid'} ${icon}"></i></span>
        <input type="text" name="pertanyaan[${pIdx}][pilihan][${rowIdx}][teks]" required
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

// ── Insert Position (sisipkan soal) ──
function setInsertPosition(afterUrutan, labelText) {
    document.getElementById('insert-after-input').value = afterUrutan;
    document.getElementById('insert-position-text').textContent = labelText;
    document.getElementById('insert-position-label').classList.remove('hidden');
    
    // Highlight the label
    const label = document.getElementById('insert-position-label');
    label.classList.add('bg-emerald-50', 'border', 'border-emerald-200', 'text-emerald-700', 'px-3', 'py-2', 'rounded-lg');
    
    // Scroll to form
    document.getElementById('form-pertanyaan').scrollIntoView({ behavior: 'smooth', block: 'start' });
    
    // Focus the textarea
    setTimeout(() => {
        const textarea = document.querySelector('#pertanyaan-container textarea');
        if (textarea) textarea.focus();
    }, 500);
}

function clearInsertPosition() {
    document.getElementById('insert-after-input').value = '';
    document.getElementById('insert-position-label').classList.add('hidden');
    const label = document.getElementById('insert-position-label');
    label.classList.remove('bg-emerald-50', 'border', 'border-emerald-200', 'text-emerald-700', 'px-3', 'py-2', 'rounded-lg');
}
</script>
</html>
