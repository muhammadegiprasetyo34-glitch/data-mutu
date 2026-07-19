<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userRole = Auth::user()->role->name ?? '';

        // Hierarki: Superadmin bisa mengakses halaman yang butuh role admin
        $allowedRoles = $roles;
        if (in_array('admin', $roles) && !in_array('superadmin', $roles)) {
            $allowedRoles[] = 'superadmin';
        }

        if (!in_array($userRole, $allowedRoles)) {
            // Jika rolenya admin/superadmin, arahkan ke admin dashboard, jika user arahkan ke user dashboard
            if ($userRole === 'admin' || $userRole === 'superadmin') {
                return redirect()->route('admin.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            } else {
                return redirect()->route('user.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
            }
        }

        return $next($request);
    }
}
