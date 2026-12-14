<?php

namespace App\Http\Controllers\Web\Owner;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Owner MEMANTAU pesanan cafe miliknya. Perubahan status dilakukan oleh
 * kasir (konfirmasi/selesai/batal) dan dapur (masak/siap).
 */
class OrderController extends OwnerController
{
    public function index(Request $request): View
    {
        $owned = $this->ownedCafeIds($request);
        $status = $request->query('status');
        $cafeId = $request->query('cafe_id');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::accessibleBy($request->user())
            ->with(['user', 'cafe', 'payment'])
            ->when($status && in_array($status, Order::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->when($cafeId && in_array((int) $cafeId, $owned, true), fn ($q) => $q->where('cafe_id', $cafeId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->limit(200)
            ->get();

        return view('owner.orders.index', [
            'orders' => $orders,
            'statuses' => Order::STATUSES,
            'status' => $status,
            'cafeId' => $cafeId,
            'search' => $search,
            'cafes' => $this->ownedCafes($request),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeCafe($request, $order->cafe_id);

        $order->load(['items', 'user', 'cafe', 'payment.verifiedBy', 'promo', 'handledBy', 'statusHistories.user']);

        return view('owner.orders.show', compact('order'));
    }
}
