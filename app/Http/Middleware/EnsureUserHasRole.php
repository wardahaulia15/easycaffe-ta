<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Batasi akses route berdasarkan role user.
     *
     * Dipasang di routes/web.php, contoh:
     *   Route::middleware(['auth', 'role:owner'])->group(...)
     *   Route::middleware(['auth', 'role:kasir,owner'])->group(...)
     *
     * Ini adalah proteksi di level BACKEND (bukan sekadar menyembunyikan
     * tombol di frontend) — user yang mengetik URL role lain secara
     * langsung akan tetap ditolak (403) di sini.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Anda harus login terlebih dahulu.');
        }

        if (! $user->is_active) {
            // Guard session (Web) punya logout(); guard token Sanctum (API) tidak.
            if (method_exists(auth()->guard(), 'logout')) {
                auth()->logout();
            }
            abort(403, 'Akun Anda dinonaktifkan. Hubungi pemilik cafe.');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
