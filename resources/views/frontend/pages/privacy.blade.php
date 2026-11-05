@extends('layouts.app')

@section('title', 'Privacy Policy - GastroWellness')

@section('content')

    <section class="py-4 page-title-banner border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h2 class="fw-bold mb-1" style="color: var(--kpv-dark);">Privacy Policy</h2>
                </div>
                <div class="col-md-5 text-md-end mt-2 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                            <li class="breadcrumb-item active text-success fw-bold" aria-current="page">Privacy Policy</li>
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
                        <h4 class="fw-bold mb-3 text-dark">Privacy Commitment</h4>
                        <p>
                            At <strong>Gastro Wellness Pvt. Ltd.</strong>, we are committed to safeguarding the privacy and security of our patients, customers, and visitors. This policy explains how we handle your personal data when you use our website and purchase our Ayurvedic remedies.
                        </p>

                        <h5 class="fw-bold mt-4 mb-2 text-dark">Information We Collect</h5>
                        <p>
                            We collect personal details such as your name, delivery address, phone number, and email to process your orders, schedule consultations, and provide customer support.
                        </p>

                        <h5 class="fw-bold mt-4 mb-2 text-dark">Data Security</h5>
                        <p>
                            All customer transactions and medical communications are protected using 256-bit SSL encryption. We never sell, rent, or trade your personal health details with unauthorized third parties.
                        </p>

                        <h5 class="fw-bold mt-4 mb-2 text-dark">Contacting Us</h5>
                        <p>
                            If you have questions regarding this Privacy Policy, please email us at <strong>{{ setting('site_email', 'care@gastrowellness.in') }}</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
