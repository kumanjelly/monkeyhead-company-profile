@extends('layouts.public')
@section('title', 'Beranda')
@section('no_footer', '1')

@section('content')
<section class="hero hero-full">
    <div class="container text-center">
        <img src="{{ asset('images/logo.png') }}" height="120" class="mb-3" alt="Logo" onerror="this.style.display='none'">
        <h1 class="display-4 fw-bold">{{ $profile->name ?? 'Monkey Head Coffee & Roasters' }}</h1>
        <p class="lead mb-4">{{ $profile->tagline ?? 'Freshly roasted, honestly brewed.' }}</p>
        <a href="{{ route('products') }}" class="btn btn-accent btn-lg px-4 me-2">Lihat Menu</a>
        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg px-4">Kunjungi Kami</a>
    </div>

    <div class="hero-info">
        <div class="container d-flex flex-wrap justify-content-center gap-4 small">
            <span><i class="bi bi-geo-alt"></i> {{ $profile->address ?? 'Jl. Klp. Gading Bar. No.CB3, West Pakulonan, Kelapa Dua, Tangerang Regency, Banten 15810' }}</span>
            <span><i class="bi bi-clock"></i> {{ $profile->opening_hours ?? '07.30 - 21.30' }}</span>
            <span><i class="bi bi-telephone"></i> {{ $profile->phone ?? '085692225413' }}</span>
        </div>
    </div>
</section>
@endsection