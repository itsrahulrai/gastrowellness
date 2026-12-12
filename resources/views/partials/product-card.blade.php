@php
    $wished = auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists();
@endphp

<div class="{{ $colClass ?? 'col-xl-3 col-lg-4 col-md-4 col-6' }} mb-2 mb-sm-3 mb-md-4">
    <div class="kpv-product-card">
        
        {{-- Card Badges (All badges removed as requested) --}}

        {{-- Wishlist Button --}}
        <button class="kpv-card-wishlist btn-wishlist {{ $wished ? 'wishlisted' : '' }}" 
                data-product-id="{{ $product->id }}" 
                type="button" 
                aria-label="{{ $wished ? 'Remove ' . $product->name . ' from Wishlist' : 'Add ' . $product->name . ' to Wishlist' }}"
                title="{{ $wished ? 'Remove from Wishlist' : 'Add to Wishlist' }}">
            <i class="{{ $wished ? 'fa-solid fa-heart text-danger' : 'fa-light fa-heart' }}"></i>
        </button>

        {{-- Product Image --}}
        <a href="{{ route('product.show', $product->slug) }}" class="kpv-card-img-wrap text-decoration-none">
            <img src="{{ $product->thumbnail_url }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 decoding="async"
                 width="260"
                 height="260"
                 onerror="this.onerror=null;this.src='{{ base_public_url('template/media/products/no-product.jpg') }}';">
        </a>

        {{-- Card Details --}}
        <div class="kpv-card-body">
            {{-- 1. Product Name First --}}
            <h6 class="kpv-card-title">
                <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
            </h6>

            {{-- 2. Category Name Displayed After Product Name in Green --}}
            @if($product->category)
                <div class="kpv-card-category">
                    <a href="{{ route('shop.category', $product->category->slug) }}">
                        {{ $product->category->name }}
                    </a>
                </div>
            @endif

            {{-- Ratings (Hidden as requested) --}}
            {{--
            <div class="kpv-card-rating">
                @php
                    $avgRating = (float) ($product->avg_rating ?? 5.0);
                    $reviewCount = $product->reviews_count ?? ($product->reviews ? $product->reviews->count() : 0);
                    if ($avgRating <= 0) $avgRating = 5.0; // Kapiva default positive rating
                @endphp
                @for($i = 1; $i <= 5; $i++)
                    <i class="fa-solid fa-star{{ $i <= round($avgRating) ? '' : ' text-muted opacity-25' }}"></i>
                @endfor
                <span class="rating-text">({{ $reviewCount > 0 ? $reviewCount : 10 }})</span>
            </div>
            --}}

            {{-- Price Row --}}
            <div class="kpv-card-price-row">
                <span class="kpv-current-price">{{ money($product->effective_price) }}</span>
                @if($product->sale_price && $product->sale_price < $product->price)
                    <span class="kpv-old-price">{{ money($product->price) }}</span>
                    <span class="kpv-discount-text">Save {{ money($product->price - $product->sale_price) }}</span>
                @endif
            </div>

            {{-- Action Buttons: Cart Icon First, Then Buy Now (Different Color) --}}
            @if($product->isInStock())
                <div class="kpv-card-actions">
                    <button type="button" 
                            class="kpv-btn-cart-icon btn-add-to-cart" 
                            data-product-id="{{ $product->id }}"
                            title="Add to Cart">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </button>
                    <button type="button" 
                            class="kpv-btn-buynow btn-buy-now" 
                            data-product-id="{{ $product->id }}">
                        Buy Now
                    </button>
                </div>
            @else
                <div class="kpv-card-actions">
                    <button type="button" class="kpv-btn-soldout" disabled>
                        Sold Out
                    </button>
                </div>
            @endif

        </div>

    </div>
</div>
