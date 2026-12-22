
@extends('layouts.app')

@section('title', 'Tambah Penerbit')

@section('content')

<div class="card p-4">

    <h5 class="mb-4">Form Tambah Penerbit</h5>

    <form action="/penerbit" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Penerbit</label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   placeholder="Masukkan nama penerbit"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kota</label>

            <input type="text"
                   name="kota"
                   class="form-control"
                   placeholder="Masukkan kota"
                   required>
        </div>

        <button class="btn btn-primary">Simpan</button>

        <a href="/penerbit" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
