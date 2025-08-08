@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2>Data Gudang</h2>
    <br>
    <a href="{{ route('warehouse.create') }}" class="btn btn-primary mb-3">Tambah Gudang</a>
   @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Success:">
            <use xlink:href="#check-circle-fill"/>
        </svg>
        <div>
            {{ session('success') }}
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Gudang</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($warehouses as $w)
                <tr>
                    <td>{{ $w->name }}</td>
                    <td>{{ $w->location }}</td>
                    <td>
                        <a href="{{ route('warehouse.edit', $w->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('warehouse.destroy', $w->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
