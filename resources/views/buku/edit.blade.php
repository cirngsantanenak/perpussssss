
@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')

<div class="card p-4">

    <form action="/buku/{{ $buku->id }}" method="POST" >
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Penerbit</label>

            <select name="penerbit_id" class="form-select">
                @foreach ($penerbit as $p)
                    <option value="{{ $p->id }}"
                        {{ $buku->penerbit_id == $p->id ? 'selected' : '' }}>
                        {{ $p->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Judul Buku</label>
            <input type="text" name="judul"
                   class="form-control"
                   value="{{ $buku->judul }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit"
                   class="form-control"
                   value="{{ $buku->tahun_terbit }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok"
                   class="form-control"
                   value="{{ $buku->stok }}" required>
        </div>

        <div class="mb-3">

    <label class="form-label">Foto Cover Buku</label>

    @if ($buku->cover)
        <br>
        <img src="{{ asset('storage/' . $buku->cover) }}"
             width="100"
             class="mb-2">
    @endif

    <input type="file"
           name="cover"
           class="form-control"
           accept="image/jpeg,image/png">

    <small class="text-muted">
        Kosongkan jika tidak ingin mengganti foto.
    </small>

</div>

        <button class="btn btn-primary">Update</button>
        <a href="/buku" class="btn btn-secondary">Kembali</a>

    </form>

</div>

@endsection
