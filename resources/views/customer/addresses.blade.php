@extends('layouts.app')

@section('title', 'Delivery Addresses - ' . setting('site_name', 'GastroWellness'))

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
                <span class="text-success fw-bold">Delivery Addresses</span>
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
        @include('customer.partials.mobile_nav', ['activeNav' => 'addresses'])

        <div class="row g-4">
            
            {{-- Left Column: Desktop Sidebar --}}
            <div class="col-lg-3 d-none d-lg-block">
                @include('customer.partials.sidebar', ['activeNav' => 'addresses'])
            </div>

            {{-- Right Column: Addresses Content --}}
            <div class="col-lg-9">
                
                {{-- Session Alerts --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 mb-4 shadow-sm d-flex align-items-center gap-2" role="alert" style="background:#E8F5EE; color:#053D2E;">
                        <i class="bi bi-check-circle-fill font-18 text-success"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Header Strip --}}
                <div class="bg-white rounded-4 border p-3 p-md-4 mb-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="fw-bold mb-0 text-dark font-18 d-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt text-success"></i> Saved Delivery Addresses ({{ $addresses->count() }})
                            </h5>
                            <small class="text-muted font-12">Manage your shipping addresses for fast 1-click checkout</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-success px-3 py-2 font-12 fw-bold d-inline-flex align-items-center gap-1" style="background:#053D2E; border-color:#053D2E; border-radius: 10px !important;" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="bi bi-plus-lg"></i> Add New Address
                        </button>
                    </div>
                </div>

                {{-- Addresses Grid --}}
                <div class="row g-3">
                    @forelse($addresses as $addr)
                        <div class="col-12 col-md-6">
                            <div class="bg-white rounded-4 border p-3 p-md-4 h-100 shadow-sm d-flex flex-column justify-content-between" style="border-color: {{ $addr->is_default ? '#053D2E' : '#E5E7EB' }} !important; {{ $addr->is_default ? 'box-shadow: 0 4px 16px rgba(5,61,46,0.08) !important;' : '' }}">
                                
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge rounded-pill font-11 px-2 py-1 fw-bold text-uppercase" style="background: #E8F5EE; color: #053D2E; border: 1px solid rgba(5,61,46,0.15);">
                                            <i class="bi bi-tag me-1"></i> {{ ucfirst($addr->type ?? 'Home') }}
                                        </span>
                                        @if($addr->is_default)
                                            <span class="badge bg-success rounded-pill font-10 px-2 py-1">
                                                <i class="bi bi-check-circle me-1"></i> Default Address
                                            </span>
                                        @endif
                                    </div>

                                    <h6 class="fw-bold text-dark font-15 mb-1">{{ $addr->name }}</h6>
                                    
                                    <div class="text-dark font-13 my-2" style="line-height: 1.6;">
                                        <div>{{ $addr->address_line1 }}</div>
                                        @if($addr->address_line2)
                                            <div>{{ $addr->address_line2 }}</div>
                                        @endif
                                        <div>{{ $addr->city }}, {{ $addr->state }} - <strong>{{ $addr->pincode }}</strong></div>
                                    </div>

                                    <div class="text-muted font-12 mt-2">
                                        <i class="bi bi-telephone text-success me-1"></i> +91 {{ preg_replace('/[^0-9]/', '', $addr->phone) }}
                                    </div>
                                </div>

                                <div class="pt-3 border-top mt-3 d-flex align-items-center justify-content-between">
                                    <span class="font-11 text-muted">
                                        <i class="bi bi-shield-check text-success"></i> Delivery Ready
                                    </span>
                                    <form method="POST" action="{{ route('account.addresses.destroy', $addr) }}" onsubmit="return confirm('Are you sure you want to delete this address?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger font-11 px-3 py-1" style="border-radius: 8px !important;">
                                            <i class="bi bi-trash me-1"></i> Delete
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="bg-white rounded-4 border p-5 text-center shadow-sm">
                                <div class="mb-3">
                                    <span style="width: 70px; height: 70px; border-radius: 50%; background: #F4FAF6; color: #053D2E; display: inline-flex; align-items: center; justify-content: center; font-size: 2rem;">
                                        <i class="bi bi-geo-alt"></i>
                                    </span>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">No Delivery Addresses Saved</h6>
                                <p class="text-muted font-13 mb-3">
                                    Add your home or work address for quick and easy Ayurvedic order checkout.
                                </p>
                                <button type="button" class="btn btn-success px-4 py-2 font-13 fw-bold" style="background: #053D2E; border-color: #053D2E; border-radius: 10px !important;" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                                    <i class="bi bi-plus-lg me-1"></i> Add Your First Address
                                </button>
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>

        </div>

    </div>
