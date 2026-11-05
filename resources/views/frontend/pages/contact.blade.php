@extends('layouts.app')

@section('title', 'Contact Us - GastroWellness')

@push('styles')
<style>
    .contact-page-wrapper {
        background-color: #F8FAF9;
    }
    .contact-card-box {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 34px 30px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }
    @media (max-width: 768px) {
        .contact-card-box {
            padding: 22px 18px;
        }
    }
    .contact-info-row {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding-bottom: 20px;
        border-bottom: 1px solid #F1F5F9;
    }
    .contact-info-row:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }
    .contact-info-icon-wrap {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #EFF8F1;
        color: #087A45;
        border: 1px solid #D1E7DD;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }
    .contact-form-label {
        font-size: 13px;
        font-weight: 600;
        color: #1E293B;
        margin-bottom: 6px;
        display: block;
    }
    .contact-field-control {
        width: 100%;
        border: 1.5px solid #E2E8F0;
        border-radius: 8px;
        padding: 9px 13px;
        font-size: 14px;
        color: #0F172A;
        background-color: #FFFFFF;
        transition: all 0.15s ease;
    }
    .contact-field-control:focus {
        border-color: #087A45;
        box-shadow: 0 0 0 3px rgba(8, 122, 69, 0.12);
        outline: none;
        background-color: #FFFFFF;
    }
    .contact-field-control::placeholder {
        color: #64748B;
    }
    .contact-page-wrapper .text-muted,
    .contact-card-box .text-muted,
    .branch-box-card .text-muted,
    .contact-banner-desc {
        color: #374151 !important;
    }
    .contact-btn-submit {
        background: #087A45;
        color: #FFFFFF;
        font-weight: 600;
        font-size: 14px;
        padding: 11px 26px;
        border-radius: 10px;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
    }
    .contact-btn-submit:hover {
        background: #064E3B;
        color: #FFFFFF;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(8, 122, 69, 0.2);
    }
    .contact-social-btn {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #F1F5F9;
        color: #475569;
        border: 1px solid #E2E8F0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .contact-social-btn:hover {
        background: #087A45;
        color: #FFFFFF;
        border-color: #087A45;
    }
    .branch-box-card {
        background: #EFF8F1;
        border: 1.5px solid #B8DFC7;
        border-radius: 14px;
        padding: 22px 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: all 0.25s ease;
        box-shadow: 0 2px 10px rgba(6, 78, 59, 0.04);
    }
    .branch-box-card:hover {
        background: #E6F4EB;
        border-color: #087A45;
        box-shadow: 0 8px 24px rgba(6, 78, 59, 0.1);
        transform: translateY(-3px);
    }
    .branch-hours-tag {
        background: #FFFFFF;
        border: 1px solid #B8DFC7;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 12px;
        color: #064E3B;
        font-weight: 500;
        margin-top: auto;
    }
</style>
@endpush

@section('content')

    {{-- Title Banner --}}
    <section class="py-4 border-bottom bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold mb-1 text-dark" style="font-size: 24px; letter-spacing: -0.3px;">Contact Us</h2>
                    <p class="font-14 mb-0" style="color: #374151;">Get in touch with our team for consultations, queries, and support.</p>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}" class="text-decoration-none" style="color: #475569;">Home</a>
                            </li>
                            <li class="breadcrumb-item active text-dark fw-semibold" aria-current="page">
                                Contact Us
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact Info & Message Form --}}
    <section class="py-5 contact-page-wrapper">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                
                {{-- Left: Contact Details --}}
                <div class="col-lg-5">
                    <div class="contact-card-box h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="fw-bold text-dark mb-2" style="font-size: 20px;">Get In Touch</h4>
                            <p class="text-muted font-14 mb-4" style="line-height: 1.6;">
                                Whether you need guidance regarding your remedies or wish to consult our gastro specialists, our team is here to assist you.
                            </p>

                            <div class="d-flex flex-column gap-3">
                                {{-- Phone --}}
                                @if(setting('site_phone'))
                                <div class="contact-info-row">
                                    <div class="contact-info-icon-wrap">
                                        <i class="fa-solid fa-phone"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted font-12 fw-semibold text-uppercase" style="letter-spacing: 0.4px;">Phone Consultation</div>
                                        <a href="tel:{{ setting('site_phone') }}" class="fw-bold font-15 text-decoration-none d-inline-block mt-1" style="color: #087A45;">
                                            {{ setting('site_phone') }}
                                        </a>
                                        <div class="text-muted font-12 mt-1">Mon - Sun (9:00 AM - 8:00 PM)</div>
                                    </div>
                                </div>
                                @endif

                                {{-- Email --}}
                                @if(setting('site_email'))
                                <div class="contact-info-row">
                                    <div class="contact-info-icon-wrap">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted font-12 fw-semibold text-uppercase" style="letter-spacing: 0.4px;">Email Support</div>
                                        <a href="mailto:{{ setting('site_email') }}" class="fw-bold font-14 text-decoration-none d-inline-block mt-1" style="color: #087A45;">
                                            {{ setting('site_email') }}
                                        </a>
                                        <div class="text-muted font-12 mt-1">Expect a reply within 24 hours</div>
                                    </div>
                                </div>
                                @endif

                                {{-- Clinic Address --}}
                                <div class="contact-info-row">
                                    <div class="contact-info-icon-wrap">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted font-12 fw-semibold text-uppercase" style="letter-spacing: 0.4px;">Headquarters & Main Clinic</div>
                                        <div class="text-dark font-14 mt-1" style="line-height: 1.5;">
                                            {{ setting('site_address', 'A1/30, 1st Floor, Sector-15, Rohini, Near Alok Kunj, Bus Stand, Delhi - 110085.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Social Channels --}}
                        <div class="mt-4 pt-3 border-top">
                            <div class="font-12 fw-semibold text-muted text-uppercase mb-2" style="letter-spacing: 0.4px;">Connect With Us</div>
                            <div class="d-flex gap-2">
                                <a href="https://www.facebook.com/CenterForPilesandFistula" target="_blank" class="contact-social-btn" title="Facebook">
                                    <i class="fa-brands fa-facebook-f"></i>
                                </a>
                                <a href="https://www.instagram.com/cpf_centreforpiles" target="_blank" class="contact-social-btn" title="Instagram">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                                <a href="https://www.youtube.com/channel/UCohZYth9o6O_8UBeEagIhFA" target="_blank" class="contact-social-btn" title="YouTube">
                                    <i class="fa-brands fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: Send Message Form --}}
                <div class="col-lg-7">
                    <div class="contact-card-box h-100">
                        <h4 class="fw-bold text-dark mb-1" style="font-size: 20px;">Send Us a Message</h4>
                        <p class="text-muted font-14 mb-4">Fill out your query and our clinical team will get back to you.</p>

                        @if (session('success'))
                            <div class="alert alert-success border-0 rounded-3 py-3 mb-4 font-14" style="background: #E8F8F0; color: #064E3B; border-left: 3px solid #087A45 !important;">
                                <i class="fa-solid fa-circle-check me-2 text-success"></i> {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 rounded-3 py-3 mb-4" style="background: #FEE2E2; color: #991B1B;">
                                <ul class="mb-0 font-13 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.submit') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="contact-form-label">Your Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="contact-field-control" placeholder="Full name" value="{{ old('name') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="contact-form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="contact-field-control" placeholder="name@email.com" value="{{ old('email') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="contact-form-label">Phone Number</label>
                                    <input type="tel" name="phone" class="contact-field-control" placeholder="+91 XXXXX XXXXX" value="{{ old('phone') }}" maxlength="15" inputmode="numeric">
                                </div>
                                <div class="col-md-6">
                                    <label class="contact-form-label">Subject</label>
                                    <input type="text" name="subject" class="contact-field-control" placeholder="E.g. Treatment Consultation / Order Query" value="{{ old('subject') }}">
                                </div>
                                <div class="col-12">
                                    <label class="contact-form-label">Message <span class="text-danger">*</span></label>
                                    <textarea name="message" rows="5" class="contact-field-control" placeholder="How can our clinical team help you?" required>{{ old('message') }}</textarea>
                                </div>
                                <div class="col-12 mt-3 pt-2">
                                    <button type="submit" class="contact-btn-submit">
                                        Send Message <i class="fa-solid fa-paper-plane ms-1 font-12"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

            {{-- Branch Locations --}}
            <div class="mt-5 pt-3">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark mb-1" style="font-size: 22px;">Our Clinic Locations</h3>
                    <p class="text-muted font-14 mb-0">Visit our Delhi-NCR centres for in-person doctor consultation.</p>
                </div>

                <div class="row g-3">
                    {{-- Paschim Vihar --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="branch-box-card">
                            <h5 class="fw-bold mb-2 font-16" style="color: #064E3B;">Paschim Vihar</h5>
                            <p class="font-14 mb-2">
                                <a href="tel:+919212395788" class="text-decoration-none fw-bold" style="color: #087A45;">
                                    <i class="fa-solid fa-phone me-1 font-12"></i> +91-9212395788
                                </a>
                            </p>
                            <p class="font-13 mb-3" style="color: #374151; line-height: 1.6;">
                                A-8 Shubham Enclave, Opp. Radisson Blu Hotel, Outer Ring Road, Paschim Vihar, Delhi 110063
                            </p>
                            <div class="branch-hours-tag">
                                <strong style="color: #087A45;">Hours:</strong> Mon - Sun (11:00 AM - 8:00 PM)
                            </div>
                        </div>
                    </div>

                    {{-- Rohini --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="branch-box-card">
                            <h5 class="fw-bold mb-2 font-16" style="color: #064E3B;">Rohini</h5>
                            <p class="font-14 mb-2">
                                <a href="tel:+919870365644" class="text-decoration-none fw-bold" style="color: #087A45;">
                                    <i class="fa-solid fa-phone me-1 font-12"></i> +91-9870365644
                                </a>
                            </p>
                            <p class="font-13 mb-3" style="color: #374151; line-height: 1.6;">
                                A1/30, 1st Floor, Sec-15, Near Junior Sachdeva Public School, Rohini West Metro Station, Delhi 110085
                            </p>
                            <div class="branch-hours-tag">
                                <strong style="color: #087A45;">Hours:</strong> Mon - Sun (10:00 AM - 8:00 PM)
                            </div>
                        </div>
                    </div>

                    {{-- Indirapuram --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="branch-box-card">
                            <h5 class="fw-bold mb-2 font-16" style="color: #064E3B;">Indirapuram</h5>
                            <p class="font-14 mb-2">
                                <a href="tel:+919910881571" class="text-decoration-none fw-bold" style="color: #087A45;">
                                    <i class="fa-solid fa-phone me-1 font-12"></i> +91-9910881571
                                </a>
                            </p>
                            <p class="font-13 mb-3" style="color: #374151; line-height: 1.6;">
                                A-203, Rajhans Plaza, Opp. Aditya Mall, Indirapuram, Ghaziabad - 201014
                            </p>
                            <div class="branch-hours-tag">
                                <strong style="color: #087A45;">Hours:</strong> Sat (7:00 PM - 8:30 PM)
                            </div>
                        </div>
                    </div>

                    {{-- Tilak Nagar --}}
                    <div class="col-lg-3 col-md-6">
                        <div class="branch-box-card">
                            <h5 class="fw-bold mb-2 font-16" style="color: #064E3B;">Tilak Nagar</h5>
                            <p class="font-14 mb-2">
                                <a href="tel:+917042452308" class="text-decoration-none fw-bold" style="color: #087A45;">
                                    <i class="fa-solid fa-phone me-1 font-12"></i> +91-7042452308
                                </a>
                            </p>
                            <p class="font-13 mb-3" style="color: #374151; line-height: 1.6;">
                                B-14, F/F, WZ-6/7, Ganesh Nagar, Tilak Nagar, Delhi 110018
                            </p>
                            <div class="branch-hours-tag">
                                <strong style="color: #087A45;">Hours:</strong> Mon - Sun (8:00 AM - 8:00 PM)
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection
