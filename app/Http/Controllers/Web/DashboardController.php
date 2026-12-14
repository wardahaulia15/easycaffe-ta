<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Promo;
use App\Models\User;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Placeholder dashboard per role. Konten/fitur asli (statistik order,
    // manajemen menu, dsb) ditambahkan bertahap di FASE 5 (Customer),
    // FASE 6 (Kasir), FASE 7 (Owner: manajemen cafe), FASE 8 (Owner: laporan).

    public function customer(Request $request): View
    {
        $userId = $request->user()->id;

        $recentOrders = Order::with('cafe')
            ->where('user_id', $userId)
            ->latest()
            ->limit(5)
            ->get();

        $stats = [
            'orders_total' => Order::where('user_id', $userId)->count(),
            'orders_active' => Order::where('user_id', $userId)
                ->whereIn('status', [
                    Order::STATUS_PENDING,
                    Order::STATUS_CONFIRMED,
                    Order::STATUS_PROCESSING,
                    Order::STATUS_READY,
                ])->count(),
            'reservations_upcoming' => Reservation::where('user_id', $userId)
                ->where('status', Reservation::STATUS_UPCOMING)->count(),
        ];

        return view('customer.dashboard', compact('recentOrders', 'stats'));
    }

    public function kasir(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'orders_pending' => Order::accessibleBy($user)->where('status', Order::STATUS_PENDING)->count(),
            'orders_in_progress' => Order::accessibleBy($user)->whereIn('status', [
                Order::STATUS_CONFIRMED,
                Order::STATUS_PROCESSING,
                Order::STATUS_READY,
            ])->count(),
            'payments_waiting' => Payment::accessibleBy($user)
                ->where('status', Payment::STATUS_PENDING)
                ->whereHas('order', fn ($q) => $q->where('status', '!=', Order::STATUS_CANCELLED))
                ->count(),
            'revenue_today' => (float) Payment::accessibleBy($user)
                ->where('status', Payment::STATUS_VERIFIED)
                ->whereDate('verified_at', today())
                ->sum('amount'),
            'reservations_today' => Reservation::accessibleBy($user)
                ->where('status', Reservation::STATUS_UPCOMING)
                ->whereDate('reservation_date', today())
                ->count(),
        ];

        // Papan pesanan: kasir melihat posisi tiap pesanan (masuk -> dapur -> siap).
        $board = Order::accessibleBy($user)
            ->with(['user', 'items', 'payment', 'statusHistories.user'])
            ->whereIn('status', [
                Order::STATUS_PENDING,
                Order::STATUS_CONFIRMED,
                Order::STATUS_PROCESSING,
                Order::STATUS_READY,
            ])
            ->oldest()
            ->get()
            ->groupBy('status');

        $auto = $request->boolean('auto');

        return view('kasir.dashboard', compact('stats', 'board', 'auto'));
    }

    /**
     * Dashboard dapur = papan antrian order cafe ini (terlama di atas).
     */
    public function dapur(Request $request): View
    {
        $user = $request->user();

        $queue = Order::accessibleBy($user)
            ->with(['items', 'user', 'statusHistories'])
            ->whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING, Order::STATUS_READY])
            ->oldest()
            ->get()
            ->groupBy('status');

        return view('dapur.dashboard', [
            'confirmed' => $queue->get(Order::STATUS_CONFIRMED, collect()),
            'processing' => $queue->get(Order::STATUS_PROCESSING, collect()),
            'ready' => $queue->get(Order::STATUS_READY, collect()),
            'auto' => $request->boolean('auto'),
        ]);
    }

    public function owner(Request $request): View
    {
        $user = $request->user();
        $cafes = Cafe::where('owner_id', $user->id)->withCount(['menuItems', 'staff'])->orderBy('name')->get();

        $stats = [
            'cafes' => $cafes->count(),
            'staff' => $cafes->sum('staff_count'),
            'menu_items' => $cafes->sum('menu_items_count'),
            'promos_active' => Promo::whereIn('cafe_id', $user->accessibleCafeIds())
                ->where('is_active', true)
                ->whereDate('start_date', '<=', today())
                ->whereDate('end_date', '>=', today())
                ->count(),
            'orders_total' => Order::accessibleBy($user)->count(),
            'orders_active' => Order::accessibleBy($user)->whereIn('status', [
                Order::STATUS_PENDING, Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING, Order::STATUS_READY,
            ])->count(),
            'revenue_today' => (float) Payment::accessibleBy($user)
                ->where('status', Payment::STATUS_VERIFIED)->whereDate('verified_at', today())->sum('amount'),
            'revenue_total' => (float) Payment::accessibleBy($user)
                ->where('status', Payment::STATUS_VERIFIED)->sum('amount'),
            'reservations_upcoming' => Reservation::accessibleBy($user)
                ->where('status', Reservation::STATUS_UPCOMING)->count(),
        ];

        return view('owner.dashboard', compact('stats', 'cafes'));
    }
}
