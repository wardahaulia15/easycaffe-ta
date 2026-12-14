@extends('layouts.app')

@section('title', 'Checkout — EasyCaffe')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">Checkout</h1>

    <div class="card">
        <h2 class="card-title">Ringkasan Pesanan — {{ $cart['cafe']?->name }}</h2>
        <table class="data-table" id="checkout-table">
            <thead><tr><th>Menu</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
            <tbody>
            @foreach ($cart['lines'] as $line)
                <tr>
                    <td>{{ $line['menu_item']->name }}</td>
                    <td>{{ $line['quantity'] }}</td>
                    <td>@rupiah($line['line_total'])</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="summary-row total mt">
            <span>Subtotal</span>
            <span id="checkout-subtotal">@rupiah($cart['subtotal'])</span>
        </div>
        <p class="muted" style="margin-bottom:0;">Diskon promo (jika ada) dihitung saat pesanan dikonfirmasi.</p>
    </div>

    <form action="{{ route('customer.checkout.store') }}" method="POST" id="checkout-form">
        @csrf

        <div class="card">
            <h2 class="card-title">Kode Promo</h2>
            <div class="form-group">
                <input type="text" name="promo_code" id="checkout-promo-code" class="form-control" style="max-width:260px;text-transform:uppercase;"
                       placeholder="Contoh: DISKON10" value="{{ old('promo_code') }}">
            </div>
            @if ($activePromos->isNotEmpty())
                <div class="muted" id="active-promos">
                    Promo aktif:
                    @foreach ($activePromos as $promo)
                        <div><strong>{{ $promo->code }}</strong> — {{ $promo->name }}</div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card">
            <h2 class="card-title">Metode Pembayaran</h2>
            <div class="form-group">
                <label style="font-weight:400;">
                    <input type="radio" name="payment_method" id="payment-transfer" value="transfer"
                           {{ old('payment_method', 'transfer') === 'transfer' ? 'checked' : '' }}>
                    Transfer (upload bukti setelah pesanan dibuat)
                </label>
            </div>
            <div class="form-group">
                <label style="font-weight:400;">
                    <input type="radio" name="payment_method" id="payment-cash" value="cash"
                           {{ old('payment_method') === 'cash' ? 'checked' : '' }}>
                    Tunai (bayar di kasir)
                </label>
            </div>

            <div class="form-group">
                <label for="checkout-notes">Catatan (opsional)</label>
                <textarea name="notes" id="checkout-notes" class="form-control" rows="2" placeholder="Contoh: kurangi gula">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="row mt">
            <button type="submit" class="btn" id="btn-confirm-order">Konfirmasi Pesanan</button>
            <a href="{{ route('customer.cart.index') }}" class="btn btn-outline" id="btn-back-cart">Kembali ke Keranjang</a>
        </div>
    </form>
@endsection
