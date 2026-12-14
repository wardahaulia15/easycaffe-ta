<?php

namespace App\Http\Controllers\Web\Customer;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\PromoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private OrderService $orders,
        private PromoService $promos,
    ) {
    }

    public function show(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('customer.cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $cart = $this->cart->detail();
        $activePromos = $this->promos->activePromos($cart['cafe']);

        return view('customer.checkout.show', compact('cart', 'activePromos'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('customer.cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $data = $request->validate([
            'payment_method' => ['required', 'in:cash,transfer'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $cafe = $this->cart->cafe();

        $order = $this->orders->createOrder(
            user: $request->user(),
            cafe: $cafe,
            items: $this->cart->items(),
            paymentMethod: $data['payment_method'],
            promoCode: $data['promo_code'] ?? null,
            notes: $data['notes'] ?? null,
        );

        $this->cart->clear();

        $message = $data['payment_method'] === 'transfer'
            ? 'Pesanan berhasil dibuat. Silakan upload bukti transfer.'
            : 'Pesanan berhasil dibuat. Silakan bayar tunai di kasir.';

        return redirect()->route('customer.orders.show', $order)->with('success', $message);
    }
}
