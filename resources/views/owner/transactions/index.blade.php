@extends('layouts.app')

@section('title', 'Transaksi — Owner')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">Transaksi (Cafe Saya)</h1>

    <form action="{{ route('owner.transactions.index') }}" method="GET" class="row" id="filter-form">
        <select name="cafe_id" id="filter-cafe" class="form-control" style="max-width:220px;">
            <option value="">Semua cafe saya</option>
            @foreach ($cafes as $cafe)
                <option value="{{ $cafe->id }}" {{ (int) $cafeId === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
            @endforeach
        </select>
        <input type="date" name="from" id="filter-from" class="form-control" style="max-width:170px;" value="{{ $from }}">
        <input type="date" name="to" id="filter-to" class="form-control" style="max-width:170px;" value="{{ $to }}">
        <button type="submit" class="btn" id="btn-filter-transactions">Terapkan</button>
        <a href="{{ route('owner.transactions.index') }}" class="btn btn-outline" id="btn-reset-filter">Reset</a>
    </form>

    <div class="stat-grid mt">
        <div class="stat-card"><div class="stat-label">Jumlah Transaksi</div><div class="stat-value" id="transactions-count">{{ $transactions->count() }}</div></div>
        <div class="stat-card"><div class="stat-label">Total Pendapatan</div><div class="stat-value" id="transactions-total">@rupiah($total)</div></div>
    </div>

    <div class="card">
        <table class="data-table" id="transactions-table">
            <thead><tr><th>Waktu</th><th>No. Order</th><th>Cafe</th><th>Customer</th><th>Metode</th><th>Jumlah</th><th>Oleh</th></tr></thead>
            <tbody>
            @forelse ($transactions as $trx)
                <tr id="transaction-row-{{ $trx->id }}">
                    <td>{{ $trx->verified_at?->format('d M Y H:i') }}</td>
                    <td><a href="{{ route('owner.orders.show', $trx->order) }}">{{ $trx->order->order_number }}</a></td>
                    <td>{{ $trx->order->cafe->name }}</td>
                    <td>{{ $trx->order->user->name }}</td>
                    <td>{{ $trx->method }}</td>
                    <td>@rupiah($trx->amount)</td>
                    <td>{{ $trx->verifiedBy?->name ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted" id="transactions-empty">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
