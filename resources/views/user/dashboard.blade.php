@extends('layouts.user')

@section('title', 'Dashboard Responden | SIDAMU')
@section('page_title', 'Beranda')

@section('content')

{{-- ══════════════════════════════════════════════════
     HERO BANNER
══════════════════════════════════════════════════ --}}
<div class="relative rounded-[2.5rem] overflow-hidden mb-10 shadow-glass animate-fade-up"
     style="background: linear-gradient(135deg, #0f766e 0%, #0891b2 60%, #6366f1 100%);">
    <div class="absolute -top-16 -right-16 w-64 h-64 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
    <div class="absolute -bottom-10 -left-10 w-48 h-48 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
    <div class="absolute top-8 right-48 w-24 h-24 bg-cyan-300/20 rounded-full blur-xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between p-8 md:p-12 gap-8">
        <div class="flex-1">
            <div class="inline-flex items-center gap-2 bg-white/10 text-white text-xs font-semibold px-4 py-2 rounded-full mb-6 backdrop-blur-md border border-white/20 shadow-inner">
                <span class="w-2.5 h-2.5 bg-emerald-400 rounded-full animate-pulse shadow-[0_0_10px_rgba(52,211,153,0.8)]"></span>
                Sistem Aktif · {{ now()->translatedFormat('l, d F Y') }}
            </div>

            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4 leading-tight tracking-tight">
                Halo, {{ $user->name }}! 👋
            </h2>
            <p class="text-white/80 text-base leading-relaxed mb-8 max-w-xl font-medium">
                Selamat datang di <strong class="text-white">SIDAMU</strong> — Sistem Informasi Data Mutu Universitas Metamedia.
            </p>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('user.kuesioner') }}"
                   class="inline-flex items-center gap-2 bg-white text-brand-700 font-bold px-6 py-3.5 rounded-2xl shadow-[0_8px_20px_rgba(0,0,0,0.1)] hover:shadow-[0_12px_25px_rgba(0,0,0,0.15)] hover:-translate-y-1 transition-all duration-300 text-sm">
                    <i class="fa-solid fa-clipboard-list"></i> Lihat Kuesioner
                </a>
                @if($kuesionerAktif > 0)
                <span class="inline-flex items-center gap-2 bg-amber-400 text-amber-900 text-xs font-bold px-5 py-3.5 rounded-2xl shadow-lg shadow-amber-500/20 animate-bounce">
                    <i class="fa-solid fa-bell"></i> {{ $kuesionerAktif }} Menunggu
                </span>
                @endif
            </div>
        </div>

        <div class="shrink-0 grid grid-cols-2 gap-4 w-full md:w-auto">
            <div class="bg-white/10 backdrop-blur-md rounded-3xl p-6 text-white text-center min-w-[140px] border border-white/20 shadow-glass">
                <p class="text-5xl font-extrabold tracking-tight">{{ $kuesionerAktif }}</p>
                <p class="text-[10px] text-white/80 mt-2 font-bold uppercase tracking-widest">Kuesioner Aktif</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-3xl p-6 text-white text-center min-w-[140px] border border-white/20 shadow-glass">
                <p class="text-5xl font-extrabold tracking-tight">{{ $totalJawabanDikirim }}</p>
                <p class="text-[10px] text-white/80 mt-2 font-bold uppercase tracking-widest">Sudah Diisi</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-3xl p-6 text-white text-center col-span-2 border border-white/20 shadow-glass">
                <div class="flex justify-between text-sm mb-3">
                    <span class="font-bold">Progress</span>
                    <span class="font-extrabold">{{ $progressPct }}%</span>
                </div>
                <div class="w-full bg-white/20 rounded-full h-3 shadow-inner overflow-hidden">
                    <div class="bg-emerald-400 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $progressPct }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════
     STAT CARDS ROW
