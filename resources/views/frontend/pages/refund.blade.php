@extends('layouts.app')

@section('title', 'Refund & Returns Policy - GastroWellness')

@section('content')

    <section class="py-4 page-title-banner border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h2 class="fw-bold mb-1" style="color: var(--kpv-dark);">Refund & Return Policy</h2>
                </div>
                <div class="col-md-5 text-md-end mt-2 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                            <li class="breadcrumb-item active text-success fw-bold" aria-current="page">Refund Policy</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="p-4 p-md-5 bg-white rounded-4 border shadow-sm font-15 text-muted" style="line-height: 1.85; border-color: var(--kpv-border) !important;">
                        <h4 class="fw-bold mb-3 text-dark">Our Return & Refund Commitment</h4>
                        <p>
                            At <strong>Gastro Wellness Pvt. Ltd.</strong>, customer satisfaction and health are our top priorities. Because our products are consumable Ayurvedic medicines, we maintain strict safety and hygiene standards.
                        </p>

                        <h5 class="fw-bold mt-4 mb-2 text-dark">Damaged or Incorrect Items</h5>
                        <p>
                            If you receive an item that is damaged, defective, or incorrect, please notify our customer care within 48 hours of delivery at <strong>{{ setting('site_email', 'care@gastrowellness.in') }}</strong> or <strong>{{ setting('site_phone') }}</strong> with photos of the package. We will immediately arrange a free replacement or full refund.
                        </p>

                        <h5 class="fw-bold mt-4 mb-2 text-dark">Refund Processing</h5>
                        <p>
                            Approved refunds are credited to the original payment method within 5-7 business days. For Cash on Delivery orders, refunds are processed via UPI or direct bank transfer.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
