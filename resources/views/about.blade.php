@extends('layouts.app')

@section('title', 'Tentang Kami — ' . config('company.name'))

@section('content')
<main class="wrap">
    <section class="hero">
        <div>
            <h1 class="h1s">Tentang Geblinks</h1>
            <p>Geblinks adalah toko aksesoris yang menghadirkan pernak-pernik bergaya lembut untuk dipakai sehari-hari</p>
            <a class="btn btn-p" href="{{ route('products.index') }}">Lihat produk</a>
        </div>
        <div class="hero-art"><img src="{{ asset('images/logo.png') }}" alt="Logo {{ config('company.name') }}"></div>
    </section>

    <section class="sec">
        <div class="sec-h"><div><h2>Produk kami</h2></div></div>
        <div class="chips">
            @foreach ($categories as $c)
                <span class="chip">{{ $c }}</span>
            @endforeach
        </div>
    </section>

    <section class="sec">
        <div class="sec-h"><h2>Geblinks hadir dengan</h2></div>
        <div class="vals">
            <div class="val pink"><h3>Warna lembut</h3><p>Pilihan warna yang manis dan mudah dipadukan dengan outfit harian.</p></div>
            <div class="val matcha"><h3>Harga terjangkau</h3><p>Aksesoris cantik dengan harga yang ramah untuk pelajar dan mahasiswa.</p></div>
            <div class="val pink"><h3>Pesan dengan mudah</h3><p>Beli lewat Tokopedia, atau tanya stok lewat WhatsApp sebelum memesan.</p></div>
        </div>
    </section>



    <section class="sec">
        <div class="sec-h"><h2>Hubungi kami</h2></div>
        <div class="contact">
            <p>WhatsApp: <a href="{{ config('company.whatsapp_url') }}" target="_blank" rel="noopener">{{ config('company.whatsapp_display') }}</a></p>
            <p>Instagram dan TikTok: <b>{{ config('company.handle') }}</b></p>
            <div class="soc">@include('partials.socials')</div>
        </div>
    </section>

    @include('partials.location')
</main>

@endsection
