@extends('layouts.app')

@php $editing = $item->exists; @endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Menu — Owner')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">{{ $editing ? 'Edit Menu' : 'Tambah Menu' }}</h1>

    <div class="card" style="max-width:600px;">
        <form action="{{ $editing ? route('owner.menu-items.update', $item) : route('owner.menu-items.store') }}" method="POST" enctype="multipart/form-data" id="menu-form">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="form-group">
                <label for="menu-cafe">Cafe</label>
                <select name="cafe_id" id="menu-cafe" class="form-control" required>
                    <option value="">-- Pilih cafe --</option>
                    @foreach ($cafes as $cafe)
                        <option value="{{ $cafe->id }}" {{ (int) old('cafe_id', $item->cafe_id) === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="menu-category">Kategori (harus milik cafe yang sama)</label>
                <select name="category_id" id="menu-category" class="form-control">
                    <option value="">-- Tanpa kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ (int) old('category_id', $item->category_id) === $category->id ? 'selected' : '' }}>{{ $category->name }} — {{ $category->cafe->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="menu-name">Nama Menu</label>
                <input type="text" name="name" id="menu-name" class="form-control" value="{{ old('name', $item->name) }}" required>
            </div>
            <div class="form-group">
                <label for="menu-description">Deskripsi</label>
                <textarea name="description" id="menu-description" class="form-control" rows="3">{{ old('description', $item->description) }}</textarea>
            </div>
            <div class="form-group">
                <label for="menu-price">Harga (Rp)</label>
                <input type="number" name="price" id="menu-price" class="form-control" min="0" step="100" value="{{ old('price', $item->price !== null ? (int) $item->price : '') }}" required>
            </div>
            <div class="form-group">
                <label for="menu-image">Gambar (JPG/PNG/WEBP, maks 2 MB)</label>
                @if ($item->image_url)
                    <div style="margin-bottom:8px;"><img src="{{ $item->image_url }}" alt="Gambar saat ini" style="max-width:160px;border-radius:8px;" id="menu-image-current"></div>
                @endif
                <input type="file" name="image" id="menu-image" class="form-control" accept="image/png,image/jpeg,image/webp">
            </div>
            <div class="form-group">
                <input type="hidden" name="is_available" value="0">
                <label style="font-weight:400;">
                    <input type="checkbox" name="is_available" id="menu-available" value="1" {{ old('is_available', $item->is_available ?? true) ? 'checked' : '' }}> Tersedia
                </label>
            </div>
            <div class="form-group">
                <input type="hidden" name="is_recommended" value="0">
                <label style="font-weight:400;">
                    <input type="checkbox" name="is_recommended" id="menu-recommended" value="1" {{ old('is_recommended', $item->is_recommended ?? false) ? 'checked' : '' }}> Menu rekomendasi
                </label>
            </div>

            <button type="submit" class="btn" id="btn-save-menu">Simpan</button>
            <a href="{{ route('owner.menu-items.index') }}" class="btn btn-outline" id="btn-cancel-form">Batal</a>
        </form>
    </div>
@endsection
