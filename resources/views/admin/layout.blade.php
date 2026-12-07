<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Admin') - Geblinks</title>
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#141c14;
  --side:#101710;
  --card:#1c281c;
  --line:#2c3d2c;
  --text:#eef0dc;
  --muted:#b6cf9c;
  --green:#a6cc7b;
  --green-d:#8fb865;
  --pink:#f49ac2;
}

*{
  box-sizing:border-box
}

body{
  margin:0;
  min-height:100vh;
  display:flex;
  font-family:'DM Sans',Arial,sans-serif;
  background:var(--bg);
  color:var(--text)
}

/* Sidebar */
.side{
  width:230px;
  background:var(--side);
  border-right:1px solid var(--line);
  flex-shrink:0;
  display:flex;
  flex-direction:column
}

.side .brand{
  padding:20px;
  text-align:center;
  border-bottom:1px solid var(--line)
}

.side .brand img{
  height:40px
}

.side .brand span{
  display:block;
  margin-top:6px;
  font-family:'Bricolage Grotesque',Arial,sans-serif;
  font-size:18px
}

.side a.m{
  display:block;
  padding:12px 22px;
  color:var(--text);
  text-decoration:none;
  font-weight:700;
  font-size:14px
}

.side a.m:hover{
  background:var(--card)
}

.side a.m.on{
  background:var(--card);
  color:var(--pink);
  border-left:3px solid var(--pink);
  padding-left:19px
}

.side form{
  padding:20px
}

.side button{
  width:100%;
  padding:10px;
  border:1px solid var(--pink);
  border-radius:999px;
  background:transparent;
  color:var(--pink);
  font:inherit;
  font-weight:700;
  cursor:pointer
}

.side button:hover{
  background:var(--pink);
  color:#2a1220
}

/* Konten */
.main{
  flex:1;
  padding:20px;
  min-width:0
}

.topbar{
  background:var(--card);
  border:1px solid var(--line);
  border-radius:14px;
  padding:16px 24px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:20px
}

.topbar h1{
  margin:0;
  font-family:'Bricolage Grotesque',Arial,sans-serif;
  font-size:26px
}

.topbar span{
  font-size:14px;
  font-weight:700;
  color:var(--muted)
}

.card{
  background:var(--card);
  border:1px solid var(--line);
  border-radius:14px;
  padding:18px;
  margin-bottom:16px
}

.card-head{
  display:flex;
  flex-wrap:wrap;
  justify-content:space-between;
  align-items:center;
  gap:8px;
  margin-bottom:14px
}

.card-head h2{
  margin:0;
  font-size:18px;
  font-weight:500;
  color:var(--muted)
}

.scroll{
  overflow-x:auto
}

/* Tabel */
table{
  width:100%;
  border-collapse:collapse
}

th,td{
  padding:10px;
  border:1px solid var(--line);
  text-align:left;
  vertical-align:top;
  font-size:14px
}

th{
  background:var(--side);
  color:var(--muted)
}

tr:hover td{
  background:#202e20
}

/* Tombol */
.btn{
  display:inline-block;
  border:0;
  cursor:pointer;
  background:var(--green);
  color:#1a2a12;
  padding:8px 16px;
  border-radius:999px;
  text-decoration:none;
  font:inherit;
  font-size:14px;
  font-weight:700
}

.btn:hover{
  background:var(--green-d)
}

.btn-red{
  background:transparent;
  border:1px solid var(--pink);
  color:var(--pink)
}

.btn-red:hover{
  background:var(--pink);
  color:#2a1220
}

.btn-yellow{
  background:transparent;
  border:1px solid var(--green);
  color:var(--green)
}

.btn-yellow:hover{
  background:var(--green);
  color:#1a2a12
}

.btn-gray{
  background:transparent;
  border:1px solid var(--line);
  color:var(--text)
}

.btn-gray:hover{
  background:var(--line)
}

.btn-sm{
  padding:4px 12px;
  font-size:13px
}

.actions{
  display:flex;
  gap:6px
}

/* Form */
label{
  display:block;
  margin:14px 0 5px;
  font-weight:700;
  font-size:14px;
  color:var(--muted)
}

input[type=text],
input[type=email],
input[type=password],
input[type=number],
input[type=url],
input[type=file],
select,
textarea{
  width:100%;
  padding:10px;
  border:1px solid var(--line);
  border-radius:10px;
  background:var(--bg);
  color:var(--text);
  font:inherit
}

input:focus,
select:focus,
textarea:focus{
  outline:2px solid var(--green);
  border-color:var(--green)
}

.err-text{
  color:var(--pink);
  font-size:13px;
  margin-top:4px
}

img.thumb{
  width:70px;
  height:70px;
  object-fit:cover;
  border-radius:10px
}

/* Jumlah data */
.stats{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
  gap:14px;
  margin-bottom:16px
}

.stat{
  background:var(--card);
  border:1px solid var(--line);
  border-top:4px solid var(--pink);
  border-radius:14px;
  padding:18px;
  text-align:center;
  color:var(--muted)
}

.stat span{
  display:block;
  font-family:'Bricolage Grotesque',Arial,sans-serif;
  font-size:34px;
  font-weight:800;
  color:var(--green)
}

/* Pesan */
.alert{
  padding:10px 14px;
  border-radius:10px;
  margin-bottom:14px
}

.ok{
  background:#25391f;
  color:var(--green);
  border:1px solid #3a5530
}

.err{
  background:#3a1f2c;
  color:var(--pink);
  border:1px solid #5a2f45
}

/* HP */
@media(max-width:700px){
  body{
    flex-direction:column
  }
  .side{
    width:100%
  }
}
</style>
</head>
<body>

<div class="side">
  <div class="brand">
    <img src="{{ asset('images/logo.png') }}" alt="Geblinks">
    <span>Admin</span>
  </div>
  <a class="m {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" href="{{ route('admin.dashboard') }}">Home</a>
  <a class="m {{ request()->routeIs('admin.products.*') ? 'on' : '' }}" href="{{ route('admin.products.index') }}">Produk</a>
  <a class="m {{ request()->routeIs('admin.galleries.*') ? 'on' : '' }}" href="{{ route('admin.galleries.index') }}">Galeri</a>
  <a class="m {{ request()->routeIs('admin.profile.*') ? 'on' : '' }}" href="{{ route('admin.profile.index') }}">Profil Perusahaan</a>
  <a class="m" href="{{ url('/') }}" target="_blank">Lihat Website</a>
  <form method="POST" action="{{ route('admin.logout') }}">@csrf
    <button type="submit">Logout</button>
  </form>
</div>

<div class="main">
  <div class="topbar">
    <span>Halo admin</span>
  </div>

  @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="alert err">{{ session('error') }}</div>@endif

  @yield('content')
</div>

</body>
</html>