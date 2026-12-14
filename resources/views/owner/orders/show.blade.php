@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_number . ' — Owner')

@section('content')
    @php $payment = $order->payment; @endphp

    <p><a href="{{ route('owner.orders.index') }}" id="link-back-orders">&larr; Kembali ke daftar pesanan</a></p>

    <div class="card">
        <div class="row-between">
            <div>
                <h1 style="margin:0;" id="order-number">{{ $order->order_number }}</h1>
                <div class="muted" id="order-cafe">{{ $order->cafe->name }} · {{ $order->created_at->format('d M Y H:i') }}</div>
            </div>
            <div>Status: <span class="badge badge-{{ $order->status }}" id="order-status">{{ $order->status }}</span></div>
        </div>
        <hr style="border:none;border-top:1px solid var(--color-border);margin:16px 0;">
        <strong id="customer-name">{{ $order->user->name }}</strong>
        <div class="muted">{{ $order->user->email }} · {{ $order->user->phone ?? '-' }}</div>
        @if ($order->handledBy)
            <div class="muted mt" id="handled-by">Ditangani oleh: {{ $order->handledBy->name }}</div>
        @endif
    </div>

    @include('partials.order-timeline', ['order' => $order])

    <div class="card">
        <h2 class="card-title">Item Pesanan</h2>
        <table class="data-table" id="order-items-table">
            <thead><tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
            <tbody>
            @foreach ($order->items as $item)
                <tr><td>{{ $item->menu_item_name }}</td><td>@rupiah($item->price)</td><td>{{ $item->quantity }}</td><td>@rupiah($item->subtotal)</td></tr>
            @endforeach
            </tbody>
        </table>
        <div class="summary-row mt"><span>Subtotal</span><span id="order-subtotal">@rupiah($order->subtotal)</span></div>
        @if ($order->promo)
            <div class="summary-row"><span>Promo ({{ $order->promo->code }})</span><span id="order-discount">- @rupiah($order->discount_amount)</span></div>
        @endif
        <div class="summary-row total"><span>Total</span><span id="order-total">@rupiah($order->total_price)</span></div>
    </div>

    @if ($payment)
        <div class="card" id="payment-section">
            <h2 class="card-title">Pembayaran</h2>
            <div class="summary-row"><span>Metode</span><span id="payment-method">{{ $payment->method }}</span></div>
            <div class="summary-row"><span>Status</span><span><span class="badge badge-{{ $payment->status }}" id="payment-status">{{ $payment->status }}</span></span></div>
            @if ($payment->verifiedBy)
                <div class="summary-row"><span>Diproses oleh</span><span id="payment-verified-by">{{ $payment->verifiedBy->name }}</span></div>
            @endif
            @if ($payment->proof_image)
                <img class="proof-img mt" id="payment-proof-image" src="{{ asset('storage/' . $payment->proof_image) }}" alt="Bukti pembayaran">
            @endif
        </div>
    @endif

    <p class="muted">Halaman ini hanya untuk monitoring. Perubahan status dilakukan oleh kasir dan dapur cafe terkait.</p>
@endsection
