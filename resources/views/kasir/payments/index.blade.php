@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran — Kasir')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">Verifikasi Pembayaran</h1>
    <p class="muted">Pembayaran berstatus pending dari pesanan yang belum dibatalkan.</p>

    @if ($payments->isEmpty())
        <div class="card" id="payments-empty">Tidak ada pembayaran yang menunggu verifikasi.</div>
    @else
        <div class="card">
            <table class="data-table" id="payments-table">
                <thead>
                    <tr><th>No. Order</th><th>Customer</th><th>Metode</th><th>Jumlah</th><th>Bukti</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($payments as $payment)
                    @php $reviewable = $payment->method === 'cash' || $payment->proof_image; @endphp
                    <tr id="payment-row-{{ $payment->id }}">
                        <td><a href="{{ route('kasir.orders.show', $payment->order) }}">{{ $payment->order->order_number }}</a></td>
                        <td>{{ $payment->order->user->name }}</td>
                        <td>{{ $payment->method }}</td>
                        <td>@rupiah($payment->amount)</td>
                        <td>
                            @if ($payment->proof_image)
                                <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank" id="link-proof-{{ $payment->id }}">Lihat bukti</a>
                            @elseif ($payment->method === 'transfer')
                                <span class="muted">Belum upload</span>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($reviewable)
                                <div class="row">
                                    <form action="{{ route('kasir.payments.verify', $payment) }}" method="POST" class="inline-form">
                                        @csrf
                                        <button type="submit" class="btn btn-sm" id="btn-verify-{{ $payment->id }}">Verifikasi</button>
                                    </form>
                                    @if ($payment->method === 'transfer')
                                        <form action="{{ route('kasir.payments.reject', $payment) }}" method="POST" class="inline-form">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger" id="btn-reject-{{ $payment->id }}">Tolak</button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
