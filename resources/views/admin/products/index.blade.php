@extends('layouts.admin')
@section('title', 'Produk')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Produk</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-dark">+ Tambah Produk</a>
</div>

<div class="card"><div class="table-responsive">
<table class="table table-striped align-middle mb-0">
    <thead>
        <tr><th>#</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($products as $p)
        <tr>
            <td>{{ $products->firstItem() + $loop->index }}</td>
            <td>
                @if ($p->image)
                    <img src="{{ asset('storage/'.$p->image) }}" width="60" class="rounded">
                @else - @endif
            </td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category }}</td>
            <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
            <td>{{ $p->stock }}</td>
            <td>
                <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus produk ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>

<div class="mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection