@php
    $user = auth()->user();
    $orderCount = $totalOrders ?? ($user ? $user->orders()->count() : 0);
    $wishCount = $wishlistCount ?? ($user ? $user->wishlists()->count() : 0);
    $active = $activeNav ?? 'dashboard';
@endphp

<div class="d-block d-lg-none">
    <div class="kpv-mobile-nav-bar">
        <a href="{{ route('account.dashboard') }}" class="kpv-mobile-nav-pill {{ $active === 'dashboard' ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('account.orders') }}" class="kpv-mobile-nav-pill {{ $active === 'orders' ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> My Orders <span class="badge {{ $active === 'orders' ? 'bg-light text-dark' : 'bg-success-subtle text-success' }} ms-1">{{ $orderCount }}</span>
        </a>
        <a href="{{ route('order.track') }}" class="kpv-mobile-nav-pill {{ $active === 'track' ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Track Order
        </a>
        <a href="{{ route('account.profile') }}" class="kpv-mobile-nav-pill {{ $active === 'profile' ? 'active' : '' }}">
            <i class="bi bi-person"></i> Profile
        </a>
        <a href="{{ route('account.addresses') }}" class="kpv-mobile-nav-pill {{ $active === 'addresses' ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i> Addresses
        </a>
        <a href="{{ route('wishlist.index') }}" class="kpv-mobile-nav-pill {{ $active === 'wishlist' ? 'active' : '' }}">
            <i class="bi bi-heart"></i> Wishlist <span class="badge {{ $active === 'wishlist' ? 'bg-light text-dark' : 'bg-secondary-subtle text-secondary' }} ms-1">{{ $wishCount }}</span>
        </a>
    </div>
</div>

