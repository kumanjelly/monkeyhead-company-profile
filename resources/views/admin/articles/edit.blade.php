@extends('layouts.admin')
@section('title', 'Edit Artikel')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.articles._form')
    </form>
</div></div>
@endsection