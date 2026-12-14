@extends('layouts.app')

@section('title', 'Kelola Cafe — Owner')

@section('content')
    @include('partials.errors')

    <div class="row-between">
        <h1 style="margin:0;" id="page-heading">Kelola Cafe</h1>
        <a href="{{ route('owner.cafes.create') }}" class="btn" id="btn-add-cafe">+ Tambah Cafe</a>
    </div>

    <div class="card mt">
        <table class="data-table" id="cafes-table">
            <thead><tr><th>Nama</th><th>Lokasi</th><th>Staf</th><th>Menu</th><th>Pesanan</th><th></th></tr></thead>
            <tbody>
            @forelse ($cafes as $cafe)
                <tr id="cafe-row-{{ $cafe->id }}">
                    <td>{{ $cafe->name }}</td>
                    <td>{{ $cafe->location }}</td>
                    <td>{{ $cafe->staff_count }}</td>
                    <td>{{ $cafe->menu_items_count }}</td>
                    <td>{{ $cafe->orders_count }}</td>
                    <td>
                        <div class="row">
                            <a href="{{ route('owner.cafes.edit', $cafe) }}" class="btn btn-sm btn-outline" id="btn-edit-cafe-{{ $cafe->id }}">Edit</a>
                            <form action="{{ route('owner.cafes.destroy', $cafe) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" id="btn-delete-cafe-{{ $cafe->id }}">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted" id="cafes-empty">Anda belum punya cafe. Klik &quot;+ Tambah Cafe&quot; untuk memulai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
