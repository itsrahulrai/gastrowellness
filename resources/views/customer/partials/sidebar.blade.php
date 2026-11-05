@php
    $user = auth()->user();
    $orderCount = $totalOrders ?? ($user ? $user->orders()->count() : 0);
    $wishCount = $wishlistCount ?? ($user ? $user->wishlists()->count() : 0);
    $active = $activeNav ?? 'dashboard';
@endphp

<div class="kpv-account-sidebar p-3">
    {{-- User Profile Header --}}
    <div class="kpv-sidebar-user-header rounded-3 mb-3">
        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="kpv-user-avatar-lg mb-2">
        <h6 class="fw-bold text-dark mb-0 font-15 text-truncate" title="{{ $user->name }}">
            {{ $user->name }}
        </h6>
        <small class="text-muted font-11 d-block text-truncate">
            {{ $user->email }}
        </small>
        <div class="mt-2">
            <span class="badge rounded-pill px-2 py-1 font-10 fw-bold" style="background: #E8F5EE; color: #053D2E; border: 1px solid rgba(5,61,46,0.15);">
                <i class="fa-solid fa-circle-check me-1 text-success"></i> Verified Customer
            </span>
        </div>
    </div>

    {{-- Navigation Links --}}
    <nav class="d-flex flex-column">
        <a href="{{ route('account.dashboard') }}" class="kpv-sidebar-nav-item {{ $active === 'dashboard' ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <span class="kpv-nav-icon-pod"><i class="bi bi-speedometer2"></i></span>
                <span>Dashboard</span>
            </div>
            <i class="bi bi-chevron-right font-11"></i>
        </a>

        <a href="{{ route('account.orders') }}" class="kpv-sidebar-nav-item {{ $active === 'orders' ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <span class="kpv-nav-icon-pod"><i class="bi bi-box-seam"></i></span>
                <span>My Orders</span>
            </div>
            <span class="badge {{ $active === 'orders' ? 'bg-light text-dark' : 'bg-success-subtle text-success' }} rounded-pill font-11">{{ $orderCount }}</span>
        </a>

        <a href="{{ route('order.track') }}" class="kpv-sidebar-nav-item {{ $active === 'track' ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <span class="kpv-nav-icon-pod"><i class="bi bi-truck"></i></span>
                <span>Track Shipment</span>
            </div>
            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill font-10">Live</span>
        </a>

        <a href="{{ route('account.profile') }}" class="kpv-sidebar-nav-item {{ $active === 'profile' ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <span class="kpv-nav-icon-pod"><i class="bi bi-person"></i></span>
                <span>Profile Settings</span>
            </div>
            <i class="bi bi-chevron-right font-11 text-muted"></i>
        </a>

        <a href="{{ route('account.addresses') }}" class="kpv-sidebar-nav-item {{ $active === 'addresses' ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <span class="kpv-nav-icon-pod"><i class="bi bi-geo-alt"></i></span>
                <span>Delivery Addresses</span>
            </div>
            <i class="bi bi-chevron-right font-11 text-muted"></i>
        </a>

        <a href="{{ route('wishlist.index') }}" class="kpv-sidebar-nav-item {{ $active === 'wishlist' ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <span class="kpv-nav-icon-pod"><i class="bi bi-heart"></i></span>
                <span>My Wishlist</span>
            </div>
            <span class="badge {{ $active === 'wishlist' ? 'bg-light text-dark' : 'bg-secondary-subtle text-secondary' }} rounded-pill font-11">{{ $wishCount }}</span>
        </a>

        <hr class="my-2" style="border-color: #F1F5F9;">

        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button type="submit" class="kpv-sidebar-nav-item w-100 border-0 bg-transparent text-danger">
                <div class="d-flex align-items-center">
                    <span class="kpv-nav-icon-pod" style="background:#FEE2E2; color:#DC2626;"><i class="bi bi-box-arrow-right"></i></span>
                    <span>Logout</span>
                </div>
                <i class="bi bi-arrow-right font-11 text-danger"></i>
            </button>
        </form>
    </nav>

    {{-- WhatsApp Helpline Pod --}}
    <div class="kpv-support-cardlet">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="fa-brands fa-whatsapp text-success font-20"></i>
            <span class="fw-bold font-13 text-dark">Need Order Help?</span>
        </div>
        <p class="font-11 text-muted mb-2">
            Chat directly with our Ayurvedic support desk on WhatsApp.
        </p>
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('site_phone', '919212395788')) }}?text=Hi%2C%20I%20need%20help%20with%20my%20Gastro%20Wellness%20account" target="_blank" class="btn btn-success btn-sm w-100 rounded-3 font-12 fw-bold d-flex align-items-center justify-content-center gap-1" style="background:#053D2E; border-color:#053D2E;">
            <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
        </a>
    </div>
</div>

