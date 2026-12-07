@extends('layouts.public')
@section('title', $article->title)

@section('content')
<div class="page-head"><h1 class="brand-font">{{ $article->title }}</h1>
    <small>{{ $article->created_at->format('d M Y') }}</small></div>
<section class="section">
    <div class="container" style="max-width:820px">
        @if ($article->image)
            <img src="{{ asset('storage/'.$article->image) }}" class="img-fluid rounded mb-4" alt="">
        @endif
        <div style="white-space:pre-line">{{ $article->content }}</div>
        <a href="{{ route('articles') }}" class="btn btn-outline-dark mt-4">&larr; Kembali</a>
    </div>
</section>
@endsection