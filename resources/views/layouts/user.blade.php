<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' || (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches) }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Responden SIDAMU')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], },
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
                background: rgba(255, 255, 255, 0.65);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.8);
                box-shadow: 0 4px 32px rgba(0, 0, 0, 0.05), inset 0 1px 0 rgba(255,255,255,0.9);
            }
            .dark .glass-panel {
                background: rgba(30, 41, 59, 0.65);
                border: 1px solid rgba(255, 255, 255, 0.1);
                box-shadow: 0 4px 32px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255,255,255,0.05);
            }
            .glass-input {
                @apply w-full bg-white/40 dark:bg-slate-900/40 backdrop-blur-md border border-white/80 dark:border-slate-700/80 rounded-2xl px-4 py-3 text-sm focus:bg-white/80 dark:focus:bg-slate-800/80 focus:ring-2 focus:ring-brand-400 focus:border-transparent dark:text-white transition-all duration-300 outline-none placeholder-slate-400 dark:placeholder-slate-500 shadow-inner;
            }
            table { @apply bg-transparent; }
            th, td { @apply border-b border-white/30 dark:border-slate-700/30; }
            tr:hover td { @apply bg-white/30 dark:bg-slate-700/30; }
            thead tr { @apply bg-white/40 dark:bg-slate-800/40 backdrop-blur-sm; }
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
            opacity: 0; 
            will-change: transform, opacity;
            backface-visibility: hidden;
        }
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(203, 213, 225, 0.5); border-radius: 10px; }
        .dark ::-webkit-scrollbar-thumb { background: rgba(71, 85, 105, 0.5); }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 flex flex-col min-h-screen transition-colors duration-300 relative" x-data="{ isProfileOpen: false, isMobileMenuOpen: false }">

    <!-- Vibrant Mesh Gradient Background with Watermark -->
    <div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none bg-slate-50/50 dark:bg-slate-900 flex items-center justify-center">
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

    <!-- Top Navbar -->
    <header class="bg-white/30 dark:bg-slate-900/40 backdrop-blur-xl border-b border-white/50 dark:border-slate-800/50 shadow-sm sticky top-0 z-50 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-brand-400 to-brand-600 rounded-2xl flex items-center justify-center shadow-lg shadow-brand-500/30">
                        <i class="fa-solid fa-chart-simple text-white text-lg"></i>
                    </div>
                    <span class="text-2xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-slate-800 to-slate-600 dark:from-white dark:to-slate-300 tracking-tight">SIDAMU</span>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('user.dashboard') }}" class="px-5 py-2.5 rounded-2xl font-bold text-sm transition-all {{ request()->routeIs('user.dashboard') ? 'bg-white/60 dark:bg-slate-800/60 backdrop-blur-sm shadow-sm border border-white/50 dark:border-slate-700/50 text-brand-600 dark:text-brand-400' : 'text-slate-500 dark:text-slate-400 hover:bg-white/40 dark:hover:bg-slate-800/40 hover:text-slate-800 dark:hover:text-slate-200' }}">Dashboard</a>
                    <a href="{{ route('user.kuesioner') }}" class="px-5 py-2.5 rounded-2xl font-bold text-sm transition-all {{ request()->routeIs('user.kuesioner*') ? 'bg-white/60 dark:bg-slate-800/60 backdrop-blur-sm shadow-sm border border-white/50 dark:border-slate-700/50 text-brand-600 dark:text-brand-400' : 'text-slate-500 dark:text-slate-400 hover:bg-white/40 dark:hover:bg-slate-800/40 hover:text-slate-800 dark:hover:text-slate-200' }}">Kuesioner Saya</a>
                </nav>

                <div class="flex items-center gap-3">
                    <!-- Theme Toggle -->
                    <button @click="darkMode = !darkMode" class="w-11 h-11 rounded-full bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm border border-white/60 dark:border-slate-700/50 flex items-center justify-center text-slate-500 dark:text-amber-300 hover:scale-105 transition-transform" title="Toggle Dark Mode">
                        <i class="fa-solid fa-moon" x-show="!darkMode"></i>
                        <i class="fa-solid fa-sun" x-show="darkMode" style="display: none;"></i>
                    </button>

                    <!-- Profile Desktop -->
                    <div class="hidden md:flex relative">
                        <div @click="isProfileOpen = !isProfileOpen" @click.outside="isProfileOpen = false" class="flex items-center gap-3 cursor-pointer bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm border border-white/60 dark:border-slate-700/50 hover:bg-white/80 dark:hover:bg-slate-700/80 py-1.5 pl-1.5 pr-4 rounded-full transition-colors shadow-sm">
                            <div class="w-9 h-9 rounded-full overflow-hidden shadow-inner shrink-0">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Responden') }}&background=0ea5e9&color=fff&rounded=true" alt="User" class="w-full h-full object-cover">
                            </div>
                            <p class="text-sm font-bold text-slate-700 dark:text-white">{{ Auth::user()->name ?? 'Responden' }}</p>
                            <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                        </div>
                        
                        <div x-show="isProfileOpen" x-transition.opacity.translate.y.-10px class="absolute right-0 top-full mt-2 w-48 glass-panel p-2 z-50 origin-top-right" style="display: none;">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 text-sm font-medium text-red-500 hover:bg-white/60 dark:hover:bg-slate-700/50 rounded-xl transition-colors">
                                    <i class="fa-solid fa-power-off"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Mobile menu button -->
                    <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="md:hidden text-slate-500 dark:text-slate-400 p-2.5 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm border border-white/60 dark:border-slate-700/50 rounded-full hover:text-brand-600 dark:hover:text-brand-400">
                        <i class="fa-solid fa-bars text-xl" x-show="!isMobileMenuOpen"></i>
                        <i class="fa-solid fa-xmark text-xl" x-show="isMobileMenuOpen" style="display: none;"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="isMobileMenuOpen" x-transition.opacity class="md:hidden absolute top-full left-0 right-0 glass-panel mx-4 mt-2 p-4 z-40" style="display: none;">
            <div class="space-y-1 mb-4">
                <a href="{{ route('user.dashboard') }}" class="block px-4 py-3 rounded-2xl text-base font-bold {{ request()->routeIs('user.dashboard') ? 'bg-white/60 dark:bg-slate-700/50 text-brand-600 dark:text-brand-400' : 'text-slate-600 dark:text-slate-300 hover:bg-white/40 dark:hover:bg-slate-800/50' }}">Dashboard</a>
                <a href="{{ route('user.kuesioner') }}" class="block px-4 py-3 rounded-2xl text-base font-bold {{ request()->routeIs('user.kuesioner*') ? 'bg-white/60 dark:bg-slate-700/50 text-brand-600 dark:text-brand-400' : 'text-slate-600 dark:text-slate-300 hover:bg-white/40 dark:hover:bg-slate-800/50' }}">Kuesioner Saya</a>
            </div>
            <div class="border-t border-white/50 dark:border-slate-700/50 pt-4 mt-2">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-3 text-red-500 font-bold rounded-2xl hover:bg-white/60 dark:hover:bg-slate-700/50">
                        <i class="fa-solid fa-power-off mr-2"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 relative animate-fade-up">
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-sm font-semibold p-4 rounded-2xl border border-emerald-100 dark:border-emerald-500/20 flex items-center gap-3 shadow-sm">
                <i class="fa-solid fa-circle-check text-base"></i>
                <div>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 text-sm font-semibold p-4 rounded-2xl border border-red-100 dark:border-red-500/20 flex items-center gap-3 shadow-sm">
                <i class="fa-solid fa-triangle-exclamation text-base"></i>
                <div>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white/30 dark:bg-slate-900/40 backdrop-blur-md border-t border-white/50 dark:border-slate-800/50 mt-auto transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <p class="text-center text-sm font-medium text-slate-500 dark:text-slate-400">
                &copy; {{ date('Y') }} Sistem Informasi Data Mutu. All rights reserved.
            </p>
        </div>
    </footer>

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
