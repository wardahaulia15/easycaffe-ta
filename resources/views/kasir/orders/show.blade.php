@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_number . ' — Kasir')

@section('content')
    @include('partials.errors')

    @php
        $payment = $order->payment;
        $paymentVerified = $payment && $payment->status === 'verified';
        $canReview = $payment && $payment->status === 'pending' && $order->status !== 'cancelled'
            && ($payment->method === 'cash' || $payment->proof_image);
    @endphp

    <p><a href="{{ route('kasir.orders.index') }}" id="link-back-orders">&larr; Kembali ke daftar pesanan</a></p>

    <div class="card">
        <div class="row-between">
            <div>
                <h1 style="margin:0;" id="order-number">{{ $order->order_number }}</h1>
                <div class="muted">{{ $order->cafe->name }} · {{ $order->created_at->format('d M Y H:i') }}</div>
            </div>
            <div>Status: <span class="badge badge-{{ $order->status }}" id="order-status">{{ $order->status }}</span></div>
        </div>
        <hr style="border:none;border-top:1px solid var(--color-border);margin:16px 0;">
        <div id="customer-info">
            <strong id="customer-name">{{ $order->user->name }}</strong>
            <div class="muted">{{ $order->user->email }} · {{ $order->user->phone ?? '-' }}</div>
        </div>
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
                <tr>
                    <td>{{ $item->menu_item_name }}</td>
                    <td>@rupiah($item->price)</td>
                    <td>{{ $item->quantity }}</td>
                    <td>@rupiah($item->subtotal)</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="summary-row mt"><span>Subtotal</span><span id="order-subtotal">@rupiah($order->subtotal)</span></div>
        @if ($order->promo)
            <div class="summary-row"><span>Promo ({{ $order->promo->code }})</span><span id="order-discount">- @rupiah($order->discount_amount)</span></div>
        @endif
        <div class="summary-row total"><span>Total</span><span id="order-total">@rupiah($order->total_price)</span></div>
        @if ($order->notes)
            <p class="muted" id="order-notes">Catatan: {{ $order->notes }}</p>
        @endif
    </div>

    @if ($payment)
        <div class="card" id="payment-section">
            <h2 class="card-title">Pembayaran</h2>
            <div class="summary-row"><span>Metode</span><span id="payment-method">{{ $payment->method }}</span></div>
            <div class="summary-row">
                <span>Status</span>
                <span><span class="badge badge-{{ $payment->status }}" id="payment-status">{{ $payment->status }}</span></span>
            </div>
            @if ($payment->verifiedBy)
                <div class="summary-row"><span>Diproses oleh</span><span id="payment-verified-by">{{ $payment->verifiedBy->name }}</span></div>
            @endif

            @if ($payment->proof_image)
                <p class="muted">Bukti transfer:</p>
                <img class="proof-img" id="payment-proof-image" src="{{ asset('storage/' . $payment->proof_image) }}" alt="Bukti pembayaran">
            @elseif ($payment->method === 'transfer')
                <p class="muted" id="proof-missing">Customer belum mengupload bukti transfer.</p>
            @endif

            @if ($canReview)
                <div class="row mt">
                    <form action="{{ route('kasir.payments.verify', $payment) }}" method="POST" class="inline-form">
                        @csrf
                        <button type="submit" class="btn" id="btn-verify-payment">Verifikasi Pembayaran</button>
                    </form>
                    @if ($payment->method === 'transfer')
                        <form action="{{ route('kasir.payments.reject', $payment) }}" method="POST" class="inline-form">
                            @csrf
                            <button type="submit" class="btn btn-danger" id="btn-reject-payment">Tolak Bukti</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    @endif

    <div class="card" id="status-section">
        <h2 class="card-title">Ubah Status Pesanan</h2>
        @if (in_array($order->status, ['confirmed', 'processing'], true))
            <p class="muted" id="kitchen-hint">Pesanan sudah diteruskan ke dapur. Dapur akan menerima, memasak, lalu mengonfirmasi siap — statusnya muncul di sini. Setelah berstatus ready, kasir menyerahkannya ke customer.</p>
        @endif

        @if (empty($transitions))
            <p class="muted" id="status-final">Tidak ada aksi yang tersedia untuk status ini.</p>
        @else
            @if (in_array('confirmed', $transitions, true) && ! $paymentVerified)
                <p class="muted" id="confirm-hint">Verifikasi pembayaran dulu sebelum menerima pesanan dan meneruskannya ke dapur.</p>
            @endif
            <div class="row">
                @php
                    $labels = [
                        'confirmed' => 'Terima & Teruskan ke Dapur',
                        'completed' => 'Selesaikan (Serahkan ke Customer)',
                        'cancelled' => 'Tolak / Batalkan Pesanan',
                    ];
                @endphp
                @foreach ($transitions as $next)
                    <form action="{{ route('kasir.orders.status', $order) }}" method="POST" class="inline-form">
                        @csrf
                        <input type="hidden" name="status" value="{{ $next }}">
                        <button type="submit" class="btn {{ $next === 'cancelled' ? 'btn-danger' : '' }}" id="btn-status-{{ $next }}">
                            {{ $labels[$next] ?? 'Ubah ke ' . $next }}
                        </button>
                    </form>
                @endforeach
            </div>
        @endif
    </div>
@endsection
