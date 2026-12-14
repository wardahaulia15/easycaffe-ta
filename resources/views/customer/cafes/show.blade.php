@extends('layouts.app')

@section('title', $cafe->name . ' — EasyCaffe')

@section('content')
    @include('partials.errors')

    <div class="card">
        <div class="row-between">
            <div>
                <h1 style="margin:0;" id="cafe-name">{{ $cafe->name }}</h1>
                <div class="muted" id="cafe-location">{{ $cafe->location }}</div>
                <div class="muted">Jam buka: {{ $cafe->opening_hours ?? '-' }}</div>
                <div>
                    <span class="rating" id="cafe-rating">★ {{ $averageRating ? number_format($averageRating, 1) : '-' }}</span>
                    <span class="muted">({{ $reviews->count() }} review)</span>
                </div>
            </div>
            <a href="{{ route('customer.reservations.create', ['cafe_id' => $cafe->id]) }}" class="btn btn-outline" id="btn-reserve-cafe">Reservasi Meja</a>
        </div>
        @if ($cafe->description)
            <p style="margin-bottom:0;">{{ $cafe->description }}</p>
        @endif
    </div>

    <h2>Menu</h2>
    <div class="row" style="margin-bottom:16px;" id="category-filter">
        <a href="{{ route('customer.cafes.show', $cafe) }}" class="chip {{ $activeCategory ? '' : 'active' }}" id="category-filter-all">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('customer.cafes.show', [$cafe, 'category' => $category->slug]) }}"
               class="chip {{ $activeCategory === $category->slug ? 'active' : '' }}"
               id="category-filter-{{ $category->slug }}">{{ $category->name }}</a>
        @endforeach
    </div>

    @if ($menuItems->isEmpty())
        <div class="card" id="menu-empty">Belum ada menu pada kategori ini.</div>
    @else
        <div class="grid" id="menu-list">
            @foreach ($menuItems as $item)
                <div class="item-card" id="menu-card-{{ $item->id }}">
                    @if ($item->image_url)
                        <img class="item-img" src="{{ $item->image_url }}" alt="{{ $item->name }}">
                    @endif
                    <div class="item-body">
                        <h3>
                            <a href="{{ route('customer.menu.show', [$cafe, $item]) }}" id="menu-link-{{ $item->id }}">{{ $item->name }}</a>
                            @if ($item->is_recommended)<span class="badge badge-ready">Rekomendasi</span>@endif
                        </h3>
                        <div class="muted">{{ $item->category?->name ?? 'Tanpa kategori' }}</div>
                        <div class="price">@rupiah($item->price)</div>

                        @if ($item->is_available)
                            <form action="{{ route('customer.cart.add') }}" method="POST" class="row mt" id="form-add-{{ $item->id }}">
                                @csrf
                                <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                                <input type="number" name="quantity" id="qty-{{ $item->id }}" class="form-control qty-input" value="1" min="1" max="99">
                                <button type="submit" class="btn btn-sm" id="btn-add-to-cart-{{ $item->id }}">+ Keranjang</button>
                            </form>
                        @else
                            <div class="mt"><span class="badge badge-unavailable" id="unavailable-{{ $item->id }}">Tidak tersedia</span></div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <h2 style="margin-top:32px;">Review</h2>
    <div class="card">
        <h3 class="card-title">{{ $myReview ? 'Ubah Review Anda' : 'Tulis Review' }}</h3>
        <form action="{{ route('customer.reviews.store', $cafe) }}" method="POST" id="review-form">
            @csrf
            <div class="form-group">
                <label for="review-rating">Rating</label>
                <select name="rating" id="review-rating" class="form-control" style="max-width:200px;">
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" {{ (int) old('rating', $myReview?->rating ?? 5) === $i ? 'selected' : '' }}>{{ $i }} ★</option>
                    @endfor
                </select>
            </div>
            <div class="form-group">
                <label for="review-comment">Komentar</label>
                <textarea name="comment" id="review-comment" class="form-control" rows="3" placeholder="Bagikan pengalaman Anda">{{ old('comment', $myReview?->comment) }}</textarea>
            </div>
            <button type="submit" class="btn" id="btn-submit-review">Kirim Review</button>
        </form>
    </div>

    <div class="card" id="review-list">
        @forelse ($reviews as $review)
            <div class="review" id="review-{{ $review->id }}">
                <strong>{{ $review->user->name }}</strong>
                <span class="rating">★ {{ number_format($review->rating, 1) }}</span>
                <div>{{ $review->comment }}</div>
                <div class="muted" style="font-size:0.8rem;">{{ $review->created_at->format('d M Y') }}</div>
            </div>
        @empty
            <p class="muted" id="reviews-empty" style="margin:0;">Belum ada review.</p>
        @endforelse
    </div>
@endsection
