@extends('layouts.app')

@section('title', 'Daftar Cafe — EasyCaffe')

@section('content')
    <h1 style="margin-top:0;" id="page-heading">Daftar Cafe</h1>

    <form action="{{ route('customer.cafes.index') }}" method="GET" class="row" style="margin-bottom:20px;" id="search-form">
        <input type="text" name="q" id="search-cafe" class="form-control" style="max-width:320px;"
               placeholder="Cari nama atau lokasi cafe" value="{{ $search }}">
        <button type="submit" class="btn" id="btn-search-cafe">Cari</button>
        @if ($search !== '')
            <a href="{{ route('customer.cafes.index') }}" class="btn btn-outline" id="btn-reset-search">Reset</a>
        @endif
    </form>

    @if ($cafes->isEmpty())
        <div class="card" id="cafes-empty">Tidak ada cafe yang cocok.</div>
    @else
        <div class="grid" id="cafe-list">
            @foreach ($cafes as $cafe)
                <div class="item-card" id="cafe-card-{{ $cafe->id }}">
                    @if ($cafe->image_url)
                        <img class="item-img" src="{{ $cafe->image_url }}" alt="{{ $cafe->name }}">
                    @else
                        <div class="item-img"></div>
                    @endif
                    <div class="item-body">
                        <h3>{{ $cafe->name }}</h3>
                        <div class="muted">{{ $cafe->location }}</div>
                        <div>
                            <span class="rating">★ {{ $cafe->reviews_avg_rating ? number_format($cafe->reviews_avg_rating, 1) : '-' }}</span>
                            <span class="muted">({{ $cafe->reviews_count }} review)</span>
                        </div>
                        <div class="muted">Jam buka: {{ $cafe->opening_hours ?? '-' }}</div>
                        <div class="mt">
                            <a href="{{ route('customer.cafes.show', $cafe) }}" class="btn btn-sm" id="cafe-link-{{ $cafe->id }}">Lihat Menu</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
