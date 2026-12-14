@extends('layouts.app')

@section('title', 'Pesanan — Kasir')

@section('content')
    <h1 style="margin-top:0;" id="page-heading">Daftar Pesanan</h1>

    <form action="{{ route('kasir.orders.index') }}" method="GET" class="row" style="margin-bottom:12px;" id="search-form">
        @if ($status)
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <input type="text" name="q" id="search-order" class="form-control" style="max-width:320px;"
               placeholder="Cari no. order / nama customer" value="{{ $search }}">
        <button type="submit" class="btn" id="btn-search-order">Cari</button>
    </form>

    <div class="row" style="margin-bottom:16px;" id="status-filter">
        <a href="{{ route('kasir.orders.index') }}" class="chip {{ $status ? '' : 'active' }}" id="filter-status-all">Semua</a>
        @foreach ($statuses as $s)
            <a href="{{ route('kasir.orders.index', ['status' => $s]) }}"
               class="chip {{ $status === $s ? 'active' : '' }}" id="filter-status-{{ $s }}">{{ $s }}</a>
        @endforeach
    </div>

    @if ($orders->isEmpty())
        <div class="card" id="orders-empty">Tidak ada pesanan.</div>
    @else
        <div class="card">
            <table class="data-table" id="orders-table">
                <thead>
                    <tr><th>No. Order</th><th>Waktu</th><th>Customer</th><th>Cafe</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr>
                </thead>
                <tbody>
                @foreach ($orders as $order)
                    <tr id="order-row-{{ $order->id }}">
                        <td><a href="{{ route('kasir.orders.show', $order) }}" id="order-link-{{ $order->id }}">{{ $order->order_number }}</a></td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>{{ $order->cafe->name }}</td>
                        <td>@rupiah($order->total_price)</td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                        <td>
                            @if ($order->payment)
                                {{ $order->payment->method }}
                                <span class="badge badge-{{ $order->payment->status }}">{{ $order->payment->status }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
