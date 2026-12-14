@extends('layouts.app')

@section('title', 'Keranjang — EasyCaffe')

@section('content')
    @include('partials.errors')

    <h1 style="margin-top:0;" id="page-heading">Keranjang</h1>

    @if ($cart['lines']->isEmpty())
        <div class="card" id="cart-empty">
            Keranjang Anda kosong.
            <a href="{{ route('customer.cafes.index') }}" id="link-browse-cafes">Lihat cafe &amp; menu</a>
        </div>
    @else
        <p class="muted">Pesanan dari: <strong id="cart-cafe-name">{{ $cart['cafe']?->name }}</strong></p>

        <div class="card">
            <table class="data-table" id="cart-table">
                <thead><tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
                <tbody>
                @foreach ($cart['lines'] as $line)
                    @php $item = $line['menu_item']; @endphp
                    <tr id="cart-row-{{ $item->id }}">
                        <td>{{ $item->name }}</td>
                        <td>@rupiah($item->price)</td>
                        <td>
                            <form action="{{ route('customer.cart.update', $item->id) }}" method="POST" class="row">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" id="cart-qty-{{ $item->id }}" class="form-control qty-input"
                                       value="{{ $line['quantity'] }}" min="0" max="99">
                                <button type="submit" class="btn btn-sm btn-outline" id="btn-update-cart-{{ $item->id }}">Ubah</button>
                            </form>
                        </td>
                        <td>@rupiah($line['line_total'])</td>
                        <td>
                            <form action="{{ route('customer.cart.remove', $item->id) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" id="btn-remove-cart-{{ $item->id }}">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="summary-row total mt">
                <span>Subtotal</span>
                <span id="cart-subtotal">@rupiah($cart['subtotal'])</span>
            </div>
        </div>

        <div class="row mt">
            <a href="{{ route('customer.checkout.show') }}" class="btn" id="btn-checkout">Checkout</a>
            <form action="{{ route('customer.cart.clear') }}" method="POST" class="inline-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline" id="btn-clear-cart">Kosongkan Keranjang</button>
            </form>
        </div>
    @endif
@endsection
