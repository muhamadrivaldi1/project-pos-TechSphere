@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2>Edit Gudang</h2>
    <form action="{{ route('warehouse.update', $warehouse->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Gudang</label>
            <input type="text" name="name" value="{{ $warehouse->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Lokasi</label>
            <input type="text" name="location" value="{{ $warehouse->location }}" class="form-control" required>
        </div>
        <br>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('warehouse.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
