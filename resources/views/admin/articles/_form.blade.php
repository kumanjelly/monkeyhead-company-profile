@php $a = $article ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="title" value="{{ old('title', $a->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Isi Artikel</label>
    <textarea name="content" rows="10"
              class="form-control @error('content') is-invalid @enderror">{{ old('content', $a->content ?? '') }}</textarea>
    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Gambar (jpg/png/webp, maks 2 MB)</label>
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if ($a && $a->image)
        <img src="{{ asset('storage/'.$a->image) }}" width="140" class="mt-2 rounded">
    @endif
</div>

<button class="btn btn-dark">Simpan</button>
<a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>