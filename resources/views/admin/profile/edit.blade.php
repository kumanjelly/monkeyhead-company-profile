@extends('layouts.admin')
@section('title', 'Profil Perusahaan')

@section('content')
<div class="card"><div class="card-body">
<form action="{{ route('admin.profile.update') }}" method="POST">
    @csrf @method('PUT')

    @php
        $fields = [
            ['name','Nama Perusahaan','input'],
            ['tagline','Tagline','input'],
            ['address','Alamat','input'],
            ['phone','No. Telepon / WhatsApp','input'],
            ['email','Email','input'],
            ['opening_hours','Jam Buka (contoh: Setiap hari 08.00 - 22.00)','input'],
            ['about','Tentang Kami','area'],
            ['vision','Visi','area'],
            ['mission','Misi','area'],
        ];
    @endphp

    @foreach ($fields as [$n, $label, $type])
    <div class="mb-3">
        <label class="form-label">{{ $label }}</label>
        @if ($type === 'input')
            <input type="text" name="{{ $n }}" value="{{ old($n, $profile->$n) }}"
                   class="form-control @error($n) is-invalid @enderror">
        @else
            <textarea name="{{ $n }}" rows="5"
                      class="form-control @error($n) is-invalid @enderror">{{ old($n, $profile->$n) }}</textarea>
        @endif
        @error($n) <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    @endforeach

    <button class="btn btn-dark">Simpan Perubahan</button>
</form>
</div></div>
@endsection