@extends('layouts.app')

@section('title', 'Dashboard Owner — EasyCaffe')

@section('content')
    <h1 id="dashboard-heading" data-role="owner" style="margin-top:0;">Dashboard Owner</h1>
    <p class="muted">Selamat datang, {{ auth()->user()->name }}.</p>

    @if ($cafes->isEmpty())
        <div class="card" id="owner-onboarding">
            <h2 class="card-title">Mulai dengan membuat cafe Anda</h2>
            <p class="muted">Anda belum memiliki cafe. Buat cafe pertama, lalu tambahkan kategori, menu, promo, dan staf (kasir &amp; dapur).</p>
            <a href="{{ route('owner.cafes.create') }}" class="btn" id="btn-create-first-cafe">+ Buat Cafe Pertama</a>
        </div>
    @else
        <div class="stat-grid">
            <div class="stat-card"><div class="stat-label">Cafe</div><div class="stat-value" id="stat-cafes">{{ $stats['cafes'] }}</div></div>
            <div class="stat-card"><div class="stat-label">Staf</div><div class="stat-value" id="stat-staff">{{ $stats['staff'] }}</div></div>
            <div class="stat-card"><div class="stat-label">Menu</div><div class="stat-value" id="stat-menu-items">{{ $stats['menu_items'] }}</div></div>
            <div class="stat-card"><div class="stat-label">Promo Aktif</div><div class="stat-value" id="stat-promos-active">{{ $stats['promos_active'] }}</div></div>
            <div class="stat-card"><div class="stat-label">Total Pesanan</div><div class="stat-value" id="stat-orders-total">{{ $stats['orders_total'] }}</div></div>
            <div class="stat-card"><div class="stat-label">Pesanan Aktif</div><div class="stat-value" id="stat-orders-active">{{ $stats['orders_active'] }}</div></div>
            <div class="stat-card"><div class="stat-label">Pendapatan Hari Ini</div><div class="stat-value" id="stat-revenue-today">@rupiah($stats['revenue_today'])</div></div>
            <div class="stat-card"><div class="stat-label">Total Pendapatan</div><div class="stat-value" id="stat-revenue-total">@rupiah($stats['revenue_total'])</div></div>
            <div class="stat-card"><div class="stat-label">Reservasi Mendatang</div><div class="stat-value" id="stat-reservations-upcoming">{{ $stats['reservations_upcoming'] }}</div></div>
        </div>

        <div class="row" style="margin-bottom:20px;">
            <a href="{{ route('owner.reports.index') }}" class="btn" id="btn-view-reports">Lihat Laporan Penjualan</a>
        </div>

        <div class="card">
            <h2 class="card-title">Cafe Saya</h2>
            <table class="data-table" id="owner-cafes-table">
                <thead><tr><th>Nama</th><th>Lokasi</th><th>Staf</th><th>Menu</th></tr></thead>
                <tbody>
                @foreach ($cafes as $cafe)
                    <tr id="owner-cafe-row-{{ $cafe->id }}">
                        <td>{{ $cafe->name }}</td>
                        <td>{{ $cafe->location }}</td>
                        <td>{{ $cafe->staff_count }}</td>
                        <td>{{ $cafe->menu_items_count }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
