@extends('layouts.app')

@section('title', 'Daftar — EasyCaffe')

@section('content')
<div class="auth-shell">
    <div class="card auth-card">
        <h2 class="card-title" id="register-heading">Daftar Akun Customer</h2>

        @if ($errors->any())
            <div class="alert alert-error" id="register-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.attempt') }}" method="POST" id="register-form">
            @csrf

            <div class="form-group">
                <label for="register-name">Nama Lengkap</label>
                <input type="text" name="name" id="register-name" class="form-control"
                       value="{{ old('name') }}" placeholder="Nama Anda" required autofocus>
            </div>

            <div class="form-group">
                <label for="register-email">Email</label>
                <input type="email" name="email" id="register-email" class="form-control"
                       value="{{ old('email') }}" placeholder="nama@email.com" required>
            </div>

            <div class="form-group">
                <label for="register-phone">No. Telepon</label>
                <input type="text" name="phone" id="register-phone" class="form-control"
                       value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
            </div>

            <div class="form-group">
                <label for="register-password">Password</label>
                <input type="password" name="password" id="register-password" class="form-control"
                       placeholder="Minimal 6 karakter" required>
            </div>

            <div class="form-group">
                <label for="register-password-confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="register-password-confirmation"
                       class="form-control" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn" id="register-submit" style="width:100%;">Daftar</button>
        </form>

        <p style="margin-top:16px;text-align:center;font-size:0.9rem;">
            Sudah punya akun?
            <a href="{{ route('login') }}" id="register-link-login">Login di sini</a>
        </p>
        <p style="text-align:center;font-size:0.9rem;margin-top:0;">
            Punya cafe?
            <a href="{{ route('register.owner') }}" id="register-link-register-owner">Daftar sebagai Owner</a>
        </p>
    </div>
</div>
@endsection
