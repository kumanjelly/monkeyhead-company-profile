@extends('layouts.public')
@section('title', 'Galeri')

@section('content')
<div class="page-head"><h1 class="brand-font">Galeri</h1></div>
<section class="section">
    <div class="container">
        <div class="row g-3">
            @forelse ($galleries as $g)
            <div class="col-6 col-md-3">
                <img src="{{ asset('storage/'.$g->image) }}" class="gallery-img" alt="{{ $g->title }}">
                <div class="small mt-1 fw-semibold">{{ $g->title }}</div>
                <div class="small text-muted">{{ $g->caption }}</div>
            </div>
            @empty
            <p class="text-center text-muted">Belum ada foto.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $galleries->links('pagination::bootstrap-5') }}</div>
    </div>
</section>
@endsection