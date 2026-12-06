@extends('admin.layout')
@section('title', 'Profil Perusahaan')
@section('content')
<style>
.pcard{
  max-width:620px;
  margin:10px auto;
  background:var(--card);
  border:1px solid var(--line);
  border-radius:16px;
  overflow:hidden;
}

.pcard .head{
  text-align:center;
  padding:24px 20px;
  background:var(--side);
  border-bottom:1px solid var(--line)
}

.pcard .head img{
  height:70px;
  margin-bottom:8px
}

.pcard .head h2{
  margin:0;
  font-family:'Bricolage Grotesque',Arial,sans-serif;
  font-size:28px
}

.pcard .head small{
  color:var(--muted);
  font-size:14px
}

.pcard .body{
  padding:18px 24px
}

.pcard .body p{
  margin:0 0 14px;
  font-size:15px;
  line-height:1.5
}

.pcard .body p:last-child{
  margin-bottom:0
}

.pcard .body b{
  color:var(--green)
  }
  
</style>

<div class="pcard">
  <div class="head">
    <img src="{{ asset('images/logo.png') }}" alt="Logo Geblinks">
    <h2>{{ $item->name ?: '-' }}</h2>
    <small>{{ $item->tagline }}</small>
  </div>
  <div class="body">
    <p><b>Tentang:</b> Toko umkm perorangan yang dikelola oleh seorang mahasiswa</p>
    <p><b>Alamat:</b> Jl.cendana raya No.90 00/09</p>
    <p><b>No. Telepon / WA:</b> 0274829730210</p>
    <p><b>Instagram:</b> @geblinks</p>
  </div>
</div>
@endsection