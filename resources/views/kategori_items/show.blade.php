@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('kategori-items.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card">
        <div class="card-header">Detail Kategori</div>
        <div class="card-body">
            <p><strong>Kode:</strong> {{ $kategoriItem->kode }}</p>
            <p><strong>Nama:</strong> {{ $kategoriItem->nama }}</p>

            <h5>Daftar Items:</h5>
            <ul>
                @foreach($kategoriItem->items as $item)
                    <li>{{ $item->nama }} ({{ $item->kode }})</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
