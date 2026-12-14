@extends('layouts.app')

@section('title', 'Reservasi — Owner')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">Reservasi (Cafe Saya)</h1>

    <form action="{{ route('owner.reservations.index') }}" method="GET" class="row" id="filter-form">
        <select name="cafe_id" id="filter-cafe" class="form-control" style="max-width:240px;">
            <option value="">Semua cafe saya</option>
            @foreach ($cafes as $cafe)
                <option value="{{ $cafe->id }}" {{ (int) $cafeId === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
            @endforeach
        </select>
        <select name="status" id="filter-status" class="form-control" style="max-width:200px;">
            <option value="">Semua status</option>
            @foreach ($statuses as $s)
                <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn" id="btn-filter-reservations">Terapkan</button>
        <a href="{{ route('owner.reservations.index') }}" class="btn btn-outline" id="btn-reset-filter">Reset</a>
    </form>

    <div class="card mt">
        <table class="data-table" id="reservations-table">
            <thead><tr><th>Tanggal</th><th>Jam</th><th>Cafe</th><th>Customer</th><th>Orang</th><th>Catatan</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($reservations as $reservation)
                <tr id="reservation-row-{{ $reservation->id }}">
                    <td>{{ $reservation->reservation_date->format('d M Y') }}</td>
                    <td>{{ substr($reservation->reservation_time, 0, 5) }}</td>
                    <td>{{ $reservation->cafe->name }}</td>
                    <td>{{ $reservation->user->name }}</td>
                    <td>{{ $reservation->number_of_people }}</td>
                    <td>{{ $reservation->notes }}</td>
                    <td><span class="badge badge-{{ $reservation->status }}" id="reservation-status-{{ $reservation->id }}">{{ $reservation->status }}</span></td>
                    <td>
                        @if ($reservation->status === 'upcoming')
                            <div class="row">
                                <form action="{{ route('owner.reservations.status', $reservation) }}" method="POST" class="inline-form">
                                    @csrf
                                    <input type="hidden" name="status" value="completed">
                                    <button type="submit" class="btn btn-sm" id="btn-reservation-complete-{{ $reservation->id }}">Selesai</button>
                                </form>
                                <form action="{{ route('owner.reservations.status', $reservation) }}" method="POST" class="inline-form">
                                    @csrf
                                    <input type="hidden" name="status" value="cancelled">
                                    <button type="submit" class="btn btn-sm btn-danger" id="btn-reservation-cancel-{{ $reservation->id }}">Batalkan</button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted" id="reservations-empty">Tidak ada reservasi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
