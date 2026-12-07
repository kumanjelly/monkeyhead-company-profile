@extends('layouts.admin')
@section('title', 'Tambah Foto')

@section('content')
<div class="card"><div class="card-body">
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.galleries._form')
    </form>
</div></div>
@endsection