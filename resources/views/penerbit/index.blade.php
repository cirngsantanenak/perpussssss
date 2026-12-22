
@extends('layouts.app')

@section('title', 'Data Penerbit')

@section('content')

<div class="card p-4">

    <div class="d-flex justify-content-between mb-4">
        <h5>Daftar Penerbit</h5>

        <a href="/penerbit/create" class="btn btn-primary">
            + Tambah Penerbit
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penerbit</th>
                    <th>Kota</th>
                    <th>Jumlah Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($penerbit as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->kota }}</td>
                    <td>{{ $p->buku->count() }}</td>

                    <td>
                        <a href="/penerbit/{{ $p->id }}/edit"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="/penerbit/{{ $p->id }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus?')">
                                Hapus
                            </button>

                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="5" class="text-center">
                        Belum ada data penerbit.
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
