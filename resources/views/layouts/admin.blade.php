<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Monkey Head</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body style="background:#f4efe9">
<div class="admin-wrap">
    <aside class="sidebar">
        <div class="text-center py-4 border-bottom border-secondary">
            <img src="{{ asset('images/logo.png') }}" height="70" alt="" onerror="this.style.display='none'">
            <div class="brand-font text-white mt-2">Monkey Head</div>
            <small>Panel Administrator</small>
        </div>
        <nav class="mt-3">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ url('/admin/profile') }}" class="{{ request()->is('admin/profile*') ? 'active' : '' }}"><i class="bi bi-building"></i> Profil Perusahaan</a>
            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="bi bi-cup-hot"></i> Produk</a>
            <a href="{{ url('/admin/articles') }}" class="{{ request()->is('admin/articles*') ? 'active' : '' }}"><i class="bi bi-newspaper"></i> Artikel</a>
            <a href="{{ url('/admin/galleries') }}" class="{{ request()->is('admin/galleries*') ? 'active' : '' }}"><i class="bi bi-images"></i> Galeri</a>
            <a href="{{ route('home') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
        </nav>
    </aside>

    <div class="admin-main">
        <div class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
            <strong>@yield('title', 'Admin')</strong>
            <div class="d-flex align-items-center gap-3">
                <span><i class="bi bi-person-circle"></i> {{ session('admin_name') }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger">Logout</button>
                </form>
            </div>
        </div>
        <div class="p-4">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>