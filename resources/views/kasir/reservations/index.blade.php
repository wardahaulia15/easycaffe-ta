@extends('layouts.app')

@section('title', 'Reservasi — Kasir')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">Reservasi</h1>

    <div class="row" style="margin-bottom:16px;" id="status-filter">
        <a href="{{ route('kasir.reservations.index') }}" class="chip {{ $status ? '' : 'active' }}" id="filter-status-all">Semua</a>
        @foreach ($statuses as $s)
            <a href="{{ route('kasir.reservations.index', ['status' => $s]) }}"
               class="chip {{ $status === $s ? 'active' : '' }}" id="filter-status-{{ $s }}">{{ $s }}</a>
        @endforeach
    </div>

    @if ($reservations->isEmpty())
        <div class="card" id="reservations-empty">Tidak ada reservasi.</div>
    @else
        <div class="card">
            <table class="data-table" id="reservations-table">
                <thead>
                    <tr><th>Tanggal</th><th>Jam</th><th>Cafe</th><th>Customer</th><th>Orang</th><th>Catatan</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($reservations as $reservation)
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
                                    <form action="{{ route('kasir.reservations.status', $reservation) }}" method="POST" class="inline-form">
                                        @csrf
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="btn btn-sm" id="btn-reservation-complete-{{ $reservation->id }}">Selesai</button>
                                    </form>
                                    <form action="{{ route('kasir.reservations.status', $reservation) }}" method="POST" class="inline-form">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn btn-sm btn-danger" id="btn-reservation-cancel-{{ $reservation->id }}">Batalkan</button>
                                    </form>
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
