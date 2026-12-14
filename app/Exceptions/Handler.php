<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * Khusus /api/*, semua error dikembalikan dengan format konsisten:
     *   { "success": false, "message": "...", "errors": { ... } }
     * Halaman Web tetap memakai perilaku bawaan Laravel (redirect/halaman error).
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return $this->apiError('Data tidak valid.', 422, $e->errors());
            }
        });

        $this->renderable(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return $this->apiError('Anda belum login atau token tidak valid.', 401);
            }
        });

        $this->renderable(function (AuthorizationException $e, Request $request) {
            if ($request->is('api/*')) {
                return $this->apiError($e->getMessage() ?: 'Anda tidak memiliki akses.', 403);
            }
        });

        $this->renderable(function (ModelNotFoundException|NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return $this->apiError('Data tidak ditemukan.', 404);
            }
        });

        $this->renderable(function (HttpExceptionInterface $e, Request $request) {
            if ($request->is('api/*')) {
                $status = $e->getStatusCode();
                $message = $e->getMessage() ?: match ($status) {
                    403 => 'Anda tidak memiliki akses.',
                    405 => 'Metode HTTP tidak diizinkan.',
                    429 => 'Terlalu banyak permintaan. Coba lagi sebentar.',
                    default => 'Terjadi kesalahan.',
                };

                return $this->apiError($message, $status);
            }
        });

        $this->renderable(function (Throwable $e, Request $request) {
            if ($request->is('api/*') && ! config('app.debug')) {
                return $this->apiError('Terjadi kesalahan pada server.', 500);
            }
        });
    }

    private function apiError(string $message, int $status, array $errors = [])
    {
        $body = ['success' => false, 'message' => $message];

        if (! empty($errors)) {
            $body['errors'] = $errors;
        }

        return response()->json($body, $status);
    }
}
