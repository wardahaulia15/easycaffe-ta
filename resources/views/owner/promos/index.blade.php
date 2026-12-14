@extends('layouts.app')

@section('title', 'Kelola Promo — Owner')

@section('content')
    @include('partials.errors')

    <div class="row-between">
        <h1 style="margin:0;" id="page-heading">Kelola Promo</h1>
        <a href="{{ route('owner.promos.create') }}" class="btn" id="btn-add-promo">+ Tambah Promo</a>
    </div>

    <div class="card mt">
        <table class="data-table" id="promos-table">
            <thead><tr><th>Cafe</th><th>Kode</th><th>Nama</th><th>Diskon</th><th>Min. Belanja</th><th>Periode</th><th>Dipakai</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($promos as $promo)
                <tr id="promo-row-{{ $promo->id }}">
                    <td>{{ $promo->cafe->name }}</td>
                    <td><strong>{{ $promo->code }}</strong></td>
                    <td>{{ $promo->name }}</td>
                    <td>{{ $promo->discount_type === 'percentage' ? rtrim(rtrim(number_format($promo->discount_value, 2, '.', ''), '0'), '.') . '%' : 'Rp ' . number_format($promo->discount_value, 0, ',', '.') }}</td>
                    <td>@rupiah($promo->min_order_amount)</td>
                    <td>{{ $promo->start_date->format('d M Y') }} – {{ $promo->end_date->format('d M Y') }}</td>
                    <td>{{ $promo->orders_count }}×</td>
                    <td>
                        @if (! $promo->is_active)
                            <span class="badge badge-unavailable" id="promo-status-{{ $promo->id }}">nonaktif</span>
                        @elseif ($promo->isValidToday())
                            <span class="badge badge-available" id="promo-status-{{ $promo->id }}">berlaku</span>
                        @else
                            <span class="badge badge-pending" id="promo-status-{{ $promo->id }}">di luar periode</span>
                        @endif
                    </td>
                    <td>
                        <div class="row">
                            <a href="{{ route('owner.promos.edit', $promo) }}" class="btn btn-sm btn-outline" id="btn-edit-promo-{{ $promo->id }}">Edit</a>
                            <form action="{{ route('owner.promos.destroy', $promo) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" id="btn-delete-promo-{{ $promo->id }}">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="muted" id="promos-empty">Belum ada promo.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
