@extends('layouts.admin')
@section('title', 'Tambah Artikel')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.articles._form')
    </form>
</div></div>
@endsection