@php $g = $gallery ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Judul</label>
    <input type="text" name="title" value="{{ old('title', $g->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <input type="text" name="caption" value="{{ old('caption', $g->caption ?? '') }}"
           class="form-control @error('caption') is-invalid @enderror">
    @error('caption') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Foto (jpg/png/webp, maks 4 MB)</label>
    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if ($g && $g->image)
        <img src="{{ asset('storage/'.$g->image) }}" width="160" class="mt-2 rounded">
    @endif
</div>

<button class="btn btn-dark">Simpan</button>
<a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Batal</a>