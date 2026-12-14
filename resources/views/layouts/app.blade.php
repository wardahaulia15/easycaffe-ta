<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'EasyCaffe')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    <div class="page-shell">
        <header class="topbar">
            <a href="{{ route('home') }}" class="brand" id="nav-brand">☕ EasyCaffe</a>
            <nav>
                @auth
                    <span id="nav-user-name">{{ auth()->user()->name }}</span>
                    <span class="badge badge-confirmed" id="nav-user-role">{{ auth()->user()->role }}</span>
                    <a href="{{ route('dashboard') }}" id="nav-dashboard">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-link" id="btn-logout">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" id="nav-login">Login</a>
                    <a href="{{ route('register') }}" id="nav-register">Register</a>
                @endauth
            </nav>
        </header>

        @auth
            @includeIf('partials.nav-' . auth()->user()->role)
        @endauth

        <main class="page-body">
            @if (session('success'))
                <div class="alert alert-success" id="flash-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error" id="flash-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>

        <footer class="site-footer">
            &copy; {{ date('Y') }} EasyCaffe — Sistem Manajemen Cafe
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
