@extends('layouts.app')

@section('title', 'Produk — ' . config('company.name'))

@section('content')
<main class="wrap">
    <section class="sec page-top">
        <div class="sec-h">
            <div>
                <h1 class="h1s">Semua produk</h1>
                <p>Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}. Ketuk produk untuk melihat detail.</p>
            </div>
        </div>

        @include('partials.product-grid', ['products' => $products])

        @if ($products->hasPages())
            <nav class="pager" aria-label="Halaman produk">
                @if ($products->onFirstPage())
                    <span class="pg off" aria-disabled="true">Sebelumnya</span>
                @else
                    <a class="pg" href="{{ $products->previousPageUrl() }}" rel="prev">Sebelumnya</a>
                @endif

                @foreach (range(1, $products->lastPage()) as $page)
                    @if ($page === $products->currentPage())
                        <span class="pg now" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="pg" href="{{ $products->url($page) }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($products->hasMorePages())
                    <a class="pg" href="{{ $products->nextPageUrl() }}" rel="next">Selanjutnya</a>
                @else
                    <span class="pg off" aria-disabled="true">Selanjutnya</span>
                @endif
            </nav>
        @endif
    </section>

    @include('partials.location')
</main>
@endsection

@push('modal')
    @include('partials.product-modal')
@endpush
