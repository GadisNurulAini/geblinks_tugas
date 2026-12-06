@extends('layouts.app')

@section('content')
<main class="wrap">
    <section class="hero">
        <div>
            <h1>{{ config('company.tagline') }}</h1>
            <p>Geblinks menjual aksesoris harian: jepit, kalung, gelang, dan pernak-pernik lain dengan warna lembut.
                Pilih produk, lihat detailnya, lalu pesan lewat Tokopedia atau WhatsApp.</p>
            <a class="btn btn-p" href="{{ route('products.index') }}">Lihat produk</a>
        </div>
        <div class="hero-art"><img src="{{ asset('images/logo.png') }}" alt=""></div>
    </section>

    <section class="sec" id="produk">
        <div class="sec-h">
            <div><h2>Produk pilihan</h2><p>Ketuk produk untuk melihat detail.</p></div>
        </div>
        @include('partials.product-grid', ['products' => $products])
        <div class="more">
            <a class="btn btn-o" href="{{ route('products.index') }}">Lihat semua produk</a>
        </div>
    </section>

    @include('partials.location')
</main>
@endsection

@push('modal')
    @include('partials.product-modal')
@endpush
