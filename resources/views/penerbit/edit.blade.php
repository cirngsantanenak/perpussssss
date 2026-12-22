
@extends('layouts.app')

@section('title', 'Edit Penerbit')

@section('content')

<div class="card p-4">

    <form action="/penerbit/{{ $penerbit->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Penerbit</label>
            <input type="text" name="nama"
                   class="form-control"
                   value="{{ $penerbit->nama }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kota</label>
            <input type="text" name="kota"
                   class="form-control"
                   value="{{ $penerbit->kota }}" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="/penerbit" class="btn btn-secondary">Kembali</a>

    </form>

</div>

@endsection
