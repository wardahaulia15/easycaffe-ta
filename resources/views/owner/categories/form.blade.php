@extends('layouts.app')

@php $editing = $category->exists; @endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Kategori — Owner')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">{{ $editing ? 'Edit Kategori' : 'Tambah Kategori' }}</h1>

    <div class="card" style="max-width:480px;">
        <form action="{{ $editing ? route('owner.categories.update', $category) : route('owner.categories.store') }}" method="POST" id="category-form">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="form-group">
                <label for="category-cafe">Cafe</label>
                <select name="cafe_id" id="category-cafe" class="form-control" required>
                    <option value="">-- Pilih cafe --</option>
                    @foreach ($cafes as $cafe)
                        <option value="{{ $cafe->id }}" {{ (int) old('cafe_id', $category->cafe_id) === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="category-name">Nama Kategori</label>
                <input type="text" name="name" id="category-name" class="form-control" value="{{ old('name', $category->name) }}" required>
            </div>

            <button type="submit" class="btn" id="btn-save-category">Simpan</button>
            <a href="{{ route('owner.categories.index') }}" class="btn btn-outline" id="btn-cancel-form">Batal</a>
        </form>
    </div>
@endsection
