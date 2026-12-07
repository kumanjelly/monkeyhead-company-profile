@extends('layouts.admin')
@section('title', 'Edit Foto')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.galleries._form')
    </form>
</div></div>
@endsection