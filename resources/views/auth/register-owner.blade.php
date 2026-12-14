@extends('layouts.app')

@section('title', 'Daftar Owner — EasyCaffe')

@section('content')
<div class="auth-shell">
    <div class="card auth-card">
        <h2 class="card-title" id="register-owner-heading">Daftar sebagai Pemilik Cafe</h2>

        @if ($errors->any())
            <div class="alert alert-error" id="register-owner-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.owner.attempt') }}" method="POST" id="register-owner-form">
            @csrf

            <div class="form-group">
                <label for="register-owner-name">Nama Lengkap</label>
                <input type="text" name="name" id="register-owner-name" class="form-control"
                       value="{{ old('name') }}" placeholder="Nama Anda" required autofocus>
            </div>

            <div class="form-group">
                <label for="register-owner-email">Email</label>
                <input type="email" name="email" id="register-owner-email" class="form-control"
                       value="{{ old('email') }}" placeholder="nama@email.com" required>
            </div>

            <div class="form-group">
                <label for="register-owner-phone">No. Telepon</label>
                <input type="text" name="phone" id="register-owner-phone" class="form-control"
                       value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
            </div>

            <div class="form-group">
                <label for="register-owner-password">Password</label>
                <input type="password" name="password" id="register-owner-password" class="form-control"
                       placeholder="Minimal 6 karakter" required>
            </div>

            <div class="form-group">
                <label for="register-owner-password-confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="register-owner-password-confirmation"
                       class="form-control" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn" id="register-owner-submit" style="width:100%;">Daftar sebagai Owner</button>
        </form>

        <p class="muted" style="font-size:0.85rem;">Setelah mendaftar, Anda dapat membuat cafe, menu, promo, serta menambahkan kasir dan dapur.</p>

        <p style="margin-top:16px;text-align:center;font-size:0.9rem;">
            Sudah punya akun?
            <a href="{{ route('login') }}" id="register-owner-link-login">Login di sini</a>
        </p>
    </div>
</div>
@endsection
