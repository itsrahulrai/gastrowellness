@extends('layouts.app')

@section('title', 'Terms & Conditions - GastroWellness')

@section('content')

    <section class="py-4 page-title-banner border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h2 class="fw-bold mb-1" style="color: var(--kpv-dark);">Terms & Conditions</h2>
                </div>
                <div class="col-md-5 text-md-end mt-2 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                            <li class="breadcrumb-item active text-success fw-bold" aria-current="page">Terms & Conditions</li>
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
                        <h4 class="fw-bold mb-3 text-dark">Agreement to Terms</h4>
                        <p>
                            Welcome to <strong>Gastro Wellness Pvt. Ltd.</strong> By accessing and purchasing through this website, you agree to comply with and be bound by the following terms and conditions.
                        </p>

                        <h5 class="fw-bold mt-4 mb-2 text-dark">Product Authenticity & Usage</h5>
                        <p>
                            All remedies sold on this website are manufactured according to certified Ayurvedic guidelines. Individual results may vary based on health conditions, dosage, and lifestyle factors. Our remedies are formulated for supportive digestive health and care.
                        </p>

                        <h5 class="fw-bold mt-4 mb-2 text-dark">Pricing & Orders</h5>
                        <p>
                            All product prices are quoted in Indian Rupees (₹) and include applicable taxes. We reserve the right to correct any inadvertent typographical or pricing errors.
                        </p>

                        <h5 class="fw-bold mt-4 mb-2 text-dark">Governing Law</h5>
                        <p>
                            Any legal disputes arising from transactions on this platform shall be subject to the exclusive jurisdiction of the courts of New Delhi, India.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
