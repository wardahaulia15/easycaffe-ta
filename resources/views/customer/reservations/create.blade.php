@extends('layouts.app')

@section('title', 'Buat Reservasi — EasyCaffe')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">Buat Reservasi</h1>
    <p class="muted">Reservasi minimal {{ $minHours }} jam dari sekarang dan maksimal {{ $maxDays }} hari ke depan.</p>

    <div class="card" style="max-width:520px;">
        <form action="{{ route('customer.reservations.store') }}" method="POST" id="reservation-form">
            @csrf

            <div class="form-group">
                <label for="reservation-cafe">Cafe</label>
                <select name="cafe_id" id="reservation-cafe" class="form-control" required>
                    <option value="">-- Pilih cafe --</option>
                    @foreach ($cafes as $cafe)
                        <option value="{{ $cafe->id }}" {{ (int) old('cafe_id', $selectedCafeId) === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="reservation-date">Tanggal</label>
                <input type="date" name="reservation_date" id="reservation-date" class="form-control"
                       min="{{ now()->toDateString() }}" max="{{ now()->addDays($maxDays)->toDateString() }}"
                       value="{{ old('reservation_date') }}" required>
            </div>

            <div class="form-group">
                <label for="reservation-time">Jam</label>
                <input type="time" name="reservation_time" id="reservation-time" class="form-control"
                       value="{{ old('reservation_time') }}" required>
            </div>

            <div class="form-group">
                <label for="reservation-people">Jumlah Orang</label>
                <input type="number" name="number_of_people" id="reservation-people" class="form-control"
                       min="1" max="{{ $maxPeople }}" value="{{ old('number_of_people', 2) }}" required>
            </div>

            <div class="form-group">
                <label for="reservation-notes">Catatan (opsional)</label>
                <textarea name="notes" id="reservation-notes" class="form-control" rows="2"
                          placeholder="Contoh: dekat jendela">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn" id="btn-submit-reservation">Buat Reservasi</button>
            <a href="{{ route('customer.reservations.index') }}" class="btn btn-outline" id="btn-cancel-form">Batal</a>
        </form>
    </div>
@endsection
