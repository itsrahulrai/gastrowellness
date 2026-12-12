@forelse($drawerItems as $item)
    <div class="drawer-item-card" id="drawer-item-{{ $item->id }}" data-cart-id="{{ $item->id }}" data-product-id="{{ $item->product_id }}">
        <a href="{{ route('product.show', $item->product->slug) }}" class="drawer-item-img-wrap">
            <img src="{{ $item->product ? $item->product->thumbnail_url : base_public_url('template/media/products/1.png') }}" 
                 alt="{{ $item->product->name ?? 'Product' }}" 
                 loading="lazy"
                 onerror="this.onerror=null;this.src='{{ base_public_url('template/media/products/1.png') }}';">
        </a>
        <div class="drawer-item-details">
            <h6 class="drawer-item-title">
                <a href="{{ route('product.show', $item->product->slug) }}">{{ $item->product->name }}</a>
            </h6>
            <div class="drawer-item-meta">
                <div class="drawer-qty-stepper" id="drawer-stepper-{{ $item->id }}">
                    <button type="button" class="drawer-qty-btn btn-drawer-qty" data-cart-id="{{ $item->id }}" data-delta="-1" aria-label="Decrease quantity">&minus;</button>
                    <span class="drawer-qty-val" id="drawer-qty-{{ $item->id }}">{{ $item->quantity }}</span>
                    <button type="button" class="drawer-qty-btn btn-drawer-qty" data-cart-id="{{ $item->id }}" data-delta="1" aria-label="Increase quantity">&plus;</button>
                </div>
                <span class="drawer-item-price" id="drawer-price-{{ $item->id }}">{{ money($item->line_total) }}</span>
            </div>
        </div>
        <button class="drawer-remove-btn btn-drawer-remove" data-cart-id="{{ $item->id }}" title="Remove item" aria-label="Remove item">
            <i class="fa-solid fa-trash-can"></i>
        </button>
    </div>
@empty
    <div class="text-center py-5 d-flex flex-column align-items-center justify-content-center h-100" id="drawer-empty-msg" style="min-height: 260px;">
        <div style="width: 72px; height: 72px; border-radius: 50%; background: #EFF8F1; color: #087A45; display: flex; align-items: center; justify-content: center; font-size: 30px; margin-bottom: 14px;">
            <i class="fa-solid fa-basket-shopping"></i>
        </div>
        <h6 class="fw-bold mb-1" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; color: #064E3B;">Your cart is empty</h6>
        <p class="text-muted mb-4 font-13" style="max-width: 230px;">Looks like you haven't added any products yet.</p>
        <a href="{{ route('shop') }}" class="btn close-popup" style="background: #087A45; color: #FFFFFF; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 700; padding: 10px 24px; border-radius: 8px; box-shadow: 0 4px 12px rgba(8, 122, 69, 0.2); text-decoration: none;">
            Start Shopping &rarr;
        </a>
    </div>
@endforelse
