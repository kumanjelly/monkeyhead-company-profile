<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - {{ $profile->name ?? 'Monkey Head Coffee & Roasters' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body class="{{ request()->routeIs('home') ? 'home-page' : '' }}">
<nav class="navbar navbar-expand-lg navbar-coffee sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 text-white" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" height="42" alt="Logo" onerror="this.style.display='none'">
            <span class="brand-font">Monkey Head</span>
        </a>
        <button class="navbar-toggler border-0" data-bs-toggle="collapse" data-bs-target="#nav">
            <i class="bi bi-list text-white fs-2"></i>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('products') ? 'active' : '' }}" href="{{ route('products') }}">Produk</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('articles*') ? 'active' : '' }}" href="{{ route('articles') }}">Artikel</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Galeri</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

@yield('content')

@unless (View::hasSection('no_footer'))
<footer class="footer-coffee">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="brand-font text-white">{{ $profile->name ?? 'Monkey Head Coffee & Roasters' }}</h5>
                <p>{{ $profile->tagline ?? '' }}</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-white">Kontak</h6>
                <p class="mb-1"><i class="bi bi-geo-alt"></i> {{ $profile->address ?? 'Jl. Klp. Gading Bar. No.CB3, West Pakulonan, Kelapa Dua, Tangerang Regency, Banten 15810' }}</p>
                <p class="mb-1"><i class="bi bi-telephone"></i> {{ $profile->phone ?? '085692225413' }}</p>
                <p class="mb-1"><i class="bi bi-envelope"></i> {{ $profile->email ?? 'info@monkeyheadcoffee.com' }}</p>
                <p><i class="bi bi-clock"></i> {{ $profile->opening_hours ?? '-' }}</p>
            </div>
            <div class="col-md-3">
                <h6 class="text-white">Menu</h6>
                <a href="{{ route('products') }}">Produk</a><br>
                <a href="{{ route('articles') }}">Artikel</a><br>
                <a href="{{ route('gallery') }}">Galeri</a><br>
                <a href="{{ route('login') }}">Login Admin</a>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center small mb-0">&copy; {{ date('Y') }} {{ $profile->name ?? 'Monkey Head Coffee & Roasters' }}</p>
    </div>
</footer>
@endunless
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>