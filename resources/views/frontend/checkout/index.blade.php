@extends('layouts.app')

@section('title', 'Secure Checkout - GastroWellness')
@section('meta_robots', 'noindex, nofollow')

@push('styles')
<style>
    .kpv-checkout-banner {
        background: #FFFFFF;
        border-bottom: 1px solid #CBD5E1;
        padding: 1.25rem 0;
    }
    .kpv-checkout-card {
        background: #FFFFFF;
        border: 1.5px solid #CBD5E1;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(6, 78, 59, 0.04);
        margin-bottom: 24px;
    }
    .kpv-checkout-header {
        font-size: 1.1rem;
        font-weight: 800;
        color: #064E3B;
        padding-bottom: 12px;
        margin-bottom: 20px;
        border-bottom: 1.5px solid #F1F5F9;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .kpv-form-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 6px;
    }
    .kpv-form-control {
        border: 1.5px solid #CBD5E1;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.92rem;
        font-weight: 500;
        color: #111827;
        transition: all 0.2s ease;
    }
    .kpv-form-control:focus {
        border-color: #087A45;
        box-shadow: 0 0 0 3px rgba(8, 122, 69, 0.12);
        outline: none;
    }
    .kpv-payment-card {
        border: 1.5px solid #CBD5E1;
        border-radius: 12px;
        padding: 16px;
        transition: all 0.2s ease;
        cursor: pointer;
        background: #FFFFFF;
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }
    .kpv-payment-card:hover {
        border-color: #087A45;
        background: #F8FAF8;
    }
    .kpv-payment-card.selected-payment {
        border-color: #087A45;
        background: #EFF8F1;
        box-shadow: 0 0 0 2px rgba(8, 122, 69, 0.15);
    }
    .kpv-checkout-summary-card {
        background: #FFFFFF;
        border: 1.5px solid #CBD5E1;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(6, 78, 59, 0.05);
    }
    .kpv-summary-breakdown-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.92rem;
        font-weight: 600;
        color: #111827;
        margin-bottom: 12px;
    }
    .kpv-summary-breakdown-row strong {
        color: #000000;
        font-weight: 800;
    }
    .kpv-place-order-btn {
        width: 100%;
        padding: 14px 20px;
        background: #064E3B;
        border: none;
        border-radius: 10px;
        color: #FFFFFF;
        font-size: 1rem;
        font-weight: 800;
        letter-spacing: 0.3px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(6, 78, 59, 0.2);
        cursor: pointer;
    }
    .kpv-place-order-btn:hover {
        background: #087A45;
        color: #FFFFFF;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(8, 122, 69, 0.28);
    }
    .saved-addr-card {
        border: 1.5px solid #CBD5E1 !important;
        border-radius: 12px;
        transition: all 0.2s ease;
        background: #FFFFFF;
    }
    .saved-addr-card:hover {
        border-color: #087A45 !important;
        background: #F8FAF8;
    }
    .saved-addr-card.selected-addr {
        border-color: #087A45 !important;
        background: #EFF8F1 !important;
        box-shadow: 0 0 0 2px rgba(8, 122, 69, 0.2);
    }
</style>
@endpush

