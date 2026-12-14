@extends('layouts.app')

@section('title', $menuItem->name . ' — EasyCaffe')

@section('content')
    @include('partials.errors')

    <p><a href="{{ route('customer.cafes.show', $cafe) }}" id="link-back-cafe">&larr; Kembali ke {{ $cafe->name }}</a></p>

    <div class="card">
        <div class="row" style="align-items:flex-start;">
            @if ($menuItem->image_url)
                <img src="{{ $menuItem->image_url }}" alt="{{ $menuItem->name }}" style="width:260px;max-width:100%;border-radius:10px;">
            @endif
            <div style="flex:1;min-width:240px;">
                <h1 style="margin-top:0;" id="menu-name">{{ $menuItem->name }}</h1>
                <div class="muted" id="menu-category">{{ $menuItem->category?->name ?? 'Tanpa kategori' }}</div>
                <div class="price" style="font-size:1.4rem;" id="menu-price">@rupiah($menuItem->price)</div>
                <p id="menu-description">{{ $menuItem->description }}</p>

                @if ($menuItem->is_available)
                    <form action="{{ route('customer.cart.add') }}" method="POST" class="row" id="form-add-detail">
                        @csrf
                        <input type="hidden" name="menu_item_id" value="{{ $menuItem->id }}">
                        <input type="number" name="quantity" id="qty-detail" class="form-control qty-input" value="1" min="1" max="99">
                        <button type="submit" class="btn" id="btn-add-to-cart-detail">Tambah ke Keranjang</button>
                    </form>
                @else
                    <span class="badge badge-unavailable" id="menu-unavailable">Tidak tersedia</span>
                @endif
            </div>
        </div>
    </div>
@endsection
