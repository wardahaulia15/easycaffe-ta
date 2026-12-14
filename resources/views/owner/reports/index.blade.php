@extends('layouts.app')

@section('title', 'Laporan Penjualan — Owner')

@section('content')
    @include('partials.errors')

    @php
        $s = $report['summary'];
        $chipQuery = fn ($p) => array_filter(['period' => $p, 'cafe_id' => $cafeId]);
    @endphp

    <h1 style="margin-top:0;" id="page-heading">Laporan Penjualan</h1>
    <p class="muted" id="report-range">
        {{ $periodLabel }}: {{ $report['from']->format('d M Y') }}
        @if (! $report['from']->isSameDay($report['to'])) – {{ $report['to']->format('d M Y') }} @endif
    </p>

    <div class="row" style="margin-bottom:12px;" id="period-chips">
        <a href="{{ route('owner.reports.index', $chipQuery('today')) }}" class="chip {{ $period === 'today' ? 'active' : '' }}" id="filter-period-today">Hari ini</a>
        <a href="{{ route('owner.reports.index', $chipQuery('week')) }}" class="chip {{ $period === 'week' ? 'active' : '' }}" id="filter-period-week">Minggu ini</a>
        <a href="{{ route('owner.reports.index', $chipQuery('month')) }}" class="chip {{ $period === 'month' ? 'active' : '' }}" id="filter-period-month">Bulan ini</a>
    </div>

    <form action="{{ route('owner.reports.index') }}" method="GET" class="card" id="report-filter-form">
        <div class="row">
            <div>
                <label for="report-period" class="muted" style="font-size:0.85rem;">Periode</label>
                <select name="period" id="report-period" class="form-control">
                    <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hari ini</option>
                    <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Minggu ini</option>
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Bulan ini</option>
                    <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Custom tanggal</option>
                </select>
            </div>
            <div>
                <label for="report-from" class="muted" style="font-size:0.85rem;">Dari (custom)</label>
                <input type="date" name="from" id="report-from" class="form-control" value="{{ $inputFrom }}">
            </div>
            <div>
                <label for="report-to" class="muted" style="font-size:0.85rem;">Sampai (custom)</label>
                <input type="date" name="to" id="report-to" class="form-control" value="{{ $inputTo }}">
            </div>
            <div>
                <label for="report-cafe" class="muted" style="font-size:0.85rem;">Cafe</label>
                <select name="cafe_id" id="report-cafe" class="form-control">
                    <option value="">Semua cafe saya</option>
                    @foreach ($cafes as $cafe)
                        <option value="{{ $cafe->id }}" {{ $cafeId === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="align-self:flex-end;">
                <button type="submit" class="btn" id="btn-apply-report">Terapkan</button>
                <a href="{{ route('owner.reports.index') }}" class="btn btn-outline" id="btn-reset-report">Reset</a>
            </div>
        </div>
        <p class="muted" style="margin:10px 0 0;font-size:0.8rem;">Tanggal "Dari/Sampai" hanya dipakai jika periode = Custom tanggal.</p>
    </form>

    @if ($cafes->isEmpty())
        <div class="card" id="report-no-cafe">
            Anda belum memiliki cafe. <a href="{{ route('owner.cafes.create') }}">Buat cafe</a> terlebih dahulu untuk melihat laporan.
        </div>
    @else
        <div class="stat-grid">
            <div class="stat-card"><div class="stat-label">Total Pendapatan</div><div class="stat-value" id="report-revenue">@rupiah($s['revenue'])</div></div>
            <div class="stat-card"><div class="stat-label">Jumlah Transaksi</div><div class="stat-value" id="report-transactions-count">{{ $s['transactions'] }}</div></div>
            <div class="stat-card"><div class="stat-label">Rata-rata / Transaksi</div><div class="stat-value" id="report-average">@rupiah($s['average'])</div></div>
            <div class="stat-card"><div class="stat-label">Total Diskon Diberikan</div><div class="stat-value" id="report-discount-total">@rupiah($s['discount_total'])</div></div>
            <div class="stat-card"><div class="stat-label">Jumlah Pesanan</div><div class="stat-value" id="report-orders-count">{{ $s['orders'] }}</div></div>
            <div class="stat-card"><div class="stat-label">Pesanan Selesai</div><div class="stat-value" id="report-orders-completed">{{ $s['orders_completed'] }}</div></div>
            <div class="stat-card"><div class="stat-label">Jumlah Reservasi</div><div class="stat-value" id="report-reservations-count">{{ $s['reservations'] }}</div></div>
        </div>

        <div class="card">
            <h2 class="card-title">Penjualan per Hari</h2>
            <table class="data-table" id="report-daily-table">
                <thead><tr><th>Tanggal</th><th>Transaksi</th><th>Pendapatan</th></tr></thead>
                <tbody>
                @forelse ($report['daily'] as $day)
                    <tr id="daily-row-{{ $day['date']->toDateString() }}">
                        <td>{{ $day['date']->format('d M Y') }}</td>
                        <td>{{ $day['transactions'] }}</td>
                        <td>@rupiah($day['revenue'])</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="muted" id="daily-empty">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
                </tbody>
                <tfoot>
                    <tr style="font-weight:700;">
                        <td>Total</td>
                        <td id="daily-total-transactions">{{ $s['transactions'] }}</td>
                        <td id="daily-total-revenue">@rupiah($s['revenue'])</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="card">
            <h2 class="card-title">Per Cafe</h2>
            <table class="data-table" id="report-cafe-table">
                <thead><tr><th>Cafe</th><th>Pesanan</th><th>Transaksi</th><th>Pendapatan</th><th>Reservasi</th></tr></thead>
                <tbody>
                @foreach ($report['per_cafe'] as $row)
                    <tr>
                        <td>{{ $row['cafe'] }}</td>
                        <td>{{ $row['orders'] }}</td>
                        <td>{{ $row['transactions'] }}</td>
                        <td>@rupiah($row['revenue'])</td>
                        <td>{{ $row['reservations'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2 class="card-title">Menu Terlaris (maks. 10)</h2>
            @if ($report['top_menu']->isEmpty())
                <p class="muted" id="top-menu-empty" style="margin:0;">Belum ada penjualan menu pada periode ini.</p>
            @else
                <table class="data-table" id="report-top-menu-table">
                    <thead><tr><th>#</th><th>Menu</th><th>Terjual</th><th>Pendapatan</th></tr></thead>
                    <tbody>
                    @foreach ($report['top_menu'] as $i => $menu)
                        <tr id="topmenu-row-{{ $i + 1 }}">
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $menu->name }}</td>
                            <td>{{ (int) $menu->qty }}</td>
                            <td>@rupiah($menu->revenue)</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="grid">
            <div class="card">
                <h2 class="card-title">Metode Pembayaran</h2>
                <table class="data-table" id="report-method-table">
                    <thead><tr><th>Metode</th><th>Transaksi</th><th>Pendapatan</th></tr></thead>
                    <tbody>
                    @foreach ($report['by_method'] as $row)
                        <tr id="method-row-{{ $row['method'] }}">
                            <td>{{ $row['method'] }}</td>
                            <td>{{ $row['transactions'] }}</td>
                            <td>@rupiah($row['revenue'])</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h2 class="card-title">Status Pesanan</h2>
                <table class="data-table" id="report-order-status-table">
                    <tbody>
                    @foreach ($report['order_status'] as $status => $count)
                        <tr id="order-status-row-{{ $status }}">
                            <td><span class="badge badge-{{ $status }}">{{ $status }}</span></td>
                            <td>{{ $count }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h2 class="card-title">Status Reservasi</h2>
                <table class="data-table" id="report-reservation-status-table">
                    <tbody>
                    @foreach ($report['reservation_status'] as $status => $count)
                        <tr id="reservation-status-row-{{ $status }}">
                            <td><span class="badge badge-{{ $status }}">{{ $status }}</span></td>
                            <td>{{ $count }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
