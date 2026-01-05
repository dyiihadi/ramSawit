<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = Auth::user();

        // 1. GOD MODE: Jika user adalah Administrator (Role 2), IZINKAN SEMUANYA.
        if ($user->role_id === 2) {
            return $next($request);
        }

        // 2. Cek Role Normal (Untuk user lain)
        // Kita perlu konversi parameter roles (string) ke integer agar cocok dengan database
        $allowedRoles = array_map('intval', $roles);

        if (!in_array($user->role_id, $allowedRoles)) {
            // Jika role tidak cocok, tendang keluar
            abort(403, 'AKSES DITOLAK: Anda tidak memiliki izin untuk fitur ini.');
        }

        return $next($request);
    }
}
