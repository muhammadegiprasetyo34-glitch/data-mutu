<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Tampilkan form registrasi.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Proses Registrasi User Baru
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'required|in:admin,user',
        ]);

        // Cari role ID berdasarkan pilihan user
        $roleUser = Role::where('name', $request->role)->first();
        $roleId   = $roleUser ? $roleUser->id : null;

        // Jika dia mendaftar sebagai admin, set status akun jadi pending
        $statusAkun = ($request->role === 'admin') ? 'pending' : 'aktif';

        User::create([
            'name'        => $request->name,
            'username'    => $request->username,
            'email'       => $request->email,
            'password'    => Hash::make($request->password),
            'role_id'     => $roleId,
            'status_akun' => $statusAkun,
        ]);

        if ($request->role === 'admin') {
            return redirect()->route('login')->with('success', 'Registrasi berhasil. Akun Admin Anda sedang menunggu validasi dari Superadmin.');
        }

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    /**
     * Proses Login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'role'     => 'required|in:admin,user',
        ]);

        // Tentukan apakah input berupa email atau username
        $loginType = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        // Attempt login tanpa role terlebih dahulu
        if (Auth::attempt([$loginType => $credentials['username'], 'password' => $credentials['password']])) {
            $user = Auth::user();
            $roleName = $user->role->name ?? 'user';

            // Validasi kecocokan role yang dipilih dengan role sebenarnya
            $selectedRole = $credentials['role'];
            
            if ($selectedRole === 'admin' && !in_array($roleName, ['admin', 'superadmin', 'ketua_prodi', 'pimpinan'])) {
                Auth::logout();
                return back()->withErrors([
                    'role' => 'Akun Anda tidak memiliki akses sebagai Administrator.',
                ])->onlyInput('username', 'role');
            } elseif ($selectedRole === 'user' && in_array($roleName, ['admin', 'superadmin', 'ketua_prodi', 'pimpinan'])) {
                Auth::logout();
                return back()->withErrors([
                    'role' => 'Silakan gunakan tab Administrator untuk login dengan akun Admin.',
                ])->onlyInput('username', 'role');
            }

            // Periksa status validasi akun (khusus admin baru)
            if ($user->status_akun === 'pending') {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Akun Admin Anda belum divalidasi oleh Superadmin. Mohon menunggu.',
                ])->onlyInput('username', 'role');
            }

            if ($user->status_akun === 'ditolak') {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Maaf, permohonan pendaftaran Admin Anda telah ditolak.',
                ])->onlyInput('username', 'role');
            }

            $request->session()->regenerate();
            
            if (in_array($roleName, ['admin', 'superadmin', 'ketua_prodi', 'pimpinan'])) {
                return redirect()->intended(route('admin.dashboard'));
            } else {
                return redirect()->intended(route('user.dashboard'));
            }
        }

        return back()->withErrors([
            'username' => 'Username atau password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    /**
     * Proses Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
