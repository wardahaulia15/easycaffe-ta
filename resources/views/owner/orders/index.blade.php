@extends('layouts.app')

@section('title', 'Pesanan — Owner')

@section('content')
    <h1 style="margin-top:0;" id="page-heading">Pesanan (Cafe Saya)</h1>

    <form action="{{ route('owner.orders.index') }}" method="GET" class="row" id="filter-form">
        <input type="text" name="q" id="search-order" class="form-control" style="max-width:240px;" placeholder="No. order / nama customer" value="{{ $search }}">
        <select name="cafe_id" id="filter-cafe" class="form-control" style="max-width:220px;">
            <option value="">Semua cafe saya</option>
            @foreach ($cafes as $cafe)
                <option value="{{ $cafe->id }}" {{ (int) $cafeId === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
            @endforeach
        </select>
        <select name="status" id="filter-status" class="form-control" style="max-width:180px;">
            <option value="">Semua status</option>
            @foreach ($statuses as $s)
                <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn" id="btn-filter-orders">Terapkan</button>
        <a href="{{ route('owner.orders.index') }}" class="btn btn-outline" id="btn-reset-filter">Reset</a>
    </form>

    <div class="card mt">
        <table class="data-table" id="orders-table">
            <thead><tr><th>No. Order</th><th>Waktu</th><th>Cafe</th><th>Customer</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr></thead>
            <tbody>
            @forelse ($orders as $order)
                <tr id="order-row-{{ $order->id }}">
                    <td><a href="{{ route('owner.orders.show', $order) }}" id="order-link-{{ $order->id }}">{{ $order->order_number }}</a></td>
                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $order->cafe->name }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>@rupiah($order->total_price)</td>
                    <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                    <td>@if ($order->payment){{ $order->payment->method }} <span class="badge badge-{{ $order->payment->status }}">{{ $order->payment->status }}</span>@endif</td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted" id="orders-empty">Tidak ada pesanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
