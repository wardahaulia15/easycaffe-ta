<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceJsonResponse
{
    /**
     * Semua request ke /api/* diperlakukan sebagai request JSON, sehingga error
     * autentikasi/validasi selalu berupa JSON (bukan redirect ke halaman login Web)
     * walaupun klien lupa mengirim header Accept: application/json.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $request->headers->set('Accept', 'application/json');

        return $next($request);
    }
}
