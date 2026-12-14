@extends('layouts.app')

@section('title', 'Dashboard Customer — EasyCaffe')

@section('content')
    <h1 id="dashboard-heading" data-role="customer" style="margin-top:0;">Dashboard Customer</h1>
    <p class="muted">Selamat datang, {{ auth()->user()->name }}.</p>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">Total Pesanan</div>
            <div class="stat-value" id="stat-orders-total">{{ $stats['orders_total'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pesanan Aktif</div>
            <div class="stat-value" id="stat-orders-active">{{ $stats['orders_active'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Reservasi Mendatang</div>
            <div class="stat-value" id="stat-reservations-upcoming">{{ $stats['reservations_upcoming'] }}</div>
        </div>
    </div>

    <div class="row" style="margin-bottom:20px;">
        <a href="{{ route('customer.cafes.index') }}" class="btn" id="btn-browse-cafes">Lihat Cafe &amp; Menu</a>
        <a href="{{ route('customer.reservations.create') }}" class="btn btn-outline" id="btn-quick-reserve">Buat Reservasi</a>
    </div>

    <div class="card">
        <h2 class="card-title">Pesanan Terbaru</h2>
        @if ($recentOrders->isEmpty())
            <p class="muted" id="recent-orders-empty">Belum ada pesanan.</p>
        @else
            <table class="data-table" id="recent-orders-table">
                <thead><tr><th>No. Order</th><th>Cafe</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($recentOrders as $order)
                    <tr>
                        <td><a href="{{ route('customer.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                        <td>{{ $order->cafe->name }}</td>
                        <td>@rupiah($order->total_price)</td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
