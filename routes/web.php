<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\Customer;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\Dapur;
use App\Http\Controllers\Web\Kasir;
use App\Http\Controllers\Web\Owner;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (Laravel Blade — target utama testing Katalon)
|--------------------------------------------------------------------------
|
| Web TIDAK menggunakan Flutter Web. Semua halaman di sini adalah HTML
| hasil render Blade di server, bisa langsung diakses via browser dengan
| `php artisan serve` tanpa proses build tambahan apa pun.
|
| Struktur proteksi role:
|   /login, /register        -> guest saja (guest middleware)
|   /dashboard                -> auth saja, meng-redirect ke dashboard role
|   /customer/*               -> auth + role:customer
|   /kasir/*                  -> auth + role:kasir
|   /owner/*                  -> auth + role:owner
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ── Guest only ──────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');

    Route::get('/register-owner', [AuthController::class, 'showRegisterOwner'])->name('register.owner');
    Route::post('/register-owner', [AuthController::class, 'registerOwner'])->name('register.owner.attempt');
});

// ── Authenticated (semua role) ──────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
});

// ── Customer only ────────────────────────────────────────────────────────
Route::prefix('customer')->name('customer.')->middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'customer'])->name('dashboard');

    // Cafe & menu
    Route::get('/cafes', [Customer\CafeController::class, 'index'])->name('cafes.index');
    Route::get('/cafes/{cafe}', [Customer\CafeController::class, 'show'])->name('cafes.show');
    Route::get('/cafes/{cafe}/menu/{menuItem}', [Customer\CafeController::class, 'showMenu'])->name('menu.show');
    Route::post('/cafes/{cafe}/reviews', [Customer\ReviewController::class, 'store'])->name('reviews.store');

    // Keranjang (session)
    Route::get('/cart', [Customer\CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [Customer\CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{menuItemId}', [Customer\CartController::class, 'update'])->whereNumber('menuItemId')->name('cart.update');
    Route::delete('/cart/{menuItemId}', [Customer\CartController::class, 'remove'])->whereNumber('menuItemId')->name('cart.remove');
    Route::delete('/cart', [Customer\CartController::class, 'clear'])->name('cart.clear');

    // Checkout & pesanan
    Route::get('/checkout', [Customer\CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [Customer\CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders', [Customer\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Customer\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [Customer\OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/payment', [Customer\OrderController::class, 'uploadProof'])->name('orders.payment');

    // Reservasi
    Route::get('/reservations', [Customer\ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/create', [Customer\ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [Customer\ReservationController::class, 'store'])->name('reservations.store');
    Route::post('/reservations/{reservation}/cancel', [Customer\ReservationController::class, 'cancel'])->name('reservations.cancel');

    // Profil
    Route::get('/profile', [Customer\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Customer\ProfileController::class, 'update'])->name('profile.update');
});

// ── Kasir only ───────────────────────────────────────────────────────────
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'role:kasir', 'staff.cafe'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'kasir'])->name('dashboard');

    // Order
    Route::get('/orders', [Kasir\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Kasir\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/status', [Kasir\OrderController::class, 'updateStatus'])->name('orders.status');

    // Pembayaran & transaksi
    Route::get('/payments', [Kasir\PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/{payment}/verify', [Kasir\PaymentController::class, 'verify'])->name('payments.verify');
    Route::post('/payments/{payment}/reject', [Kasir\PaymentController::class, 'reject'])->name('payments.reject');
    Route::get('/transactions', [Kasir\TransactionController::class, 'index'])->name('transactions.index');

    // Reservasi
    Route::get('/reservations', [Kasir\ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations/{reservation}/status', [Kasir\ReservationController::class, 'updateStatus'])->name('reservations.status');
});

// ── Dapur only ───────────────────────────────────────────────────────────
Route::prefix('dapur')->name('dapur.')->middleware(['auth', 'role:dapur', 'staff.cafe'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dapur'])->name('dashboard');
    Route::post('/orders/{order}/status', [Dapur\OrderController::class, 'updateStatus'])->name('orders.status');
});

// ── Owner only (pemilik cafe: mengelola seluruh data cafe miliknya) ──────
Route::prefix('owner')->name('owner.')->middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'owner'])->name('dashboard');

    // Master data cafe milik owner (CRUD)
    Route::resource('cafes', Owner\CafeController::class)->except(['show']);
    Route::resource('staff', Owner\StaffController::class)->except(['show'])
        ->parameters(['staff' => 'staff']);
    Route::resource('categories', Owner\CategoryController::class)->except(['show']);
    Route::resource('menu-items', Owner\MenuItemController::class)->except(['show'])
        ->parameters(['menu-items' => 'menuItem']);
    Route::resource('promos', Owner\PromoController::class)->except(['show']);

    // Reservasi (kelola status)
    Route::get('/reservations', [Owner\ReservationController::class, 'index'])->name('reservations.index');
    Route::post('/reservations/{reservation}/status', [Owner\ReservationController::class, 'updateStatus'])->name('reservations.status');

    // Laporan penjualan
    Route::get('/reports', [Owner\ReportController::class, 'index'])->name('reports.index');

    // Monitoring order & transaksi (read-only)
    Route::get('/orders', [Owner\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Owner\OrderController::class, 'show'])->name('orders.show');
    Route::get('/transactions', [Owner\TransactionController::class, 'index'])->name('transactions.index');
});
