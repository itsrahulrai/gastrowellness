@extends('layouts.app')

@section('title', $subcategory->name . ' - ' . $category->name . ' Ayurvedic Care')
@section('meta_description', 'Doctor-verified Ayurvedic treatments for ' . $subcategory->name . ' under ' . $category->name . ' at GastroWellness.')

@section('content')

    {{-- Title Banner with Background Image --}}
    <section class="py-3 py-md-4 page-title-banner border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <span class="badge px-3 py-1 rounded-pill font-12 fw-bold mb-1 mb-md-2" style="background: #EFF8F1; color: #064E3B; border: 1px solid #B8DFC7;">
                        <i class="fa-solid fa-leaf me-1"></i> {{ $category->name }}
                    </span>
                    <h2 class="gastro-concern-heading mb-1">{{ $subcategory->name }}</h2>
                    <p class="font-13 font-md-14 m-0" style="color: #1E293B; font-weight: 450; line-height: 1.6;">
                        Doctor-verified Ayurvedic formulations targeted specifically for {{ $subcategory->name }}.
                    </p>
                </div>
                <div class="col-md-5 text-md-end mt-2 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color: #1E293B; font-weight: 500;"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('shop') }}" class="text-decoration-none" style="color: #1E293B; font-weight: 500;">Shop</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('shop.category', $category->slug) }}" class="text-decoration-none" style="color: #1E293B; font-weight: 500;">{{ $category->name }}</a></li>
                            <li class="breadcrumb-item active fw-bold" aria-current="page" style="color: #064E3B;">{{ $subcategory->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>



    {{-- Shop Body --}}
    <section class="py-4 py-md-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            <div class="row g-4">
                
                {{-- Desktop Sidebar Filters (Hidden on Mobile, Displayed on Desktop >= 992px) --}}
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="shop-filter-card p-4 sticky-top" style="top: 100px; z-index: 10;">
                        
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <h5 class="filter-header-title m-0">
                                <i class="fa-solid fa-sliders me-2 text-success"></i> Filters
                            </h5>
                            <a href="{{ route('shop.subcategory', ['categorySlug' => $category->slug, 'subcategorySlug' => $subcategory->slug]) }}" class="text-decoration-none font-12 fw-semibold" style="color: #087A45;">
                                <i class="fa-solid fa-rotate-left me-1"></i> Reset
                            </a>
                        </div>

                        <form method="GET" id="desktop-filter-form" action="{{ route('shop.subcategory', ['categorySlug' => $category->slug, 'subcategorySlug' => $subcategory->slug]) }}">
                            
                            {{-- Health Concerns --}}
                            <div class="mb-4">
                                <h6 class="filter-section-title">Health Concerns</h6>
                                <div class="filter-concern-scroll d-flex flex-column">
                                    <a href="{{ route('shop') }}" class="filter-concern-link">
                                        <span><i class="fa-solid fa-chevron-right font-10 me-2 text-muted"></i> All Products</span>
                                    </a>
                                    @foreach($categories as $cat)
                                        <a href="{{ route('shop.category', $cat->slug) }}" class="filter-concern-link {{ $category->id === $cat->id ? 'active' : '' }}">
                                            <span>
                                                <i class="fa-solid fa-chevron-right font-10 me-2 {{ $category->id === $cat->id ? 'text-success' : 'text-muted' }}"></i> 
                                                {{ $cat->name }}
                                            </span>
                                            @if(isset($cat->products_count))
                                                <span class="filter-count-badge">{{ $cat->products_count }}</span>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Subcategories if any --}}
                            @if($category->subcategories && $category->subcategories->count())
                                <hr class="my-3 opacity-25" style="border-color: #B8DFC7;">
                                <div class="mb-4">
                                    <h6 class="filter-section-title">Sub-Categories</h6>
                                    <div class="d-flex flex-column gap-1">
                                        @foreach($category->subcategories as $sub)
                                            <a href="{{ route('shop.subcategory', ['categorySlug' => $category->slug, 'subcategorySlug' => $sub->slug]) }}" 
                                               class="filter-concern-link font-13 py-1 {{ $subcategory->id === $sub->id ? 'active' : '' }}">
                                                <span><i class="fa-regular fa-circle-dot font-10 me-2 text-success"></i> {{ $sub->name }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <hr class="my-3 opacity-25" style="border-color: #B8DFC7;">

                            {{-- Price Range (&#8377;) --}}
                            <div class="mb-4">
                                <h6 class="filter-section-title">Price Range (&#8377;)</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="filter-price-group">
                                        <span class="filter-currency-addon">&#8377;</span>
                                        <input type="number" name="min_price" class="filter-price-input" placeholder="Min" value="{{ request('min_price') }}">
                                    </div>
                                    <span class="text-muted fw-bold font-12">&mdash;</span>
                                    <div class="filter-price-group">
                                        <span class="filter-currency-addon">&#8377;</span>
                                        <input type="number" name="max_price" class="filter-price-input" placeholder="Max" value="{{ request('max_price') }}">
                                    </div>
                                </div>
                            </div>

                            <hr class="my-3 opacity-25" style="border-color: #B8DFC7;">

                            {{-- Availability --}}
                            <div class="mb-4">
                                <h6 class="filter-section-title">Availability</h6>
                                <label class="filter-check-item">
                                    <input class="filter-check-input" type="checkbox" name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}>
                                    <span class="filter-check-label">In Stock Only</span>
                                </label>
                                <label class="filter-check-item">
                                    <input class="filter-check-input" type="checkbox" name="on_sale" value="1" {{ request('on_sale') ? 'checked' : '' }}>
                                    <span class="filter-check-label">Discounted / On Sale</span>
                                </label>
                            </div>

                            <button type="submit" class="btn text-white w-100 py-2 font-14 fw-bold rounded-3 shadow-sm" style="background: #087A45; border: 1px solid #064E3B;">
                                Apply Filters
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Products Grid Column --}}
                <div class="col-lg-9">
                    
                    {{-- Desktop Toolbar (Visible >= 992px) --}}
                    <div class="d-none d-lg-flex shop-toolbar-card mb-4 align-items-center justify-content-between">
                        <div class="font-14" style="color: #111827;">
                            Showing <strong style="color: #064E3B;">{{ $products->total() }}</strong> herbal treatments in 
                            <span class="badge px-3 py-1 rounded-pill ms-1" style="background: #EFF8F1; color: #064E3B; border: 1px solid #B8DFC7; font-size: 13px;">
                                {{ $subcategory->name }}
                            </span>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <span class="font-13 fw-semibold" style="color: #1E293B;">Sort By:</span>
                            <select name="sort" class="shop-sort-select" onchange="document.getElementById('desktop-filter-form').submit();" form="desktop-filter-form">
                                <option value="latest" {{ request('sort','latest') === 'latest' ? 'selected' : '' }}>Latest Additions</option>
                                <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Customer Favorites</option>
                                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            </select>
                        </div>
                    </div>

                    {{-- Mobile Toolbar (Visible < 992px) --}}
                    <div class="d-flex d-lg-none shop-toolbar-card mb-3 align-items-center justify-content-between gap-2">
                        <button type="button" class="mobile-filter-btn" data-bs-toggle="offcanvas" data-bs-target="#mobileFilterDrawer" aria-controls="mobileFilterDrawer">
                            <i class="fa-solid fa-sliders"></i>
                            <span>Filters</span>
                            @if(request('min_price') || request('max_price') || request('in_stock') || request('on_sale'))
                                <span class="badge bg-danger rounded-pill" style="font-size: 9px; padding: 3px 6px;">Active</span>
                            @endif
                        </button>

                        <div class="d-flex align-items-center gap-1">
                            <select name="sort" class="shop-sort-select py-1 font-12" onchange="document.getElementById('mobile-filter-form').submit();" form="mobile-filter-form">
                                <option value="latest" {{ request('sort','latest') === 'latest' ? 'selected' : '' }}>Sort: Latest</option>
                                <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Sort: Popular</option>
                                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            </select>
                        </div>
                    </div>

                    {{-- Mobile Results Count --}}
                    <div class="d-block d-lg-none mb-3 px-1">
                        <span class="font-12 fw-semibold" style="color: #475569;">
                            Showing <strong>{{ $products->total() }}</strong> remedies in <strong>{{ $subcategory->name }}</strong>
                        </span>
                    </div>

                    {{-- Products List --}}
                    @if($products->isEmpty())
                        <div class="text-center py-5 bg-white rounded-4 border p-4 p-md-5 shadow-sm" style="border-color: #B8DFC7 !important;">
                            <div class="mb-3">
                                <i class="fa-light fa-box-open fs-1 text-success"></i>
                            </div>
                            <h4 class="fw-bold mb-2" style="color: #064E3B;">No Products Found in {{ $subcategory->name }}</h4>
                            <p class="font-14 mb-4" style="color: #111827; max-width: 500px; margin: 0 auto 1.5rem;">
                                Specialized remedies for this category are being formulated. You can consult our CPF clinic specialists for tailored treatments.
                            </p>
                            <a href="{{ route('shop.category', $category->slug) }}" class="btn text-white px-4 py-2 rounded-pill font-14 fw-bold shadow-sm" style="background: #087A45;">
                                Back to {{ $category->name }}
                            </a>
                        </div>
                    @else
                        <div class="row g-2 g-sm-3 g-md-3 g-xl-4">
                            @foreach($products as $product)
                                @include('partials.product-card', ['product' => $product, 'colClass' => 'col-xl-4 col-md-6 col-6'])
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-4 mt-md-5 d-flex justify-content-center shop-pagination-wrapper">
                            {{ $products->appends(request()->query())->links() }}
                        </div>
                    @endif

                </div>

            </div>
        </div>
    </section>

    {{-- Mobile Filter Offcanvas Drawer (Native App Experience) --}}
    <div class="offcanvas offcanvas-bottom mobile-filter-offcanvas d-lg-none" tabindex="-1" id="mobileFilterDrawer" aria-labelledby="mobileFilterDrawerLabel">
        <div class="offcanvas-header border-bottom py-3 px-4">
            <h5 class="offcanvas-title filter-header-title m-0" id="mobileFilterDrawerLabel">
                <i class="fa-solid fa-sliders me-2 text-success"></i> Filter & Refine
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-4">
            <form method="GET" id="mobile-filter-form" action="{{ route('shop.subcategory', ['categorySlug' => $category->slug, 'subcategorySlug' => $subcategory->slug]) }}">
                
                {{-- Health Concerns --}}
                <div class="mb-4">
                    <h6 class="filter-section-title">Health Concerns</h6>
                    <div class="filter-concern-scroll d-flex flex-column">
                        <a href="{{ route('shop') }}" class="filter-concern-link">
                            <span><i class="fa-solid fa-chevron-right font-10 me-2 text-muted"></i> All Products</span>
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('shop.category', $cat->slug) }}" class="filter-concern-link {{ $category->id === $cat->id ? 'active' : '' }}">
                                <span>
                                    <i class="fa-solid fa-chevron-right font-10 me-2 {{ $category->id === $cat->id ? 'text-success' : 'text-muted' }}"></i> 
                                    {{ $cat->name }}
                                </span>
                                @if(isset($cat->products_count))
                                    <span class="filter-count-badge">{{ $cat->products_count }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- Subcategories if any --}}
                @if($category->subcategories && $category->subcategories->count())
                    <hr class="my-3 opacity-25" style="border-color: #B8DFC7;">
                    <div class="mb-4">
                        <h6 class="filter-section-title">Sub-Categories</h6>
                        <div class="d-flex flex-column gap-1">
                            @foreach($category->subcategories as $sub)
                                <a href="{{ route('shop.subcategory', ['categorySlug' => $category->slug, 'subcategorySlug' => $sub->slug]) }}" 
                                   class="filter-concern-link font-13 py-1 {{ $subcategory->id === $sub->id ? 'active' : '' }}">
                                    <span><i class="fa-regular fa-circle-dot font-10 me-2 text-success"></i> {{ $sub->name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <hr class="my-3 opacity-25" style="border-color: #B8DFC7;">

                {{-- Price Range (&#8377;) --}}
                <div class="mb-4">
                    <h6 class="filter-section-title">Price Range (&#8377;)</h6>
                    <div class="d-flex align-items-center gap-2">
                        <div class="filter-price-group">
                            <span class="filter-currency-addon">&#8377;</span>
                            <input type="number" name="min_price" class="filter-price-input" placeholder="Min" value="{{ request('min_price') }}">
                        </div>
                        <span class="text-muted fw-bold font-12">&mdash;</span>
                        <div class="filter-price-group">
                            <span class="filter-currency-addon">&#8377;</span>
                            <input type="number" name="max_price" class="filter-price-input" placeholder="Max" value="{{ request('max_price') }}">
                        </div>
                    </div>
                </div>

                <hr class="my-3 opacity-25" style="border-color: #B8DFC7;">

                {{-- Availability --}}
                <div class="mb-4">
                    <h6 class="filter-section-title">Availability</h6>
                    <label class="filter-check-item">
                        <input class="filter-check-input" type="checkbox" name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}>
                        <span class="filter-check-label">In Stock Only</span>
                    </label>
                    <label class="filter-check-item">
                        <input class="filter-check-input" type="checkbox" name="on_sale" value="1" {{ request('on_sale') ? 'checked' : '' }}>
                        <span class="filter-check-label">Discounted / On Sale</span>
                    </label>
                </div>

                {{-- Hidden sort field so sort doesn't reset when submitting filters --}}
                <input type="hidden" name="sort" value="{{ request('sort', 'latest') }}">
            </form>
        </div>
        <div class="mobile-filter-bottom-bar d-flex align-items-center gap-2">
            <a href="{{ route('shop.subcategory', ['categorySlug' => $category->slug, 'subcategorySlug' => $subcategory->slug]) }}" class="btn btn-outline-secondary flex-grow-1 py-2 font-14 fw-bold rounded-3">
                Reset
            </a>
            <button type="submit" form="mobile-filter-form" class="btn text-white flex-grow-1 py-2 font-14 fw-bold rounded-3 shadow-sm" style="background: #087A45; border: 1px solid #064E3B;">
                Apply Filters
            </button>
        </div>
    </div>

@endsection
