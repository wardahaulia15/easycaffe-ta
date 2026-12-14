@extends('layouts.app')

@section('title', 'Kelola Staf — Owner')

@section('content')
    @include('partials.errors')

    <div class="row-between">
        <h1 style="margin:0;" id="page-heading">Kelola Staf (Kasir &amp; Dapur)</h1>
        <a href="{{ route('owner.staff.create') }}" class="btn" id="btn-add-staff">+ Tambah Staf</a>
    </div>

    <form action="{{ route('owner.staff.index') }}" method="GET" class="row mt" id="filter-form">
        <select name="cafe_id" id="filter-cafe" class="form-control" style="max-width:240px;">
            <option value="">Semua cafe saya</option>
            @foreach ($cafes as $cafe)
                <option value="{{ $cafe->id }}" {{ (int) $cafeId === $cafe->id ? 'selected' : '' }}>{{ $cafe->name }}</option>
            @endforeach
        </select>
        <select name="role" id="filter-role" class="form-control" style="max-width:180px;">
            <option value="">Semua role</option>
            @foreach ($roles as $r)
                <option value="{{ $r }}" {{ $role === $r ? 'selected' : '' }}>{{ $r }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn" id="btn-filter-staff">Terapkan</button>
        <a href="{{ route('owner.staff.index') }}" class="btn btn-outline" id="btn-reset-filter">Reset</a>
    </form>

    <div class="card mt">
        <table class="data-table" id="staff-table">
            <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Role</th><th>Cafe</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($staff as $member)
                <tr id="staff-row-{{ $member->id }}">
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->phone }}</td>
                    <td><span class="badge badge-confirmed">{{ $member->role }}</span></td>
                    <td>{{ $member->cafe?->name }}</td>
                    <td><span class="badge {{ $member->is_active ? 'badge-available' : 'badge-unavailable' }}">{{ $member->is_active ? 'aktif' : 'nonaktif' }}</span></td>
                    <td>
                        <div class="row">
                            <a href="{{ route('owner.staff.edit', $member) }}" class="btn btn-sm btn-outline" id="btn-edit-staff-{{ $member->id }}">Edit</a>
                            <form action="{{ route('owner.staff.destroy', $member) }}" method="POST" class="inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" id="btn-delete-staff-{{ $member->id }}">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted" id="staff-empty">Belum ada staf.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