══════════════════════════════════════════════════ --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-10 scroll-animate">
    @php
        $statusVal  = $responden->status_validasi ?? 'pending';
        $statusMap  = [
            'valid'   => ['bg-emerald-50 dark:bg-emerald-500/10', 'text-emerald-600 dark:text-emerald-400', 'bg-emerald-100 dark:bg-emerald-500/20', 'fa-circle-check', 'Tervalidasi'],
            'pending' => ['bg-amber-50 dark:bg-amber-500/10',   'text-amber-600 dark:text-amber-400',   'bg-amber-100 dark:bg-amber-500/20',   'fa-clock',        'Menunggu'],
            'tidak'   => ['bg-rose-50 dark:bg-rose-500/10',    'text-rose-600 dark:text-rose-400',    'bg-rose-100 dark:bg-rose-500/20',    'fa-circle-xmark', 'Tidak Valid'],
        ];
        [$cardBg, $textCl, $iconBg, $iconIco, $statusLabel] = $statusMap[$statusVal] ?? $statusMap['pending'];
    @endphp
    
    <div class="glass-panel p-6 group {{ $cardBg }}">
        <div class="w-12 h-12 {{ $iconBg }} {{ $textCl }} rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform shadow-sm">
            <i class="fa-solid {{ $iconIco }} text-xl"></i>
        </div>
        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Status Akun</p>
        <p class="text-lg font-extrabold {{ $textCl }} mt-1">{{ $statusLabel }}</p>
    </div>

    <div class="glass-panel p-6 group">
        <div class="w-12 h-12 bg-blue-50 dark:bg-blue-500/20 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform shadow-sm">
            <i class="fa-solid fa-user-tag text-xl"></i>
        </div>
        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Kategori</p>
        <p class="text-lg font-extrabold text-slate-800 dark:text-white mt-1">{{ $jenisResponden ? ucwords($jenisResponden) : '-' }}</p>
    </div>

    <div class="glass-panel p-6 group">
        <div class="flex justify-between items-start mb-4">
            <div class="w-12 h-12 bg-orange-50 dark:bg-orange-500/20 text-orange-500 dark:text-orange-400 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-sm">
                <i class="fa-regular fa-folder-open text-xl"></i>
            </div>
            @if($kuesionerAktif > 0)
            <span class="text-[10px] font-bold text-red-600 bg-red-100 px-3 py-1 rounded-full animate-pulse">Baru</span>
            @endif
        </div>
        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Tersedia</p>
        <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ $kuesionerAktif }}</p>
    </div>

    <div class="glass-panel p-6 group">
        <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform shadow-sm">
            <i class="fa-regular fa-calendar-check text-xl"></i>
        </div>
        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-bold uppercase tracking-wider">Periode</p>
        <p class="text-base font-extrabold text-indigo-700 dark:text-indigo-400 mt-1 leading-snug">{{ $periodeAktif->nama_periode ?? '-' }}</p>
    </div>
</div>

