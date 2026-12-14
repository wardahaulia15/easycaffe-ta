@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_number . ' — EasyCaffe')

@section('content')
    @include('partials.errors')

    @php
        $payment = $order->payment;
        $canCancel = $order->status === 'pending' && (! $payment || $payment->status !== 'verified');
        $canUpload = $payment && $payment->method === 'transfer'
            && $order->status !== 'cancelled' && $payment->status !== 'verified';
    @endphp

    <p><a href="{{ route('customer.orders.index') }}" id="link-back-orders">&larr; Kembali ke Pesanan Saya</a></p>

    <div class="card">
        <div class="row-between">
            <div>
                <h1 style="margin:0;" id="order-number">{{ $order->order_number }}</h1>
                <div class="muted">{{ $order->cafe->name }} · {{ $order->created_at->format('d M Y H:i') }}</div>
            </div>
            <div>
                Status pesanan: <span class="badge badge-{{ $order->status }}" id="order-status">{{ $order->status }}</span>
            </div>
        </div>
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

            @if ($payment->status === 'rejected')
                <div class="alert alert-error" id="payment-rejected-note">Pembayaran ditolak. Silakan upload ulang bukti yang benar.</div>
            @endif

            @if ($payment->proof_image)
                <p class="muted">Bukti pembayaran:</p>
                <img class="proof-img" id="payment-proof-image" src="{{ asset('storage/' . $payment->proof_image) }}" alt="Bukti pembayaran">
            @endif

            @if ($payment->method === 'cash' && $payment->status === 'pending' && $order->status !== 'cancelled')
                <p class="muted" id="cash-note">Silakan lakukan pembayaran tunai di kasir.</p>
            @endif

            @if ($canUpload)
                <form action="{{ route('customer.orders.payment', $order) }}" method="POST" enctype="multipart/form-data" class="mt" id="payment-form">
                    @csrf
                    <div class="form-group">
                        <label for="payment-proof">Upload bukti transfer (JPG/PNG, maks 2 MB)</label>
                        <input type="file" name="proof" id="payment-proof" class="form-control" accept="image/png,image/jpeg">
                    </div>
                    <button type="submit" class="btn" id="btn-upload-proof">Upload Bukti</button>
                </form>
            @endif
        </div>
    @endif

    <div class="row mt">
        @if ($canCancel)
            <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" class="inline-form">
                @csrf
                <button type="submit" class="btn btn-danger" id="btn-cancel-order">Batalkan Pesanan</button>
            </form>
        @endif
        @if ($order->status === 'completed')
            <a href="{{ route('customer.cafes.show', $order->cafe) }}" class="btn btn-outline" id="btn-review-cafe">Beri Review untuk Cafe Ini</a>
        @endif
    </div>
@endsection
