@extends('admin.layout')
@section('title', 'Galeri')
@section('content')
<style>
.gal{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(190px,1fr));
  gap:14px
}
.gal .item{
  background:var(--bg);
  border:1px solid var(--line);
  border-radius:14px;
  padding:10px;
  text-align:center
}

.gal img{
  width:100%;
  aspect-ratio:1/1;
  object-fit:cover;
  border-radius:10px
}

.gal p{
  margin:8px 0 0;
  font-size:14px;
  font-weight:700
  }

  
</style>

<div class="card">
  <div class="card-head"><h2>Galeri</h2></div>

  @if($photos->isEmpty())
    <p>Belum ada foto. Taruh foto di folder <b>public/images/gallery</b>, lalu refresh halaman ini.</p>
  @else
    <div class="gal">
      @foreach($photos as $p)
        <div class="item">
          <img src="{{ $p['url'] }}" alt="{{ $p['name'] }}">
          <p>{{ $p['name'] }}</p>
      </div>
      @endforeach
    </div>
  @endif
</div>
@endsection