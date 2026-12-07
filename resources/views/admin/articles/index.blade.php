@extends('layouts.admin')
@section('title', 'Artikel')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Artikel</h4>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-dark">+ Tambah Artikel</a>
</div>
<div class="card"><div class="table-responsive">
<table class="table table-striped align-middle mb-0">
    <thead><tr><th>#</th><th>Gambar</th><th>Judul</th><th>Tanggal</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($articles as $a)
        <tr>
            <td>{{ $articles->firstItem() + $loop->index }}</td>
            <td>@if ($a->image)<img src="{{ asset('storage/'.$a->image) }}" width="70" class="rounded">@else - @endif</td>
            <td>{{ $a->title }}</td>
            <td>{{ $a->created_at->format('d M Y') }}</td>
            <td>
                <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.articles.destroy', $a) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus artikel ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
<div class="mt-3">{{ $articles->links('pagination::bootstrap-5') }}</div>
@endsection