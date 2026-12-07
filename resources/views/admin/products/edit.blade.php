@extends('layouts.admin')
@section('title', 'Edit Produk')

@section('content')
<h3 class="mb-3">Edit Produk</h3>
<div class="card"><div class="card-body">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.products._form')
    </form>
</div></div>
@endsection