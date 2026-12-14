<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\OrderResource;
use App\Models\Cafe;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends ApiController
{
    public function __construct(private OrderService $orders)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $orders = Order::with(['cafe', 'items', 'payment', 'promo'])
            ->where('user_id', $request->user()->id)
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->limit(50)
            ->get();

        return $this->ok(OrderResource::collection($orders)->resolve());
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        $this->authorizeOwner($request, $order);

        $order->load(['cafe', 'items', 'payment', 'promo', 'statusHistories.user']);

        return $this->ok(OrderResource::make($order)->resolve());
    }

    /**
     * Keranjang disimpan di aplikasi mobile; saat checkout dikirim sekaligus:
     * { cafe_id, items: [{menu_item_id, quantity}], payment_method, promo_code?, notes? }
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'cafe_id' => ['required', 'integer', 'exists:cafes,id'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.menu_item_id' => ['required', 'integer', 'exists:menu_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'payment_method' => ['required', 'in:cash,transfer'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Gabungkan baris menu yang sama: [menu_item_id => total quantity]
        $items = [];
        foreach ($data['items'] as $line) {
            $id = (int) $line['menu_item_id'];
            $items[$id] = min(($items[$id] ?? 0) + (int) $line['quantity'], 99);
        }

        $order = $this->orders->createOrder(
            user: $request->user(),
            cafe: Cafe::findOrFail($data['cafe_id']),
            items: $items,
            paymentMethod: $data['payment_method'],
            promoCode: $data['promo_code'] ?? null,
            notes: $data['notes'] ?? null,
        );

        return $this->created(OrderResource::make($order)->resolve(), 'Pesanan berhasil dibuat.');
    }

    public function cancel(Request $request, Order $order): JsonResponse
    {
        $this->authorizeOwner($request, $order);

        $order = $this->orders->cancelByCustomer($order, $request->user())
            ->load(['cafe', 'items', 'payment', 'promo', 'statusHistories.user']);

        return $this->ok(OrderResource::make($order)->resolve(), 'Pesanan berhasil dibatalkan.');
    }

    private function authorizeOwner(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 404);
    }
}
