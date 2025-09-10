@extends('layouts.app')

@section('content')
<div class="container">
    <h3>{{ $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>

    <form method="POST" 
          action="{{ $kategori->exists ? route('kategori-items.update', $kategori->id) : route('kategori-items.store') }}">
        @csrf
        @if($kategori->exists)
            @method('PUT')
        @endif

        <div class="form-group mb-3">
            <label for="kode">Kode</label>
            <input type="text" name="kode" id="kode" class="form-control"
                   value="{{ old('kode', $kategori->kode) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="nama">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control"
                   value="{{ old('nama', $kategori->nama) }}" required>
        </div>

        <div class="form-group mb-3">
            <label>Items</label>
            <select name="items[]" class="form-control" multiple>
                @foreach($items as $item)
                    <option value="{{ $item->id }}"
                        @if(isset($kategori) && $kategori->items->contains($item->id)) selected @endif>
                        {{ $item->kode }} - {{ $item->nama }}
                    </option>
                @endforeach
            </select>
            <small class="form-text text-muted">Tekan CTRL / CMD untuk pilih lebih dari satu item</small>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ $kategori->exists ? 'Update' : 'Simpan' }}
        </button>
        <a href="{{ route('kategori-items.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
