<?php

namespace App\Http\Controllers\Web\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders)
    {
    }

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::accessibleBy($request->user())
            ->with(['user', 'cafe', 'payment'])
            ->when($status && in_array($status, Order::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->limit(100)
            ->get();

        return view('kasir.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'search' => $search,
            'statuses' => Order::STATUSES,
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($request->user()->canAccessCafe((int) $order->cafe_id), 404);

        $order->load(['items', 'user', 'cafe', 'payment.verifiedBy', 'promo', 'handledBy', 'statusHistories.user']);

        return view('kasir.orders.show', [
            'order' => $order,
            'transitions' => $this->orders->allowedTransitions($order, $request->user()),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        abort_unless($request->user()->canAccessCafe((int) $order->cafe_id), 404);

        $data = $request->validate([
            'status' => ['required', 'string'],
        ]);

        $this->orders->updateStatus($order, $data['status'], $request->user());

        $message = match ($data['status']) {
            'confirmed' => "Pesanan {$order->order_number} diterima dan diteruskan ke dapur.",
            'completed' => "Pesanan {$order->order_number} selesai dan diserahkan ke customer.",
            'cancelled' => "Pesanan {$order->order_number} dibatalkan.",
            default => "Status pesanan diubah menjadi {$data['status']}.",
        };

        // Aksi dari papan pesanan (dashboard) kembali ke papan; dari halaman detail kembali ke detail.
        $target = $request->input('return') === 'dashboard'
            ? route('kasir.dashboard')
            : route('kasir.orders.show', $order);

        return redirect($target)->with('success', $message);
    }
}
