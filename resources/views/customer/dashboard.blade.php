@extends('layouts.app')

@section('title', 'My Account Dashboard - ' . setting('site_name', 'GastroWellness'))
@section('meta_robots', 'noindex, nofollow')

@push('styles')
<style>
    /* ==============================================================
       GASTROWELLNESS KAPIVA-INSPIRED CUSTOMER DASHBOARD
       Ultra-Responsive, Clean, Sharp & Mobile-First
    ============================================================== */

    .kpv-dashboard-wrapper {
        background-color: #F8FAF9;
        min-height: 80vh;
        padding-top: 1.5rem;
        padding-bottom: 3.5rem;
    }

    /* Breadcrumbs Banner */
    .kpv-account-breadcrumb {
        background: #FFFFFF;
        border-bottom: 1px solid #E5E7EB;
        padding: 0.85rem 0;
        font-size: 0.82rem;
    }
    .kpv-account-breadcrumb a {
        color: #4B5563;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .kpv-account-breadcrumb a:hover {
        color: #053D2E;
    }

    /* Welcome Header Strip Enhanced */
    .kpv-welcome-strip {
        background: linear-gradient(135deg, #FFFFFF 0%, #F5F9F6 100%);
        border: 1px solid rgba(5, 61, 46, 0.12);
        border-radius: 18px;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 4px 20px rgba(5, 61, 46, 0.05);
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }

    .kpv-welcome-decor {
        position: absolute;
        right: -30px;
        top: -30px;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(5, 61, 46, 0.06) 0%, transparent 70%);
        pointer-events: none;
    }

    .kpv-welcome-avatar {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        object-fit: cover;
        border: 2.5px solid #FFFFFF;
        box-shadow: 0 4px 12px rgba(5, 61, 46, 0.12);
        flex-shrink: 0;
    }

    .kpv-verified-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: #E8F5EE;
        color: #053D2E;
        border: 1px solid rgba(5, 61, 46, 0.2);
        font-weight: 700;
        font-size: 0.78rem;
        padding: 0.42rem 0.9rem;
        border-radius: 50rem;
        letter-spacing: 0.2px;
        white-space: nowrap;
    }

    @media (max-width: 767.98px) {
        .kpv-welcome-strip {
            padding: 1rem 1.15rem;
            border-radius: 16px;
        }
        .kpv-welcome-avatar {
            width: 48px;
            height: 48px;
        }
        .kpv-welcome-actions {
            width: 100%;
            border-top: 1px solid rgba(5, 61, 46, 0.08);
            padding-top: 0.75rem;
            margin-top: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }
        .kpv-welcome-actions .kpv-verified-badge,
        .kpv-welcome-actions .kpv-btn-track {
            font-size: 0.74rem;
            padding: 0.38rem 0.75rem;
        }
    }

    /* Desktop Sidebar Card */
    .kpv-account-sidebar {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(5, 61, 46, 0.04);
        overflow: hidden;
    }

    .kpv-sidebar-user-header {
        background: linear-gradient(135deg, #F4FAF6 0%, #E8F5EE 100%);
        border-bottom: 1px solid rgba(5, 61, 46, 0.08);
        padding: 1.5rem 1.25rem;
        text-align: center;
    }

    .kpv-user-avatar-lg {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #FFFFFF;
        box-shadow: 0 4px 14px rgba(5, 61, 46, 0.16);
        display: inline-block;
    }

    .kpv-sidebar-nav-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem 1rem;
        border-radius: 10px;
        color: #374151;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        margin-bottom: 0.25rem;
    }

    .kpv-sidebar-nav-item:hover {
        background-color: #F4FAF6;
        color: #053D2E;
        transform: translateX(2px);
    }

    .kpv-sidebar-nav-item.active {
        background: #053D2E;
        color: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(5, 61, 46, 0.22);
    }

    .kpv-sidebar-nav-item.active .kpv-nav-icon-pod {
        background: rgba(255, 255, 255, 0.2);
        color: #FFFFFF;
    }

    .kpv-sidebar-nav-item.active .badge {
        background-color: rgba(255, 255, 255, 0.25) !important;
        color: #FFFFFF !important;
    }

    .kpv-nav-icon-pod {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #F0F7F3;
        color: #053D2E;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.88rem;
        margin-right: 0.65rem;
        transition: all 0.2s ease;
    }

    /* Mobile Scrollable Horizontal Nav Bar */
    .kpv-mobile-nav-bar {
        overflow-x: auto;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 0.5rem;
        margin-bottom: 1.25rem;
        scrollbar-width: none; /* Firefox */
    }
    .kpv-mobile-nav-bar::-webkit-scrollbar {
        display: none; /* Chrome/Safari */
    }

    .kpv-mobile-nav-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.55rem 0.95rem;
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 50rem;
        color: #374151;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        margin-right: 0.45rem;
        transition: all 0.2s ease;
    }

    .kpv-mobile-nav-pill:active,
    .kpv-mobile-nav-pill.active {
        background: #053D2E;
        border-color: #053D2E;
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(5, 61, 46, 0.25);
    }

    /* Modern Stat Cards */
    .kpv-stat-card {
        border-radius: 16px;
        padding: 1.35rem 1.25rem;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        overflow: hidden;
    }
    .kpv-stat-card:hover {
        transform: translateY(-2px);
    }

    .kpv-stat-primary {
        background: linear-gradient(135deg, #053D2E 0%, #064E3B 100%);
        color: #FFFFFF;
        box-shadow: 0 8px 24px rgba(5, 61, 46, 0.22);
        border: none;
    }

    .kpv-stat-white {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        color: #111827;
    }

    .kpv-stat-icon-pod {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
    }

    /* Orders Cardlet Container */
    .kpv-orders-card {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        box-shadow: 0 4px 14px rgba(5, 61, 46, 0.04);
        overflow: hidden;
    }

    .kpv-order-row {
        padding: 1.15rem 1.25rem;
        border-bottom: 1px solid #F1F5F9;
        transition: background 0.2s ease;
    }
    .kpv-order-row:last-child {
        border-bottom: none;
    }
    .kpv-order-row:hover {
        background: #FAFDFB;
    }

    /* Order Status Pills */
    .kpv-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.74rem;
        font-weight: 700;
        padding: 0.28rem 0.65rem;
        border-radius: 50rem;
        letter-spacing: 0.2px;
    }

    /* Responsive Support Card */
    .kpv-support-cardlet {
        background: linear-gradient(135deg, #F4FAF6 0%, #E8F5EE 100%);
        border: 1px dashed rgba(5, 61, 46, 0.25);
        border-radius: 14px;
        padding: 1rem 1.15rem;
        margin-top: 1.25rem;
    }

    /* Action Buttons for Orders */
    .kpv-btn-track {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: #053D2E;
        color: #FFFFFF !important;
        border: 1px solid #053D2E;
        padding: 0.38rem 0.95rem;
        border-radius: 50rem;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.2px;
        text-decoration: none !important;
        box-shadow: 0 2px 6px rgba(5, 61, 46, 0.18);
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .kpv-btn-track:hover {
        background: #0B5C45;
        border-color: #0B5C45;
        color: #FFFFFF !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(5, 61, 46, 0.28);
    }

    .kpv-btn-view {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: #F4FAF6;
        color: #053D2E !important;
        border: 1px solid rgba(5, 61, 46, 0.22);
        padding: 0.38rem 0.95rem;
        border-radius: 50rem;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.2px;
        text-decoration: none !important;
        box-shadow: 0 1px 3px rgba(5, 61, 46, 0.05);
        transition: all 0.2s ease;
        white-space: nowrap;
    }
    .kpv-btn-view:hover {
        background: #E8F5EE;
        border-color: #053D2E;
        color: #053D2E !important;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(5, 61, 46, 0.15);
    }
</style>
@endpush

@section('content')

{{-- Breadcrumbs Bar --}}
<div class="kpv-account-breadcrumb">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Home</a>
                <span class="text-muted font-11">&rsaquo;</span>
                <span class="text-dark fw-bold">My Account</span>
                <span class="text-muted font-11">&rsaquo;</span>
                <span class="text-success fw-bold">Dashboard</span>
            </div>
            <a href="{{ route('shop') }}" class="text-success text-decoration-none fw-bold font-12 d-none d-sm-inline-flex align-items-center gap-1">
                <i class="bi bi-bag"></i> Continue Shopping
            </a>
        </div>
    </div>
</div>

<div class="kpv-dashboard-wrapper">
    <div class="container">

        {{-- Top Welcome Banner --}}
        <div class="kpv-welcome-strip">
            <div class="kpv-welcome-decor d-none d-md-block"></div>
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 position-relative" style="z-index: 1;">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="kpv-welcome-avatar">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark font-18" style="letter-spacing: -0.2px;">
                            Welcome back, {{ $user->name }}
                        </h5>
                        <div class="d-flex align-items-center gap-2 flex-wrap font-12" style="color: #4B5563;">
                            @if($user->phone)
                                <span class="d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-telephone text-success font-11"></i>
                                    <span>{{ preg_replace('/^\+?(?:91)?(\d{5})(\d{5})$/', '+91 $1 $2', $user->phone) }}</span>
                                </span>
                            @endif
                            @if($user->phone && $user->email)
                                <span class="text-muted opacity-50 d-none d-sm-inline">&bull;</span>
                            @endif
                            @if($user->email)
                                <span class="d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-envelope text-success font-11"></i>
                                    <span>{{ $user->email }}</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="kpv-welcome-actions d-flex align-items-center gap-2">
                    <span class="kpv-verified-badge">
                        <i class="fa-solid fa-circle-check text-success font-12"></i>
                        <span>Verified Customer</span>
                    </span>
                    <a href="{{ route('order.track') }}" class="kpv-btn-track" title="Track Shipment by AWB">
                        <i class="fa-solid fa-truck-fast font-11"></i>
                        <span>Track Shipment</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Mobile Scrollable Nav Bar (Visible on mobile only) --}}
        @include('customer.partials.mobile_nav', ['activeNav' => 'dashboard'])

        <div class="row g-4">
            
            {{-- Left Column: Desktop Sidebar (Hidden on mobile) --}}
            <div class="col-lg-3 d-none d-lg-block">
                @include('customer.partials.sidebar', ['activeNav' => 'dashboard'])
            </div>

            {{-- Right Column: Main Content --}}
            <div class="col-lg-9">
                
                {{-- Modern Stat Cards (Ultra-Sharp, High Contrast) --}}
                <div class="row g-3 mb-4">
                    
                    {{-- Total Orders --}}
                    <div class="col-12 col-sm-4">
                        <div class="kpv-stat-card kpv-stat-primary">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-13 fw-semibold text-white-50">Total Orders</span>
                                <div class="kpv-stat-icon-pod" style="background: rgba(255,255,255,0.18); color: #FFFFFF;">
                                    <i class="fa-solid fa-box-open"></i>
                                </div>
                            </div>
                            <div class="d-flex align-items-baseline gap-2 mb-1">
                                <span style="font-size: 2.1rem; font-weight: 800; line-height: 1.1; color: #FFFFFF;">
                                    {{ $totalOrders }}
                                </span>
                                <span class="font-12 text-white-50">placed</span>
                            </div>
                            <div class="mt-2">
                                <a href="{{ route('account.orders') }}" class="font-12 text-white text-decoration-none fw-bold d-inline-flex align-items-center gap-1">
                                    View order history <i class="bi bi-arrow-right font-11"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Total Spent --}}
                    <div class="col-12 col-sm-4">
                        <div class="kpv-stat-card kpv-stat-white">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-13 fw-semibold" style="color: #4B5563;">Total Spent</span>
                                <div class="kpv-stat-icon-pod" style="background: #FEF3C7; color: #D97706;">
                                    <i class="fa-solid fa-indian-rupee-sign"></i>
                                </div>
                            </div>
                            <div class="d-flex align-items-baseline gap-1 mb-1">
                                <span style="font-size: 2.1rem; font-weight: 800; line-height: 1.1; color: #111827;">
                                    ₹ {{ number_format($totalSpent, 0) }}
                                </span>
                            </div>
                            <div class="mt-2 font-12" style="color: #6B7280;">
                                <i class="bi bi-shield-check text-success me-1"></i> Prepaid orders total
                            </div>
                        </div>
                    </div>

                    {{-- Wishlist Items --}}
                    <div class="col-12 col-sm-4">
                        <div class="kpv-stat-card kpv-stat-white">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="font-13 fw-semibold" style="color: #4B5563;">Saved in Wishlist</span>
                                <div class="kpv-stat-icon-pod" style="background: #FFE4E6; color: #E11D48;">
                                    <i class="fa-solid fa-heart"></i>
                                </div>
                            </div>
                            <div class="d-flex align-items-baseline gap-2 mb-1">
                                <span style="font-size: 2.1rem; font-weight: 800; line-height: 1.1; color: #111827;">
                                    {{ $wishlistCount }}
                                </span>
                                <span class="font-12 text-muted">items</span>
                            </div>
                            <div class="mt-2">
                                <a href="{{ route('wishlist.index') }}" class="font-12 text-success text-decoration-none fw-bold d-inline-flex align-items-center gap-1">
                                    Explore saved items <i class="bi bi-arrow-right font-11"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Recent Orders Card --}}
                <div class="kpv-orders-card mb-4">
                    
                    {{-- Header --}}
                    <div class="p-3 p-md-4 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2" style="background: #FAFCFA;">
                        <div>
                            <h6 class="fw-bold mb-0 font-16 text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-clock-history text-success"></i> Recent Orders
                            </h6>
                            <small class="text-muted font-12">Your last 5 purchases with live delivery tracking</small>
                        </div>
                        <a href="{{ route('account.orders') }}" class="btn btn-sm btn-outline-success rounded-3 px-3 py-1 font-12 fw-bold d-inline-flex align-items-center gap-1">
                            View All ({{ $totalOrders }}) <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    {{-- Orders List --}}
                    @forelse($recentOrders as $order)
                        @php
                            $status = strtolower($order->status ?? 'pending');
                            $statusMap = [
                                'pending'          => ['bg' => '#E8F5EE', 'color' => '#053D2E', 'border' => 'rgba(5,61,46,0.2)', 'icon' => 'fa-circle-check', 'label' => 'Order Confirmed'],
                                'confirmed'        => ['bg' => '#E8F5EE', 'color' => '#053D2E', 'border' => 'rgba(5,61,46,0.2)', 'icon' => 'fa-circle-check', 'label' => 'Order Confirmed'],
                                'processing'       => ['bg' => '#EDE9FE', 'color' => '#6D28D9', 'border' => '#DDD6FE', 'icon' => 'fa-box-archive', 'label' => 'Order: Processing'],
                                'packed'           => ['bg' => '#EDE9FE', 'color' => '#6D28D9', 'border' => '#DDD6FE', 'icon' => 'fa-boxes-packing', 'label' => 'Order: Packed & Ready'],
                                'in_transit'       => ['bg' => '#FEF08A', 'color' => '#854D0E', 'border' => '#FDE047', 'icon' => 'fa-truck-fast', 'label' => 'Order: In Transit'],
                                'shipped'          => ['bg' => '#FEF08A', 'color' => '#854D0E', 'border' => '#FDE047', 'icon' => 'fa-truck-fast', 'label' => 'Order: Shipped'],
                                'out_for_delivery' => ['bg' => '#DCFCE7', 'color' => '#15803D', 'border' => '#BBF7D0', 'icon' => 'fa-bicycle', 'label' => 'Order: Out for Delivery'],
                                'delivered'        => ['bg' => '#D1FAE5', 'color' => '#065F46', 'border' => '#A7F3D0', 'icon' => 'fa-check-double', 'label' => 'Order: Delivered'],
                                'cancelled'        => ['bg' => '#FEE2E2', 'color' => '#991B1B', 'border' => '#FECACA', 'icon' => 'fa-ban', 'label' => 'Order: Cancelled'],
                                'returned'         => ['bg' => '#F3E8FF', 'color' => '#7E22CE', 'border' => '#E9D5FF', 'icon' => 'fa-rotate-left', 'label' => 'Order: Returned'],
                            ];
                            $badge = $statusMap[$status] ?? ['bg' => '#F3F4F6', 'color' => '#374151', 'border' => '#E5E7EB', 'icon' => 'fa-circle-info', 'label' => 'Order: ' . ucfirst($order->status)];
                            $firstItem = $order->items->first();
                            $dashIsPaid = strtolower($order->payment_status ?? '') === 'paid';
                            $dashIsCod = strtolower($order->payment_method ?? '') === 'cod' || str_contains(strtolower($order->payment_method ?? ''), 'cash');
                        @endphp
                        
                        <div class="kpv-order-row">
                            <div class="row align-items-center g-3">
                                
                                {{-- Left: Product Thumbnail & Order Info --}}
                                <div class="col-12 col-md-5">
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width: 52px; height: 52px; border-radius: 10px; background: #F8FAF9; border: 1px solid #E5E7EB; display: flex; align-items: center; justify-content: center; flex-shrink: 0; padding: 2px;">
                                            @if($firstItem && !empty($firstItem->product_image))
                                                <img src="{{ asset('public/storage/' . $firstItem->product_image) }}" alt="Order Item" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                            @elseif($firstItem && $firstItem->image_url)
                                                <img src="{{ $firstItem->image_url }}" alt="Order Item" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                            @else
                                                <img src="{{ base_public_url('template/media/products/sm-1.png') }}" alt="" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                                <span class="fw-bold font-13 text-dark text-truncate">#{{ $order->order_number }}</span>
                                                <span class="kpv-status-pill d-inline-flex d-md-none" style="background: {{ $badge['bg'] }}; color: {{ $badge['color'] }}; border: 1px solid {{ $badge['border'] }};">
                                                    <i class="fa-solid {{ $badge['icon'] }} font-10"></i> {{ $badge['label'] }}
                                                </span>
                                            </div>
                                            <div class="font-12 text-muted text-truncate">
                                                <span>{{ $order->created_at->format('d M Y, h:i A') }}</span>
                                                <span class="mx-1">&bull;</span>
                                                @php $totalQty = $order->items->sum('quantity'); @endphp
                                                <span>{{ $totalQty }} {{ Str::plural('item', $totalQty) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Center: Status Badge (Desktop) --}}
                                <div class="col-md-3 d-none d-md-block text-center">
                                    <span class="kpv-status-pill px-3 py-1" style="background: {{ $badge['bg'] }}; color: {{ $badge['color'] }}; border: 1px solid {{ $badge['border'] }}; font-size: 0.8rem;">
                                        <i class="fa-solid {{ $badge['icon'] }} me-1 font-11"></i> {{ $badge['label'] }}
                                    </span>
                                </div>

                                {{-- Right: Amount & Action Buttons --}}
                                <div class="col-12 col-md-4">
                                    <div class="d-flex align-items-center justify-content-between justify-content-md-end gap-3">
                                        <div class="text-md-end">
                                            <div class="fw-bold font-15" style="color: #053D2E;">
                                                ₹ {{ money_num($order->total) }}
                                            </div>
                                            <div class="font-11 text-muted">
                                                @if($order->shipping_charge > 0)
                                                    <span>Incl. ₹{{ money_num($order->shipping_charge) }} shipping</span>
                                                @else
                                                    <span class="text-success fw-semibold"><i class="fa-solid fa-truck-fast me-1 font-10"></i>Free Delivery</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                            <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="kpv-btn-track" title="Track Shipment">
                                                <i class="fa-solid fa-truck-fast font-11"></i>
                                                <span>Track</span>
                                            </a>
                                            <a href="{{ route('account.orders.show', $order) }}" class="kpv-btn-view" title="View Order Details">
                                                <i class="bi bi-eye font-12"></i>
                                                <span>View</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="p-5 text-center">
                            <div class="mb-3">
                                <span style="width: 64px; height: 64px; border-radius: 50%; background: #F4FAF6; color: #053D2E; display: inline-flex; align-items: center; justify-content: center; font-size: 1.75rem;">
                                    <i class="bi bi-bag-x"></i>
                                </span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">No Orders Placed Yet</h6>
                            <p class="text-muted font-13 mb-3">
                                Discover our authentic Ayurvedic formulations for piles, digestion & overall wellness.
                            </p>
                            <a href="{{ route('shop') }}" class="btn btn-success rounded-3 px-4 py-2 font-13 fw-bold" style="background: #053D2E; border-color: #053D2E;">
                                <i class="bi bi-bag me-1"></i> Start Shopping
                            </a>
                        </div>
                    @endforelse

                </div>

            </div>

        </div>

    </div>
</div>

@endsection
