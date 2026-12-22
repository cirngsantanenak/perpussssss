
@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')

<div class="card p-4">

    <h5 class="mb-4">Form Tambah Buku</h5>

    <form action="/buku" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Penerbit</label>

            <select name="penerbit_id" class="form-select" required>
                @foreach ($penerbit as $p)
                    <option value="{{ $p->id }}">
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input type="text" name="judul"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok"
                   class="form-control" min="0" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Cover Buku</label>

            <input type="file" name="cover"
                   class="form-control"
                   accept="image/jpeg,image/png">
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="/buku" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
