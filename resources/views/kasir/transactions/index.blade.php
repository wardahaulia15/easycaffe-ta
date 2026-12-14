@extends('layouts.app')

@section('title', 'Transaksi — Kasir')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">Transaksi</h1>
    <p class="muted">Pembayaran yang sudah terverifikasi.</p>

    <form action="{{ route('kasir.transactions.index') }}" method="GET" class="row" style="margin-bottom:20px;" id="filter-form">
        <div>
            <label for="filter-from" class="muted" style="font-size:0.85rem;">Dari</label>
            <input type="date" name="from" id="filter-from" class="form-control" value="{{ $from }}">
        </div>
        <div>
            <label for="filter-to" class="muted" style="font-size:0.85rem;">Sampai</label>
            <input type="date" name="to" id="filter-to" class="form-control" value="{{ $to }}">
        </div>
        <div style="align-self:flex-end;">
            <button type="submit" class="btn" id="btn-filter-transactions">Terapkan</button>
            <a href="{{ route('kasir.transactions.index') }}" class="btn btn-outline" id="btn-reset-filter">Reset</a>
        </div>
    </form>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">Jumlah Transaksi</div>
            <div class="stat-value" id="transactions-count">{{ $transactions->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Pendapatan</div>
            <div class="stat-value" id="transactions-total">@rupiah($total)</div>
        </div>
    </div>

    @if ($transactions->isEmpty())
        <div class="card" id="transactions-empty">Belum ada transaksi pada periode ini.</div>
    @else
        <div class="card">
            <table class="data-table" id="transactions-table">
                <thead>
                    <tr><th>Waktu Verifikasi</th><th>No. Order</th><th>Customer</th><th>Cafe</th><th>Metode</th><th>Jumlah</th><th>Oleh</th></tr>
                </thead>
                <tbody>
                @foreach ($transactions as $trx)
                    <tr id="transaction-row-{{ $trx->id }}">
                        <td>{{ $trx->verified_at?->format('d M Y H:i') }}</td>
                        <td><a href="{{ route('kasir.orders.show', $trx->order) }}">{{ $trx->order->order_number }}</a></td>
                        <td>{{ $trx->order->user->name }}</td>
                        <td>{{ $trx->order->cafe->name }}</td>
                        <td>{{ $trx->method }}</td>
                        <td>@rupiah($trx->amount)</td>
                        <td>{{ $trx->verifiedBy?->name ?? '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
