<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin SIDAMU')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff', 100: '#e0f2fe', 200: '#bae6fd', 300: '#7dd3fc',
                            400: '#38bdf8', 500: '#0ea5e9', 600: '#0284c7', 700: '#0369a1',
                            800: '#075985', 900: '#0c4a6e',
                        }
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .glass-panel {
                @apply rounded-[2rem] transition-all duration-300;
                background: rgba(255, 255, 255, 0.75);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.8);
                box-shadow: 0 4px 32px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255,255,255,0.9);
            }
            .dark .glass-panel {
                background: rgba(30, 41, 59, 0.65);
                border-color: rgba(71, 85, 105, 0.5);
                box-shadow: 0 4px 32px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255,255,255,0.05);
            }
            .glass-input {
                @apply w-full rounded-2xl px-4 py-3 text-sm transition-all duration-300 outline-none font-medium;
                background: rgba(255,255,255,0.7);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                border: 1px solid rgba(203, 213, 225, 0.6);
            }
            .dark .glass-input {
                background: rgba(30,41,59,0.6);
                border-color: rgba(71,85,105,0.5);
                color: white;
            }
            .glass-input:focus {
                background: rgba(255,255,255,0.95);
                border-color: #38bdf8;
                box-shadow: 0 0 0 3px rgba(56,189,248,0.2);
            }
            .sidebar-link {
                @apply flex items-center px-4 py-3 rounded-2xl font-medium transition-all duration-300 relative overflow-hidden;
                color: #64748b;
            }
            .sidebar-link:hover {
                background: rgba(255,255,255,0.6);
                color: #0284c7;
            }
            .dark .sidebar-link { color: #94a3b8; }
            .dark .sidebar-link:hover { background: rgba(51,65,85,0.6); color: #38bdf8; }
            .sidebar-active {
                background: rgba(255,255,255,0.85) !important;
                color: #0284c7 !important;
                font-weight: 700;
                box-shadow: 0 2px 8px rgba(0,0,0,0.06);
                border: 1px solid rgba(255,255,255,0.9);
            }
            .dark .sidebar-active {
                background: rgba(51,65,85,0.7) !important;
                color: #38bdf8 !important;
                border-color: rgba(71,85,105,0.5);
            }
            .sidebar-active::before {
                content: '';
                @apply absolute left-0 top-1/4 bottom-1/4 w-1 bg-brand-500 rounded-r-full;
            }
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Performance-optimized animation */
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(30px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-fade-up { 
            animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; 
            will-change: transform, opacity;
            backface-visibility: hidden;
        }
        .delay-100 { animation-delay: 100ms; opacity: 0; }
        .delay-200 { animation-delay: 200ms; opacity: 0; }
        .delay-300 { animation-delay: 300ms; opacity: 0; }
        
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(203, 213, 225, 0.5); border-radius: 10px; }
        .dark ::-webkit-scrollbar-thumb { background: rgba(71, 85, 105, 0.5); }
    </style>
</head>
<body class="text-slate-800 dark:text-slate-200 flex h-screen overflow-hidden antialiased bg-slate-50 dark:bg-slate-900 transition-colors duration-300 relative"
      x-data="{ 
          isProfileOpen: false, 
          isNotificationOpen: false,
          isMobileMenuOpen: false
      }">

    <!-- Vibrant Mesh Gradient Background with Watermark -->
    <div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none bg-slate-50/50 dark:bg-slate-900 flex items-center justify-center md:pl-[280px]">
        <!-- Giant Watermark Logo & Text -->
        <div class="absolute flex items-center justify-center gap-8 -translate-y-10 select-none">
            <img src="{{ asset('logo.png') }}" alt="Logo Universitas Metamedia" class="w-[12vw] h-auto opacity-70 hover:opacity-100 transition-opacity drop-shadow-2xl" />
            <div class="font-black text-[18vw] text-slate-400 dark:text-slate-800 tracking-tighter whitespace-nowrap leading-none mt-4 mix-blend-multiply dark:mix-blend-screen opacity-30 dark:opacity-40">
                SIDAMU
            </div>
        </div>

        <!-- Top Left Indigo -->
        <div class="absolute top-[-20%] left-[-10%] w-[60%] h-[60%] rounded-full bg-indigo-400/30 dark:bg-indigo-600/20 blur-[120px]"></div>
        <!-- Bottom Right Pink/Rose -->
        <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[60%] rounded-full bg-rose-400/30 dark:bg-rose-900/20 blur-[120px]"></div>
        <!-- Center Right Blue -->
        <div class="absolute top-[30%] right-[-5%] w-[40%] h-[40%] rounded-full bg-blue-400/30 dark:bg-blue-800/20 blur-[100px]"></div>
        <!-- Bottom Left Purple -->
        <div class="absolute bottom-[10%] left-[-5%] w-[40%] h-[40%] rounded-full bg-purple-400/30 dark:bg-purple-900/20 blur-[100px]"></div>
        <!-- Center subtle cyan for brightness -->
        <div class="absolute top-[40%] left-[30%] w-[30%] h-[30%] rounded-full bg-cyan-300/20 dark:bg-cyan-900/20 blur-[100px]"></div>
    </div>

    <!-- Overlay for mobile sidebar -->
    <div x-show="isMobileMenuOpen" @click="isMobileMenuOpen = false" class="fixed inset-0 bg-slate-900/30 backdrop-blur-sm z-40 md:hidden" x-transition.opacity style="display: none;"></div>

    <!-- Sidebar -->
    <aside :class="isMobileMenuOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed md:static inset-y-0 left-0 w-[280px] bg-white/40 dark:bg-slate-800/40 backdrop-blur-xl flex flex-col md:translate-x-0 border-r border-white/50 dark:border-slate-700/50 z-50 transition-transform duration-300 ease-out">
        <!-- Logo -->
        <div class="h-24 flex items-center px-8 border-b border-white/50 dark:border-slate-700/50 shrink-0">
            <img src="{{ asset('assets/images/logo-metamedia.png') }}" alt="Logo" class="w-10 h-10 mr-3 object-contain drop-shadow-md">
            <span class="text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-slate-800 to-slate-600 dark:from-white dark:to-slate-300 tracking-tight flex-1">SIDAMU</span>
            <button @click="isMobileMenuOpen = false" class="md:hidden text-slate-400 hover:text-slate-600 dark:hover:text-white p-2">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        
        <!-- Navigation -->
        <div class="flex-1 overflow-y-auto py-6 px-4">
            <nav class="space-y-1">
                <p class="px-4 text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-3">Menu Utama</p>
                
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link mb-1 {{ request()->routeIs('admin.dashboard') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-border-all w-8 text-lg opacity-80"></i>
                    <span>Dashboard</span>
                </a>
                
                @if(Auth::user()->role && in_array(Auth::user()->role->name, ['admin', 'superadmin']))
                <p class="px-4 mt-8 mb-3 text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Master Data</p>
                
                <a href="{{ route('periode-evaluasi.index') }}" class="sidebar-link mb-1 {{ request()->routeIs('periode-evaluasi.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-regular fa-calendar w-8 text-lg opacity-80"></i>
                    <span>Periode Evaluasi</span>
                </a>
                <a href="{{ route('jenis-evaluasi.index') }}" class="sidebar-link mb-1 {{ request()->routeIs('jenis-evaluasi.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-tags w-8 text-lg opacity-80"></i>
                    <span>Jenis Evaluasi</span>
                </a>
                <a href="{{ route('kuesioner.index') }}" class="sidebar-link mb-1 {{ request()->routeIs('kuesioner.*', 'pertanyaan.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-regular fa-file-lines w-8 text-lg opacity-80"></i>
                    <span>Kuesioner</span>
                </a>
                <a href="{{ route('responden.index') }}" class="sidebar-link mb-1 {{ request()->routeIs('responden.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-regular fa-user w-8 text-lg opacity-80"></i>
                    <span>Responden</span>
                </a>
                <a href="{{ route('jawaban.index') }}" class="sidebar-link mb-1 {{ request()->routeIs('jawaban.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-list-check w-8 text-lg opacity-80"></i>
                    <span>Data Jawaban</span>
                </a>
                @endif

                <p class="px-4 mt-8 mb-3 text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Laporan & Analisis</p>
                <a href="{{ route('hasil-evaluasi.index') }}" class="sidebar-link mb-1 {{ request()->routeIs('hasil-evaluasi.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-chart-pie w-8 text-lg opacity-80"></i>
                    <span>Hasil Evaluasi</span>
                </a>
                @if(Auth::user()->role && in_array(Auth::user()->role->name, ['admin', 'superadmin']))
                <a href="{{ url('/analisis') }}" class="sidebar-link mb-1 {{ request()->is('analisis*') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-calculator w-8 text-lg opacity-80"></i>
                    <span>Hitung Algoritma</span>
                </a>
                @endif

                @if(Auth::user()->role && Auth::user()->role->name == 'superadmin')
                <p class="px-4 mt-8 mb-3 text-[10px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest">Sistem</p>
                <a href="{{ route('kelola-admin.index') }}" class="sidebar-link mb-1 {{ request()->routeIs('kelola-admin.*') ? 'sidebar-active' : '' }}">
                    <i class="fa-solid fa-shield-halved w-8 text-lg opacity-80"></i>
                    <span>Kelola Admin</span>
                </a>
                @endif
            </nav>
        </div>
        
        <!-- Bottom Logout -->
        <div class="p-5 border-t border-slate-200/50 dark:border-slate-700/50 shrink-0">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 text-slate-600 dark:text-slate-300 bg-slate-100/50 dark:bg-slate-700/50 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-500/20 dark:hover:text-red-400 rounded-2xl transition-all font-semibold">
                    <i class="fa-solid fa-power-off"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- Header -->
        <header class="h-24 bg-white/40 dark:bg-slate-900/40 backdrop-blur-xl flex items-center justify-between px-6 lg:px-10 z-10 sticky top-0 border-b border-white/50 dark:border-slate-700/50 shrink-0">
            <div class="flex items-center gap-4">
                <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="md:hidden text-slate-500 hover:text-brand-600 dark:hover:text-brand-400 transition-colors p-2.5 rounded-xl">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <div class="hidden sm:block">
                    <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white tracking-tight">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Selamat datang, {{ Auth::user()->name ?? 'Admin' }} 👋</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Theme Toggle -->
                <button @click="darkMode = !darkMode" class="w-11 h-11 rounded-full bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm border border-white/60 dark:border-slate-600/50 flex items-center justify-center text-slate-500 dark:text-amber-300 hover:scale-105 transition-all shadow-sm" title="Toggle Dark Mode">
                    <i class="fa-solid fa-moon" x-show="!darkMode"></i>
                    <i class="fa-solid fa-sun" x-show="darkMode" style="display: none;"></i>
                </button>
                
                <!-- Profile -->
                <div class="relative ml-2">
                    <div @click="isProfileOpen = !isProfileOpen" @click.outside="isProfileOpen = false" class="flex items-center gap-3 cursor-pointer p-1.5 pr-4 rounded-full bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm border border-white/60 dark:border-slate-600/50 hover:bg-white/80 dark:hover:bg-slate-700/80 transition-all shadow-sm">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'A') }}&background=0ea5e9&color=fff&rounded=true" alt="User" class="w-9 h-9 rounded-full shadow-inner">
                        <span class="text-sm font-bold hidden sm:block dark:text-white">{{ Auth::user()->name ?? 'Admin' }}</span>
                        <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                    </div>
                    
                    <div x-show="isProfileOpen" x-transition.opacity.translate.y.-10px class="absolute right-0 mt-3 w-48 glass-panel p-2 z-50 origin-top-right" style="display: none;">
                        <div class="px-4 py-2 border-b border-white/30 dark:border-slate-600/30 mb-2">
                            <p class="text-xs text-slate-400">Login sebagai</p>
                            <p class="font-bold text-sm dark:text-white">{{ Auth::user()->name ?? 'Admin' }}</p>
                        </div>
                        <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-white/60 dark:hover:bg-slate-700/50 rounded-xl transition-colors">
                            <i class="fa-regular fa-user"></i> Profil
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-red-500 hover:bg-white/60 dark:hover:bg-red-500/10 rounded-xl transition-colors">
                                <i class="fa-solid fa-power-off"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main View Area -->
        <main class="flex-1 overflow-y-auto px-4 sm:px-6 lg:px-10 py-8 scroll-smooth">
            <div class="max-w-7xl mx-auto">
                <!-- Alerts -->
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-100/50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 rounded-2xl flex items-center gap-4 animate-fade-up">
                        <div class="w-10 h-10 rounded-full bg-emerald-500 flex items-center justify-center text-white shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-emerald-800 dark:text-emerald-400 text-sm">Berhasil</h4>
                            <p class="text-sm font-medium text-emerald-600 dark:text-emerald-500">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-100/50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-2xl flex items-center gap-4 animate-fade-up">
                        <div class="w-10 h-10 rounded-full bg-red-500 flex items-center justify-center text-white shrink-0">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-red-800 dark:text-red-400 text-sm">Gagal</h4>
                            <p class="text-sm font-medium text-red-600 dark:text-red-500">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <div class="animate-fade-up delay-100">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    @stack('modals')

    <!-- Scroll Animation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-up');
                        entry.target.classList.remove('opacity-0');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

            document.querySelectorAll('.scroll-animate').forEach((el) => {
                el.classList.add('opacity-0');
                observer.observe(el);
            });
        });
    </script>
</body>
</html>
