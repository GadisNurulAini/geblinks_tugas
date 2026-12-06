<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Geblinks</title>
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#141c14;        
  --card:#1c281c;      
  --line:#2c3d2c;     
  --text:#eef0dc;      
  --muted:#b6cf9c;    
  --green:#a6cc7b;     
  --green-d:#8fb865;
  --pink:#f49ac2;
}
{box-sizing:border-box}

body{
  margin:0;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  font-family:'DM Sans',Arial,sans-serif;
  background:var(--bg);
  color:var(--text);
}
.box{
  width:100%;
  max-width:380px;
  margin:16px;
  padding:30px;
  background:var(--card);
  border:1px solid var(--line);
  border-radius:18px;
}
.logo{
display:block;
margin:0 auto 10px;
height:46px
}

h2{
font-family:'Bricolage Grotesque',
Arial,sans-serif;
text-align:center;
margin:0 0 20px;
font-size:26px
}

label{
display:block;
font-size:14px;
font-weight:700;
margin:14px 0 6px;
color:var(--muted)
}

input{
width:100%;
padding:11px 12px;
border:1px solid var(--line);
border-radius:10px;
background:var(--bg);
color:var(--text);
font:inherit;
}

input:focus{
outline:2px solid var(--green);
border-color:var(--green)
}

button{
width:100%;
margin-top:22px;
padding:12px;
border:0;
border-radius:999px;
background:var(--green);
color:#1a2a12;
font:inherit;
font-weight:700;
font-size:15px;
cursor:pointer;
}

  button:hover{
  background:var(--green-d)
}

.err-text{
  color:var(--pink);
  font-size:13px;
  margin-top:5px
}

.alert{
  padding:10px 12px;
  border-radius:10px;
  margin-bottom:12px;
  font-size:14px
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


</style>
</head>
<body>
<div class="box">
  <img class="logo" src="{{ asset('images/logo.png') }}" alt="Geblinks">
  <h2>Login Admin</h2>

  @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="alert err">{{ session('error') }}</div>@endif

  <form method="POST" action="{{ route('admin.login.process') }}">
    @csrf
    <label>Email</label>
    <input type="email" name="email" value="{{ old('email') }}">
    @error('email')<div class="err-text">{{ $message }}</div>@enderror

    <label>Password</label>
    <input type="password" name="password">
    @error('password')<div class="err-text">{{ $message }}</div>@enderror

    <button type="submit">Masuk</button>
  </form>
</div>
</body>
</html>