@extends('layouts.admin')
@section('title', 'Order #' . $order->order_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-700 mb-1">Order #{{ $order->order_number }}</h5>
        <small class="text-muted">{{ $order->created_at->format('d M Y, h:i A') }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.orders.invoice', $order) }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-file-pdf me-1"></i>Invoice PDF
        </a>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        {{-- Order Items --}}
        <div class="table-card mb-4">
            <div class="table-card-header"><span>Order Items</span></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Product</th><th>Variant</th><th>Price</th><th>Qty</th><th>Total</th></tr></thead>
                    <tbody>
                        @foreach($order->items as $item)
                        @php
                            $unitPrice = ($item->sale_price && $item->sale_price > 0)
                                ? (float) $item->sale_price
                                : (($item->total && $item->quantity) ? ((float) $item->total / (int) $item->quantity) : (float) $item->price);
                            $hasDiscount = (float) $item->price > $unitPrice;
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $item->image_url }}" style="width:44px;height:44px;object-fit:cover;border-radius:8px;">
                                    <div style="font-size:.87rem;font-weight:600;">{{ $item->product_name }}</div>
                                </div>
                            </td>
                            <td style="font-size:.82rem;color:#6c757d;">{{ $item->variant_label ?? '—' }}</td>
                            <td>
                                <span style="font-weight:600;">₹{{ money_num($unitPrice) }}</span>
                                @if($hasDiscount)
                                    <del class="text-muted ms-1" style="font-size:.78rem;">₹{{ money_num($item->price) }}</del>
                                @endif
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td style="font-weight:700;">₹{{ money_num($item->total) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding: 16px 20px; border-top: 1px solid #e9ecef;">
                <div class="d-flex justify-content-end">
                    <table style="min-width:220px;font-size:.88rem;">
                        <tr><td class="text-muted pe-4">Subtotal</td><td class="text-end">₹{{ money_num($order->subtotal) }}</td></tr>
                        @if($order->discount_amount > 0)
                        <tr><td class="text-muted pe-4">Discount</td><td class="text-end text-success">-₹{{ money_num($order->discount_amount) }}</td></tr>
                        @endif
                        <tr>
                            <td class="text-muted pe-4">Shipping Charge</td>
                            <td class="text-end">
                                @if($order->shipping_charge > 0)
                                    ₹{{ money_num($order->shipping_charge) }}
                                @else
                                    <span class="text-success fw-bold">FREE</span>
                                @endif
                            </td>
                        </tr>
                        <tr style="border-top:2px solid #e9ecef;"><td class="fw-700 pt-2">Total</td><td class="text-end fw-700 pt-2" style="color:#2E6F40;font-size:1rem;">₹{{ money_num($order->total) }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Update Status --}}
        <div class="form-card">
            <h6 class="fw-700 mb-3">Update Order Status</h6>
            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="row g-2">
                @csrf @method('PATCH')
                <div class="col-md-5">
                    <select name="status" class="form-select">
                        @foreach(['pending','confirmed','processing','shipped','out_for_delivery','delivered','cancelled','returned','refunded'] as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="text" name="tracking_number" class="form-control" placeholder="Tracking number (optional)" value="{{ $order->tracking_number }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-admin-primary text-white w-100">Update</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-xl-4">
        {{-- Shiprocket Logistics Management Card --}}
        <div class="form-card mb-3" style="border: 1.5px solid #DDD6FE; background: #FAF9FF; border-radius: 12px;">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                <h6 class="fw-700 m-0 d-flex align-items-center gap-2" style="color: #6C2BD9;">
                    <i class="fa-solid fa-truck-fast"></i> Shiprocket Logistics
                </h6>
                @if($order->shiprocket_status)
                    <span class="badge" style="background:#EDE9FE;color:#6D28D9;border:1px solid #DDD6FE;font-size:11px;">
                        {{ strtoupper($order->shiprocket_status) }}
                    </span>
                @endif
            </div>

            @if($order->shiprocket_shipment_id)
                <div class="mb-3 p-2 rounded-2" style="background: #FFFFFF; border: 1px solid #E9D5FF; font-size: 0.85rem;">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Shiprocket Order ID:</span>
                        <strong>#{{ $order->shiprocket_order_id }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Shipment ID:</span>
                        <strong>#{{ $order->shiprocket_shipment_id }}</strong>
                    </div>
                    @if($order->shiprocket_awb)
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Courier:</span>
                            <span class="badge bg-light text-dark border">{{ $order->shiprocket_courier_name ?: ($order->shipping_partner ?: 'Courier Assigned') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                            <span class="text-muted">AWB Tracking:</span>
                            <strong style="color: #6C2BD9;">{{ $order->shiprocket_awb }}</strong>
                        </div>
                    @endif
                </div>

                <div class="d-flex flex-column gap-2">
                    @if(!$order->shiprocket_awb)
                        <form method="POST" action="{{ route('admin.orders.shiprocket.awb', $order) }}">
                            @csrf
                            <button type="submit" class="btn w-100 fw-bold btn-sm text-white" style="background: #6C2BD9;">
                                <i class="fa-solid fa-barcode me-1"></i> Generate AWB &amp; Courier
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.orders.shiprocket.pickup', $order) }}">
                            @csrf
                            <button type="submit" class="btn w-100 fw-bold btn-sm text-white" style="background: #087A45;">
                                <i class="fa-solid fa-truck-ramp-box me-1"></i> Request Courier Pickup
                            </button>
                        </form>
                        <a href="https://shiprocket.co/tracking/{{ urlencode($order->shiprocket_awb) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open Live Shiprocket Tracking
                        </a>
                    @endif
                </div>
            @else
                <p style="font-size: 0.83rem; color: #64748B; line-height: 1.5;" class="mb-3">
                    Order details ko 1-click mein Shiprocket par push karein aur instant courier AWB generate karein.
                </p>
                <form method="POST" action="{{ route('admin.orders.shiprocket.create', $order) }}">
                    @csrf
                    <button type="submit" class="btn w-100 fw-bold text-white shadow-sm" style="background: #6C2BD9; border-radius: 8px; padding: 9px 14px;">
                        <i class="fa-solid fa-rocket me-1"></i> Push to Shiprocket &amp; Get AWB
                    </button>
                </form>
            @endif
        </div>

        {{-- Customer Info --}}
        <div class="form-card mb-3">
            <h6 class="fw-700 mb-3 pb-2 border-bottom">Customer</h6>
            <div style="font-weight:600;">{{ $order->user->name }}</div>
            <div style="font-size:.84rem;color:#6c757d;">{{ $order->user->email }}</div>
            <div style="font-size:.84rem;color:#6c757d;">{{ $order->user->phone }}</div>
            <a href="{{ route('admin.customers.show', $order->user) }}" class="btn btn-sm btn-outline-secondary mt-2" style="font-size:.8rem;border-radius:6px;">View Profile</a>
        </div>

        {{-- Shipping Address --}}
        <div class="form-card mb-3">
            <h6 class="fw-700 mb-3 pb-2 border-bottom">Shipping Address</h6>
            <div style="font-size:.87rem;line-height:1.8;">
                <strong>{{ $order->shipping_name }}</strong><br>
                {{ $order->shipping_address_line1 }}<br>
                @if($order->shipping_address_line2) {{ $order->shipping_address_line2 }}<br> @endif
                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_pincode }}<br>
                {{ $order->shipping_country }}<br>
                📞 {{ $order->shipping_phone }}
            </div>
        </div>

        {{-- Payment Info --}}
        <div class="form-card">
            <h6 class="fw-700 mb-3 pb-2 border-bottom">Payment Info</h6>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:.84rem;">Method</span>
                <span class="badge bg-light text-dark">{{ strtoupper($order->payment_method) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted" style="font-size:.84rem;">Status</span>
                <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">{{ ucfirst($order->payment_status) }}</span>
            </div>
            @if($order->payment)
            <div style="font-size:.78rem;color:#6c757d;word-break:break-all;">
                ID: {{ $order->payment->payment_id ?? 'N/A' }}
            </div>
            @endif
        </div>
    </div>
</div>
@if(session('trigger_mail_queue'))
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        fetch('{{ route("queue.process") }}', {
            method: 'POST',
            keepalive: true,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        }).catch(function () {});
    });
</script>
@endpush
@endif
@endsection
