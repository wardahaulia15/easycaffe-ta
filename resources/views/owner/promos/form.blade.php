@extends('layouts.app')

@php $editing = $promo->exists; @endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Promo — Owner')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">{{ $editing ? 'Edit Promo' : 'Tambah Promo' }}</h1>

    <div class="card" style="max-width:600px;">
        <form action="{{ $editing ? route('owner.promos.update', $promo) : route('owner.promos.store') }}" method="POST" id="promo-form">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="form-group">
                <label for="promo-cafe">Cafe</label>
                <select name="cafe_id" id="promo-cafe" class="form-control" required>
                    <option value="">-- Pilih cafe --</option>
                    @foreach ($cafes as $cafe)
                        <option value="{{ $cafe->id }}" {{ (int) old('cafe_id', $promo->cafe_id) === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="promo-code">Kode Promo</label>
                <input type="text" name="code" id="promo-code" class="form-control" style="text-transform:uppercase;" value="{{ old('code', $promo->code) }}" placeholder="CONTOH10" required>
            </div>
            <div class="form-group">
                <label for="promo-name">Nama Promo</label>
                <input type="text" name="name" id="promo-name" class="form-control" value="{{ old('name', $promo->name) }}" required>
            </div>
            <div class="form-group">
                <label for="promo-description">Deskripsi</label>
                <textarea name="description" id="promo-description" class="form-control" rows="2">{{ old('description', $promo->description) }}</textarea>
            </div>
            <div class="form-group">
                <label for="promo-type">Tipe Diskon</label>
                <select name="discount_type" id="promo-type" class="form-control">
                    <option value="percentage" {{ old('discount_type', $promo->discount_type) === 'percentage' ? 'selected' : '' }}>Persen (%)</option>
                    <option value="fixed" {{ old('discount_type', $promo->discount_type) === 'fixed' ? 'selected' : '' }}>Nominal tetap (Rp)</option>
                </select>
            </div>
            <div class="form-group">
                <label for="promo-value">Nilai Diskon</label>
                <input type="number" name="discount_value" id="promo-value" class="form-control" min="0.01" step="any"
                       value="{{ old('discount_value', $promo->discount_value !== null ? (float) $promo->discount_value : '') }}" required>
            </div>
            <div class="form-group">
                <label for="promo-min-order">Minimal Belanja (Rp)</label>
                <input type="number" name="min_order_amount" id="promo-min-order" class="form-control" min="0" step="1000"
                       value="{{ old('min_order_amount', (int) $promo->min_order_amount) }}">
            </div>
            <div class="form-group">
                <label for="promo-start">Mulai</label>
                <input type="date" name="start_date" id="promo-start" class="form-control" value="{{ old('start_date', $promo->start_date?->format('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label for="promo-end">Berakhir</label>
                <input type="date" name="end_date" id="promo-end" class="form-control" value="{{ old('end_date', $promo->end_date?->format('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <input type="hidden" name="is_active" value="0">
                <label style="font-weight:400;">
                    <input type="checkbox" name="is_active" id="promo-active" value="1" {{ old('is_active', $promo->is_active ?? true) ? 'checked' : '' }}> Promo aktif
                </label>
            </div>

            <button type="submit" class="btn" id="btn-save-promo">Simpan</button>
            <a href="{{ route('owner.promos.index') }}" class="btn btn-outline" id="btn-cancel-form">Batal</a>
        </form>
    </div>
@endsection
