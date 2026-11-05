@extends('layouts.app')

@section('title', 'My Orders - ' . setting('site_name', 'GastroWellness'))

@section('content')

{{-- Breadcrumbs Bar --}}
<div class="kpv-account-breadcrumb">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Home</a>
                <span class="text-muted font-11">&rsaquo;</span>
                <a href="{{ route('account.dashboard') }}">My Account</a>
                <span class="text-muted font-11">&rsaquo;</span>
                <span class="text-success fw-bold">My Orders</span>
            </div>
            <a href="{{ route('shop') }}" class="text-success text-decoration-none fw-bold font-12 d-none d-sm-inline-flex align-items-center gap-1">
                <i class="bi bi-bag"></i> Continue Shopping
            </a>
        </div>
    </div>
</div>

<div class="kpv-dashboard-wrapper">
    <div class="container">

        {{-- Mobile Scrollable Nav Bar (Visible on mobile only) --}}
        @include('customer.partials.mobile_nav', ['activeNav' => 'orders'])

        <div class="row g-4">
            
            {{-- Left Column: Desktop Sidebar --}}
            <div class="col-lg-3 d-none d-lg-block">
                @include('customer.partials.sidebar', ['activeNav' => 'orders'])
            </div>

            {{-- Right Column: Orders Content --}}
            <div class="col-lg-9">
                
                {{-- Header & Status Filter Pills --}}
                <div class="bg-white rounded-4 border p-3 p-md-4 mb-3 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <div>
                            <h5 class="fw-bold mb-0 font-18 text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-box-seam text-success"></i> My Orders (<span id="orders-count-badge">{{ $orders->total() }}</span>)
                            </h5>
                            <small class="text-muted font-12">Track packages, view invoices and manage recent purchases</small>
                        </div>
                        <a href="{{ route('order.track') }}" class="btn btn-sm kpv-btn-outline-forest rounded-3 px-3 py-1 font-12 fw-bold d-inline-flex align-items-center gap-1">
                            <i class="fa-solid fa-truck-fast"></i> Track by AWB
                        </a>
                    </div>

                    {{-- Filter Pills --}}
                    @php
                        $currentStatus = request('status', '');
                    @endphp
                    <div class="d-flex align-items-center gap-2 flex-wrap font-12" id="order-filters">
                        <span class="text-muted fw-semibold me-1 d-none d-sm-inline">Filter:</span>
                        <a href="{{ route('account.orders') }}" data-status="" class="kpv-filter-pill {{ $currentStatus === '' ? 'active' : '' }}">
                            All
                        </a>
                        <a href="{{ route('account.orders', ['status' => 'pending']) }}" data-status="pending" class="kpv-filter-pill {{ $currentStatus === 'pending' ? 'active' : '' }}">
                            Pending
                        </a>
                        <a href="{{ route('account.orders', ['status' => 'confirmed']) }}" data-status="confirmed" class="kpv-filter-pill {{ $currentStatus === 'confirmed' ? 'active' : '' }}">
                            Confirmed
                        </a>
                        <a href="{{ route('account.orders', ['status' => 'shipped']) }}" data-status="shipped" class="kpv-filter-pill {{ $currentStatus === 'shipped' || $currentStatus === 'in_transit' ? 'active' : '' }}">
                            In Transit
                        </a>
                        <a href="{{ route('account.orders', ['status' => 'delivered']) }}" data-status="delivered" class="kpv-filter-pill {{ $currentStatus === 'delivered' ? 'active' : '' }}">
                            Delivered
                        </a>
                        <a href="{{ route('account.orders', ['status' => 'cancelled']) }}" data-status="cancelled" class="kpv-filter-pill {{ $currentStatus === 'cancelled' ? 'active' : '' }}">
                            Cancelled
                        </a>
                    </div>
                </div>

                {{-- Orders List (AJAX Container) --}}
                <div id="orders-list-wrapper" style="transition: opacity 0.2s ease; min-height: 200px;">
                    @include('customer.orders.partials.list')
                </div>

            </div>

        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    function loadOrders(url, updateHistory) {
        if (updateHistory === undefined) updateHistory = true;
        var wrapper = $('#orders-list-wrapper');
        wrapper.css('opacity', '0.45');

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(res) {
                if (res && res.html !== undefined) {
                    wrapper.html(res.html);
                    if (res.count !== undefined) {
                        $('#orders-count-badge').text(res.count);
                    }
                    wrapper.css('opacity', '1');
                    if (updateHistory) {
                        window.history.pushState({ path: url }, '', url);
                    }
                } else {
                    window.location.href = url;
                }
            },
            error: function() {
                wrapper.css('opacity', '1');
                window.location.href = url;
            }
        });
    }

    // Filter pill click (No page reload)
    $(document).on('click', '.kpv-filter-pill', function(e) {
        e.preventDefault();
        var pill = $(this);
        if (pill.hasClass('active')) return;

        $('.kpv-filter-pill').removeClass('active');
        pill.addClass('active');

        var url = pill.attr('href');
        loadOrders(url, true);
    });

    // Pagination links click (No page reload)
    $(document).on('click', '#orders-list-wrapper .pagination a', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        if (url) {
            loadOrders(url, true);
            $('html, body').animate({
                scrollTop: $('#orders-list-wrapper').offset().top - 120
            }, 300);
        }
    });

    // Browser Back / Forward buttons handling
    window.addEventListener('popstate', function() {
        var currentUrl = window.location.href;
        var urlObj = new URL(currentUrl);
        var status = urlObj.searchParams.get('status') || '';
        $('.kpv-filter-pill').removeClass('active');
        var targetPill = $('.kpv-filter-pill[data-status="' + status + '"]');
        if (targetPill.length) {
            targetPill.addClass('active');
        } else {
            $('.kpv-filter-pill[data-status=""]').addClass('active');
        }
        loadOrders(currentUrl, false);
    });
});
</script>
@endpush
