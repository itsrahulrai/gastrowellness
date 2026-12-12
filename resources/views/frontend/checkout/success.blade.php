@extends('layouts.app')

@section('title', 'Order Confirmed - GastroWellness')
@section('meta_robots', 'noindex, nofollow')

@section('content')

    <section class="py-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        
                        {{-- Top Header Banner --}}
                        <div class="text-center p-5" style="background: linear-gradient(135deg, #064E3B 0%, #064E3B 100%); color: #FFFFFF;">
                            <div class="rounded-circle bg-white d-flex align-items-center justify-content-center mx-auto mb-3 shadow" style="width: 76px; height: 76px;">
                                <i class="fa-solid fa-check text-success fs-2"></i>
                            </div>
                            <h3 class="fw-bold text-white mb-2">Order Confirmed!</h3>
                            <p class="text-white font-14 mb-0">Thank you for your trust. Your Ayurvedic remedies are being prepared for dispatch.</p>
                        </div>

                        {{-- Body Details --}}
                        <div class="card-body p-4 p-md-5">
                            
                            {{-- Order ID --}}
                            <div class="text-center mb-4 p-3 rounded-3" style="background: var(--kpv-primary-subtle);">
                                <small class="text-muted text-uppercase fw-bold font-12 d-block">Order Reference Number</small>
                                <span class="h4 fw-bold text-success m-0">#{{ $order->order_number }}</span>
                            </div>

                            {{-- Items Box --}}
                            <div class="border rounded-4 p-3 mb-4 bg-light">
                                <h6 class="fw-bold mb-3 text-dark">Order Summary</h6>
                                @foreach ($order->items as $item)
                                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                        <div>
                                            <div class="fw-bold font-14 text-dark">{{ $item->product_name }}</div>
                                            <small class="text-muted">Quantity: {{ $item->quantity }}</small>
                                        </div>
                                        <div class="fw-bold font-14 text-dark">
                                            {{ money($item->total) }}
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Financial Breakdown --}}
                                <div class="pt-3 border-top mt-2">
                                    <div class="d-flex justify-content-between align-items-center mb-2 font-14">
                                        <span class="text-dark fw-semibold">Items Subtotal</span>
                                        <span class="fw-bold text-dark">{{ money($order->subtotal) }}</span>
                                    </div>
                                    @if($order->discount_amount > 0)
                                        <div class="d-flex justify-content-between align-items-center mb-2 font-14 text-success">
                                            <span class="fw-semibold">Discount {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}</span>
                                            <span class="fw-bold">- {{ money($order->discount_amount) }}</span>
                                        </div>
                                    @endif
                                    <div class="d-flex justify-content-between align-items-center mb-2 font-14">
                                        <span class="text-dark fw-semibold">Shipping & Delivery</span>
                                        @if($order->shipping_charge > 0)
                                            <span class="fw-bold text-dark">{{ money($order->shipping_charge) }}</span>
                                        @else
                                            <span class="text-success fw-bold"><i class="fa-solid fa-truck-fast me-1"></i> FREE</span>
                                        @endif
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                                        <span class="fw-bold font-15 text-dark">Total Amount Paid</span>
                                        <span class="h4 fw-bold m-0" style="color: var(--kpv-primary);">{{ money($order->total) }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex flex-column gap-2 text-center">
                                @auth
                                    <a href="{{ route('account.orders') }}" class="cus-btn py-2">
                                        <i class="fa-regular fa-box me-2"></i> View My Orders
                                    </a>
                                @else
                                    <a href="{{ route('order.track') }}" class="cus-btn py-2">
                                        <i class="fa-solid fa-truck-fast me-2"></i> Track Your Order
                                    </a>
                                @endauth
                                <a href="{{ route('shop') }}" class="cus-btn-2 py-2">
                                    Continue Shopping
                                </a>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

@push('scripts')
<script>
    // Trigger background email queue silently after Order Confirmed page renders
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
@endsection
