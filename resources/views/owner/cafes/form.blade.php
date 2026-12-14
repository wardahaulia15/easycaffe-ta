@extends('layouts.app')

@php $editing = $cafe->exists; @endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Cafe — Owner')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">{{ $editing ? 'Edit Cafe' : 'Tambah Cafe' }}</h1>

    <div class="card" style="max-width:600px;">
        <form action="{{ $editing ? route('owner.cafes.update', $cafe) : route('owner.cafes.store') }}" method="POST" enctype="multipart/form-data" id="cafe-form">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="form-group">
                <label for="cafe-name">Nama Cafe</label>
                <input type="text" name="name" id="cafe-name" class="form-control" value="{{ old('name', $cafe->name) }}" required>
            </div>
            <div class="form-group">
                <label for="cafe-location">Lokasi</label>
                <input type="text" name="location" id="cafe-location" class="form-control" value="{{ old('location', $cafe->location) }}" required>
            </div>
            <div class="form-group">
                <label for="cafe-description">Deskripsi</label>
                <textarea name="description" id="cafe-description" class="form-control" rows="3">{{ old('description', $cafe->description) }}</textarea>
            </div>
            <div class="form-group">
                <label for="cafe-opening-hours">Jam Buka</label>
                <input type="text" name="opening_hours" id="cafe-opening-hours" class="form-control" value="{{ old('opening_hours', $cafe->opening_hours) }}" placeholder="08.00 - 22.00">
            </div>
            <div class="form-group">
                <label for="cafe-image">Gambar (JPG/PNG/WEBP, maks 2 MB)</label>
                @if ($cafe->image_url)
                    <div style="margin-bottom:8px;"><img src="{{ $cafe->image_url }}" alt="Gambar saat ini" style="max-width:200px;border-radius:8px;" id="cafe-image-current"></div>
                @endif
                <input type="file" name="image" id="cafe-image" class="form-control" accept="image/png,image/jpeg,image/webp">
            </div>

            <button type="submit" class="btn" id="btn-save-cafe">Simpan</button>
            <a href="{{ route('owner.cafes.index') }}" class="btn btn-outline" id="btn-cancel-form">Batal</a>
        </form>
    </div>
@endsection