{{-- ══════════════════════════════════════════════════
     ROW 2 — Kuesioner Terbaru + Profil
══════════════════════════════════════════════════ --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10 scroll-animate">
    
    {{-- Kuesioner Terbaru --}}
    <div class="lg:col-span-2 glass-panel overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 dark:border-slate-700/50 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-brand-50 dark:bg-brand-500/20 text-brand-600 dark:text-brand-400 rounded-2xl flex items-center justify-center shadow-inner">
                    <i class="fa-solid fa-clipboard-list text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white">Kuesioner Terbaru</h3>
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Siap untuk Anda isi</p>
                </div>
            </div>
            <a href="{{ route('user.kuesioner') }}" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:bg-brand-50 dark:hover:bg-brand-500/20 px-4 py-2 rounded-xl transition-colors">Lihat Semua</a>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-700/50">
            
            @forelse($kuesionerTerbaru as $k)
            @php
                $sudahIsi = $k->is_filled ?? false;
                
                $jenisColor = match($k->jenis_evaluasi) {
                    'PMB & PKKMB' => 'bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400',
                    'Tugas Akhir' => 'bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400',
                    'Tenaga Kependidikan' => 'bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400',
                    default => 'bg-slate-50 dark:bg-slate-500/10 text-slate-600 dark:text-slate-400',
                };
            @endphp

            <div class="px-8 py-6 hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors group">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center flex-wrap gap-2 mb-3">
                            <span class="text-[10px] font-bold px-3 py-1 rounded-lg {{ $jenisColor }} uppercase tracking-wider">{{ $k->jenis_evaluasi }}</span>
                            @if($sudahIsi)
                            <span class="text-[10px] font-bold px-3 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 uppercase tracking-wider"><i class="fa-solid fa-check mr-1"></i> Sudah Diisi</span>
                            @endif
                        </div>
                        <p class="text-lg font-bold text-slate-800 dark:text-white mb-1">{{ $k->judul_kuesioner }}</p>
                        
                        {{-- Tampilkan nama karyawan yang dinilai (Kinerja Karyawan) --}}
                        @if($k->karyawan || (isset($k->assigned_responden) && $k->jenis_evaluasi === 'Kinerja Karyawan' && !$k->karyawan_id && strtolower($k->assigned_responden->jenis_responden) === 'tenaga_kependidikan'))
                        @php
                            $targetKaryawan = $k->karyawan ?: $k->assigned_responden;
                        @endphp
                        <p class="text-xs font-bold text-emerald-700 dark:text-emerald-400 mb-1.5 flex items-center gap-1.5 bg-emerald-50/50 dark:bg-emerald-500/5 px-2.5 py-1 rounded-lg border border-emerald-100/50 dark:border-emerald-500/10 w-fit">
                            <i class="fa-solid fa-user-tie text-[10px]"></i>
                            Menilai Karyawan: <span class="font-extrabold">{{ $targetKaryawan->nama_karyawan ?: $targetKaryawan->nama_lengkap }}</span>
                            @if($targetKaryawan->unit_kerja)
                                <span class="font-normal text-slate-400">({{ $targetKaryawan->unit_kerja }})</span>
                            @endif
                        </p>
                        @endif

                        @if($sudahIsi)
                        <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 mt-2 flex items-center gap-1.5 bg-emerald-50/30 dark:bg-emerald-500/5 px-3 py-2 rounded-xl border border-emerald-100/40 dark:border-emerald-500/10 w-fit animate-fade-up">
                            <i class="fa-solid fa-circle-check"></i> Kuesioner ini sudah Anda isi. Terima kasih!
                        </p>
                        @endif

                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400 flex items-center gap-2 mt-2">
                            <i class="fa-regular fa-calendar"></i> {{ $k->periodeEvaluasi->nama_periode ?? '-' }}
                        </p>
                    </div>
                    @if(!$sudahIsi)
                    <a href="{{ route('user.kuesioner.isi', ['id' => $k->id, 'r' => $k->current_responden_id ?? null]) }}" class="inline-flex items-center gap-2 text-sm font-bold bg-brand-600 hover:bg-brand-500 text-white px-5 py-3 rounded-2xl transition-all hover:-translate-y-1 shadow-md shadow-brand-500/20 whitespace-nowrap">
                        Isi Sekarang <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                    @else
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 bg-emerald-50 dark:bg-emerald-500/10 px-4 py-2.5 rounded-2xl border border-emerald-100 dark:border-emerald-500/20 whitespace-nowrap cursor-default">
                        <i class="fa-solid fa-circle-check text-emerald-500"></i> Sudah Diisi
                    </span>
                    @endif
                </div>
            </div>
            @empty
            <div class="px-8 py-16 text-center">
                <div class="w-20 h-20 bg-slate-50 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-inbox text-3xl text-slate-300 dark:text-slate-600"></i>
                </div>
                <p class="font-bold text-slate-700 dark:text-slate-300 mb-1">Kosong</p>
                <p class="text-sm text-slate-500 dark:text-slate-400">Tidak ada kuesioner baru saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Profil & Bantuan --}}
    <div class="space-y-8">
        <div class="glass-panel overflow-hidden p-6">
            <div class="flex flex-col items-center text-center">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=f0f9ff&color=0ea5e9&size=128&bold=true"
                     class="w-24 h-24 rounded-full border-[4px] border-white dark:border-slate-800 shadow-md mb-4">
                <h3 class="text-xl font-extrabold text-slate-800 dark:text-white">{{ $user->name }}</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-1">{{ $user->email }}</p>
            </div>
            
            <div class="mt-6 space-y-3">
                <div class="bg-slate-50 dark:bg-slate-700/30 p-4 rounded-2xl border border-slate-100 dark:border-slate-700/50 flex items-center gap-4">
                    <i class="fa-solid fa-id-badge text-brand-500 text-xl"></i>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">NIM / NIK</p>
                        <p class="text-sm font-bold text-slate-700 dark:text-white">{{ $user->username ?? '-' }}</p>
                    </div>
                </div>
                <div class="bg-slate-50 dark:bg-slate-700/30 p-4 rounded-2xl border border-slate-100 dark:border-slate-700/50 flex items-center gap-4">
                    <i class="fa-solid fa-graduation-cap text-indigo-500 text-xl"></i>
                    <div>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Program Studi</p>
                        <p class="text-sm font-bold text-slate-700 dark:text-white">{{ $responden->program_studi ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-panel p-6 bg-gradient-to-br from-slate-800 to-slate-900 text-white border border-slate-700 shadow-xl relative overflow-hidden group">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/5 rounded-full blur-xl group-hover:scale-150 transition-transform duration-700"></div>
            <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-xl mb-4 backdrop-blur-sm border border-white/10 shadow-inner">
                <i class="fa-solid fa-headset text-emerald-400"></i>
            </div>
            <h3 class="text-lg font-bold mb-2">Butuh Bantuan?</h3>
            <p class="text-sm text-slate-300 font-medium mb-6 leading-relaxed">Tim IT Support kami siap membantu kendala sistem Anda (Fast Response).</p>
            <a href="https://wa.me/6282269055139" target="_blank" class="inline-flex items-center justify-center w-full bg-emerald-500 hover:bg-emerald-400 text-white font-bold py-3.5 rounded-xl transition-all hover:-translate-y-1 shadow-[0_4px_15px_rgba(16,185,129,0.3)] text-sm gap-2">
                <i class="fa-brands fa-whatsapp text-lg"></i> Chat IT Support
            </a>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════
     UNIVERSITAS METAMEDIA LANDING PAGE (GEN Z VIBES)
══════════════════════════════════════════════════ --}}
<div class="relative rounded-[3rem] overflow-hidden p-8 md:p-12 shadow-2xl mb-10 animate-fade-up delay-300 group border"
     style="background: rgba(255, 255, 255, 0.4); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border-color: rgba(255, 255, 255, 0.6);">
    
    <!-- Background Accents (Lightweight CSS Only) -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-purple-400/20 rounded-full blur-[80px] pointer-events-none transition-transform duration-1000 group-hover:scale-110"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-blue-400/20 rounded-full blur-[80px] pointer-events-none transition-transform duration-1000 group-hover:scale-110"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-white/20 via-transparent to-transparent pointer-events-none"></div>
    
    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <!-- Text Content -->
        <div>
            <div class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-500 to-blue-500 text-white text-[10px] sm:text-xs font-extrabold px-4 py-2 rounded-full mb-6 shadow-lg shadow-purple-500/30 hover:scale-105 transition-transform cursor-default uppercase tracking-widest border border-white/20">
                <i class="fa-solid fa-sparkles text-amber-300"></i> Kampus Era Digital
            </div>
            
            <h2 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-transparent bg-clip-text bg-gradient-to-br from-slate-800 to-slate-500 dark:from-white dark:to-slate-400 mb-6 leading-[1.1] tracking-tight">
                Universitas<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-600 via-indigo-500 to-blue-500 drop-shadow-sm">
                    Metamedia
                </span>
            </h2>
            
            <p class="text-slate-600 dark:text-slate-300 text-sm sm:text-base md:text-lg leading-relaxed mb-8 font-medium max-w-lg">
                Pusat inovasi teknologi & kreativitas digital. Kami mencetak talenta <span class="font-bold text-purple-600 dark:text-purple-400">Gen-Z</span> yang siap menghadapi tantangan masa depan dengan kurikulum adaptif, fasilitas modern, dan lingkungan belajar yang super fun! ✨🚀
            </p>

            <div class="flex flex-col sm:flex-row gap-4 mb-10">
                <a href="https://wa.me/6282269055139" target="_blank" 
                   class="inline-flex items-center justify-center gap-3 bg-gradient-to-r from-emerald-400 to-emerald-500 text-white font-bold px-7 py-4 rounded-[1.5rem] shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:-translate-y-1 transition-all duration-300">
                    <i class="fa-brands fa-whatsapp text-2xl"></i>
                    <div class="text-left">
                        <span class="block text-[10px] uppercase tracking-wider opacity-80">Hubungi Kami</span>
                        <span class="block text-sm">IT Support (WA)</span>
                    </div>
                </a>
                <a href="https://www.instagram.com/univ.metamedia/" target="_blank"
                   class="inline-flex items-center justify-center gap-3 bg-gradient-to-tr from-yellow-400 via-pink-500 to-purple-600 text-white font-bold px-7 py-4 rounded-[1.5rem] shadow-lg shadow-pink-500/30 hover:shadow-purple-500/50 hover:-translate-y-1 transition-all duration-300">
                    <i class="fa-brands fa-instagram text-2xl"></i>
                    <div class="text-left">
                        <span class="block text-[10px] uppercase tracking-wider opacity-90">Follow Updates</span>
                        <span class="block text-sm">@univ.metamedia</span>
                    </div>
                </a>
            </div>
            
            <!-- Tags -->
            <div class="flex flex-wrap items-center gap-4 text-slate-600 dark:text-slate-300 text-xs sm:text-sm font-bold">
                <div class="flex items-center gap-2.5 bg-white/50 dark:bg-slate-800/50 px-4 py-2 rounded-2xl shadow-sm border border-white/60 dark:border-slate-700/50 hover:-translate-y-0.5 transition-transform cursor-default">
                    <span class="text-lg">🎓</span> Kampus Modern
                </div>
                <div class="flex items-center gap-2.5 bg-white/50 dark:bg-slate-800/50 px-4 py-2 rounded-2xl shadow-sm border border-white/60 dark:border-slate-700/50 hover:-translate-y-0.5 transition-transform cursor-default">
                    <span class="text-lg">💻</span> Fokus Digital
                </div>
                <div class="flex items-center gap-2.5 bg-white/50 dark:bg-slate-800/50 px-4 py-2 rounded-2xl shadow-sm border border-white/60 dark:border-slate-700/50 hover:-translate-y-0.5 transition-transform cursor-default">
                    <span class="text-lg">🌟</span> Terakreditasi B
                </div>
            </div>
        </div>
        
        <!-- BENTO GRID (Visual Graphics) -->
        <div class="grid grid-cols-2 gap-4 h-full min-h-[400px]">
            <div class="space-y-4 pt-8">
                <!-- Box 1 -->
                <div class="h-[55%] rounded-[2.5rem] overflow-hidden shadow-xl border border-white/60 dark:border-slate-700/50 hover:-translate-y-2 hover:scale-[1.02] transition-all duration-500 group/img relative bg-gradient-to-br from-indigo-400 to-purple-500">
                    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-20"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center">
                        <i class="fa-solid fa-graduation-cap text-6xl text-white/90 drop-shadow-md mb-4 group-hover/img:scale-110 transition-transform duration-500"></i>
                        <span class="text-white font-extrabold text-lg drop-shadow-sm">Lulusan Kompeten</span>
                    </div>
                </div>
                <!-- Box 2 -->
                <div class="h-[45%] rounded-[2rem] overflow-hidden shadow-lg border border-white/60 dark:border-slate-700/50 hover:-translate-y-2 hover:scale-[1.02] transition-all duration-500 group/img relative bg-gradient-to-br from-emerald-400 to-teal-500">
                    <div class="absolute inset-0 flex flex-col items-center justify-center p-4">
                        <i class="fa-solid fa-laptop-code text-5xl text-white/90 drop-shadow-md group-hover/img:-rotate-12 transition-transform duration-500"></i>
                    </div>
                </div>
            </div>
            
            <div class="space-y-4">
                <!-- Box 3 -->
                <div class="h-[45%] rounded-[2rem] overflow-hidden shadow-lg border border-white/60 dark:border-slate-700/50 hover:-translate-y-2 hover:scale-[1.02] transition-all duration-500 group/img relative bg-gradient-to-br from-amber-400 to-orange-500">
                    <div class="absolute inset-0 flex flex-col items-center justify-center p-4 text-center">
                        <div class="flex -space-x-4 mb-2 group-hover/img:scale-110 transition-transform duration-500">
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-blue-400"></div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-purple-400"></div>
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-pink-400"></div>
                        </div>
                        <span class="text-white font-bold text-sm drop-shadow-sm">Komunitas Kreatif</span>
                    </div>
                </div>
                <!-- Box 4 -->
                <div class="h-[55%] rounded-[2.5rem] overflow-hidden shadow-xl border border-white/60 dark:border-slate-700/50 hover:-translate-y-2 hover:scale-[1.02] transition-all duration-500 group/img relative bg-gradient-to-br from-rose-400 to-pink-500">
                    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/diagonal-stripes.png')] opacity-20"></div>
                    <div class="absolute inset-0 flex flex-col items-center justify-center p-6 text-center">
                        <i class="fa-solid fa-building-columns text-6xl text-white/90 drop-shadow-md mb-4 group-hover/img:scale-110 transition-transform duration-500"></i>
                        <span class="text-white font-extrabold text-lg drop-shadow-sm">Fasilitas Modern</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
