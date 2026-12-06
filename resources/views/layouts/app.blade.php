<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#8fae5f">
    <meta name="description" content="{{ config('company.name') }} — toko aksesoris. {{ config('company.tagline') }}">
    <title>@yield('title', config('company.name') . ' — Toko Aksesoris')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <div class="wrap nav">
            <a href="{{ route('home') }}" aria-label="{{ config('company.name') }} beranda">
                <img src="{{ asset('images/logo.png') }}" alt="Logo {{ config('company.name') }}">
            </a>
            <nav>
                <a class="t {{ request()->routeIs('home') ? 'on' : '' }}" href="{{ route('home') }}">Beranda</a>
                <a class="t {{ request()->routeIs('about') ? 'on' : '' }}" href="{{ route('about') }}">Tentang</a>
                <a class="t {{ request()->routeIs('products.index') ? 'on' : '' }}" href="{{ route('products.index') }}">Produk</a>
                <a class="t" href="{{ url('/admin') }}">Admin</a>                
                <div class="soc">@include('partials.socials')</div>
            </nav>
        </div>
    </header>

    @yield('content')

    <footer>
        <div class="wrap foot">
            <img src="{{ asset('images/logo.png') }}" alt="{{ config('company.name') }}">
            <span>© {{ date('Y') }} {{ config('company.name') }}. Ikuti kami {{ config('company.handle') }}</span>
            <div class="soc">@include('partials.socials')</div>
        </div>
    </footer>

    @include('partials.whatsapp')

    @stack('modal')
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
