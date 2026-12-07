@extends('layouts.admin')
@section('title', 'Tambah Produk')

@section('content')
<h3 class="mb-3">Tambah Produk</h3>
<div class="card"><div class="card-body">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.products._form')
    </form>
</div></div>
@endsection