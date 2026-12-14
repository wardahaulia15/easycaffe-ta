<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CafeController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PromoController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API (dikonsumsi Flutter Mobile)  —  prefix otomatis: /api
|--------------------------------------------------------------------------
|
| Format respons seragam:
|   sukses : { "success": true,  "message": "...", "data": ... }
|   gagal  : { "success": false, "message": "...", "errors": { ... } }
|
| Autentikasi: Laravel Sanctum (Bearer token). Aplikasi mobile ini khusus
| role customer; owner/kasir/dapur memakai versi Web. Business logic berada
| di app/Services dan dipakai bersama oleh Web & API.
|
*/

Route::get('/test', fn () => response()->json([
    'success' => true,
    'message' => 'API is working!',
    'data' => null,
]));

// ── Auth ─────────────────────────────────────────────────────────────────
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/logout', [AuthController::class, 'logout'])->middleware(['auth:sanctum', 'role:customer']);
});

// ── Publik: jelajah cafe tanpa login ─────────────────────────────────────
Route::get('/cafes', [CafeController::class, 'index']);
Route::get('/cafes/{cafe}', [CafeController::class, 'show']);
Route::get('/cafes/{cafe}/menus', [MenuController::class, 'index']);
Route::get('/cafes/{cafe}/promos', [PromoController::class, 'index']);
Route::get('/cafes/{cafe}/reviews', [ReviewController::class, 'index']);
Route::get('/menus/{menuItem}', [MenuController::class, 'show']);

// ── Customer (butuh token) ───────────────────────────────────────────────
Route::middleware(['auth:sanctum', 'role:customer'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::post('/promos/validate', [PromoController::class, 'validateCode']);

    Route::post('/cafes/{cafe}/reviews', [ReviewController::class, 'store']);

    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel']);

    Route::post('/payments', [PaymentController::class, 'store']);

    Route::get('/reservations', [ReservationController::class, 'index']);
    Route::post('/reservations', [ReservationController::class, 'store']);
    Route::get('/reservations/{reservation}', [ReservationController::class, 'show']);
    Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel']);
});
