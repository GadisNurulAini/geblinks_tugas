@extends('admin.layout')
@section('title', 'Form Galeri')
@section('content')
<div class="card">
  <div class="card-head">
    <h2>{{ $item->exists ? 'Ubah' : 'Tambah' }} Foto Galeri</h2>
  </div>
  <form method="POST" enctype="multipart/form-data"
        action="{{ $item->exists ? route('admin.galleries.update', $item) : route('admin.galleries.store') }}">
    @csrf
    @if($item->exists) @method('PUT') 
    @endif

    <label>Judul</label>
    <input type="text" name="title" value="{{ old('title', $item->title) }}">
    @error('title')<div class="err-text">{{ $message }}</div>
    @enderror

    <label>Keterangan</label>
    <input type="text" name="caption" value="{{ old('caption', $item->caption) }}">
    @error('caption')<div class="err-text">{{ $message }}</div>
    @enderror

    <label>Foto (jpg/png/webp, maks 2 MB)</label>
    @if($item->image)<img class="thumb" src="{{ asset($item->image) }}"><br>@endif
    <input type="file" name="image">
    @error('image')<div class="err-text">{{ $message }}</div>
    @enderror

    <br><br>
    <button class="btn">Simpan</button>
    <a class="btn btn-gray" href="{{ route('admin.galleries.index') }}">Batal</a>
  </form>
</div>
@endsection