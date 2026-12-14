@extends('layouts.app')

@section('title', 'EasyCaffe — Sistem Manajemen Cafe')

@section('content')
    <div class="card" id="landing-hero">
        <h1 style="margin-top:0;color:var(--color-primary-dark);">Selamat datang di EasyCaffe</h1>
        <p style="color:var(--color-muted);max-width:600px;">
            Kelola pemesanan, pembayaran, reservasi, dan laporan cafe Anda dalam satu sistem.
            Pelanggan dapat memesan dan reservasi, sedangkan pemilik cafe dapat mendaftarkan dan mengelola cafenya sendiri.
        </p>
        <div style="margin-top:20px;">
            @guest
                <a href="{{ route('login') }}" class="btn" id="landing-btn-login">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline" id="landing-btn-register">Daftar sebagai Customer</a>
                <a href="{{ route('register.owner') }}" class="btn btn-outline" id="landing-btn-register-owner">Daftar sebagai Owner</a>
            @else
                <a href="{{ route('dashboard') }}" class="btn" id="landing-btn-dashboard">Buka Dashboard Saya</a>
            @endguest
        </div>
    </div>
@endsection
