@php $p = $product ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="category" class="form-select @error('category') is-invalid @enderror">
        @foreach (['Espresso Based','Manual Brew','Biji Kopi','Merchandise'] as $c)
            <option value="{{ $c }}" @selected(old('category', $p->category ?? '') == $c)>{{ $c }}</option>
        @endforeach
    </select>
    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Produk</label>
    <input type="text" name="name" value="{{ old('name', $p->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" rows="3"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', $p->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="price" value="{{ old('price', $p->price ?? '') }}"
               class="form-control @error('price') is-invalid @enderror">
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stock" value="{{ old('stock', $p->stock ?? 0) }}"
               class="form-control @error('stock') is-invalid @enderror">
        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Gambar (jpg/png/webp, maks 2 MB)</label>
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if ($p && $p->image)
        <img src="{{ asset('storage/'.$p->image) }}" width="120" class="mt-2 rounded">
    @endif
</div>

<button class="btn btn-dark">Simpan</button>
<a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>