@section('content')

    {{-- Title & Breadcrumbs Banner --}}
    <section class="kpv-checkout-banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold mb-1" style="color: #064E3B;">
                        <i class="fa-solid fa-lock text-success me-2"></i> Secure Checkout
                    </h2>
                    <p class="font-14 m-0" style="color: #111827; font-weight: 500;">Provide delivery address and complete your order.</p>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color: #111827; font-weight: 600;"><i class="fa-regular fa-house me-1 text-success"></i>Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('cart.index') }}" class="text-decoration-none" style="color: #111827; font-weight: 600;">Cart</a></li>
                            <li class="breadcrumb-item active fw-bold" style="color: #064E3B;" aria-current="page">Checkout</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Checkout Form Section --}}
    <section class="py-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            <form method="POST" action="{{ route('checkout.process') }}" id="checkout-form">
                @csrf
                <div class="row g-4">
                    
                    {{-- Left Column: Addresses & Payment --}}
                    <div class="col-lg-7">
                        
                        {{-- Saved Addresses --}}
                        @if($addresses->count())
                            <div class="kpv-checkout-card">
                                <h6 class="kpv-checkout-header">
                                    <i class="fa-solid fa-location-dot text-success"></i> Choose from Saved Addresses
                                </h6>
                                <div class="row g-2">
                                    @foreach($addresses as $addr)
                                        <div class="col-md-6">
                                            <div class="p-3 h-100 saved-addr-card" 
                                                 onclick="fillAddress({{ json_encode($addr) }}, this)"
                                                 style="cursor: pointer;" 
                                                 id="addr-{{ $addr->id }}">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <strong class="font-14" style="color: #111827;">{{ $addr->name }}</strong>
                                                    <span class="badge font-11 px-2 py-1" style="background:#EFF8F1;color:#064E3B;border:1px solid #B8DFC7;">{{ ucfirst($addr->type) }}</span>
                                                </div>
                                                <div class="font-12" style="color: #1F2937; line-height: 1.5; font-weight: 500;">{{ $addr->full_address }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Delivery / Shipping Form --}}
                        <div class="kpv-checkout-card">
                            <div class="kpv-checkout-header justify-content-between flex-wrap gap-2">
                                <span class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-truck-ramp-box text-success"></i> Shipping &amp; Delivery Address
                                </span>
                                @guest
                                    <a href="{{ route('login') }}" class="font-12 fw-bold text-decoration-none" style="color: #087A45;">
                                        <i class="fa-regular fa-circle-user me-1"></i> Already have an account? Sign In
                                    </a>
                                @endguest
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="kpv-form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                           name="shipping_name"
                                           class="form-control kpv-form-control @error('shipping_name') is-invalid @enderror"
                                           value="{{ old('shipping_name', Auth::user()?->name) }}"
                                           placeholder="Enter full name"
                                           pattern="[a-zA-Z\s.\-']{2,100}"
                                           title="Please enter a valid name using letters only"
                                           oninput="this.value = this.value.replace(/[^a-zA-Z\s.\-']/g, '');"
                                           required>
                                    @error('shipping_name')
                                        <div class="invalid-feedback d-block font-12">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="kpv-form-label">Mobile Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" 
                                           name="shipping_phone" 
                                           id="shipping_phone" 
                                           class="form-control kpv-form-control @error('shipping_phone') is-invalid @enderror" 
                                           value="{{ old('shipping_phone', preg_replace('/[^0-9]/', '', substr(preg_replace('/[^0-9]/', '', Auth::user()?->phone ?? ''), -10))) }}" 
                                           placeholder="10-digit mobile number" 
                                           maxlength="10" 
                                           minlength="10" 
                                           inputmode="numeric" 
                                           pattern="[0-9]{10}" 
                                           title="Please enter a valid 10-digit mobile number" 
                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57" 
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" 
                                           required>
                                    @error('shipping_phone')
                                        <div class="invalid-feedback d-block font-12">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="kpv-form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="shipping_email" class="form-control kpv-form-control @error('shipping_email') is-invalid @enderror" value="{{ old('shipping_email', Auth::user()?->email) }}" pattern="[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,10}" title="Please enter a valid email address (e.g. name@gmail.com)" placeholder="Enter your email address (for order confirmation &amp; invoice)" required>
                                    @error('shipping_email')
                                        <div class="invalid-feedback d-block font-12">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="kpv-form-label">Street Address Line 1 <span class="text-danger">*</span></label>
                                    <input type="text" name="shipping_address_line1" id="addr_line1" class="form-control kpv-form-control @error('shipping_address_line1') is-invalid @enderror" value="{{ old('shipping_address_line1') }}" placeholder="Flat / House No. / Building / Street" required>
                                    @error('shipping_address_line1')
                                        <div class="invalid-feedback d-block font-12">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="kpv-form-label">Address Line 2 (Optional)</label>
                                    <input type="text" name="shipping_address_line2" id="addr_line2" class="form-control kpv-form-control" value="{{ old('shipping_address_line2') }}" placeholder="Landmark / Area / Colony">
                                </div>
                                <div class="col-md-4">
                                    <label class="kpv-form-label">City <span class="text-danger">*</span></label>
                                    <input type="text" name="shipping_city" id="addr_city" class="form-control kpv-form-control @error('shipping_city') is-invalid @enderror" value="{{ old('shipping_city') }}" placeholder="City" required>
                                    @error('shipping_city')
                                        <div class="invalid-feedback d-block font-12">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="kpv-form-label">State <span class="text-danger">*</span></label>
                                    <input type="text" name="shipping_state" id="addr_state" class="form-control kpv-form-control @error('shipping_state') is-invalid @enderror" value="{{ old('shipping_state') }}" placeholder="State" required>
                                    @error('shipping_state')
                                        <div class="invalid-feedback d-block font-12">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="kpv-form-label">Pincode <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           name="shipping_pincode" 
                                           id="addr_pincode" 
                                           class="form-control kpv-form-control @error('shipping_pincode') is-invalid @enderror" 
                                           value="{{ old('shipping_pincode') }}" 
                                           placeholder="6-digit Pincode" 
                                           maxlength="6" 
                                           minlength="6" 
                                           inputmode="numeric" 
                                           pattern="[0-9]{6}" 
                                           title="Please enter a valid 6-digit pincode" 
                                           onkeypress="return event.charCode >= 48 && event.charCode <= 57" 
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);" 
                                           required>
                                    @error('shipping_pincode')
                                        <div class="invalid-feedback d-block font-12">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Payment Method Selection --}}
                        <div class="kpv-checkout-card">
                            <h5 class="kpv-checkout-header">
                                <i class="fa-solid fa-credit-card text-success"></i> Select Payment Method
                            </h5>
                            
                            <div class="d-flex flex-column gap-3">
                                <label class="kpv-payment-card selected-payment" id="payment-label-razorpay">
                                    <input type="radio" name="payment_method" value="razorpay" checked class="form-check-input mt-1" onchange="updatePaymentCardStyles()">
                                    <div class="flex-grow-1">
                                        <div class="fw-bold font-14" style="color: #111827;">Online Payment (UPI, Debit/Credit Card, NetBanking)</div>
                                        <div class="font-12 mt-1" style="color: #374151; font-weight: 500;">Fast &amp; secure instant confirmation via Razorpay</div>
                                    </div>
                                    <span class="badge font-11 fw-bold px-2 py-1" style="background:#EFF8F1;color:#064E3B;border:1px solid #B8DFC7;">SECURE ONLINE</span>
                                </label>
                            </div>

                            <div class="mt-4 pt-3 border-top">
                                <label class="kpv-form-label">Order Instructions / Delivery Notes (Optional)</label>
                                <textarea name="notes" class="form-control kpv-form-control" rows="2" placeholder="E.g. Call before delivery, leave with guard, preferred delivery time..."></textarea>
                            </div>
                        </div>

                    </div>

                    {{-- Right Column: Order Items & Summary --}}
                    <div class="col-lg-5">
                        <div class="kpv-checkout-summary-card sticky-top" style="top: 100px;">
                            <h5 class="fw-bold mb-3 pb-2 border-bottom d-flex align-items-center justify-content-between" style="color: #064E3B;">
                                <span>Order Summary</span>
                                <span class="badge rounded-pill font-11 px-2 py-1" style="background:#EFF8F1;color:#064E3B;border:1px solid #B8DFC7;font-weight:700;">
                                    {{ $items->sum('quantity') }} {{ Str::plural('Item', $items->sum('quantity')) }}
                                </span>
                            </h5>
                            
                            {{-- Products List --}}
                            <div class="mb-3" style="max-height: 290px; overflow-y: auto;">
                                @foreach($items as $item)
                                    <div class="d-flex align-items-center gap-3 py-2 border-bottom">
                                        <div style="width: 54px; height: 54px; border-radius: 10px; background: #F8FAF8; border: 1.5px solid #CBD5E1; display: flex; align-items: center; justify-content: center; padding: 4px; flex-shrink: 0; overflow: hidden;">
                                            <img src="{{ $item->product->thumbnail_url }}" alt="{{ $item->product->name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/products/no-product.jpg') }}';">
                                        </div>
                                        <div class="flex-grow-1" style="min-width: 0;">
                                            <div class="fw-bold font-13 text-truncate" style="color: #111827;" title="{{ $item->product->name }}">{{ $item->product->name }}</div>
                                            <div class="font-12 mt-1" style="color: #374151; font-weight: 600;">
                                                Qty: <strong style="color: #000000;">{{ $item->quantity }}</strong>
                                                @if($item->productVariant)
                                                    &bull; <span class="badge font-10" style="background:#F1F5F9;color:#111827;border:1px solid #CBD5E1;">{{ $item->productVariant->label }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="fw-bold font-14 flex-shrink-0" style="color: #087A45; font-weight: 800;">
                                            {{ money($item->line_total) }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Summary Breakdown --}}
                            <div class="kpv-summary-breakdown-row">
                                <span>Cart Subtotal</span>
                                <strong>{{ money($totals['subtotal']) }}</strong>
                            </div>

                            @if($totals['discount'] > 0)
                                <div class="kpv-summary-breakdown-row">
                                    <span>Discount Applied</span>
                                    <strong class="text-danger">-{{ money($totals['discount']) }}</strong>
                                </div>
                            @endif

                            <div class="kpv-summary-breakdown-row">
                                <span>Shipping &amp; Delivery</span>
                                @if($totals['shippingCharge'] > 0)
                                    <strong>{{ money($totals['shippingCharge']) }}</strong>
                                @else
                                    <strong class="text-success"><i class="fa-solid fa-truck-fast me-1"></i> FREE</strong>
                                @endif
                            </div>

                            <hr class="my-3" style="border-color: #CBD5E1;">

                            {{-- Grand Total --}}
                            <div class="d-flex justify-content-between align-items-baseline mb-4">
                                <div>
                                    <span class="h6 fw-bold m-0 d-block" style="color: #111827; font-size: 1.05rem;">Grand Total</span>
                                    <small class="font-11 d-block" style="color: #374151; font-weight: 600;">Inclusive of all applicable taxes</small>
                                </div>
                                <span class="h4 fw-bold m-0" style="color: #064E3B; font-weight: 800;">{{ money($totals['total']) }}</span>
                            </div>

                            {{-- Place Order Button --}}
                            <button type="submit" class="kpv-place-order-btn">
                                <i class="fa-solid fa-lock"></i> Place Secure Order
                            </button>

                            {{-- Security Assurance --}}
                            <p class="text-center font-12 mt-3 mb-0" style="color: #111827; font-weight: 600;">
                                <i class="fa-solid fa-shield-check text-success me-1"></i> 256-Bit SSL Encrypted &amp; Safe Checkout
                            </p>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    function fillAddress(addr, el) {
        document.querySelectorAll('.saved-addr-card').forEach(e => {
            e.classList.remove('selected-addr');
        });
        el.classList.add('selected-addr');

        document.getElementById('addr_line1').value = addr.address_line1 || '';
        document.getElementById('addr_line2').value = addr.address_line2 || '';
        document.getElementById('addr_city').value = addr.city || '';
        document.getElementById('addr_state').value = addr.state || '';
        document.getElementById('addr_pincode').value = (addr.pincode ? String(addr.pincode).replace(/[^0-9]/g, '').slice(0, 6) : '');
        if (addr.phone) {
            const phoneEl = document.getElementById('shipping_phone');
            if (phoneEl) {
                phoneEl.value = String(addr.phone).replace(/[^0-9]/g, '').slice(-10);
            }
        }
    }

    function updatePaymentCardStyles() {
        const razorpayRadio = document.querySelector('input[name="payment_method"][value="razorpay"]');
        const razorpayCard = document.getElementById('payment-label-razorpay');
        const codCard = document.getElementById('payment-label-cod');

        if (razorpayRadio && razorpayRadio.checked) {
            razorpayCard.classList.add('selected-payment');
            codCard.classList.remove('selected-payment');
        } else {
            codCard.classList.add('selected-payment');
            razorpayCard.classList.remove('selected-payment');
        }
    }
</script>
@endpush
