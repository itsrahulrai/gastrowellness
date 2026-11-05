@extends('layouts.app')

@section('title', 'Search: ' . $query)

@section('content')

    {{-- Title Banner --}}
    <section class="py-4 page-title-banner border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill font-12 fw-bold mb-2">Search Results</span>
                    <h2 class="fw-bold mb-1" style="color: var(--kpv-dark);">Search: "{{ $query }}"</h2>
                    <p class="text-muted font-14 m-0">{{ $products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->total() : 0 }} products matched your query.</p>
                </div>
                <div class="col-md-5 text-md-end mt-2 mt-md-0 pe-lg-5">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('shop') }}" class="text-decoration-none text-muted">Shop</a></li>
                            <li class="breadcrumb-item active text-success fw-bold" aria-current="page">Search</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Results Grid --}}
    <section class="py-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator && $products->count())
                <div class="row g-3">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product, 'colClass' => 'col-xl-3 col-lg-4 col-md-6 col-6'])
                    @endforeach
                </div>
                <div class="mt-5 d-flex justify-content-center">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5 bg-white rounded-4 border p-5 shadow-sm">
                    <div class="mb-3 text-muted">
                        <i class="fa-light fa-magnifying-glass fs-1 text-success"></i>
                    </div>
                    <h4 class="fw-bold mb-2">No Remedies Found for "{{ $query }}"</h4>
                    <p class="text-muted font-14 mb-4">Please check the spelling or browse our full catalogue of Ayurvedic solutions.</p>
                    <a href="{{ route('shop') }}" class="cus-btn">Explore All Products</a>
                </div>
            @endif
        </div>
    </section>

@endsection
