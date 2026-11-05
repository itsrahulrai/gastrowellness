@forelse($orders as $order)
    @php
        $status = strtolower($order->status ?? 'pending');
        $statusMap = [
            'pending'          => ['bg' => '#E8F5EE', 'color' => '#053D2E', 'border' => 'rgba(5,61,46,0.2)', 'icon' => 'fa-circle-check', 'label' => 'Order Confirmed'],
            'confirmed'        => ['bg' => '#E8F5EE', 'color' => '#053D2E', 'border' => 'rgba(5,61,46,0.2)', 'icon' => 'fa-circle-check', 'label' => 'Order Confirmed'],
            'processing'       => ['bg' => '#EDE9FE', 'color' => '#6D28D9', 'border' => '#DDD6FE', 'icon' => 'fa-box-archive', 'label' => 'Order Processing'],
            'packed'           => ['bg' => '#EDE9FE', 'color' => '#6D28D9', 'border' => '#DDD6FE', 'icon' => 'fa-boxes-packing', 'label' => 'Packed & Ready'],
            'in_transit'       => ['bg' => '#FEF08A', 'color' => '#854D0E', 'border' => '#FDE047', 'icon' => 'fa-truck-fast', 'label' => 'In Transit'],
            'shipped'          => ['bg' => '#FEF08A', 'color' => '#854D0E', 'border' => '#FDE047', 'icon' => 'fa-truck-fast', 'label' => 'In Transit'],
            'out_for_delivery' => ['bg' => '#DCFCE7', 'color' => '#15803D', 'border' => '#BBF7D0', 'icon' => 'fa-bicycle', 'label' => 'Out for Delivery'],
            'delivered'        => ['bg' => '#D1FAE5', 'color' => '#065F46', 'border' => '#A7F3D0', 'icon' => 'fa-check-double', 'label' => 'Delivered'],
            'cancelled'        => ['bg' => '#FEE2E2', 'color' => '#991B1B', 'border' => '#FECACA', 'icon' => 'fa-ban', 'label' => 'Cancelled'],
            'returned'         => ['bg' => '#F3E8FF', 'color' => '#7E22CE', 'border' => '#E9D5FF', 'icon' => 'fa-rotate-left', 'label' => 'Returned'],
        ];
        $badge = $statusMap[$status] ?? ['bg' => '#E8F5EE', 'color' => '#053D2E', 'border' => 'rgba(5,61,46,0.2)', 'icon' => 'fa-circle-check', 'label' => 'Order Confirmed'];
        
        $isPaid = strtolower($order->payment_status ?? '') === 'paid';
        $isCod = strtolower($order->payment_method ?? '') === 'cod' || str_contains(strtolower($order->payment_method ?? ''), 'cash');
    @endphp

    <div class="bg-white rounded-4 border p-3 p-md-4 mb-3 shadow-sm order-card-item" style="transition: transform 0.2s ease, box-shadow 0.2s ease;">
        
        {{-- Top Header Row --}}
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-3 border-bottom">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                    <span class="fw-bold font-15 text-dark">#{{ $order->order_number }}</span>
                    <span class="kpv-status-pill" style="background: {{ $badge['bg'] }}; color: {{ $badge['color'] }}; border: 1px solid {{ $badge['border'] }};">
                        <i class="fa-solid {{ $badge['icon'] }} font-10"></i> {{ $badge['label'] }}
                    </span>
                </div>
                <div class="font-12 text-muted">
                    <i class="bi bi-calendar3 me-1"></i> Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                </div>
            </div>
            <div class="text-md-end">
                <span class="font-11 text-muted d-block">Grand Total</span>
                <span class="fw-bold font-18" style="color: #053D2E;">
                    ₹ {{ number_format($order->total, 2) }}
                </span>
                <div class="font-11 text-muted">
                    @if($order->shipping_charge > 0)
                        <span>Incl. ₹{{ number_format($order->shipping_charge, 2) }} shipping</span>
                    @else
                        <span class="text-success fw-semibold"><i class="fa-solid fa-truck-fast me-1 font-10"></i>Free Delivery</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Middle Items Row --}}
        <div class="py-3 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @foreach($order->items->take(4) as $item)
                    <div style="width: 50px; height: 50px; border-radius: 10px; background: #F8FAF9; border: 1px solid #E5E7EB; display: flex; align-items: center; justify-content: center; padding: 2px;" title="{{ $item->product_name }}">
                        @if(!empty($item->product_image))
                            <img src="{{ asset('public/storage/' . $item->product_image) }}" alt="{{ $item->product_name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                        @elseif($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                        @else
                            <img src="{{ base_public_url('template/media/products/sm-1.png') }}" alt="" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                        @endif
                    </div>
                @endforeach

                @if($order->items->count() > 4)
                    <div style="width: 50px; height: 50px; border-radius: 10px; background: #E8F5EE; color: #053D2E; border: 1px solid rgba(5,61,46,0.15); display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 700;">
                        +{{ $order->items->count() - 4 }}
                    </div>
                @endif

                <div class="ms-2">
                    <div class="fw-semibold font-13 text-dark">
                        {{ $order->items->first()?->product_name ?? 'Ayurvedic Formulations' }}
                        @if($order->items->count() > 1)
                            <span class="text-muted font-12 fw-normal">& +{{ $order->items->count() - 1 }} more</span>
                        @endif
                    </div>
                    <div class="font-11 text-muted d-flex align-items-center gap-2 flex-wrap mt-1">
                        <span>Qty: {{ $order->items->sum('quantity') }} items</span>
                        <span>&bull;</span>
                        <span>{{ ucfirst($order->payment_method ?? 'Prepaid') }}</span>
                        <span>&bull;</span>
                        @if($isPaid)
                            <span class="badge bg-success-subtle text-success border border-success-subtle font-10 rounded-pill px-2 py-0">
                                <i class="bi bi-check-circle-fill me-1"></i> Paid
                            </span>
                        @elseif($isCod)
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle font-10 rounded-pill px-2 py-0">
                                <i class="bi bi-cash-stack me-1"></i> Cash on Delivery
                            </span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle font-10 rounded-pill px-2 py-0">
                                <i class="bi bi-hourglass-split me-1"></i> Pending
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Action Buttons Row --}}
        <div class="pt-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="kpv-btn-track" title="Track Shipment">
                    <i class="fa-solid fa-truck-fast font-11"></i>
                    <span>Track Live</span>
                </a>
                <a href="{{ route('account.orders.show', $order) }}" class="kpv-btn-view" title="View Order Details">
                    <i class="bi bi-eye font-12"></i>
                    <span>View Order</span>
                </a>
                <a href="{{ route('account.orders.invoice', $order) }}" class="kpv-btn-invoice" title="Download Invoice">
                    <i class="bi bi-download font-12"></i>
                    <span>Invoice</span>
                </a>
            </div>

            @if($order->canBeCancelled())
                <form method="POST" action="{{ route('account.orders.cancel', $order) }}" onsubmit="return confirm('Are you sure you want to cancel order #{{ $order->order_number }}?')">
                    @csrf
                    <button class="btn btn-sm btn-outline-danger font-12 fw-bold rounded-pill px-3 py-1">
                        <i class="bi bi-x-circle me-1"></i> Cancel Order
                    </button>
                </form>
            @endif
        </div>

    </div>
@empty
    <div class="bg-white rounded-4 border p-5 text-center shadow-sm">
        <div class="mb-3">
            <span style="width: 70px; height: 70px; border-radius: 50%; background: #F4FAF6; color: #053D2E; display: inline-flex; align-items: center; justify-content: center; font-size: 2rem;">
                <i class="bi bi-bag-x"></i>
            </span>
        </div>
        <h6 class="fw-bold text-dark mb-1">No Orders Found</h6>
        <p class="text-muted font-13 mb-3">
            You have no orders matching the selected filter.
        </p>
        <a href="{{ route('shop') }}" class="btn btn-success rounded-pill px-4 py-2 font-13 fw-bold" style="background: #053D2E; border-color: #053D2E;">
            <i class="bi bi-bag me-1"></i> Start Shopping
        </a>
    </div>
@endforelse

{{-- Pagination Links --}}
<div class="mt-4 d-flex justify-content-center" id="orders-pagination-box">
    {{ $orders->withQueryString()->links() }}
</div>