</div>

{{-- Add Address Modal --}}
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden" style="background: #FFFFFF !important;">
            <div class="modal-header border-bottom p-3 p-md-4" style="background: linear-gradient(135deg, #F8FAF9 0%, #E8F5EE 100%) !important;">
                <div>
                    <h5 class="modal-title fw-bold text-dark font-16 mb-0" id="addAddressModalLabel">
                        <i class="bi bi-geo-alt text-success me-1"></i> Add New Delivery Address
                    </h5>
                    <small class="text-muted font-11">Enter complete details for accurate courier dispatch</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form method="POST" action="{{ route('account.addresses.store') }}">
                @csrf
                <div class="modal-body p-3 p-md-4" style="background: #FFFFFF !important;">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                <i class="bi bi-person text-muted"></i> Contact Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" class="form-control kpv-input font-13" placeholder="e.g. Rahul Sharma" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                <i class="bi bi-telephone text-muted"></i> Mobile Phone <span class="text-danger">*</span>
                            </label>
                            <div class="kpv-phone-wrapper">
                                <span class="kpv-phone-code">+91</span>
                                <input type="tel" name="phone" class="kpv-phone-field only-numeric-10" placeholder="10-digit number" maxlength="10" inputmode="numeric" pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" required>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                <i class="bi bi-house-door text-muted"></i> Flat / House No. / Building / Street <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="address_line1" class="form-control kpv-input font-13" placeholder="e.g. Flat 302, Green Park Apartments" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                <i class="bi bi-signpost-2 text-muted"></i> Area / Landmark (Optional)
                            </label>
                            <input type="text" name="address_line2" class="form-control kpv-input font-13" placeholder="e.g. Near Radisson Blu Hotel">
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label font-13 fw-semibold text-dark">City <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control kpv-input font-13" placeholder="e.g. Delhi" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label font-13 fw-semibold text-dark">State <span class="text-danger">*</span></label>
                            <input type="text" name="state" class="form-control kpv-input font-13" placeholder="e.g. Delhi" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label font-13 fw-semibold text-dark">Pincode <span class="text-danger">*</span></label>
                            <input type="text" name="pincode" class="form-control kpv-input font-13 only-numeric-6" placeholder="6 digits" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);" required>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label font-13 fw-semibold text-dark d-flex align-items-center gap-1">
                                <i class="bi bi-tag text-muted"></i> Address Type
                            </label>
                            <select name="type" class="form-select kpv-select font-13">
                                <option value="home">Home (All-day delivery)</option>
                                <option value="work">Work / Office (10 AM - 6 PM)</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6 d-flex align-items-center">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="is_default" id="is_default" value="1">
                                <label class="form-check-label font-13 fw-semibold text-dark" for="is_default">
                                    Set as Default Delivery Address
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top p-3 p-md-4" style="background: #F8FAF9 !important;">
                    <button type="button" class="btn btn-sm btn-light border px-3 py-2 font-13 fw-semibold text-dark" style="border-radius: 10px !important;" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="kpv-btn-track" style="padding: 0.45rem 1.35rem; font-size: 0.85rem; border-radius: 10px !important;">
                        <i class="bi bi-check2 me-1 font-14"></i> Save Address
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Restrict mobile phone to numbers only and max 10 digits
    $(document).on('input keyup paste', '.only-numeric-10', function() {
        var val = $(this).val().replace(/[^0-9]/g, '');
        if (val.length > 10) val = val.substring(0, 10);
        $(this).val(val);
    });

    // Restrict pincode to numbers only and max 6 digits
    $(document).on('input keyup paste', '.only-numeric-6', function() {
        var val = $(this).val().replace(/[^0-9]/g, '');
        if (val.length > 6) val = val.substring(0, 6);
        $(this).val(val);
    });
});
</script>
@endpush
