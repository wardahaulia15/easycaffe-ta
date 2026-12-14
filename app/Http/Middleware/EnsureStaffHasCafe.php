<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffHasCafe
{
    /**
     * Kasir & dapur wajib sudah ditugaskan ke sebuah cafe (users.cafe_id),
     * karena seluruh datanya dibatasi per cafe (multi-tenant).
     * Penugasan dilakukan oleh Owner lewat menu Staf.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->cafe_id === null) {
            abort(403, 'Akun Anda belum ditugaskan ke cafe mana pun. Hubungi pemilik cafe.');
        }

        return $next($request);
    }
}
