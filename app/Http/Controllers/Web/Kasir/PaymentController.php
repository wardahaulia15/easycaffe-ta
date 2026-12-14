<?php

namespace App\Http\Controllers\Web\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $payments)
    {
    }

    /**
     * Daftar pembayaran cafe ini yang menunggu verifikasi (pesanan belum dibatalkan).
     */
    public function index(Request $request): View
    {
        $payments = Payment::accessibleBy($request->user())
            ->with(['order.user', 'order.cafe'])
            ->where('status', Payment::STATUS_PENDING)
            ->whereHas('order', fn ($q) => $q->where('status', '!=', Order::STATUS_CANCELLED))
            ->oldest()
            ->get();

        return view('kasir.payments.index', compact('payments'));
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorizePayment($request, $payment);
        $this->payments->verify($payment, $request->user());

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        $this->authorizePayment($request, $payment);
        $this->payments->reject($payment, $request->user());

        return back()->with('success', 'Bukti pembayaran ditolak. Customer dapat mengupload ulang.');
    }

    private function authorizePayment(Request $request, Payment $payment): void
    {
        $payment->loadMissing('order');
        abort_unless($request->user()->canAccessCafe((int) $payment->order->cafe_id), 404);
    }
}
