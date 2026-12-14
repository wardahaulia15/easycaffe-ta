@extends('layouts.app')

@php $editing = $staff->exists; @endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Staf — Owner')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">{{ $editing ? 'Edit Staf' : 'Tambah Staf' }}</h1>

    <div class="card" style="max-width:560px;">
        <form action="{{ $editing ? route('owner.staff.update', $staff) : route('owner.staff.store') }}" method="POST" id="staff-form">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="form-group">
                <label for="staff-name">Nama</label>
                <input type="text" name="name" id="staff-name" class="form-control" value="{{ old('name', $staff->name) }}" required>
            </div>
            <div class="form-group">
                <label for="staff-email">Email</label>
                <input type="email" name="email" id="staff-email" class="form-control" value="{{ old('email', $staff->email) }}" required>
            </div>
            <div class="form-group">
                <label for="staff-phone">Telepon</label>
                <input type="text" name="phone" id="staff-phone" class="form-control" value="{{ old('phone', $staff->phone) }}">
            </div>
            <div class="form-group">
                <label for="staff-password">Password {{ $editing ? '(kosongkan jika tidak diganti)' : '' }}</label>
                <input type="password" name="password" id="staff-password" class="form-control" placeholder="Minimal 6 karakter" {{ $editing ? '' : 'required' }}>
            </div>
            <div class="form-group">
                <label for="staff-role">Role</label>
                <select name="role" id="staff-role" class="form-control">
                    @foreach ($roles as $r)
                        <option value="{{ $r }}" {{ old('role', $staff->role) === $r ? 'selected' : '' }}>{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="staff-cafe">Bertugas di Cafe</label>
                <select name="cafe_id" id="staff-cafe" class="form-control" required>
                    <option value="">-- Pilih cafe --</option>
                    @foreach ($cafes as $cafe)
                        <option value="{{ $cafe->id }}" {{ (int) old('cafe_id', $staff->cafe_id) === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <input type="hidden" name="is_active" value="0">
                <label style="font-weight:400;">
                    <input type="checkbox" name="is_active" id="staff-active" value="1" {{ old('is_active', $staff->is_active ?? true) ? 'checked' : '' }}> Akun aktif
                </label>
            </div>

            <button type="submit" class="btn" id="btn-save-staff">Simpan</button>
            <a href="{{ route('owner.staff.index') }}" class="btn btn-outline" id="btn-cancel-form">Batal</a>
        </form>
    </div>
@endsection
