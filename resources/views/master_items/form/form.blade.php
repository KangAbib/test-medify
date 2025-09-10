<form method="POST" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" class="form-control" name="kode_barang" required readonly value="{{ $item->kode ?? '' }}">
        </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama" required value="{{ $item->nama ?? '' }}">
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control" name="harga_beli" required value="{{ $item->harga_beli ?? '' }}">
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control" name="laba" required value="{{ $item->laba ?? '' }}">
    </div>

    @php $selected = $item->supplier ?? ''; @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control" required name="supplier">
            <option value="" {{ $selected == '' ? 'selected' : '' }}>--Pilih--</option>
            <option {{ $selected == 'Tokopaedi' ? 'selected' : '' }}>Tokopaedi</option>
            <option {{ $selected == 'Bukulapuk' ? 'selected' : '' }}>Bukulapuk</option>
            <option {{ $selected == 'TokoBagas' ? 'selected' : '' }}>TokoBagas</option>
            <option {{ $selected == 'E Commurz' ? 'selected' : '' }}>E Commurz</option>
            <option {{ $selected == 'Blublu' ? 'selected' : '' }}>Blublu</option>
        </select>
    </div>

    @php $selected = $item->jenis ?? ''; @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control" required name="jenis">
            <option value="" {{ $selected == '' ? 'selected' : '' }}>--Pilih--</option>
            <option {{ $selected == 'Obat' ? 'selected' : '' }}>Obat</option>
            <option {{ $selected == 'Alkes' ? 'selected' : '' }}>Alkes</option>
            <option {{ $selected == 'Matkes' ? 'selected' : '' }}>Matkes</option>
            <option {{ $selected == 'Umum' ? 'selected' : '' }}>Umum</option>
            <option {{ $selected == 'ATK' ? 'selected' : '' }}>ATK</option>
        </select>
    </div>

    {{-- === Kategori (Many to Many) === --}}
    <div class="form-group">
        <label for="kategori_ids">Kategori</label>
        <select name="kategori_ids[]" id="kategori_ids" class="form-control" multiple>
            @foreach($kategori as $kat)
                <option value="{{ $kat->id }}"
                    {{ in_array($kat->id, old('kategori_ids',
                        isset($item) && $item && $item->kategoriItems
                            ? $item->kategoriItems->pluck('id')->toArray()
                            : []
                    )) ? 'selected' : '' }}>
                    {{ $kat->nama }}
                </option>
            @endforeach
        </select>
    </div>
    {{-- === End kategori === --}}

    <div class="form-group">
        <label>Foto</label>
        <input type="file" class="form-control" name="foto">
    </div>

    @if(isset($item->foto) && $item->foto)
        <div class="form-group mt-2">
            <img src="{{ asset('storage/' . $item->foto) }}" width="120">
        </div>
    @endif

    <button class="btn btn-primary mt-3">Submit</button>
</form>
