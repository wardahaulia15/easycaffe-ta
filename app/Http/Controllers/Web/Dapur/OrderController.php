<?php

namespace App\Http\Controllers\Web\Dapur;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders)
    {
    }

    /**
     * Dapur hanya boleh: confirmed -> processing -> ready
     * (dibatasi oleh OrderService::STAFF_TRANSITIONS, bukan sekadar tombol di UI).
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        abort_unless($request->user()->canAccessCafe((int) $order->cafe_id), 404);

        $data = $request->validate([
            'status' => ['required', 'in:processing,ready'],
        ]);

        $this->orders->updateStatus($order, $data['status'], $request->user());

        $message = $data['status'] === 'processing'
            ? "Pesanan {$order->order_number} diterima dapur dan mulai dimasak."
            : "Pesanan {$order->order_number} siap. Kasir akan menyerahkannya ke customer.";

        return redirect()->route('dapur.dashboard')->with('success', $message);
    }
}
