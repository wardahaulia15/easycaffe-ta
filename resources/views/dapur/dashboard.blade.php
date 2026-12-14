@extends('layouts.app')

@section('title', 'Dapur — EasyCaffe')

@if ($auto)
    @push('styles')
        <meta http-equiv="refresh" content="30">
    @endpush
@endif

@section('content')
    @include('partials.errors')

    <h1 id="dashboard-heading" data-role="dapur" style="margin-top:0;">Dashboard Dapur</h1>
    <div class="row-between">
        <p class="muted" id="staff-cafe-name" style="margin:0;">Cafe: <strong>{{ auth()->user()->cafe?->name }}</strong> · Selamat bertugas, {{ auth()->user()->name }}.</p>
        <div class="row">
            <span class="muted" id="board-updated-at">Diperbarui {{ now()->format('H:i:s') }}</span>
            <a href="{{ route('dapur.dashboard') }}" class="btn btn-sm btn-outline" id="btn-refresh-board">Refresh</a>
            @if ($auto)
                <a href="{{ route('dapur.dashboard') }}" class="btn btn-sm" id="link-auto-refresh-off">Auto-refresh: ON (matikan)</a>
            @else
                <a href="{{ route('dapur.dashboard', ['auto' => 1]) }}" class="btn btn-sm btn-outline" id="link-auto-refresh-on">Auto-refresh: OFF (nyalakan)</a>
            @endif
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">Antrian Baru</div>
            <div class="stat-value" id="count-confirmed">{{ $confirmed->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Sedang Dimasak</div>
            <div class="stat-value" id="count-processing">{{ $processing->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Siap Diambil</div>
            <div class="stat-value" id="count-ready">{{ $ready->count() }}</div>
        </div>
    </div>

    @php
        $sections = [
            ['key' => 'confirmed', 'title' => 'Antrian Baru — diteruskan kasir (sudah dibayar)', 'orders' => $confirmed, 'next' => 'processing', 'label' => 'Terima & Mulai Masak'],
            ['key' => 'processing', 'title' => 'Sedang Dimasak', 'orders' => $processing, 'next' => 'ready', 'label' => 'Konfirmasi Siap'],
            ['key' => 'ready', 'title' => 'Siap — menunggu kasir menyerahkan ke customer', 'orders' => $ready, 'next' => null, 'label' => null],
        ];
    @endphp

    @foreach ($sections as $section)
        <h2 id="section-{{ $section['key'] }}">{{ $section['title'] }}</h2>

        @if ($section['orders']->isEmpty())
            <div class="card muted" id="empty-{{ $section['key'] }}">Tidak ada pesanan.</div>
        @else
            <div class="grid">
                @foreach ($section['orders'] as $order)
                    <div class="card" id="kitchen-order-{{ $order->id }}">
                        <div class="row-between">
                            <strong>{{ $order->order_number }}</strong>
                            <span class="badge badge-{{ $order->status }}">{{ $order->status }}</span>
                        </div>
                        <div class="muted">{{ $order->user->name }} · {{ $order->created_at->format('H:i') }}</div>
                        @php $accepted = $order->statusHistories->firstWhere('to_status', 'confirmed'); @endphp
                        @if ($accepted)
                            <div class="muted" style="font-size:0.8rem;" id="kitchen-accepted-{{ $order->id }}">Diteruskan kasir pukul {{ $accepted->created_at->format('H:i') }}</div>
                        @endif

                        <ul style="padding-left:18px;margin:12px 0;">
                            @foreach ($order->items as $item)
                                <li>{{ $item->quantity }}× {{ $item->menu_item_name }}</li>
                            @endforeach
                        </ul>

                        @if ($order->notes)
                            <div class="alert alert-error" style="margin-bottom:12px;" id="kitchen-notes-{{ $order->id }}">Catatan: {{ $order->notes }}</div>
                        @endif

                        @if ($section['next'])
                            <form action="{{ route('dapur.orders.status', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="{{ $section['next'] }}">
                                <button type="submit" class="btn" id="btn-dapur-{{ $section['next'] }}-{{ $order->id }}">{{ $section['label'] }}</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    @endforeach
@endsection
