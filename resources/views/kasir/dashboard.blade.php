@extends('layouts.app')

@section('title', 'Dashboard Kasir — EasyCaffe')

@if ($auto)
    @push('styles')
        <meta http-equiv="refresh" content="30">
    @endpush
@endif

@section('content')
    @include('partials.errors')

    <div class="row-between">
        <div>
            <h1 id="dashboard-heading" data-role="kasir" style="margin:0;">Dashboard Kasir</h1>
            <p class="muted" id="staff-cafe-name" style="margin:4px 0 0;">Cafe: <strong>{{ auth()->user()->cafe?->name }}</strong> · {{ auth()->user()->name }}</p>
        </div>
        <div class="row">
            <span class="muted" id="board-updated-at">Diperbarui {{ now()->format('H:i:s') }}</span>
            <a href="{{ route('kasir.dashboard') }}" class="btn btn-sm btn-outline" id="btn-refresh-board">Refresh</a>
            @if ($auto)
                <a href="{{ route('kasir.dashboard') }}" class="btn btn-sm" id="link-auto-refresh-off">Auto-refresh: ON (matikan)</a>
            @else
                <a href="{{ route('kasir.dashboard', ['auto' => 1]) }}" class="btn btn-sm btn-outline" id="link-auto-refresh-on">Auto-refresh: OFF (nyalakan)</a>
            @endif
        </div>
    </div>

    <div class="stat-grid mt">
        <div class="stat-card"><div class="stat-label">Pesanan Baru (pending)</div><div class="stat-value" id="stat-orders-pending">{{ $stats['orders_pending'] }}</div></div>
        <div class="stat-card"><div class="stat-label">Pesanan Diproses</div><div class="stat-value" id="stat-orders-in-progress">{{ $stats['orders_in_progress'] }}</div></div>
        <div class="stat-card"><div class="stat-label">Menunggu Verifikasi Bayar</div><div class="stat-value" id="stat-payments-waiting">{{ $stats['payments_waiting'] }}</div></div>
        <div class="stat-card"><div class="stat-label">Pendapatan Hari Ini</div><div class="stat-value" id="stat-revenue-today">@rupiah($stats['revenue_today'])</div></div>
        <div class="stat-card"><div class="stat-label">Reservasi Hari Ini</div><div class="stat-value" id="stat-reservations-today">{{ $stats['reservations_today'] }}</div></div>
    </div>

    @php
        $sections = [
            ['key' => 'pending', 'title' => 'Pesanan Masuk — menunggu diterima kasir'],
            ['key' => 'confirmed', 'title' => 'Di Dapur — menunggu dimulai'],
            ['key' => 'processing', 'title' => 'Sedang Dimasak Dapur'],
            ['key' => 'ready', 'title' => 'Siap — serahkan ke customer'],
        ];
    @endphp

    @foreach ($sections as $section)
        @php $orders = $board->get($section['key'], collect()); @endphp

        <h2 id="section-{{ $section['key'] }}">{{ $section['title'] }} <span class="badge badge-{{ $section['key'] }}" id="count-{{ $section['key'] }}">{{ $orders->count() }}</span></h2>

        @if ($orders->isEmpty())
            <div class="card muted" id="empty-{{ $section['key'] }}">Tidak ada pesanan.</div>
        @else
            <div class="grid">
                @foreach ($orders as $order)
                    @php
                        $payment = $order->payment;
                        $paid = $payment && $payment->status === 'verified';
                        $last = $order->statusHistories->last();
                    @endphp
                    <div class="card board-card" id="board-order-{{ $order->id }}">
                        <div class="row-between">
                            <a href="{{ route('kasir.orders.show', $order) }}" id="board-link-{{ $order->id }}"><strong>{{ $order->order_number }}</strong></a>
                            <span class="badge badge-{{ $order->status }}">{{ $order->status }}</span>
                        </div>
                        <div class="muted">{{ $order->user->name }} · {{ $order->created_at->format('H:i') }} · @rupiah($order->total_price)</div>

                        <ul class="items">
                            @foreach ($order->items as $item)
                                <li>{{ $item->quantity }}× {{ $item->menu_item_name }}</li>
                            @endforeach
                        </ul>
                        @if ($order->notes)
                            <div class="muted" style="font-size:0.85rem;">Catatan: {{ $order->notes }}</div>
                        @endif

                        @if ($payment)
                            <div class="muted" style="font-size:0.85rem;">
                                Bayar: {{ $payment->method }}
                                <span class="badge badge-{{ $payment->status }}" id="board-payment-{{ $order->id }}">{{ $payment->status }}</span>
                            </div>
                        @endif

                        @if ($last && $last->user)
                            <div class="muted" style="font-size:0.8rem;" id="board-last-{{ $order->id }}">
                                Terakhir: {{ $last->note }} · {{ $last->user->name }} · {{ $last->created_at->format('H:i') }}
                            </div>
                        @endif

                        <div class="row mt">
                            @if ($order->status === 'pending')
                                @if ($paid)
                                    <form action="{{ route('kasir.orders.status', $order) }}" method="POST" class="inline-form">
                                        @csrf
                                        <input type="hidden" name="status" value="confirmed">
                                        <input type="hidden" name="return" value="dashboard">
                                        <button type="submit" class="btn btn-sm" id="btn-accept-{{ $order->id }}">Terima &amp; Teruskan ke Dapur</button>
                                    </form>
                                @elseif ($payment && $payment->method === 'cash')
                                    <form action="{{ route('kasir.payments.verify', $payment) }}" method="POST" class="inline-form">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline" id="btn-verify-cash-{{ $order->id }}">Tunai Diterima (Verifikasi)</button>
                                    </form>
                                @else
                                    <a href="{{ route('kasir.orders.show', $order) }}" class="btn btn-sm btn-outline" id="link-check-proof-{{ $order->id }}">Cek Bukti Transfer</a>
                                @endif
                                <form action="{{ route('kasir.orders.status', $order) }}" method="POST" class="inline-form">
                                    @csrf
                                    <input type="hidden" name="status" value="cancelled">
                                    <input type="hidden" name="return" value="dashboard">
                                    <button type="submit" class="btn btn-sm btn-danger" id="btn-reject-order-{{ $order->id }}">Tolak</button>
                                </form>
                            @elseif ($order->status === 'confirmed')
                                <span class="muted" id="board-wait-{{ $order->id }}">Menunggu dapur menerima &amp; memasak.</span>
                            @elseif ($order->status === 'processing')
                                <span class="muted" id="board-wait-{{ $order->id }}">Dapur sedang memasak.</span>
                            @elseif ($order->status === 'ready')
                                <form action="{{ route('kasir.orders.status', $order) }}" method="POST" class="inline-form">
                                    @csrf
                                    <input type="hidden" name="status" value="completed">
                                    <input type="hidden" name="return" value="dashboard">
                                    <button type="submit" class="btn btn-sm" id="btn-complete-{{ $order->id }}">Selesaikan (Serahkan ke Customer)</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach
@endsection
