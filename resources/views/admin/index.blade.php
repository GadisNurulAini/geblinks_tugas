@extends('admin.layout')
@section('title', 'Produk')
@section('content')

<div class="card">
    <h1>Produk</h1>
    <p><a class="btn" href="{{ route('admin.products.create) }}">+ Tambah Produk</a></p>
    <table>
        <tr>
            <th>#</th>
            <th>Foto</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Aksi</th>
</tr>
@foreles($itmes as $i => $row)
<tr>
    <td>{{ $i + 1 }}</td>
    <td>
        @if($row->image_url)
        <img class="thumb" scr="{{ $row->image_url }}">
        @else
        <span style="font-size:32px">{{ $row->emoji }}</span>
        @endif
</td>
    <td> {{ $row->name }}</td>
    <td> {{ $row->category }}</td>
    <td> {{ $row->price_formatted }}</td>
    <td class="btn btn-sm" href="{{ route('admin.product.edit', $row) }}">Ubah</a>
    @iclude('admin._delete', ['url' => route('admin.product.destroy', $row)])
</td>
</tr>

@empty
<tr><td colspan="6">Belum ada produk.</td></tr>
@endforelse
</table>
</div>

@endsection
