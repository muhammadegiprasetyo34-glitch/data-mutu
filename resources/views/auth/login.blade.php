<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIDAMU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], },
                    colors: {
                        brand: {
                            50: '#f0f9ff', 100: '#e0f2fe', 200: '#bae6fd', 300: '#7dd3fc',
                            400: '#38bdf8', 500: '#00a3ff', 600: '#0284c7', 700: '#0369a1',
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fbff; overflow: hidden; }
        
        /* Floating Circles Background */
        .circle { position: absolute; border-radius: 50%; background-color: #00a3ff; }
        .c-1 { width: 120px; height: 120px; top: 10%; left: -20px; }
        .c-2 { width: 40px; height: 40px; top: 5%; left: 8%; }
        .c-3 { width: 25px; height: 25px; top: 12%; left: 15%; }
        .c-4 { width: 150px; height: 150px; bottom: -30px; right: -20px; }
        .c-5 { width: 35px; height: 35px; bottom: 8%; right: 5%; }
        .c-6 { width: 15px; height: 15px; bottom: 12%; right: 10%; }
        .c-7 { width: 35px; height: 35px; top: 15%; right: 3%; }

        /* Custom Input Underline */
        .input-underline {
            border: none;
            border-bottom: 2px solid #e2e8f0;
            border-radius: 0;
            background: transparent;
            transition: all 0.3s ease;
        }
        .input-underline:focus {
            outline: none;
            border-bottom: 2px solid #8b5cf6; /* purple focus line like image */
            box-shadow: none;
        }

        /* Custom Animations */
        @keyframes fadeInSlow {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-slow {
            animation: fadeInSlow 1.5s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
            opacity: 0;
        }

        /* SVG Curve overlay for image */
        .curve-overlay {
            position: absolute;
            top: 0;
            bottom: 0;
            right: -1px;
            width: 150px;
            height: 100%;
            fill: #ffffff;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen text-slate-800 relative">

    <!-- Decorative Circles -->
    <div class="circle c-1"></div>
    <div class="circle c-2"></div>
    <div class="circle c-3"></div>
    <div class="circle c-4"></div>
    <div class="circle c-5"></div>
    <div class="circle c-6"></div>
    <div class="circle c-7"></div>

    <!-- Main Container -->
    <div class="relative z-10 w-full max-w-5xl bg-white rounded-[2rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)] flex overflow-hidden h-[600px] animate-fade-in-slow" x-data="{
        showForgotModal: false,
        step: 1,
        resetEmail: '',
        otp: '',
        newPassword: '',
        loading: false,
        message: '',
        error: '',
        
        async sendCode() {
            this.loading = true; this.message = ''; this.error = '';
            try {
                let res = await fetch('{{ route('password.send-code') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ email: this.resetEmail })
                });
                let data = await res.json();
                if(res.ok) { this.message = data.message; this.step = 2; }
                else { this.error = data.message || 'Gagal mengirim kode.'; }
            } catch(e) { this.error = 'Terjadi kesalahan sistem.'; }
            this.loading = false;
        },
        async verifyCode() {
            this.loading = true; this.message = ''; this.error = '';
            try {
                let res = await fetch('{{ route('password.verify-code') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ email: this.resetEmail, otp: this.otp })
                });
                let data = await res.json();
                if(res.ok) { this.message = data.message; this.step = 3; }
                else { this.error = data.message || 'OTP tidak valid.'; }
            } catch(e) { this.error = 'Terjadi kesalahan sistem.'; }
            this.loading = false;
        },
        async resetPassword() {
            this.loading = true; this.message = ''; this.error = '';
            try {
                let res = await fetch('{{ route('password.reset-submit') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ email: this.resetEmail, otp: this.otp, password: this.newPassword })
                });
                let data = await res.json();
                if(res.ok) { 
                    this.message = 'Password berhasil direset! Silakan login.';
                    setTimeout(() => { this.showForgotModal = false; this.step = 1; this.message = ''; }, 2000);
                }
                else { this.error = data.message || 'Gagal reset password.'; }
            } catch(e) { this.error = 'Terjadi kesalahan sistem.'; }
            this.loading = false;
        }
    }">
        
        <!-- Left Side: Image -->
        <div class="hidden md:block w-[45%] relative bg-slate-900">
            <!-- Background Image -->
            <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Mountain" class="absolute inset-0 w-full h-full object-cover opacity-60">
            
            <!-- Content overlay -->
            <div class="absolute inset-0 p-12 flex flex-col justify-center text-white z-10">
                <h2 class="text-4xl font-light mb-4">Selamat Datang di Website SIDAMU</h2>
                <p class="text-sm text-slate-200 mb-8 max-w-xs leading-relaxed">
                    Sistem Informasi Data Mutu memfasilitasi evaluasi pelayanan dan kinerja secara terpadu untuk peningkatan kualitas berkelanjutan.
                </p>
                <button class="px-6 py-2 border border-white rounded-full w-fit hover:bg-white hover:text-slate-900 transition-colors text-sm font-medium">
                    Learn More
                </button>
            </div>

            <!-- Wavy SVG Separator -->
            <svg class="curve-overlay" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M100 0 C 40 20, 100 80, 0 100 L 100 100 Z" fill="#ffffff" />
                <path d="M100 0 L 100 100 L 100 0 Z" fill="#ffffff" />
            </svg>
            <div class="absolute right-0 top-0 w-16 h-full bg-white rounded-l-[100%] shadow-[-10px_0_15px_rgba(0,0,0,0.05)] transform translate-x-8"></div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full md:w-[55%] p-8 sm:p-12 relative flex flex-col justify-center">

            <div class="max-w-sm mx-auto w-full mt-10">
                <h1 class="text-3xl font-normal text-slate-900 mb-3">Login</h1>
                <p class="text-xs text-slate-500 mb-8 leading-relaxed">
                    Silakan masukkan email/username dan password Anda untuk masuk ke dalam dasbor SIDAMU.
                </p>

                <!-- Alerts -->
                @if(session('success'))
                    <div class="bg-emerald-50 text-emerald-600 text-xs font-semibold p-3 rounded-lg mb-4">
                        <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 text-red-500 text-xs font-semibold p-3 rounded-lg mb-4">
                        <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="bg-red-50 text-red-500 text-xs font-semibold p-3 rounded-lg mb-4">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        {{ $errors->first('username') ?: ($errors->first('role') ?: ($errors->first('password') ?: 'Username atau password salah.')) }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" class="space-y-6" x-data="{ role: '{{ old('role', 'user') }}' }">
                    @csrf
                    
                    <!-- Role Toggle -->
                    <div class="flex bg-slate-100 p-1 rounded-full mb-6">
                        <button type="button" @click="role = 'user'; document.getElementById('role-input').value = 'user'" 
                                :class="role === 'user' ? 'bg-white text-brand-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                                class="flex-1 py-1.5 text-xs font-bold rounded-full transition-all">
                            Responden
                        </button>
                        <button type="button" @click="role = 'admin'; document.getElementById('role-input').value = 'admin'" 
                                :class="role === 'admin' ? 'bg-white text-brand-600 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                                class="flex-1 py-1.5 text-xs font-bold rounded-full transition-all">
                            Administrator
                        </button>
                    </div>
                    <input type="hidden" name="role" id="role-input" value="{{ old('role', 'user') }}">

                    <!-- Username -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none">
                            <i class="fa-solid fa-user text-brand-500"></i>
                        </div>
                        <input type="text" name="username" id="username" required placeholder="Username" class="input-underline w-full pl-8 py-2 text-sm text-slate-800 placeholder-slate-400">
                    </div>

                    <!-- Password -->
                    <div class="relative" x-data="{ show: false }">
                        <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none">
                            <i class="fa-solid fa-key text-brand-500"></i>
                        </div>
                        <input :type="show ? 'text' : 'password'" name="password" id="password" required placeholder="Password" class="input-underline w-full pl-8 py-2 text-sm text-slate-800 placeholder-slate-400">
                        <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center text-slate-400 hover:text-slate-600">
                            <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>

                    <!-- Extras (Remember Me) -->
                    <div class="flex items-center text-xs font-semibold mt-6">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-700">
                            <input type="checkbox" name="remember" class="w-4 h-4 text-brand-500 rounded border-gray-300 focus:ring-brand-500 cursor-pointer accent-brand-500" checked>
                            Remember me
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6 text-center">
                        <button type="submit" class="px-10 py-2.5 bg-[#00a3ff] hover:bg-[#008cdd] text-white font-semibold rounded-full shadow-lg shadow-brand-500/30 transition-colors text-sm">
                            Login
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Forgot Password Modal -->
        <div x-show="showForgotModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm" style="display: none;">
            <div x-show="showForgotModal" @click.outside="showForgotModal = false" x-transition.scale.origin.bottom class="bg-white w-full max-w-sm rounded-[2rem] p-8 relative shadow-2xl">
                
                <button @click="showForgotModal = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 bg-slate-100 rounded-full p-2 w-8 h-8 flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                
                <h3 class="text-xl font-extrabold text-slate-800 mb-2">Reset Password</h3>
                
                <template x-if="message">
                    <div class="p-3 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-xl mb-4 border border-emerald-100 flex items-start gap-2">
                        <i class="fa-solid fa-check-circle mt-0.5"></i> <span x-text="message"></span>
                    </div>
                </template>
                <template x-if="error">
                    <div class="p-3 bg-red-50 text-red-500 text-xs font-bold rounded-xl mb-4 border border-red-100 flex items-start gap-2">
                        <i class="fa-solid fa-triangle-exclamation mt-0.5"></i> <span x-text="error"></span>
                    </div>
                </template>

                <!-- STEP 1: Input Email -->
                <div x-show="step === 1" class="space-y-4 text-left">
                    <p class="text-xs font-medium text-slate-500 mb-2">Masukkan email Anda untuk menerima kode OTP.</p>
                    <input type="email" x-model="resetEmail" placeholder="Email terdaftar" class="input-underline w-full px-2 py-2 text-sm font-medium">
                    <button @click="sendCode" :disabled="loading" class="w-full bg-[#00a3ff] hover:bg-[#008cdd] text-white font-bold rounded-full py-2.5 text-sm transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!loading">Kirim OTP</span>
                        <span x-show="loading"><i class="fa-solid fa-spinner fa-spin"></i> Mengirim...</span>
                    </button>
                </div>

                <!-- STEP 2: Input OTP -->
                <div x-show="step === 2" class="space-y-4 text-left" style="display: none;">
                    <p class="text-xs font-medium text-slate-500 mb-2">Masukkan 6 digit kode OTP yang dikirim ke email.</p>
                    <input type="text" x-model="otp" placeholder="Kode OTP" class="input-underline w-full px-2 py-2 text-sm font-bold tracking-widest text-center text-slate-800">
                    <button @click="verifyCode" :disabled="loading" class="w-full bg-[#00a3ff] hover:bg-[#008cdd] text-white font-bold rounded-full py-2.5 text-sm transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!loading">Verifikasi</span>
                        <span x-show="loading"><i class="fa-solid fa-spinner fa-spin"></i> Memproses...</span>
                    </button>
                </div>

                <!-- STEP 3: Reset Password -->
                <div x-show="step === 3" class="space-y-4 text-left" style="display: none;">
                    <p class="text-xs font-medium text-slate-500 mb-2">Masukkan password baru Anda.</p>
                    <input type="password" x-model="newPassword" placeholder="Password baru" class="input-underline w-full px-2 py-2 text-sm font-medium">
                    <button @click="resetPassword" :disabled="loading" class="w-full bg-[#00a3ff] hover:bg-[#008cdd] text-white font-bold rounded-full py-2.5 text-sm transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!loading">Reset Password</span>
                        <span x-show="loading"><i class="fa-solid fa-spinner fa-spin"></i> Menyimpan...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
