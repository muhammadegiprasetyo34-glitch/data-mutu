@extends('layouts.admin')

@section('title', 'Dashboard Admin | SIDAMU')
@section('page_title', 'Dashboard')

@section('content')

<style>
    /* Custom Animations */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fade-up {
        opacity: 0;
        animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    
    .delay-100 { animation-delay: 0.1s; }
    .delay-200 { animation-delay: 0.2s; }
    .delay-300 { animation-delay: 0.3s; }

    /* Modern Scrollbar for table */
    .table-container::-webkit-scrollbar { height: 6px; }
    .table-container::-webkit-scrollbar-track { background: transparent; }
    .table-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
</style>

<div class="max-w-7xl mx-auto space-y-6 font-sans p-2 pb-12">
    
    <!-- HEADER -->
    <div class="flex flex-col md:flex-row md:items-center justify-between animate-fade-up glass-panel p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-pink-500 to-orange-400 flex items-center justify-center text-white text-xl shadow-lg shadow-pink-500/30">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <div>
                <h1 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">Dashboard Overview</h1>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">Welcome back, {{ Auth::user()->name }}!</p>
            </div>
        </div>
        <div class="mt-4 md:mt-0 flex gap-3 items-center">
            <button class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold transition-colors">
                <i class="fa-regular fa-calendar mr-2"></i> This Month
            </button>
            <a href="{{ route('jawaban.index') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold shadow-lg shadow-indigo-500/30 transition-all inline-block">
                <i class="fa-solid fa-download mr-2"></i> Report
            </a>
        </div>
    </div>

    <!-- TOP CHARTS ROW (MATCHING IMAGE) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Main Chart Area (2/3 width) -->
        <div class="lg:col-span-2 glass-panel p-6 scroll-animate delay-100">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-800 dark:text-white">Kuesioner Terkumpul</h2>
                    <p class="text-xs text-slate-400 mt-1 font-medium">Overview of Latest Month</p>
                </div>
                <div class="flex gap-4">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Responden
                    </div>
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                        <span class="w-2 h-2 rounded-full bg-pink-500"></span> Evaluasi
                    </div>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row gap-6">
                <!-- Left Stats in chart card -->
                <div class="w-full sm:w-1/3 space-y-6">
                    <div>
                        <div class="text-3xl font-black text-slate-800 dark:text-white">{{ $totalResponden }}</div>
                        <div class="text-xs font-medium text-slate-400 mt-1">Total Responden</div>
                    </div>
                    <div>
                        <div class="text-3xl font-black text-slate-800 dark:text-white">{{ $totalKuesioner }}</div>
                        <div class="text-xs font-medium text-slate-400 mt-1">Total Kuesioner</div>
                    </div>
                    <a href="{{ route('jawaban.index') }}" class="inline-block px-5 py-2.5 bg-pink-500 hover:bg-pink-600 text-white text-sm font-bold rounded-lg shadow-lg shadow-pink-500/30 transition-all w-fit">
                        Summary
                    </a>
                </div>
                <!-- Line Chart Canvas -->
                <div class="w-full sm:w-2/3 h-52 relative">
                    <canvas id="mainChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Donut Chart Area (1/3 width) -->
        <div class="glass-panel p-6 flex flex-col scroll-animate delay-200">
            <h2 class="text-lg font-bold text-slate-800 dark:text-white mb-6">Traffic / Evaluasi</h2>
            <div class="flex-1 relative flex items-center justify-center">
                <canvas id="donutChart" class="max-h-[160px]"></canvas>
            </div>
            <div class="grid grid-cols-3 gap-2 mt-6">
                <div class="text-center">
                    <div class="text-lg font-bold text-slate-800 dark:text-white">55%</div>
                    <div class="text-[10px] text-slate-400 font-semibold uppercase flex items-center justify-center gap-1 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span> Dosen
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-lg font-bold text-slate-800 dark:text-white">33%</div>
                    <div class="text-[10px] text-slate-400 font-semibold uppercase flex items-center justify-center gap-1 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-pink-500"></span> Tendik
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-lg font-bold text-slate-800 dark:text-white">12%</div>
                    <div class="text-[10px] text-slate-400 font-semibold uppercase flex items-center justify-center gap-1 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Lain
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $isAdminOrSuperadmin = Auth::user()->role && in_array(Auth::user()->role->name, ['admin', 'superadmin']);
    @endphp

    <!-- COLORFUL CARDS MIDDLE ROW -->
    <div class="grid grid-cols-1 sm:grid-cols-2 {{ $isAdminOrSuperadmin ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }} gap-6">
        <!-- Card 1: Pink -->
        <div class="scroll-animate delay-100 rounded-2xl p-6 bg-gradient-to-br from-rose-500 to-pink-500 text-white shadow-lg shadow-pink-500/20 relative overflow-hidden group hover:-translate-y-1 transition-transform">
            <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-4 translate-y-4 group-hover:scale-110 transition-transform"><i class="fa-solid fa-chart-line text-8xl"></i></div>
            <div class="relative z-10">
                <div class="text-sm font-semibold opacity-90 mb-1">Total Kuesioner</div>
                <div class="text-3xl font-black">{{ $totalKuesioner }}</div>
                <div class="mt-4 text-xs font-medium bg-white/20 w-fit px-3 py-1 rounded-full backdrop-blur-sm">
                    Jan 01 - Jan 10
                </div>
            </div>
        </div>

        <!-- Card 2: Purple -->
        <div class="rounded-2xl p-6 bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/20 relative overflow-hidden group hover:-translate-y-1 transition-transform">
            <div class="absolute -bottom-4 -right-4 opacity-20 group-hover:scale-110 transition-transform">
                <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
            </div>
            <div class="relative z-10">
                <div class="text-sm font-semibold opacity-90 mb-1">Total Responden</div>
                <div class="text-3xl font-black">{{ $totalResponden }}</div>
                <div class="mt-4 text-xs font-medium bg-white/20 w-fit px-3 py-1 rounded-full backdrop-blur-sm">
                    Current Period
                </div>
            </div>
        </div>

        <!-- Card 3: Blue -->
        <div class="rounded-2xl p-6 bg-gradient-to-br from-sky-400 to-blue-600 text-white shadow-lg shadow-blue-500/20 relative overflow-hidden group hover:-translate-y-1 transition-transform">
            <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-4 translate-y-4 group-hover:scale-110 transition-transform"><i class="fa-solid fa-calendar-check text-8xl"></i></div>
            <div class="relative z-10">
                <div class="text-sm font-semibold opacity-90 mb-1">Periode Aktif</div>
                <div class="text-3xl font-black">{{ $periodeAktif }}</div>
                <div class="mt-4 text-xs font-medium bg-white/20 w-fit px-3 py-1 rounded-full backdrop-blur-sm flex items-center gap-1">
                    Monthly <i class="fa-solid fa-chevron-down text-[10px]"></i>
                </div>
            </div>
        </div>

        @if($isAdminOrSuperadmin)
        <!-- Card 4: Orange -->
        <div class="rounded-2xl p-6 bg-gradient-to-br from-amber-400 to-orange-500 text-white shadow-lg shadow-orange-500/20 relative overflow-hidden group hover:-translate-y-1 transition-transform">
            <div class="absolute right-0 bottom-0 opacity-20 transform translate-x-4 translate-y-4 group-hover:scale-110 transition-transform"><i class="fa-solid fa-clock-rotate-left text-8xl"></i></div>
            <div class="relative z-10">
                <div class="text-sm font-semibold opacity-90 mb-1">Pending Validasi</div>
                <div class="text-3xl font-black">{{ $belumDivalidasi ?? '0' }}</div>
                <div class="mt-4 text-xs font-medium bg-white/20 w-fit px-3 py-1 rounded-full backdrop-blur-sm">
                    Needs Action
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- BOTTOM ROW: RECENT ACTIVITIES & TABLE -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        @if($isAdminOrSuperadmin)
        <!-- Recent Activities (1/3) -->
        <div class="glass-panel p-6 scroll-animate delay-100">
            <h2 class="text-sm font-bold text-slate-800 dark:text-white mb-6 uppercase tracking-wider">Recent Activities</h2>
            <div class="relative border-l-2 border-slate-100 dark:border-slate-700 ml-3 space-y-8 mt-4">
                
                <!-- Item 1 -->
                <div class="relative pl-6">
                    <div class="absolute -left-[11px] top-1 w-5 h-5 rounded-full bg-pink-500 border-4 border-white dark:border-slate-800 flex items-center justify-center shadow-sm"></div>
                    <div class="text-[10px] font-bold text-slate-400 mb-1">42 Mins Ago</div>
                    <div class="text-sm font-bold text-slate-800 dark:text-slate-200">Kuesioner Updated</div>
                    <div class="text-xs text-slate-500 mt-1">Admin updated a questionnaire PMB.</div>
                </div>

                <!-- Item 2 -->
                <div class="relative pl-6">
                    <div class="absolute -left-[11px] top-1 w-5 h-5 rounded-full bg-indigo-500 border-4 border-white dark:border-slate-800 flex items-center justify-center shadow-sm"></div>
                    <div class="text-[10px] font-bold text-slate-400 mb-1">1 Day Ago</div>
                    <div class="text-sm font-bold text-slate-800 dark:text-slate-200">New Respondent</div>
                    <div class="text-xs text-slate-500 mt-1">Budi submitted evaluation form.</div>
                </div>

                <!-- Item 3 -->
                <div class="relative pl-6">
                    <div class="absolute -left-[11px] top-1 w-5 h-5 rounded-full bg-sky-500 border-4 border-white dark:border-slate-800 flex items-center justify-center shadow-sm"></div>
                    <div class="text-[10px] font-bold text-slate-400 mb-1">2 Days Ago</div>
                    <div class="text-sm font-bold text-slate-800 dark:text-slate-200">Period Created</div>
                    <div class="text-xs text-slate-500 mt-1">Ganjil 2025 period was activated.</div>
                </div>

                <!-- Item 4 -->
                <div class="relative pl-6">
                    <div class="absolute -left-[11px] top-1 w-5 h-5 rounded-full bg-amber-500 border-4 border-white dark:border-slate-800 flex items-center justify-center shadow-sm"></div>
                    <div class="text-[10px] font-bold text-slate-400 mb-1">3 Days Ago</div>
                    <div class="text-sm font-bold text-slate-800 dark:text-slate-200">System Backup</div>
                    <div class="text-xs text-slate-500 mt-1">Automated backup completed.</div>
                </div>
            </div>
        </div>
        @endif

        <!-- Table -->
        <div class="{{ $isAdminOrSuperadmin ? 'lg:col-span-2' : 'lg:col-span-3' }} glass-panel p-6 flex flex-col scroll-animate delay-200">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-sm font-bold text-slate-800 dark:text-white uppercase tracking-wider">Kuesioner Terbaru</h2>
                    <p class="text-xs text-slate-400 mt-1 font-medium">Overview of Latest Questionnaires</p>
                </div>
                @if($isAdminOrSuperadmin)
                <div class="flex gap-2">
                    <a href="{{ route('kuesioner.create') }}" class="w-8 h-8 rounded-lg bg-pink-500 hover:bg-pink-600 text-white flex items-center justify-center shadow-md transition-colors"><i class="fa-solid fa-plus text-xs"></i></a>
                    <a href="{{ route('kuesioner.index') }}" class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-500 dark:text-slate-300 flex items-center justify-center transition-colors"><i class="fa-solid fa-gear text-xs"></i></a>
                </div>
                @endif
            </div>

            <div class="overflow-x-auto table-container flex-1">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-slate-800 text-white">
                            <th class="px-4 py-3 font-semibold rounded-l-lg text-xs tracking-wider">JUDUL KUESIONER</th>
                            <th class="px-4 py-3 font-semibold text-xs tracking-wider">JENIS</th>
                            <th class="px-4 py-3 font-semibold text-xs tracking-wider">PERIODE</th>
                            <th class="px-4 py-3 font-semibold rounded-r-lg text-xs tracking-wider text-center">STATUS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse($kuesionerTerbaru as $index => $k)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors">
                            <td class="px-4 py-3.5 font-bold text-slate-800 dark:text-slate-200">
                                {{ strlen($k->judul_kuesioner) > 30 ? substr($k->judul_kuesioner, 0, 30) . '...' : $k->judul_kuesioner }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-600 dark:text-slate-400 font-medium">{{ $k->jenis_evaluasi }}</td>
                            <td class="px-4 py-3.5 text-slate-500 dark:text-slate-400 font-medium">{{ $k->periodeEvaluasi->nama_periode ?? '-' }}</td>
                            <td class="px-4 py-3.5 text-center">
                                @if(strtolower($k->status) === 'aktif')
                                    <span class="inline-block px-3 py-1 rounded bg-pink-500 text-white text-[10px] font-bold uppercase tracking-wider">Aktif</span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded bg-indigo-500 text-white text-[10px] font-bold uppercase tracking-wider">Draft</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-400 italic font-medium">Belum ada data kuesioner.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 flex justify-between items-center text-xs font-semibold text-slate-400">
                <span>Showing 1 to {{ count($kuesionerTerbaru) }} of {{ $totalKuesioner }} entries</span>
                <div class="flex gap-1">
                    <a href="{{ route('kuesioner.index') }}" class="w-6 h-6 rounded-full flex items-center justify-center hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"><i class="fa-solid fa-chevron-left text-[10px]"></i></a>
                    <a href="{{ route('kuesioner.index') }}" class="w-6 h-6 rounded-full flex items-center justify-center bg-pink-500 text-white shadow-md shadow-pink-500/20">1</a>
                    <a href="{{ route('kuesioner.index') }}" class="w-6 h-6 rounded-full flex items-center justify-center hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">2</a>
                    <a href="{{ route('kuesioner.index') }}" class="w-6 h-6 rounded-full flex items-center justify-center hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors"><i class="fa-solid fa-chevron-right text-[10px]"></i></a>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // === MAIN LINE CHART (Smooth curve with gradient fill) ===
    const mainCtx = document.getElementById('mainChart');
    if (mainCtx) {
        const ctx = mainCtx.getContext('2d');
        
        // Gradient for line 1 (Indigo)
        const gradient1 = ctx.createLinearGradient(0, 0, 0, 300);
        gradient1.addColorStop(0, 'rgba(99, 102, 241, 0.4)');
        gradient1.addColorStop(1, 'rgba(99, 102, 241, 0)');
        
        // Gradient for line 2 (Pink)
        const gradient2 = ctx.createLinearGradient(0, 0, 0, 300);
        gradient2.addColorStop(0, 'rgba(236, 72, 153, 0.4)');
        gradient2.addColorStop(1, 'rgba(236, 72, 153, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [
                    {
                        label: 'Responden',
                        data: [10, 25, 15, 30, 22, 45],
                        borderColor: '#6366f1', // Indigo 500
                        backgroundColor: gradient1,
                        borderWidth: 3,
                        tension: 0.4, // Smooth curves
                        fill: true,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#6366f1',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Evaluasi',
                        data: [5, 15, 25, 12, 35, 18],
                        borderColor: '#ec4899', // Pink 500
                        backgroundColor: gradient2,
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#ec4899',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: '#94a3b8', font: { size: 10, weight: 'bold' } }
                    },
                    y: {
                        grid: { color: 'rgba(226, 232, 240, 0.5)', drawBorder: false },
                        border: { display: false },
                        ticks: { color: '#94a3b8', font: { size: 10, weight: 'bold' }, stepSize: 10 }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        });
    }

    // === DONUT CHART ===
    const donutCtx = document.getElementById('donutChart');
    if (donutCtx) {
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Dosen', 'Tendik', 'Lainnya'],
                datasets: [{
                    data: [55, 33, 12],
                    backgroundColor: [
                        '#6366f1', // Indigo
                        '#ec4899', // Pink
                        '#fbbf24'  // Amber
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '75%', // Make it thin like the image
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: { size: 12 },
                        bodyFont: { size: 12 },
                        padding: 10,
                        displayColors: true
                    }
                }
            }
        });
    }
});
</script>
@endsection
