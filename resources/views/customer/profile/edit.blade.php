@extends('layouts.app')

@section('title', 'Profil — EasyCaffe')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">Profil Saya</h1>

    <div class="card" style="max-width:520px;">
        <form action="{{ route('customer.profile.update') }}" method="POST" id="profile-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="profile-name">Nama</label>
                <input type="text" name="name" id="profile-name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="profile-email">Email</label>
                <input type="email" id="profile-email" class="form-control" value="{{ $user->email }}" disabled>
            </div>

            <div class="form-group">
                <label for="profile-phone">No. Telepon</label>
                <input type="text" name="phone" id="profile-phone" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>

            <hr style="border:none;border-top:1px solid var(--color-border);margin:20px 0;">
            <p class="muted">Isi bagian di bawah hanya jika ingin mengganti password.</p>

            <div class="form-group">
                <label for="profile-current-password">Password Saat Ini</label>
                <input type="password" name="current_password" id="profile-current-password" class="form-control">
            </div>

            <div class="form-group">
                <label for="profile-password">Password Baru</label>
                <input type="password" name="password" id="profile-password" class="form-control" placeholder="Minimal 6 karakter">
            </div>

            <div class="form-group">
                <label for="profile-password-confirmation">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" id="profile-password-confirmation" class="form-control">
            </div>

            <button type="submit" class="btn" id="btn-save-profile">Simpan Perubahan</button>
        </form>
    </div>
@endsection
