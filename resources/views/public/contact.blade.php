@extends('layouts.public')
@section('title', 'Kontak')

@php
    $wa = preg_replace('/\D/', '', $company->phone ?? '');
    if (str_starts_with($wa, '0')) { $wa = '62'.substr($wa, 1); }
@endphp

@section('content')
<div class="page-head"><h1 class="brand-font">Hubungi Kami</h1></div>
<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-item bg-white p-4">
                    <p><i class="bi bi-geo-alt text-warning"></i> {{ $company->address ?? '-' }}</p>
                    <p><i class="bi bi-telephone text-warning"></i> {{ $company->phone ?? '-' }}</p>
                    <p><i class="bi bi-envelope text-warning"></i> {{ $company->email ?? '-' }}</p>
                    <p><i class="bi bi-clock text-warning"></i> {{ $company->opening_hours ?? '-' }}</p>
                    @if ($wa)
                        <a href="https://wa.me/{{ $wa }}" target="_blank" class="btn btn-success">
                            <i class="bi bi-whatsapp"></i> Chat WhatsApp</a>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-item bg-white p-4 text-center">
                    <i class="bi bi-map fs-1 text-warning"></i>
                    <p class="mt-2">Temukan kami di Google Maps</p>
                    <a target="_blank" class="btn btn-accent"
                       href="https://www.google.com/maps/search/?api=1&query={{ urlencode(($company->name ?? '').' '.($company->address ?? '')) }}">
                        Buka Peta</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection