@extends('layouts.app')

@section('title', 'Kelola Kategori — Owner')

@section('content')
    @include('partials.errors')

    <div class="row-between">
        <h1 style="margin:0;" id="page-heading">Kelola Kategori Menu</h1>
        <a href="{{ route('owner.categories.create') }}" class="btn" id="btn-add-category">+ Tambah Kategori</a>
    </div>

    <div class="card mt">
        <table class="data-table" id="categories-table">
            <thead><tr><th>Cafe</th><th>Nama</th><th>Slug</th><th>Jumlah Menu</th><th></th></tr></thead>
            <tbody>
            @forelse ($categories as $category)
                <tr id="category-row-{{ $category->id }}">
                    <td>{{ $category->cafe->name }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->slug }}</td>
                    <td>{{ $category->menu_items_count }}</td>
                    <td>
                        <div class="row">
                            <a href="{{ route('owner.categories.edit', $category) }}" class="btn btn-sm btn-outline" id="btn-edit-category-{{ $category->id }}">Edit</a>
                            <form action="{{ route('owner.categories.destroy', $category) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" id="btn-delete-category-{{ $category->id }}">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted" id="categories-empty">Belum ada kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
