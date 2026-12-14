@extends('layouts.app')

@section('title', 'Reservasi Saya — EasyCaffe')

@section('content')
    @include('partials.errors')

    @php $cancelHours = \App\Services\ReservationService::CANCEL_MIN_HOURS; @endphp

    <div class="row-between">
        <h1 style="margin:0;" id="page-heading">Reservasi Saya</h1>
        <a href="{{ route('customer.reservations.create') }}" class="btn" id="btn-new-reservation">+ Buat Reservasi</a>
    </div>
    <p class="muted">Pembatalan hanya bisa dilakukan minimal {{ $cancelHours }} jam sebelum jadwal.</p>

    @if ($reservations->isEmpty())
        <div class="card" id="reservations-empty">Belum ada reservasi.</div>
    @else
        <div class="card">
            <table class="data-table" id="reservations-table">
                <thead><tr><th>Cafe</th><th>Tanggal</th><th>Jam</th><th>Orang</th><th>Catatan</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @foreach ($reservations as $reservation)
                    <tr id="reservation-row-{{ $reservation->id }}">
                        <td>{{ $reservation->cafe->name }}</td>
                        <td>{{ $reservation->reservation_date->format('d M Y') }}</td>
                        <td>{{ substr($reservation->reservation_time, 0, 5) }}</td>
                        <td>{{ $reservation->number_of_people }}</td>
                        <td>{{ $reservation->notes }}</td>
                        <td><span class="badge badge-{{ $reservation->status }}" id="reservation-status-{{ $reservation->id }}">{{ $reservation->status }}</span></td>
                        <td>
                            @if ($reservation->status === 'upcoming' && $reservation->starts_at->gte(now()->addHours($cancelHours)))
                                <form action="{{ route('customer.reservations.cancel', $reservation) }}" method="POST" class="inline-form">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger" id="btn-cancel-reservation-{{ $reservation->id }}">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
