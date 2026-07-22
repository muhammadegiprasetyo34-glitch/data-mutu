@extends('layouts.user')

@section('title', 'Isi Kuesioner | SIDAMU')
@section('page_title', 'Pengisian Kuesioner')

@section('content')
<div class="max-w-4xl mx-auto fade-in-up relative">
    
    <a href="{{ route('user.kuesioner') }}" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-slate-800 transition-colors mb-6 bg-white px-4 py-2 rounded-lg shadow-sm border border-slate-100">
        <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar
    </a>

    <div class="glass-panel rounded-t-3xl border-b-4 border-teal-500 p-8 md:p-10 relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-64 h-64 bg-teal-50 rounded-full blur-3xl"></div>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mb-2 relative z-10">{{ $kuesioner->judul_kuesioner }}</h1>
        <p class="text-sm font-medium text-slate-500 relative z-10 flex flex-wrap items-center gap-4">
            <span><i class="fa-solid fa-tag text-teal-500 mr-1"></i> {{ $kuesioner->jenis_evaluasi }}</span>
            <span><i class="fa-regular fa-calendar text-teal-500 mr-1"></i> {{ $kuesioner->periodeEvaluasi->nama_periode ?? '-' }} {{ $kuesioner->periodeEvaluasi->tahun_akademik ?? '' }}</span>
            <span><i class="fa-solid fa-calculator text-teal-500 mr-1"></i> {{ $kuesioner->metode_hitung }}</span>
        </p>
    </div>

    @if(isset($karyawanDinilai) && $karyawanDinilai)
    <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-2xl p-5 mt-4 shadow-lg text-white flex items-center gap-4">
        <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-user-tie text-white text-2xl"></i>
        </div>
        <div>
            <p class="text-xs font-bold text-emerald-200 uppercase tracking-wider mb-1">Karyawan yang Dinilai</p>
            <p class="text-xl font-extrabold text-white">{{ $karyawanDinilai->nama_karyawan ?: $karyawanDinilai->nama_lengkap }}</p>
            @if($karyawanDinilai->unit_kerja)
                <p class="text-sm text-emerald-200 mt-0.5"><i class="fa-solid fa-building mr-1"></i> {{ $karyawanDinilai->unit_kerja }}</p>
            @endif
        </div>
    </div>
    @endif

    <div class="bg-gradient-to-br from-teal-700 to-emerald-800 rounded-2xl p-8 mt-6 shadow-lg text-white relative overflow-hidden fade-in-up">
        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white opacity-5 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-scroll text-white text-lg"></i>
                </div>
                <h2 class="text-xl font-bold tracking-tight">Kata Pengantar</h2>
            </div>
            <div class="space-y-3 text-sm leading-relaxed text-teal-50">
                @if($kuesioner->kata_pengantar)
                    {!! nl2br(e($kuesioner->kata_pengantar)) !!}
                @else
                    <p>Assalamu'alaikum Warahmatullahi Wabarakatuh.</p>
                    <p>Dalam rangka meningkatkan mutu layanan dan kualitas pendidikan, kami memohon kesediaan Anda untuk berpartisipasi dalam pengisian kuesioner evaluasi ini.</p>
                    <p>Jawaban yang Anda berikan bersifat <strong class="text-white">rahasia</strong> dan hanya digunakan untuk kepentingan evaluasi internal.</p>
                    <p class="font-semibold text-white">Atas perhatian dan kerjasamanya, kami ucapkan terima kasih.</p>
                    <p class="text-teal-200 text-xs pt-1">— Tim Penjaminan Mutu Internal (PMI) —</p>
                @endif
            </div>
        </div>
    </div>

    <form action="{{ route('user.kuesioner.submit', $kuesioner->id) }}" method="POST" class="space-y-6 mt-6">
        @csrf
        <input type="hidden" name="r" value="{{ $responden->id }}">

        <div class="glass-panel rounded-2xl p-8 border border-slate-100 fade-in-up delay-100">
            <h2 class="text-lg font-extrabold text-slate-800 mb-6 flex items-center border-b border-slate-100 pb-4">
                <i class="fa-regular fa-id-card text-teal-500 mr-2 text-xl"></i> Identitas Responden
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $responden->nama_lengkap ?? $user->name) }}" required readonly
                        class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">NIM / NIP / ID <span class="text-red-500">*</span></label>
                    <input type="text" name="nim" value="{{ old('nim', $user->username) }}" required readonly
                        class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required readonly
                        class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed">
                </div>
                <div>
                    @if($responden->jenis_responden === 'tenaga_kependidikan')
                        <label class="block text-sm font-bold text-slate-700 mb-2">Unit Kerja <span class="text-red-500">*</span></label>
                        <input type="text" name="program_studi" value="{{ $responden->unit_kerja ?? '' }}" required readonly
                            class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed transition-all">
                    @else
                        <label class="block text-sm font-bold text-slate-700 mb-2">Program Studi <span class="text-red-500">*</span></label>
                        <input type="text" name="program_studi" value="{{ $responden->program_studi ?? '' }}" required readonly
                            class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed transition-all">
                    @endif
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Jenis Responden <span class="text-red-500">*</span></label>
                    @php
                        $jenisLabels = [
                            'mahasiswa_ta'        => 'Mahasiswa Tugas Akhir',
                            'mahasiswa_pmb_pkkmb' => 'Mahasiswa PMB & PKKMB',
                            'mahasiswa_pkkmb'     => 'Mahasiswa PKKMB',
                            'mahasiswa_pmb'       => 'Mahasiswa PMB',
                            'tenaga_kependidikan' => 'Tenaga Kependidikan',
                        ];
                        $jenisNow = $responden->jenis_responden ?? '';
                    @endphp
                    <input type="hidden" name="jenis_responden" value="{{ $jenisNow }}">
                    <div class="w-full px-4 py-3 bg-slate-100 border border-slate-200 rounded-xl text-slate-600 font-medium cursor-not-allowed flex items-center gap-2">
                        <i class="fa-solid fa-user-tag text-teal-500"></i>
                        {{ $jenisLabels[$jenisNow] ?? ucwords(str_replace('_', ' ', $jenisNow)) }}
                    </div>
                </div>
            </div>
        </div>

        {{-- DAFTAR PERTANYAAN --}}
        <div class="space-y-6 fade-in-up delay-200">
            <div class="bg-teal-50 border border-teal-100 p-4 rounded-xl flex items-start gap-3">
                <i class="fa-solid fa-circle-info text-teal-600 mt-1"></i>
                <div class="text-sm text-teal-800">
                    <p class="font-bold mb-1">Petunjuk Pengisian:</p>
                    <p>Berikan penilaian Anda dengan <strong>jujur</strong> untuk setiap pernyataan di bawah ini.</p>
                </div>
            </div>

            @if($kuesioner->pertanyaan->isEmpty())
                <div class="glass-panel p-8 rounded-2xl border border-slate-100 text-center">
                    <p class="text-slate-500">Kuesioner ini belum memiliki daftar pertanyaan.</p>
                </div>
            @else
                @php $nomorUrut = 1; @endphp
                @foreach($kuesioner->pertanyaan->load('pilihan') as $index => $p)
                    @if($p->tipe_pertanyaan === 'judul_bagian')
                        <div class="mt-8 mb-2 pb-2 border-b-2 border-slate-300">
                            <h2 class="text-xl font-bold text-slate-800 uppercase tracking-wide">{{ $p->teks_pertanyaan }}</h2>
                        </div>
                    @else
                        @php
                            $skalaMax = $p->skala_max ?? 5;
                            $labelMin = '1 (Sangat Tidak Puas)';
                            $labelMax = $skalaMax . ' (Sangat Puas)';
                            if ($skalaMax <= 3) { $labelMin = '1 (Tidak Setuju)'; $labelMax = $skalaMax . ' (Setuju)'; }
                            elseif ($skalaMax > 5) { $labelMin = '1 (Sangat Buruk)'; $labelMax = $skalaMax . ' (Sempurna)'; }
                            $tipeBadge = match($p->tipe_pertanyaan) {
                                'pilihan_ganda' => ['Pilih satu', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                'checkbox'      => ['Boleh pilih lebih dari satu', 'bg-amber-50 text-amber-700 border-amber-200'],
                                'dropdown'      => ['Pilih dari daftar', 'bg-purple-50 text-purple-700 border-purple-200'],
                                'rating'        => ['Rating Bintang', 'bg-yellow-50 text-yellow-700 border-yellow-200'],
                                'teks_singkat'  => ['Jawaban Singkat', 'bg-blue-50 text-blue-700 border-blue-200'],
                                'teks'          => ['Paragraf', 'bg-blue-50 text-blue-700 border-blue-200'],
                                default         => null,
                            };
                            $pilihanBersih = $p->pilihan->where('teks_pilihan', '!=', '_default_');
                        @endphp
                        <div class="glass-panel rounded-2xl p-6 border border-slate-100 hover:border-teal-200 transition-colors">
                            <div class="mb-5 flex items-start gap-2">
                                <span class="text-teal-500 shrink-0 mt-0.5 font-bold text-base">{{ $nomorUrut++ }}.</span>
                                <div class="flex-1">
                                @php
                                    $teksAsli = $p->teks_pertanyaan;
                                    $judulBaris = $teksAsli;
                                    $deskripsiBaris = null;
                                    
                                    // Gunakan Regex untuk memisahkan judul dari sisa teks
                                    if (preg_match('/^(.*?)(?:\s+-\s+Deskripsi:|\s+Deskripsi:|\n)(.*)$/isu', $teksAsli, $m)) {
                                        $judulBaris = trim($m[1]);
                                        $sisa = trim($m[2]);
                                        
                                        // Hapus jika judul terulang di dalam sisa teks
                                        $sisa = str_ireplace($judulBaris, '', $sisa);
                                        // Hapus kata 'Deskripsi', tanda baca yang tertinggal di awal
                                        $sisa = trim(preg_replace('/^(Deskripsi|:|-|\s)+/i', '', $sisa));
                                        
                                        // Ekstrak dan hapus kalimat yang berulang ganda (efek salah import DB)
                                        $sentences = array_map('trim', explode('.', $sisa));
                                        $sentences = array_filter($sentences, function($val) { return strlen($val) > 2; });
                                        $sentences = array_unique($sentences);
                                        
                                        $desk = implode('. ', $sentences);
                                        if (!empty($desk)) {
                                            $deskripsiBaris = 'Deskripsi: ' . $desk . '.';
                                        }
                                    }

                                    // ── Inline input detection for "fill in the blank" style questions ──
                                    $judulBarisHTML = e($judulBaris);
                                    $hasInlineInput = false;

                                    $dosenOptions = [];
                                    if (!empty($kuesioner->daftar_dosen) && $kuesioner->jenis_evaluasi === 'Tugas Akhir') {
                                        if (strpos($kuesioner->daftar_dosen, "\n") !== false) {
                                            $dosenOptions = array_filter(array_map('trim', explode("\n", $kuesioner->daftar_dosen)));
                                        } else {
                                            $parts = array_filter(array_map('trim', explode(',', $kuesioner->daftar_dosen)));
                                            foreach ($parts as $part) {
                                                if (count($dosenOptions) > 0 && preg_match('/^(M\.|S\.|B\.|A\.|Ph\.D|A\.Md\.|D\.)/i', $part)) {
                                                    $dosenOptions[count($dosenOptions) - 1] .= ', ' . $part;
                                                } else {
                                                    $dosenOptions[] = $part;
                                                }
                                            }
                                        }
                                    }

                                    // For teks_singkat, use jawaban[] so it submits as the main answer; otherwise teks_tambahan[]
                                    $inlineInputName = $p->tipe_pertanyaan === 'teks_singkat' ? 'jawaban['.$p->id.']' : 'teks_tambahan['.$p->id.']';
                                    
                                    if (!empty($dosenOptions)) {
                                        $inlineInputHtml = '<select name="'.$inlineInputName.'" class="ml-1 px-3 py-1 bg-white border border-slate-300 rounded-md text-sm text-slate-800 font-normal outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition-all inline-block w-48 md:w-64" required>';
                                        $inlineInputHtml .= '<option value="">-- Pilih Dosen --</option>';
                                        foreach ($dosenOptions as $dosenOption) {
                                            $inlineInputHtml .= '<option value="'.e($dosenOption).'">'.e($dosenOption).'</option>';
                                        }
                                        $inlineInputHtml .= '</select>';
                                    } else {
                                        $inlineInputHtml = '<input type="text" name="'.$inlineInputName.'" class="ml-1 px-3 py-1 bg-white border border-slate-300 rounded-md text-sm text-slate-800 font-normal outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-100 transition-all inline-block w-48 md:w-64" placeholder="Ketik nama dosen..." required>';
                                    }

                                    // ── Prioritas 1: Deteksi pola "Nama Dosen/Pembimbing X :" ──
                                    // Mendukung angka (1, 2, 3) DAN romawi (I, II, III)
                                    // Admin cukup tulis: "Nama Dosen Pembimbing 1 :" atau "Nama Pembimbing 2 :"
                                    $dosenPattern = '/^(.*?(?:Nama\s+)?(?:Dosen\s+)?Pembimbing\s+(?:I{1,3}|IV|V?I{0,3}|\d+)\s*:)\s*(.*)$/iu';
                                    if (preg_match($dosenPattern, $judulBaris, $dosenMatch)) {
                                        $labelPart = trim($dosenMatch[1]); // e.g. "Nama Dosen Pembimbing 1 :"
                                        $judulBarisHTML = e($labelPart) . ' ' . $inlineInputHtml;
                                        $hasInlineInput = true;
                                    }
                                    // ── Prioritas 2: Fallback — garis bawah (__), titik (...), elipsis (…) ──
                                    elseif (preg_match('/_{2,}|\.{3,}|\x{2026}+/u', $judulBaris)) {
                                        $judulBarisHTML = preg_replace('/_{2,}|\.{3,}|\x{2026}+/u', $inlineInputHtml, $judulBarisHTML);
                                        $hasInlineInput = true;
                                    }
                                @endphp

                                <span class="font-bold text-slate-800 text-base leading-snug flex items-center flex-wrap gap-1">{!! $judulBarisHTML !!}</span>

                                @if($deskripsiBaris)
                                    <p class="mt-1.5 text-sm text-slate-500 font-normal leading-relaxed">
                                        @php
                                            // Tampilkan label "Deskripsi:" dengan warna teal
                                            $deskTeks = $deskripsiBaris;
                                            if (preg_match('/^(Deskripsi\s*:\s*)(.+)$/su', $deskTeks, $dm)) {
                                                $labelDesk = $dm[1];
                                                $isiDesk   = $dm[2];
                                            } else {
                                                $labelDesk = '';
                                                $isiDesk   = $deskTeks;
                                            }
                                        @endphp
                                        @if($labelDesk)
                                            <span class="text-teal-600 font-semibold text-xs uppercase tracking-wide block mb-1">{{ rtrim($labelDesk, ' :') }}:</span>
                                        @endif
                                        {!! nl2br(e(trim($isiDesk))) !!}
                                    </p>
                                @endif

                                @if($tipeBadge)
                                    <span class="mt-2 inline-block text-[10px] font-bold border px-2 py-0.5 rounded-full {{ $tipeBadge[1] }}">{{ $tipeBadge[0] }}</span>
                                @endif
                            </div>
                        </div>

                        @if($p->tipe_pertanyaan === 'likert')
                            <div class="flex flex-wrap gap-3 ml-6">
                                @for($i = 1; $i <= $skalaMax; $i++)
                                    <label class="flex flex-col items-center cursor-pointer group">
                                        <input type="radio" name="jawaban[{{ $p->id }}]" value="{{ $i }}" required class="sr-only peer">
                                        <span class="w-11 h-11 flex items-center justify-center rounded-full border-2 border-slate-200 font-bold text-sm text-slate-500 peer-checked:bg-teal-600 peer-checked:border-teal-600 peer-checked:text-white group-hover:border-teal-400 group-hover:text-teal-600 transition-all">{{ $i }}</span>
                                    </label>
                                @endfor
                            </div>
                            <div class="flex justify-between ml-6 mt-3 text-[10px] uppercase tracking-wider text-slate-400 font-bold" style="max-width:{{ ($skalaMax * 3.25) }}rem">
                                <span>{{ $labelMin }}</span><span>{{ $labelMax }}</span>
                            </div>

                        @elseif($p->tipe_pertanyaan === 'rating')
                            <div class="ml-6 flex items-center gap-2" id="stars-{{ $p->id }}">
                                @for($i = 1; $i <= $skalaMax; $i++)
                                    <label class="cursor-pointer" title="{{ $i }} Bintang">
                                        <input type="radio" name="jawaban[{{ $p->id }}]" value="{{ $i }}" required class="sr-only peer">
                                        <i class="fa-solid fa-star text-3xl text-slate-200 peer-checked:text-yellow-400 hover:text-yellow-300 transition-colors star-icon" data-group="{{ $p->id }}" data-val="{{ $i }}"></i>
                                    </label>
                                @endfor
                            </div>
                            <p class="ml-6 mt-2 text-xs text-slate-400">Klik bintang untuk memberi nilai (1–{{ $skalaMax }})</p>

                        @elseif($p->tipe_pertanyaan === 'pilihan_ganda')
                            <div class="ml-6 space-y-2">
                                @forelse($pilihanBersih as $pil)
                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-teal-400 hover:bg-teal-50/40 cursor-pointer transition-all has-[:checked]:border-teal-500 has-[:checked]:bg-teal-50">
                                        <input type="radio" name="jawaban[{{ $p->id }}]" value="{{ $pil->id }}" required class="accent-teal-600 w-4 h-4 shrink-0">
                                        <span class="text-sm text-slate-700 flex-1">{{ $pil->teks_pilihan }}</span>
                                        <span class="text-[10px] font-bold text-teal-600 bg-teal-50 border border-teal-200 px-2 py-0.5 rounded-full shrink-0">Bobot: {{ $pil->bobot }}</span>
                                    </label>
                                @empty
                                    <p class="text-xs text-slate-400 italic">Belum ada pilihan tersedia.</p>
                                @endforelse
                            </div>

                        @elseif($p->tipe_pertanyaan === 'dropdown')
                            <div class="ml-6">
                                <select name="jawaban[{{ $p->id }}]" required
                                    class="w-full md:w-96 px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-teal-500 outline-none bg-white">
                                    <option value="">-- Pilih jawaban --</option>
                                    @foreach($pilihanBersih as $pil)
                                        <option value="{{ $pil->id }}">{{ $pil->teks_pilihan }} (Bobot: {{ $pil->bobot }})</option>
                                    @endforeach
                                </select>
                            </div>

                        @elseif($p->tipe_pertanyaan === 'checkbox')
                            <div class="ml-6 space-y-2">
                                @forelse($pilihanBersih as $pil)
                                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-amber-400 hover:bg-amber-50/40 cursor-pointer transition-all has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50">
                                        <input type="checkbox" name="jawaban_checkbox[{{ $p->id }}][]" value="{{ $pil->id }}" class="accent-amber-600 w-4 h-4 shrink-0">
                                        <span class="text-sm text-slate-700 flex-1">{{ $pil->teks_pilihan }}</span>
                                        <span class="text-[10px] font-bold text-amber-600 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full shrink-0">Bobot: {{ $pil->bobot }}</span>
                                    </label>
                                @empty
                                    <p class="text-xs text-slate-400 italic">Belum ada pilihan tersedia.</p>
                                @endforelse
                                <input type="hidden" name="pertanyaan_checkbox_ids[]" value="{{ $p->id }}">
                            </div>

                        @elseif($p->tipe_pertanyaan === 'teks_singkat')
                            @if(!$hasInlineInput)
                                <input type="text" name="jawaban[{{ $p->id }}]" required
                                    class="w-full ml-6 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 outline-none text-slate-800 transition-all"
                                    placeholder="Ketikkan jawaban singkat Anda...">
                            @endif

                        @else
                            <textarea name="jawaban[{{ $p->id }}]" rows="4" required
                                class="w-full ml-6 px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 outline-none text-slate-800 resize-none transition-all"
                                placeholder="Ketikkan jawaban Anda di sini..."></textarea>
                        @endif
                    </div>
                    @endif
                @endforeach
            @endif
        </div>

        <div class="pt-6 pb-12 fade-in-up delay-300">
            @if(!$kuesioner->pertanyaan->isEmpty())
                <button type="submit" class="w-full py-4 bg-teal-600 hover:bg-teal-700 text-white text-lg font-bold rounded-2xl shadow-lg shadow-teal-500/30 transition-all transform hover:-translate-y-1">
                    Kirim Jawaban Kuesioner <i class="fa-solid fa-paper-plane ml-2"></i>
                </button>
                <p class="text-center text-xs text-slate-400 mt-3">
                    <i class="fa-solid fa-shield-halved mr-1"></i>
                    Data Anda bersifat rahasia dan hanya digunakan untuk keperluan evaluasi mutu.
                </p>
            @endif
        </div>

    </form>
</div>

<script>
// Rating bintang: highlight semua bintang <= yang dipilih
document.querySelectorAll('.star-icon').forEach(star => {
    star.addEventListener('mouseenter', function() {
        const group = this.dataset.group;
        const val   = parseInt(this.dataset.val);
        document.querySelectorAll(`.star-icon[data-group="${group}"]`).forEach(s => {
            s.classList.toggle('text-yellow-300', parseInt(s.dataset.val) <= val);
            s.classList.toggle('text-slate-200',  parseInt(s.dataset.val) >  val);
        });
    });
    star.addEventListener('mouseleave', function() {
        const group   = this.dataset.group;
        const checked = document.querySelector(`input[name="jawaban[${group}]"]:checked`);
        const val     = checked ? parseInt(checked.value) : 0;
        document.querySelectorAll(`.star-icon[data-group="${group}"]`).forEach(s => {
            s.classList.toggle('text-yellow-400', parseInt(s.dataset.val) <= val);
            s.classList.toggle('text-slate-200',  parseInt(s.dataset.val) >  val);
        });
    });
});
</script>
@endsection
