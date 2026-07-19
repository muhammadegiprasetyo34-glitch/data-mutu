<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SIDAMU</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1); }
    </style>
</head>
<body class="bg-gradient-to-bl from-slate-900 via-purple-900 to-indigo-900 min-h-screen flex items-center justify-center text-white py-10 relative overflow-x-hidden">

    <!-- Ornamen Background -->
    <div class="fixed top-20 right-[-10%] w-72 h-72 bg-pink-500 rounded-full mix-blend-multiply filter blur-[120px] opacity-40 animate-pulse"></div>
    <div class="fixed bottom-10 left-[-5%] w-80 h-80 bg-blue-600 rounded-full mix-blend-multiply filter blur-[120px] opacity-40 animate-pulse"></div>

    <div class="glass p-8 md:p-10 rounded-2xl shadow-2xl w-full max-w-lg relative z-10 border-t border-l border-white/20">
        
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-teal-300 to-blue-400">Buat Akun SIDAMU</h2>
            <p class="text-sm text-gray-300 mt-2 font-light">Daftar sebagai Responden untuk memberikan evaluasi.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500/50 text-red-200 px-4 py-3 rounded-lg mb-6 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-5">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1 pl-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required 
                    class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 text-white transition-all">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1 pl-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required 
                    class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 text-white transition-all">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1 pl-1">Email Aktif</label>
                <input type="email" name="email" value="{{ old('email') }}" required 
                    class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 text-white transition-all">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1 pl-1">Password</label>
                    <input type="password" name="password" required 
                        class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 text-white transition-all">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1 pl-1">Ulangi Password</label>
                    <input type="password" name="password_confirmation" required 
                        class="w-full px-4 py-2.5 bg-white/5 border border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 text-white transition-all">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-1 pl-1">Mendaftar Sebagai (Role)</label>
                <div class="relative">
                    <select name="role" required 
                        class="w-full px-4 py-3 bg-slate-800/80 border border-white/10 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 text-white appearance-none cursor-pointer">
                        <option value="user" class="bg-slate-800" {{ old('role') == 'user' ? 'selected' : '' }}>Responden / User</option>
                        <option value="admin" class="bg-slate-800" {{ old('role') == 'admin' ? 'selected' : '' }}>Administrator / LPM</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-white">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>

            <button type="submit" 
                class="w-full mt-4 py-3 px-4 bg-gradient-to-r from-teal-500 to-blue-600 hover:from-teal-400 hover:to-blue-500 text-white font-bold rounded-lg shadow-lg hover:shadow-blue-500/40 transition-all duration-300 transform hover:-translate-y-1">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center mt-6 text-sm text-gray-400">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-medium text-blue-400 hover:text-blue-300 hover:underline transition-colors">Login di sini</a>
        </p>
    </div>

</body>
</html>
