@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h4 class="brand-font mb-4">Selamat datang, {{ session('admin_name') }}</h4>
<div class="row g-3">
    <div class="col-md-3"><div class="card stat-card" style="background:#3b2417"><div class="card-body">
        <i class="bi bi-cup-hot fs-3"></i><div class="fs-1">{{ $totalProducts }}</div>Produk</div></div></div>
    <div class="col-md-3"><div class="card stat-card" style="background:#c8873a"><div class="card-body">
        <i class="bi bi-newspaper fs-3"></i><div class="fs-1">{{ $totalArticles }}</div>Artikel</div></div></div>
    <div class="col-md-3"><div class="card stat-card" style="background:#6b4a33"><div class="card-body">
        <i class="bi bi-images fs-3"></i><div class="fs-1">{{ $totalGalleries }}</div>Galeri</div></div></div>
    <div class="col-md-3"><div class="card stat-card" style="background:#8a6a50"><div class="card-body">
        <i class="bi bi-building fs-3"></i><div class="fs-1">{{ $totalProfiles }}</div>Profil Perusahaan</div></div></div>
</div>
@endsection