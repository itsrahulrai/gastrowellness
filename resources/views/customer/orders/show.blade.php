@extends('layouts.app')

@section('title', 'Order #' . $order->order_number . ' - ' . setting('site_name', 'GastroWellness'))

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
                <a href="{{ route('account.orders') }}">My Orders</a>
                <span class="text-muted font-11">&rsaquo;</span>
                <span class="text-success fw-bold">#{{ $order->order_number }}</span>
            </div>
            <a href="{{ route('account.orders') }}" class="text-muted text-decoration-none fw-semibold font-12 d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i> Back to Orders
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

            {{-- Right Column: Order Detail Content --}}
            <div class="col-lg-9">
                
                {{-- Order Title Strip --}}
                <div class="bg-white rounded-4 border p-3 p-md-4 mb-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <h5 class="fw-bold mb-0 text-dark font-18">Order #{{ $order->order_number }}</h5>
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
                                @endphp
                                <span class="kpv-status-pill" style="background: {{ $badge['bg'] }}; color: {{ $badge['color'] }}; border: 1px solid {{ $badge['border'] }};">
                                    <i class="fa-solid {{ $badge['icon'] }} font-10"></i> {{ $badge['label'] }}
                                </span>
                            </div>
                            <small class="text-muted font-12">
                                <i class="bi bi-clock me-1"></i> Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                            </small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="btn btn-sm btn-success rounded-3 px-3 py-1 font-12 fw-bold d-inline-flex align-items-center gap-1" style="background:#053D2E; border-color:#053D2E;">
                                <i class="fa-solid fa-truck-fast"></i> Track Live
                            </a>
                            <a href="{{ route('account.orders.invoice', $order) }}" class="btn btn-sm btn-outline-secondary rounded-3 px-3 py-1 font-12 fw-semibold d-inline-flex align-items-center gap-1">
                                <i class="bi bi-download"></i> Invoice
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    
                    {{-- Order Items & Summary (Left 7 cols) --}}
                    <div class="col-12 col-lg-7">
                        
                        {{-- Items Card --}}
                        <div class="bg-white rounded-4 border p-3 p-md-4 mb-4 shadow-sm">
                            <h6 class="fw-bold mb-3 font-15 text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-basket text-success"></i> Ordered Products ({{ $order->items->sum('quantity') }})
                            </h6>
                            
                            <div class="d-flex flex-column gap-3">
                                @foreach($order->items as $item)
                                    @php
                                        $unitPrice = ($item->sale_price && $item->sale_price > 0) 
                                            ? (float)$item->sale_price 
                                            : (($item->total && $item->quantity) ? ((float)$item->total / (int)$item->quantity) : (float)$item->price);
                                        $hasDiscount = (float)$item->price > $unitPrice;
                                    @endphp
                                    <div class="d-flex align-items-center gap-3 p-2 rounded-3 border" style="background:#FAFCFA;">
                                        <div style="width: 56px; height: 56px; border-radius: 10px; background: #FFFFFF; border: 1px solid #E5E7EB; display: flex; align-items: center; justify-content: center; flex-shrink: 0; padding: 3px;">
                                            @if(!empty($item->product_image))
                                                <img src="{{ asset('public/storage/' . $item->product_image) }}" alt="{{ $item->product_name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                            @elseif($item->image_url)
                                                <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                            @else
                                                <img src="{{ base_public_url('template/media/products/sm-1.png') }}" alt="" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                            @endif
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <h6 class="font-13 mb-1 text-dark text-truncate" title="{{ $item->product_name }}">
                                                {{ $item->product_name }}
                                            </h6>
                                            @if($item->variant_label)
                                                <small class="text-muted font-11 d-block mb-1">{{ $item->variant_label }}</small>
                                            @endif
                                            <small class="font-12" style="color: #1F2937;">
                                                Qty: <strong class="text-dark">{{ $item->quantity }}</strong> &bull; 
                                                <strong>₹ {{ money_num($unitPrice) }}</strong> each
                                                @if($hasDiscount)
                                                    <del class="text-muted font-11 ms-1">₹ {{ money_num($item->price) }}</del>
                                                @endif
                                            </small>
                                        </div>
                                        <div class="text-end fw-bold font-14 flex-shrink-0" style="color: #053D2E;">
                                            ₹ {{ money_num($item->total ?? ($unitPrice * $item->quantity)) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Financial Price Breakdown --}}
                            <div class="mt-4 pt-3 border-top">
                                <div class="d-flex justify-content-between font-13 mb-2" style="color: #111827; font-weight: 600;">
                                    <span class="text-dark fw-semibold">Items Subtotal</span>
                                    <span class="text-dark fw-bold">₹ {{ money_num($order->subtotal) }}</span>
                                </div>
                                @if($order->discount_amount > 0)
                                    <div class="d-flex justify-content-between font-13 text-success mb-2 fw-semibold">
                                        <span>Discount Coupon</span>
                                        <span class="fw-bold">- ₹ {{ money_num($order->discount_amount) }}</span>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between font-13 mb-2" style="color: #111827; font-weight: 600;">
                                    <span class="text-dark fw-semibold">Shipping & Handling</span>
                                    <span>
                                        @if($order->shipping_charge > 0)
                                            <strong class="text-dark">₹ {{ money_num($order->shipping_charge) }}</strong>
                                        @else
                                            <span class="text-success fw-bold">FREE</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between font-16 fw-bold pt-2 border-top text-dark mt-2">
                                    <span>Grand Total</span>
                                    <span style="color: #053D2E;">₹ {{ money_num($order->total) }}</span>
                                </div>
                            </div>

                        </div>

                    </div>

                    {{-- Right 5 cols: Address & Status Details --}}
                    <div class="col-12 col-lg-5">
                        
                        {{-- Shipping Address Card --}}
                        <div class="bg-white rounded-4 border p-3 p-md-4 mb-3 shadow-sm">
                            <h6 class="fw-bold mb-3 font-14 text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt text-success"></i> Delivery Address
                            </h6>
                            <div class="font-13 text-dark" style="line-height: 1.7;">
                                <div class="fw-bold font-14 text-dark mb-1">{{ $order->shipping_name }}</div>
                                <div>{{ $order->shipping_address_line1 }}</div>
                                @if($order->shipping_address_line2)
                                    <div>{{ $order->shipping_address_line2 }}</div>
                                @endif
                                <div>{{ $order->shipping_city }}, {{ $order->shipping_state }} - <strong>{{ $order->shipping_pincode }}</strong></div>
                                <div class="mt-2 text-muted font-12">
                                    <i class="bi bi-telephone text-success me-1"></i> +91 {{ preg_replace('/[^0-9]/', '', $order->shipping_phone) }}
                                </div>
                            </div>
                        </div>

                        {{-- Payment & Tracking Info --}}
                        <div class="bg-white rounded-4 border p-3 p-md-4 mb-3 shadow-sm">
                            <h6 class="fw-bold mb-3 font-14 text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-credit-card text-success"></i> Payment & Shipping Info
                            </h6>
                            <div class="d-flex flex-column gap-2 font-13">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Payment Method:</span>
                                    <span class="fw-bold text-dark">{{ ucfirst($order->payment_method ?? 'Cash on Delivery') }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Payment Status:</span>
                                    @php
                                        $isPaid = strtolower($order->payment_status ?? '') === 'paid';
                                        $isCod = strtolower($order->payment_method ?? '') === 'cod' || str_contains(strtolower($order->payment_method ?? ''), 'cash');
                                    @endphp
                                    @if($isPaid)
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle font-11 px-2 py-1">
                                            <i class="bi bi-check-circle-fill me-1"></i> Paid
                                        </span>
                                    @elseif($isCod)
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle font-11 px-2 py-1">
                                            <i class="bi bi-cash-stack me-1"></i> Pay on Delivery
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle font-11 px-2 py-1">
                                            <i class="bi bi-hourglass-split me-1"></i> Pending
                                        </span>
                                    @endif
                                </div>
                                @if($order->tracking_number)
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                        <span class="text-muted">AWB Tracking:</span>
                                        <span class="fw-bold text-success font-13 font-monospace">{{ $order->tracking_number }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Order Actions / Support Card --}}
                        <div class="p-3 rounded-4 border text-center shadow-sm" style="background: linear-gradient(135deg, #F4FAF6 0%, #E8F5EE 100%); border-color: rgba(5,61,46,0.15) !important;">
                            <h6 class="fw-bold text-dark font-13 mb-1">Need Help With This Order?</h6>
                            <p class="font-11 text-muted mb-3">Our team is available to assist you with delivery and return questions.</p>
                            <div class="d-flex flex-column gap-2">
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('site_phone', '919212395788')) }}?text=Hi%2C%20I%20need%20help%20with%20Order%20%23{{ $order->order_number }}" target="_blank" class="btn btn-success btn-sm rounded-3 font-12 fw-bold d-flex align-items-center justify-content-center gap-2" style="background:#053D2E; border-color:#053D2E;">
                                    <i class="fa-brands fa-whatsapp font-15"></i> WhatsApp Helpline
                                </a>
                                @if($order->canBeCancelled())
                                    <form method="POST" action="{{ route('account.orders.cancel', $order) }}" onsubmit="return confirm('Cancel this order?')" class="m-0">
                                        @csrf
                                        <button class="btn btn-outline-danger btn-sm rounded-3 font-12 fw-bold w-100">
                                            Cancel Order
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

@endsection
