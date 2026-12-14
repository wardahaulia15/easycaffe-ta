@extends('layouts.app')

@section('title', 'Kelola Menu — Owner')

@section('content')
    @include('partials.errors')

    <div class="row-between">
        <h1 style="margin:0;" id="page-heading">Kelola Menu</h1>
        <a href="{{ route('owner.menu-items.create') }}" class="btn" id="btn-add-menu">+ Tambah Menu</a>
    </div>

    <form action="{{ route('owner.menu-items.index') }}" method="GET" class="row mt" id="filter-form">
        <input type="text" name="q" id="search-menu" class="form-control" style="max-width:220px;" placeholder="Cari nama menu" value="{{ $search }}">
        <select name="cafe_id" id="filter-cafe" class="form-control" style="max-width:220px;">
            <option value="">Semua cafe saya</option>
            @foreach ($cafes as $cafe)
                <option value="{{ $cafe->id }}" {{ (int) $cafeId === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
            @endforeach
        </select>
        <select name="category_id" id="filter-category" class="form-control" style="max-width:200px;">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ (int) $categoryId === $category->id ? 'selected' : '' }}>{{ $category->name }} — {{ $category->cafe->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn" id="btn-filter-menu">Terapkan</button>
        <a href="{{ route('owner.menu-items.index') }}" class="btn btn-outline" id="btn-reset-filter">Reset</a>
    </form>

    <div class="card mt">
        <table class="data-table" id="menu-table">
            <thead><tr><th>Menu</th><th>Cafe</th><th>Kategori</th><th>Harga</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr id="menu-row-{{ $item->id }}">
                    <td>
                        {{ $item->name }}
                        @if ($item->is_recommended)<span class="badge badge-ready">Rekomendasi</span>@endif
                    </td>
                    <td>{{ $item->cafe->name }}</td>
                    <td>{{ $item->category?->name ?? '-' }}</td>
                    <td>@rupiah($item->price)</td>
                    <td><span class="badge {{ $item->is_available ? 'badge-available' : 'badge-unavailable' }}">{{ $item->is_available ? 'tersedia' : 'tidak tersedia' }}</span></td>
                    <td>
                        <div class="row">
                            <a href="{{ route('owner.menu-items.edit', $item) }}" class="btn btn-sm btn-outline" id="btn-edit-menu-{{ $item->id }}">Edit</a>
                            <form action="{{ route('owner.menu-items.destroy', $item) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" id="btn-delete-menu-{{ $item->id }}">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted" id="menu-empty">Tidak ada menu.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
