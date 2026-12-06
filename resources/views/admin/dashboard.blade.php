@extends('admin.layout')
@section('title', 'Home')
@section('content')
<style>
.welcome{
  background:var(--green);
  color:#1a2a12;
  border-radius:14px;
  padding:22px 26px;
  margin-bottom:16px
}

.welcome h2{
  margin:0 0 6px;
  font-family:'Bricolage Grotesque',Arial,sans-serif;
  font-size:24px
}

.welcome p{
  margin:0;
  font-size:15px
}

.stats{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:14px
}

.stat{
  background:var(--card);border:1px solid var(--line);
  border-top:4px solid var(--pink);
  border-radius:14px;
  padding:20px;
  text-align:center;
  color:var(--muted)
}

.stat span{
  display:block;
  font-family:'Bricolage Grotesque',Arial,sans-serif;
  font-size:36px;
  font-weight:800;
  color:var(--green)
  }

  
</style>

<div class="welcome">
  <h2>Selamat datang di halaman admin</h2>
  <p>halam untuk kelola admin</p>
</div>

@endsection