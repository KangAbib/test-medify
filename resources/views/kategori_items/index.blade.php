@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="mb-3">
                <a href="{{ route('kategori-items.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
            </div>

            <div class="card">
                <div class="card-header">Daftar Kategori Items</div>

                <div class="card-body">
                    <form method="GET" action="{{ route('kategori-items.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" name="kode" class="form-control"
                                    placeholder="Filter Kode"
                                    value="{{ request('kode') }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="nama" class="form-control"
                                    placeholder="Filter Nama"
                                    value="{{ request('nama') }}">
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-secondary">Filter</button>
                            </div>
                        </div>
                    </form>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Jumlah Items</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategori as $kat)
                                <tr>
                                    <td>{{ $kat->kode }}</td>
                                    <td>{{ $kat->nama }}</td>
                                    <td>{{ $kat->items->count() }}</td>
                                    <td>
                                        <a href="{{ route('kategori-items.show', $kat->id) }}" class="btn btn-info btn-sm">View</a>
                                        <a href="{{ route('kategori-items.edit', $kat->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('kategori-items.destroy', $kat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{ $kategori->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
