<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orders,
        private PaymentService $payments,
    ) {
    }

    public function index(Request $request): View
    {
        $orders = Order::with(['cafe', 'payment'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->limit(50)
            ->get();

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeOwner($request, $order);

        $order->load(['items', 'cafe', 'payment', 'promo', 'statusHistories.user']);

        return view('customer.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOwner($request, $order);

        $this->orders->cancelByCustomer($order, $request->user());

        return redirect()->route('customer.orders.show', $order)->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOwner($request, $order);

        $request->validate([
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $this->payments->submitProof($order->load('payment'), $request->file('proof'));

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi kasir.');
    }

    private function authorizeOwner(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 404);
    }
}
