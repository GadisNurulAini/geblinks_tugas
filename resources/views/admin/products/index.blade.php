@extends('admin.layout')
@section('title', 'Produk')
@section('content')

<div class="card">
  <div class="card-head">
    <h2>Data Produk</h2>
    <div>
      <a class="btn btn-red" href="{{ route('admin.report.products') }}" target="_blank">Export PDF</a>
      <a class="btn" href="{{ route('admin.products.create') }}">Tambah Data</a>
    </div>
  </div>
  <div class="scroll">
  <table>
    <tr><th>No</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr>
    @forelse($items as $i => $row)
    <tr>
      <td>{{ $i + 1 }}</td>
      <td>
        @if($row->image_url)
          <img class="thumb" src="{{ $row->image_url }}">
        @else
          <span style="font-size:32px">{{ $row->emoji }}</span>
        @endif
      </td>
      <td>{{ $row->name }}</td>
      <td>{{ $row->category }}</td>
      <td>{{ $row->price_formatted }}</td>
      <td class="actions">
        <a class="btn btn-sm btn-yellow" href="{{ route('admin.products.edit', $row) }}">Edit</a>
        @include('admin._delete', ['url' => route('admin.products.destroy', $row)])
      </td>
    </tr>
    @empty
    <tr><td colspan="6">Belum ada produk.</td></tr>
    @endforelse
  </table>
  </div>
</div>
@endsection