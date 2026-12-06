@extends('admin.layout')
@section('title', 'Profil Perusahaan')
@section('content')


<div class="card">
  <div class="card-head"><h2>Profil Perusahaan</h2></div>
  <form method="POST" action="{{ route('admin.profile.update') }}">
    @csrf @method('PUT')
    @foreach(['name' => 'Nama Toko', 'tagline' => 'Tagline', 'address' => 'Alamat', 'phone' => 'No. Telepon / WA', 'email' => 'Email'] as $field => $label)
      <label>{{ $label }}</label>
      <input type="text" name="{{ $field }}" value="{{ old($field, $item->$field) }}">
      @error($field)<div class="err-text">{{ $message }}</div>@enderror
    @endforeach
    <label>Tentang Toko</label>
    <textarea name="about" rows="5">{{ old('about', $item->about) }}</textarea>
    @error('about')<div class="err-text">{{ $message }}</div>@enderror
    <br><button class="btn">Simpan</button>
  </form>
</div>
@endsection