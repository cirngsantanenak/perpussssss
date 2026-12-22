
@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')

<div class="card p-4">

    <div class="d-flex justify-content-between mb-4">
        <h5>Daftar Buku</h5>

        <a href="/buku/create" class="btn btn-primary">
            + Tambah Buku
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th>Stok</th>
                    <th>Cover</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($buku as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $b->judul }}</td>
                    <td>{{ $b->penerbit->nama }}</td>
                    <td>{{ $b->tahun_terbit }}</td>
                    <td>{{ $b->stok }}</td>
                    <td>
    @if ($b->cover)
        <img src="{{ asset('storage/' . $b->cover) }}"
             width="80"
             height="100"
             style="object-fit: cover; border-radius: 8px;">
    @else
        Belum ada foto
    @endif
</td>

                    <td>
                        <a href="/buku/{{ $b->id }}/edit"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="/buku/{{ $b->id }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus buku?')">
                                Hapus
                            </button>

                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" class="text-center">
                        Belum ada data buku.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
