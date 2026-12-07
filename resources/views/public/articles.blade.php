@extends('layouts.public')
@section('title', 'Artikel')

@section('content')
<div class="page-head"><h1 class="brand-font">Artikel & Berita</h1></div>
<section class="section">
    <div class="container">
        <div class="row g-4">
            @forelse ($articles as $a)
            <div class="col-md-4">
                <div class="card card-item">
                    @if ($a->image)<img src="{{ asset('storage/'.$a->image) }}" alt="">@endif
                    <div class="card-body">
                        <small class="text-muted">{{ $a->created_at->format('d M Y') }}</small>
                        <h5 class="mt-1">{{ $a->title }}</h5>
                        <p class="small">{{ \Illuminate\Support\Str::limit(strip_tags($a->content), 110) }}</p>
                        <a href="{{ route('articles.show', $a->slug) }}">Baca selengkapnya &rarr;</a>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center text-muted">Belum ada artikel.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $articles->links('pagination::bootstrap-5') }}</div>
    </div>
</section>
@endsection