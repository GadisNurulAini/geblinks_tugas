@extends('admin.layout')
@section('title', 'Form Produk')
@section('content')
<div class="card">
  <div class="card-head">
    <h2>{{ $item->exists ? 'Ubah' : 'Tambah' }} Produk</h2>
  </div>
  <form method="POST" enctype="multipart/form-data"
        action="{{ $item->exists ? route('admin.products.update', $item) : route('admin.products.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <label>Nama Produk</label>
    <input type="text" name="name" value="{{ old('name', $item->name) }}">
    @error('name')<div class="err-text">{{ $message }}</div>@enderror

    <label>Kategori (contoh: Jepit, Kalung, Gelang)</label>
    <input type="text" name="category" value="{{ old('category', $item->category) }}">
    @error('category')<div class="err-text">{{ $message }}</div>
    @enderror

    <label>Harga</label>
    <input type="number" name="price" value="{{ old('price', $item->price) }}">
    @error('price')<div class="err-text">{{ $message }}</div>
    @enderror

    <label>Deskripsi</label>
    <textarea name="description" rows="4">{{ old('description', $item->description) }}</textarea>
    @error('description')<div class="err-text">{{ $message }}</div>
    @enderror

    <label>Foto Produk</label>
    @if($item->image_url)<img class="thumb" src="{{ $item->image_url }}"><br>
    @endif
    <input type="file" name="image">
    @error('image')<div class="err-text">{{ $message }}</div>
    @enderror

    <br><br>
    <button class="btn">Simpan</button>
    <a class="btn btn-gray" href="{{ route('admin.products.index') }}">Batal</a>
  </form>
</div>
@endsection