@extends('layouts.public')
@section('title', 'Produk')

@section('content')
<div class="page-head"><h1 class="brand-font">Produk & Menu</h1></div>
<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <a href="{{ route('products') }}" class="btn btn-sm {{ request('category') ? 'btn-outline-dark' : 'btn-dark' }}">Semua</a>
            @foreach ($categories as $c)
                <a href="{{ route('products', ['category' => $c]) }}"
                   class="btn btn-sm {{ request('category') == $c ? 'btn-dark' : 'btn-outline-dark' }}">{{ $c }}</a>
            @endforeach
        </div>
        <div class="row g-4">
            @forelse ($products as $p)
            <div class="col-md-4">
                <div class="card card-item">
                    <img src="{{ $p->image ? asset('storage/'.$p->image) : asset('images/logo.png') }}" alt="{{ $p->name }}">
                    <div class="card-body">
                        <span class="badge badge-cat">{{ $p->category }}</span>
                        <h5 class="mt-2">{{ $p->name }}</h5>
                        <p class="small text-muted">{{ \Illuminate\Support\Str::limit($p->description, 90) }}</p>
                        <div class="price">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center text-muted">Produk belum tersedia.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
    </div>
</section>
@endsection