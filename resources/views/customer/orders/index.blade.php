@extends('layouts.app')

@section('title', 'Pesanan Saya — EasyCaffe')

@section('content')
    <h1 style="margin-top:0;" id="page-heading">Pesanan Saya</h1>

    @if ($orders->isEmpty())
        <div class="card" id="orders-empty">Belum ada pesanan. <a href="{{ route('customer.cafes.index') }}">Mulai pesan</a></div>
    @else
        <div class="card">
            <table class="data-table" id="orders-table">
                <thead>
                    <tr><th>No. Order</th><th>Tanggal</th><th>Cafe</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr>
                </thead>
                <tbody>
                @foreach ($orders as $order)
                    <tr id="order-row-{{ $order->id }}">
                        <td><a href="{{ route('customer.orders.show', $order) }}" id="order-link-{{ $order->id }}">{{ $order->order_number }}</a></td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $order->cafe->name }}</td>
                        <td>@rupiah($order->total_price)</td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                        <td>
                            @if ($order->payment)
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
