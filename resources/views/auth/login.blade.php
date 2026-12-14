@extends('layouts.app')

@section('title', 'Login — EasyCaffe')

@section('content')
<div class="auth-shell">
    <div class="card auth-card">
        <h2 class="card-title" id="login-heading">Login</h2>

        @if ($errors->any())
            <div class="alert alert-error" id="login-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" id="login-form">
            @csrf

            <div class="form-group">
                <label for="login-email">Email</label>
                <input type="email" name="email" id="login-email" class="form-control"
                       value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="login-password">Password</label>
                <input type="password" name="password" id="login-password" class="form-control"
                       placeholder="Password" required>
            </div>

            <div class="form-group">
                <label style="display:flex;align-items:center;gap:8px;font-weight:400;">
                    <input type="checkbox" name="remember" id="login-remember" style="width:auto;">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn" id="login-submit" style="width:100%;">Login</button>
        </form>

        <p style="margin-top:16px;text-align:center;font-size:0.9rem;">
            Belum punya akun?
            <a href="{{ route('register') }}" id="login-link-register">Daftar sebagai Customer</a>
        </p>
        <p style="text-align:center;font-size:0.9rem;margin-top:0;">
            Punya cafe?
            <a href="{{ route('register.owner') }}" id="login-link-register-owner">Daftar sebagai Owner</a>
        </p>
    </div>
</div>
@endsection
