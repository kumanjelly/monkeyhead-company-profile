@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h3 class="mb-4">Dashboard</h3>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-bg-dark"><div class="card-body">
            <div class="fs-1">{{ $totalProducts }}</div>Produk
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-secondary"><div class="card-body">
            <div class="fs-1">{{ $totalArticles }}</div>Artikel
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-secondary"><div class="card-body">
            <div class="fs-1">{{ $totalGalleries }}</div>Galeri
        </div></div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-secondary"><div class="card-body">
            <div class="fs-1">{{ $totalProfiles }}</div>Profil Perusahaan
        </div></div>
    </div>
</div>
@endsection