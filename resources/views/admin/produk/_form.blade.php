<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_produk" class="form-label">Nama Produk</label>
        <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}"
            class="form-control @error('nama_produk') is-invalid @enderror">
        @error('nama_produk')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $item)
            <option value="{{ $item->id }}" @selected(old('kategori_id', $produk->kategori_id) == $item->id)>
                {{ $item->nama_kategori }}
            </option>
            @endforeach
        </select>
        @error('kategori_id')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="deskripsi" class="form-label">Deskripsi Produk</label>
        <input type="text" id="deskripsi" name="deskripsi" value="{{ old('deskripsi', $produk->deskripsi) }}"
            class="form-control @error('deskripsi') is-invalid @enderror">
        @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label">Harga Produk</label>
        <input type="number" id="harga" name="harga" value="{{ old('harga', $produk->harga) }}"
            class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', $produk->stok) }}"
            class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="gambar" class="form-label">Gambar (opsional, JPG/PNG maks 2 MB)</label>
        <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg"
            class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($produk->exists)
        <img src="{{ $produk->gambar_url }}" alt="Gambar {{ $produk->nama_produk }}" class="img-thumbnail mt-2"
            style="max-height: 120px;">
        @endif
    </div>
</div>