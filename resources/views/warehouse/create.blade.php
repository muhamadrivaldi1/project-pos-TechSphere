@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2>Tambah Gudang</h2>
    <form action="{{ route('warehouse.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Gudang</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Lokasi</label>
            <input type="text" name="location" class="form-control" required>
        </div>
        <br>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('warehouse.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
