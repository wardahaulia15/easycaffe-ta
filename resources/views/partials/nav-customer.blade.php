@php
    $cartCount = array_sum(session('cart.items', []));
@endphp
<nav class="subnav" id="customer-nav">
    <a href="{{ route('customer.dashboard') }}" id="nav-customer-dashboard">Beranda</a>
    <a href="{{ route('customer.cafes.index') }}" id="nav-customer-cafes">Cafe</a>
    <a href="{{ route('customer.cart.index') }}" id="nav-customer-cart">Keranjang <span class="badge badge-confirmed" id="cart-count">{{ $cartCount }}</span></a>
    <a href="{{ route('customer.orders.index') }}" id="nav-customer-orders">Pesanan Saya</a>
    <a href="{{ route('customer.reservations.index') }}" id="nav-customer-reservations">Reservasi</a>
    <a href="{{ route('customer.profile.edit') }}" id="nav-customer-profile">Profil</a>
</nav>
