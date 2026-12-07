@extends('layouts.admin')
@section('title', 'Galeri')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Galeri</h4>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-dark">+ Tambah Foto</a>
</div>
<div class="row g-3">
    @forelse ($galleries as $g)
    <div class="col-6 col-md-3">
        <div class="card h-100">
            <img src="{{ asset('storage/'.$g->image) }}" class="card-img-top" style="height:160px;object-fit:cover" alt="">
            <div class="card-body p-2">
                <div class="fw-semibold small">{{ $g->title }}</div>
                <div class="text-muted small">{{ $g->caption }}</div>
            </div>
            <div class="card-footer bg-white p-2">
                <a href="{{ route('admin.galleries.edit', $g) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.galleries.destroy', $g) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @empty
        <p class="text-muted">Belum ada foto.</p>
    @endforelse
</div>
<div class="mt-3">{{ $galleries->links('pagination::bootstrap-5') }}</div>
@endsection