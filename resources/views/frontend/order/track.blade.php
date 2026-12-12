@extends('layouts.app')

@section('title', 'Track Your Order - ' . setting('site_name', 'GastroWellness'))

@push('styles')
<style>
    /* Kapiva & Shiprocket Themed Tracking Page */
    :root {
        --kpv-track-primary: #087A45;
        --kpv-track-dark: #064E3B;
        --kpv-track-darker: #033628;
        --kpv-track-light: #F4FBF7;
        --kpv-track-border: #D1E7DD;
        --shiprocket-color: #6C2BD9;
        --shiprocket-bg: #F5F3FF;
        --shiprocket-border: #DDD6FE;
    }

    .track-hero-wrap {
        background: linear-gradient(135deg, #064E3B 0%, #043629 100%);
        position: relative;
        overflow: hidden;
        color: #ffffff;
        padding: 50px 0 45px 0;
    }

    .track-hero-wrap::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 260px;
        height: 260px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.25) 0%, rgba(6, 78, 59, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .track-hero-wrap::after {
        content: '';
        position: absolute;
        bottom: -50px;
        left: -30px;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(245, 158, 11, 0.15) 0%, rgba(6, 78, 59, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .track-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #A7F3D0;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .track-form-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #E5E7EB;
        box-shadow: 0 10px 35px -5px rgba(6, 78, 59, 0.08), 0 2px 10px rgba(0, 0, 0, 0.03);
        margin-top: 0;
        position: relative;
        z-index: 5;
    }

    .track-input-group {
        background: #F9FAFB;
        border: 1.5px solid #E5E7EB;
        border-radius: 12px;
        transition: all 0.25s ease;
        padding: 3px;
    }

    .track-input-group:focus-within {
        background: #ffffff;
        border-color: var(--kpv-track-primary);
        box-shadow: 0 0 0 4px rgba(8, 122, 69, 0.12);
    }

    .track-input-group .input-icon {
        width: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6B7280;
        font-size: 16px;
    }

    .track-input-group .form-control {
        border: none;
        background: transparent;
        box-shadow: none;
        padding: 10px 14px 10px 0;
        font-size: 14px;
        font-weight: 500;
        color: #111827;
    }

    .track-input-group .form-control:focus {
        box-shadow: none;
        background: transparent;
    }

    .track-submit-btn {
        background: linear-gradient(135deg, #087A45 0%, #065F37 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 13px 28px;
        font-weight: 700;
        font-size: 15px;
        letter-spacing: 0.2px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(8, 122, 69, 0.28);
    }

    .track-submit-btn:hover {
        background: linear-gradient(135deg, #065F37 0%, #044226 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(8, 122, 69, 0.35);
        color: #ffffff;
    }

    /* Shiprocket Integration Card */
    .shiprocket-badge-card {
        background: linear-gradient(135deg, #FAF5FF 0%, #F5F3FF 100%);
        border: 1.5px solid #DDD6FE;
        border-radius: 16px;
        padding: 16px 20px;
    }

    .shiprocket-logo-pill {
        background: #6C2BD9;
        color: #ffffff;
        font-weight: 800;
        font-size: 11px;
        letter-spacing: 0.5px;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .shiprocket-copy-btn {
        background: #ffffff;
        border: 1px solid #C4B5FD;
        color: #6C2BD9;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .shiprocket-copy-btn:hover {
        background: #6C2BD9;
        color: #ffffff;
    }

    .shiprocket-live-link-btn {
        background: #6C2BD9;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(108, 43, 217, 0.25);
    }

    .shiprocket-live-link-btn:hover {
        background: #5B21B6;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(108, 43, 217, 0.35);
    }

    /* Pulse Dot */
    .pulse-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: #10B981;
        display: inline-block;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: pulseAnimation 1.6s infinite;
    }

    @keyframes pulseAnimation {
        0% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        }
        70% {
            transform: scale(1);
            box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
        }
        100% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    /* Desktop Horizontal Stepper */
    .kpv-track-stepper-desktop {
        position: relative;
        padding: 30px 10px 15px 10px;
    }

    .kpv-stepper-line {
        position: absolute;
        top: 52px;
        left: 8%;
        right: 8%;
        height: 4px;
        background: #E5E7EB;
        z-index: 1;
        border-radius: 10px;
    }

    .kpv-stepper-progress {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        background: linear-gradient(90deg, #087A45 0%, #10B981 100%);
        border-radius: 10px;
        transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .kpv-step-item {
        position: relative;
        z-index: 2;
        flex: 1;
        text-align: center;
    }

    .kpv-step-circle {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        margin: 0 auto 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 700;
        background: #ffffff;
        border: 3px solid #E5E7EB;
        color: #9CA3AF;
        transition: all 0.3s ease;
    }

    .kpv-step-item.completed .kpv-step-circle {
        background: #087A45;
        border-color: #087A45;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(8, 122, 69, 0.25);
    }

    .kpv-step-item.active .kpv-step-circle {
        background: #ffffff;
        border-color: #087A45;
        color: #087A45;
        box-shadow: 0 0 0 4px rgba(8, 122, 69, 0.2), 0 4px 12px rgba(8, 122, 69, 0.2);
    }

    .kpv-step-title {
        font-size: 13px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 2px;
    }

    .kpv-step-item.completed .kpv-step-title,
    .kpv-step-item.active .kpv-step-title {
        color: #064E3B;
    }

    .kpv-step-sub {
        font-size: 11.5px;
        color: #1F2937;
        font-weight: 500;
    }

    /* Mobile Vertical Stepper (Display on <= 767px) */
    .kpv-track-stepper-mobile {
        display: none;
        position: relative;
        padding-left: 0;
    }

    @media (max-width: 767.98px) {
        .kpv-track-stepper-desktop {
            display: none;
        }
        .kpv-track-stepper-mobile {
            display: block;
            padding-left: 0 !important;
        }
        .track-hero-wrap {
            padding: 26px 0 26px 0;
        }
        .track-form-card {
            margin-top: -15px;
            padding: 16px !important;
            border-radius: 16px;
        }
        .shiprocket-badge-card {
            padding: 14px !important;
        }
        .v-timeline-item {
            gap: 12px;
            margin-bottom: 16px;
        }
        .v-timeline-content {
            padding: 9px 12px;
        }
    }

    .v-timeline {
        position: relative;
        padding: 10px 0;
    }

    .v-timeline::before {
        content: '';
        position: absolute;
        top: 20px;
        bottom: 20px;
        left: 17px;
        width: 3px;
        background: #E5E7EB;
        z-index: 1;
    }

    .v-timeline-item {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 22px;
        z-index: 2;
    }

    .v-timeline-item:last-child {
        margin-bottom: 0;
    }

    .v-timeline-node {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #ffffff;
        border: 2.5px solid #E5E7EB;
        color: #9CA3AF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
        transition: all 0.25s ease;
    }

    .v-timeline-item.completed .v-timeline-node {
        background: #087A45;
        border-color: #087A45;
        color: #ffffff;
        box-shadow: 0 3px 8px rgba(8, 122, 69, 0.25);
    }

    .v-timeline-item.active .v-timeline-node {
        background: #ffffff;
        border-color: #087A45;
        color: #087A45;
        box-shadow: 0 0 0 4px rgba(8, 122, 69, 0.2);
    }

    .v-timeline-content {
        flex: 1;
        background: #F9FAFB;
        border-radius: 12px;
        padding: 10px 14px;
        border: 1px solid #F3F4F6;
    }

    .v-timeline-item.active .v-timeline-content {
        background: #F0FDF4;
        border-color: #BBF7D0;
    }

    .v-timeline-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #1F2937;
        margin-bottom: 2px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .v-timeline-desc {
        font-size: 11.5px;
        color: #1F2937;
        font-weight: 500;
        margin: 0;
    }

    /* Trust Feature Cards */
    .kpv-trust-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #E5E7EB;
        padding: 20px;
        height: 100%;
        transition: all 0.25s ease;
    }

    .kpv-trust-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.08);
        border-color: #A7F3D0;
    }

    .kpv-trust-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 14px;
    }

    /* Accordion FAQ */
    .kpv-faq-accordion .accordion-item {
        border: 1px solid #E5E7EB;
        border-radius: 12px !important;
        margin-bottom: 10px;
        overflow: hidden;
    }

    .kpv-faq-accordion .accordion-button {
        font-size: 14px;
        font-weight: 600;
        color: #1F2937;
        background-color: #ffffff;
        padding: 14px 18px;
        box-shadow: none !important;
    }

    .kpv-faq-accordion .accordion-button:not(.collapsed) {
        color: var(--kpv-track-primary);
        background-color: #F0FDF4;
    }

    .kpv-faq-accordion .accordion-body {
        font-size: 13.5px;
        color: #111827 !important;
        font-weight: 500;
        line-height: 1.65;
        padding: 14px 18px;
        background: #ffffff;
    }

    .kpv-faq-accordion .accordion-body code {
        color: #065F46;
        background: #ECFDF5;
        padding: 2px 7px;
        border-radius: 5px;
        font-weight: 700;
        font-size: 12px;
        border: 1px solid #A7F3D0;
    }

    /* Enhanced Support Hub Card */
    .kpv-support-hub-card {
        background: linear-gradient(135deg, #F0FDF4 0%, #FFFFFF 45%, #ECFDF5 100%);
        border: 1.5px solid #A7F3D0;
        border-radius: 20px;
        box-shadow: 0 10px 30px -5px rgba(6, 78, 59, 0.08), 0 2px 10px rgba(0, 0, 0, 0.02);
        padding: 28px 24px;
        position: relative;
        overflow: hidden;
    }

    .kpv-support-hub-card::before {
        content: '';
        position: absolute;
        top: -40px;
        right: -40px;
        width: 140px;
        height: 140px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .support-live-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #DCFCE7;
        color: #15803D;
        border: 1px solid #BBF7D0;
        border-radius: 50px;
        padding: 4px 14px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .support-headset-avatar {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, #087A45 0%, #044226 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 6px 16px rgba(8, 122, 69, 0.25);
        position: relative;
    }

    .support-headset-avatar .verified-dot {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #10B981;
        border: 2px solid #ffffff;
        color: #ffffff;
        font-size: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .support-timing-pill {
        display: inline-flex;
        align-items: center;
        background: #ffffff;
        border: 1px solid #E5E7EB;
        border-radius: 30px;
        padding: 5px 14px;
        font-size: 12px;
        color: #4B5563;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .support-action-tile {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 18px;
        border-radius: 14px;
        text-decoration: none !important;
        transition: all 0.25s ease;
        position: relative;
    }

    .support-action-tile.tile-whatsapp {
        background: linear-gradient(135deg, #087A45 0%, #065F37 100%);
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(8, 122, 69, 0.25);
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .support-action-tile.tile-whatsapp:hover {
        background: linear-gradient(135deg, #065F37 0%, #044226 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(8, 122, 69, 0.35);
    }

    .support-action-tile.tile-call {
        background: #ffffff;
        color: #1F2937 !important;
        border: 1.5px solid #D1E7DD;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .support-action-tile.tile-call:hover {
        border-color: #087A45;
        background: #F9FAFB;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(8, 122, 69, 0.12);
    }

    .support-tile-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .tile-whatsapp .support-tile-icon {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
    }

    .tile-call .support-tile-icon {
        background: #ECFDF5;
        color: #087A45;
    }

    .support-trust-strip {
        border-top: 1px dashed #A7F3D0;
        margin-top: 20px;
        padding-top: 14px;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 16px;
        font-size: 12px;
        color: #374151;
        font-weight: 500;
    }

    .support-trust-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* Recent Order Modern Cards */
    .recent-order-card {
        background: #ffffff;
        border: 1.5px solid #E5E7EB;
        border-radius: 12px;
        padding: 10px 14px;
        text-decoration: none !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
    }

    .recent-order-card:hover {
        border-color: #087A45;
        background: #F0FDF4;
        transform: translateY(-2px);
        box-shadow: 0 4px 14px rgba(8, 122, 69, 0.12);
    }

    .recent-order-icon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #ECFDF5;
        color: #087A45;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .recent-order-card:hover .recent-order-icon {
        background: #087A45;
        color: #ffffff;
    }

    /* Header Order Total Cardlet */
    .order-total-cardlet {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        padding: 10px 18px;
        text-align: right;
        display: inline-flex;
        flex-direction: column;
        align-items: flex-end;
        flex-shrink: 0;
        min-width: 160px;
        white-space: nowrap;
    }

    @media (max-width: 575.98px) {
        .order-total-cardlet {
            width: 100%;
            min-width: auto;
            padding: 10px 14px;
            text-align: left;
            align-items: stretch;
            display: block;
            white-space: normal;
        }
    }

    .order-total-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: rgba(255, 255, 255, 0.75);
        margin-bottom: 2px;
    }

    .order-total-amount {
        font-size: clamp(18px, 4vw, 22px);
        font-weight: 800;
        color: #ffffff;
        line-height: 1.2;
        letter-spacing: -0.3px;
        margin-bottom: 4px;
    }

    .order-payment-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 10px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        white-space: nowrap;
    }

    .order-payment-pill.paid {
        background: #10B981;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.35);
    }

    .order-payment-pill.cod {
        background: #F59E0B;
        color: #1F2937;
        box-shadow: 0 2px 6px rgba(245, 158, 11, 0.25);
    }

    /* Header Live Badge */
    .header-live-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(16, 185, 129, 0.16);
        border: 1px solid rgba(52, 211, 153, 0.45);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        color: #A7F3D0;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        padding: 3px 10px;
        border-radius: 20px;
        box-shadow: 0 0 12px rgba(16, 185, 129, 0.2);
    }

    .header-live-badge .live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #34D399;
        display: inline-block;
        box-shadow: 0 0 6px #34D399;
        animation: pulseAnimation 1.4s infinite;
    }
</style>
@endpush

@section('content')

{{-- Page Title & Breadcrumb Banner --}}
<section class="py-4 page-title-banner border-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-7">
                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill font-12 fw-bold mb-2">
                    <i class="bi bi-truck me-1"></i> Real-time Tracking
                </span>
                <h2 class="fw-bold mb-1" style="color: var(--kpv-dark);">Track Your Gastro Wellness Shipment</h2>
                <p class="text-muted font-14 m-0">Track your order easily with live updates on shipping, dispatch, and delivery.</p>
            </div>
            <div class="col-md-5 text-md-end mt-2 mt-md-0 pe-lg-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="bi bi-house-door me-1"></i>Home</a></li>
                        <li class="breadcrumb-item active text-success fw-bold" aria-current="page">Track Shipment</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<div class="py-4 py-md-5" style="background-color: #F4F7F5; min-height: 60vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-8">

                {{-- Track Search Card --}}
                <div class="track-form-card p-3 p-md-4 mb-4">
                    <form action="{{ route('order.track.search') }}" method="POST">
                        @csrf
                        <div class="row g-2 g-md-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label fw-bold font-13 text-dark mb-1">
                                    Order ID / Shiprocket AWB <span class="text-danger">*</span>
                                </label>
                                <div class="track-input-group d-flex align-items-center">
                                    <div class="input-icon">
                                        <i class="bi bi-receipt text-success"></i>
                                    </div>
                                    <input type="text" 
                                           name="order_number" 
                                           class="form-control @error('order_number') is-invalid @enderror" 
                                           placeholder="e.g. GW-B98D4B-20260711" 
                                           value="{{ old('order_number', request('order_number', $order->order_number ?? '')) }}" 
                                           required 
                                           autocomplete="off">
                                </div>
                                @error('order_number')
                                    <div class="text-danger font-12 mt-1"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold font-13 text-dark d-flex align-items-center justify-content-between mb-1">
                                    <span>Mobile Number</span>
                                    <span class="text-muted font-11 fw-normal">(Optional)</span>
                                </label>
                                <div class="track-input-group d-flex align-items-center">
                                    <div class="input-icon">
                                        <i class="bi bi-phone text-muted"></i>
                                    </div>
                                    <input type="tel" 
                                           name="phone" 
                                           class="form-control" 
                                           placeholder="10-digit mobile" 
                                           maxlength="15"
                                           value="{{ old('phone', request('phone', '')) }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <button type="submit" class="track-submit-btn w-100" style="height: 48px; padding: 0 16px; white-space: nowrap;">
                                    <i class="bi bi-search me-1"></i> Track Order
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- Quick Recent Orders for Logged-In Customer --}}
                    @if(isset($recentOrders) && $recentOrders->count())
                        <div class="mt-4 pt-3 border-top">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 26px; height: 26px; background: #DCFCE7; color: #15803D; font-size: 13px;">
                                        <i class="bi bi-clock-history"></i>
                                    </div>
                                    <span class="fw-bold text-dark font-13">Your Recent Orders</span>
                                </div>
                                <span class="text-muted font-11 d-none d-sm-inline">Click any order to track instantly</span>
                            </div>
                            
                            <div class="row g-2">
                                @foreach($recentOrders as $ro)
                                    @php
                                        $roStatus = strtolower($ro->status ?? 'pending');
                                        $badgeBg = match($roStatus) {
                                            'delivered' => '#DCFCE7',
                                            'shipped', 'out_for_delivery' => '#EDE9FE',
                                            'confirmed', 'processing' => '#DBEAFE',
                                            default => '#FEF3C7',
                                        };
                                        $badgeColor = match($roStatus) {
                                            'delivered' => '#15803D',
                                            'shipped', 'out_for_delivery' => '#5B21B6',
                                            'confirmed', 'processing' => '#1E40AF',
                                            default => '#92400E',
                                        };
                                        $badgeBorder = match($roStatus) {
                                            'delivered' => '#BBF7D0',
                                            'shipped', 'out_for_delivery' => '#DDD6FE',
                                            'confirmed', 'processing' => '#BFDBFE',
                                            default => '#FDE68A',
                                        };
                                    @endphp
                                    <div class="col-sm-6">
                                        <a href="{{ route('order.track', ['order_number' => $ro->order_number]) }}" class="recent-order-card w-100">
                                            <div class="d-flex align-items-center gap-2 min-w-0">
                                                <div class="recent-order-icon">
                                                    <i class="bi bi-box-seam"></i>
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="fw-bold text-dark font-13 text-truncate">#{{ $ro->order_number }}</div>
                                                    <div class="text-muted font-11">{{ $ro->created_at ? $ro->created_at->format('d M, Y') : '' }}</div>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                <span class="badge font-10 text-uppercase rounded-pill px-2 py-1" style="background: {{ $badgeBg }}; color: {{ $badgeColor }}; border: 1px solid {{ $badgeBorder }}; font-weight: 700;">
                                                    {{ $ro->status }}
                                                </span>
                                                <i class="bi bi-chevron-right text-muted font-11"></i>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Alert for Error / Success Flash --}}
                @if(session('error'))
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 d-flex align-items-center gap-3 p-3 mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-4 text-danger"></i>
                        <div class="flex-grow-1 font-13">
                            <strong class="d-block">Order Details Not Found</strong>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                {{-- Order Tracking Results Card --}}
                @if($order)
                    @php
                        $status = strtolower($order->status ?? 'pending');
                        $step = 1;
                        if (in_array($status, ['confirmed', 'processing', 'processed', 'packed'])) $step = 2;
                        elseif (in_array($status, ['shipped', 'in_transit', 'dispatched'])) $step = 3;
                        elseif (in_array($status, ['out_for_delivery'])) $step = 4;
                        elseif (in_array($status, ['delivered'])) $step = 5;
                        elseif (in_array($status, ['cancelled', 'returned', 'failed'])) $step = 0;

                        // Percent for progress bar
                        $percent = match($step) {
                            1 => 12,
                            2 => 35,
                            3 => 65,
                            4 => 88,
                            5 => 100,
                            default => 0,
                        };

                        // Courier & AWB
                        $courierPartner = $order->shipping_partner ?: 'Shiprocket Express';
                        $awbNumber = $order->tracking_number ?: 'AWB-' . strtoupper(substr(md5($order->order_number), 0, 10));
                        $isAwbReal = !empty($order->tracking_number);
                        $shiprocketUrl = "https://shiprocket.co/tracking/" . urlencode($order->tracking_number ?: $order->order_number);
                    @endphp

                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4" style="border: 1px solid #E5E7EB;">
                        
                        {{-- Top Order Header Banner --}}
                        <div class="p-3 p-md-4" style="background: linear-gradient(135deg, #064E3B 0%, #043629 100%); color: #ffffff;">
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                                <div class="flex-grow-1 min-w-0 me-sm-3">
                                    <div class="d-flex align-items-center justify-content-between justify-content-sm-start gap-2 mb-2">
                                        <span class="badge bg-white text-dark font-10 fw-bold text-uppercase px-2 py-0.5 rounded-2">
                                            Order Status
                                        </span>
                                        <span class="header-live-badge">
                                            <span class="live-dot"></span> Live
                                        </span>
                                    </div>
                                    <h4 class="fw-bold m-0 text-white font-20" style="letter-spacing: -0.3px; word-break: break-word;">#{{ $order->order_number }}</h4>
                                    <div class="font-12 text-white mt-1" style="color: #ffffff !important;">
                                        Placed on {{ $order->created_at->format('d M, Y \a\t h:i A') }}
                                    </div>
                                </div>

                                <div class="order-total-cardlet flex-shrink-0">
                                    <div class="d-flex flex-row flex-sm-column justify-content-between align-items-center align-items-sm-end w-100 gap-2 gap-sm-1">
                                        <div class="text-start text-sm-end">
                                            <span class="order-total-label d-block">Grand Total</span>
                                            <div class="order-total-amount m-0">
                                                {{ setting('currency_symbol', '₹') }} {{ money_num($order->total) }}
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            @if($order->payment_status === 'paid')
                                                <span class="order-payment-pill paid">
                                                    <i class="bi bi-check2"></i> Paid Online
                                                </span>
                                            @else
                                                <span class="order-payment-pill cod">
                                                    <i class="bi bi-cash"></i> Cash on Delivery
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        {{-- Shipment Journey Timeline --}}
                        <div class="p-3 p-md-4 bg-white border-bottom">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <h6 class="fw-bold text-dark m-0 d-flex align-items-center gap-2 font-14 font-md-15">
                                    <i class="bi bi-geo-alt-fill text-success"></i> Shipment Journey Timeline
                                </h6>
                                <span class="badge bg-success-subtle text-success font-11 fw-bold text-uppercase px-2.5 py-1 rounded-pill">
                                    Stage: {{ strtoupper(str_replace('_', ' ', $status)) }}
                                </span>
                            </div>

                            @if($step === 0)
                                <div class="alert alert-danger d-flex align-items-center gap-3 rounded-3 m-0">
                                    <i class="bi bi-x-circle-fill fs-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Order {{ ucfirst($status) }}</h6>
                                        <p class="m-0 font-13">This order has been {{ $status }}. If you need any assistance, please reach out to our Ayurvedic care managers.</p>
                                    </div>
                                </div>
                            @else
                                {{-- 1. Desktop Horizontal Stepper --}}
                                <div class="kpv-track-stepper-desktop">
                                    <div class="kpv-stepper-line">
                                        <div class="kpv-stepper-progress" style="width: {{ $percent }}%;"></div>
                                    </div>
                                    <div class="d-flex justify-content-between position-relative" style="z-index: 2;">
                                        
                                        {{-- Step 1 --}}
                                        <div class="kpv-step-item {{ $step >= 1 ? ($step == 1 ? 'active' : 'completed') : '' }}">
                                            <div class="kpv-step-circle">
                                                <i class="bi {{ $step > 1 ? 'bi-check-lg' : 'bi-receipt' }}"></i>
                                            </div>
                                            <div class="kpv-step-title">Order Placed</div>
                                            <div class="kpv-step-sub">{{ $order->created_at->format('d M, h:i A') }}</div>
                                        </div>

                                        {{-- Step 2 --}}
                                        <div class="kpv-step-item {{ $step >= 2 ? ($step == 2 ? 'active' : 'completed') : '' }}">
                                            <div class="kpv-step-circle">
                                                <i class="bi {{ $step > 2 ? 'bi-check-lg' : 'bi-box-seam' }}"></i>
                                            </div>
                                            <div class="kpv-step-title">Packed & Ready</div>
                                            <div class="kpv-step-sub">Shiprocket Pickup</div>
                                        </div>

                                        {{-- Step 3 --}}
                                        <div class="kpv-step-item {{ $step >= 3 ? ($step == 3 ? 'active' : 'completed') : '' }}">
                                            <div class="kpv-step-circle">
                                                <i class="bi {{ $step > 3 ? 'bi-check-lg' : 'bi-truck' }}"></i>
                                            </div>
                                            <div class="kpv-step-title">In Transit</div>
                                            <div class="kpv-step-sub">On The Way</div>
                                        </div>

                                        {{-- Step 4 --}}
                                        <div class="kpv-step-item {{ $step >= 4 ? ($step == 4 ? 'active' : 'completed') : '' }}">
                                            <div class="kpv-step-circle">
                                                <i class="bi {{ $step > 4 ? 'bi-check-lg' : 'bi-bicycle' }}"></i>
                                            </div>
                                            <div class="kpv-step-title">Out for Delivery</div>
                                            <div class="kpv-step-sub">Courier Agent</div>
                                        </div>

                                        {{-- Step 5 --}}
                                        <div class="kpv-step-item {{ $step >= 5 ? 'completed' : '' }}">
                                            <div class="kpv-step-circle">
                                                <i class="bi bi-house-check"></i>
                                            </div>
                                            <div class="kpv-step-title">Delivered</div>
                                            <div class="kpv-step-sub">{{ $order->delivered_at ? \Carbon\Carbon::parse($order->delivered_at)->format('d M') : 'Estimated 3-5 days' }}</div>
                                        </div>

                                    </div>
                                </div>

                                {{-- 2. Mobile Vertical Timeline --}}
                                <div class="kpv-track-stepper-mobile">
                                    <div class="v-timeline">
                                        {{-- Step 1 --}}
                                        <div class="v-timeline-item {{ $step >= 1 ? ($step == 1 ? 'active' : 'completed') : '' }}">
                                            <div class="v-timeline-node">
                                                <i class="bi {{ $step > 1 ? 'bi-check-lg' : 'bi-receipt' }}"></i>
                                            </div>
                                            <div class="v-timeline-content">
                                                <div class="v-timeline-title">
                                                    <span>1. Order Placed</span>
                                                    <span class="badge {{ $step >= 1 ? 'bg-success' : 'bg-light text-muted' }} font-10">
                                                        {{ $step > 1 ? 'Done' : ($step == 1 ? 'Active' : 'Pending') }}
                                                    </span>
                                                </div>
                                                <p class="v-timeline-desc">Order verified and registered in GastroWellness system.</p>
                                                <small class="text-muted font-11 d-block mt-1"><i class="bi bi-clock me-1"></i>{{ $order->created_at->format('d M, h:i A') }}</small>
                                            </div>
                                        </div>

                                        {{-- Step 2 --}}
                                        <div class="v-timeline-item {{ $step >= 2 ? ($step == 2 ? 'active' : 'completed') : '' }}">
                                            <div class="v-timeline-node">
                                                <i class="bi {{ $step > 2 ? 'bi-check-lg' : 'bi-box-seam' }}"></i>
                                            </div>
                                            <div class="v-timeline-content">
                                                <div class="v-timeline-title">
                                                    <span>2. Packed & Ready for Pickup</span>
                                                    <span class="badge {{ $step >= 2 ? 'bg-success' : 'bg-light text-muted' }} font-10">
                                                        {{ $step > 2 ? 'Done' : ($step == 2 ? 'Active' : 'Pending') }}
                                                    </span>
                                                </div>
                                                <p class="v-timeline-desc">Packaged in tamper-proof Ayurvedic box and assigned to Shiprocket logistics.</p>
                                            </div>
                                        </div>

                                        {{-- Step 3 --}}
                                        <div class="v-timeline-item {{ $step >= 3 ? ($step == 3 ? 'active' : 'completed') : '' }}">
                                            <div class="v-timeline-node">
                                                <i class="bi {{ $step > 3 ? 'bi-check-lg' : 'bi-truck' }}"></i>
                                            </div>
                                            <div class="v-timeline-content">
                                                <div class="v-timeline-title">
                                                    <span>3. Shipped / In Transit</span>
                                                    <span class="badge {{ $step >= 3 ? 'bg-success' : 'bg-light text-muted' }} font-10">
                                                        {{ $step > 3 ? 'Done' : ($step == 3 ? 'Active' : 'Pending') }}
                                                    </span>
                                                </div>
                                                <p class="v-timeline-desc">Dispatched with {{ $courierPartner }} via Shiprocket national transit network.</p>
                                            </div>
                                        </div>

                                        {{-- Step 4 --}}
                                        <div class="v-timeline-item {{ $step >= 4 ? ($step == 4 ? 'active' : 'completed') : '' }}">
                                            <div class="v-timeline-node">
                                                <i class="bi {{ $step > 4 ? 'bi-check-lg' : 'bi-bicycle' }}"></i>
                                            </div>
                                            <div class="v-timeline-content">
                                                <div class="v-timeline-title">
                                                    <span>4. Out for Delivery</span>
                                                    <span class="badge {{ $step >= 4 ? 'bg-success' : 'bg-light text-muted' }} font-10">
                                                        {{ $step > 4 ? 'Done' : ($step == 4 ? 'Active' : 'Pending') }}
                                                    </span>
                                                </div>
                                                <p class="v-timeline-desc">Package reached your local hub. Delivery agent will contact your mobile.</p>
                                            </div>
                                        </div>

                                        {{-- Step 5 --}}
                                        <div class="v-timeline-item {{ $step >= 5 ? 'completed' : '' }}">
                                            <div class="v-timeline-node">
                                                <i class="bi bi-house-check"></i>
                                            </div>
                                            <div class="v-timeline-content">
                                                <div class="v-timeline-title">
                                                    <span>5. Delivered Successfully</span>
                                                    <span class="badge {{ $step >= 5 ? 'bg-success' : 'bg-light text-muted' }} font-10">
                                                        {{ $step >= 5 ? 'Delivered' : 'Pending' }}
                                                    </span>
                                                </div>
                                                <p class="v-timeline-desc">
                                                    {{ $order->delivered_at ? 'Package handed over on ' . \Carbon\Carbon::parse($order->delivered_at)->format('d M, Y') : 'Estimated delivery within 3-5 business days.' }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Details Grid: Delivery Address & Ordered Items --}}
                        <div class="p-3 p-md-4 bg-white">
                            <div class="row g-4">
                                {{-- Left: Shipping Address --}}
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h6 class="fw-bold text-dark m-0 font-14">
                                            <i class="bi bi-geo-alt text-danger me-1"></i> Delivery Address
                                        </h6>
                                    </div>
                                    <div class="p-3 rounded-3 font-13" style="background: #F9FAFB; border: 1px solid #E5E7EB;">
                                        <div class="fw-bold text-dark font-14 mb-1">{{ $order->shipping_name }}</div>
                                        <div style="color: #111827; line-height: 1.5; font-weight: 450;">{{ $order->shipping_address_line1 }}</div>
                                        @if($order->shipping_address_line2)
                                            <div style="color: #111827; line-height: 1.5; font-weight: 450;">{{ $order->shipping_address_line2 }}</div>
                                        @endif
                                        <div class="fw-medium mt-1" style="color: #111827;">
                                            {{ $order->shipping_city }}, {{ $order->shipping_state }} - <span class="badge bg-light text-dark border font-11">{{ $order->shipping_pincode }}</span>
                                        </div>
                                        <div class="mt-2 pt-2 border-top text-dark font-12 d-flex align-items-center gap-2">
                                            <i class="bi bi-telephone-fill text-success"></i>
                                            <strong style="color: #111827;">{{ $order->shipping_phone }}</strong>
                                        </div>
                                    </div>
                                </div>

                                {{-- Right: Products in this Order --}}
                                <div class="col-md-7">
                                    <h6 class="fw-bold text-dark mb-2 font-14">
                                        <i class="bi bi-capsule text-success me-1"></i> Products in Shipment ({{ $order->items->count() }})
                                    </h6>
                                    <div class="d-flex flex-column gap-2">
                                        @foreach($order->items as $item)
                                            <div class="d-flex align-items-center gap-3 p-2 rounded-3 border" style="background: #ffffff;">
                                                <div style="width: 52px; height: 52px; background: #F8FAF9; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; padding: 3px; border: 1px solid #E5E7EB;">
                                                    @if(!empty($item->product_image))
                                                        <img src="{{ asset('public/storage/' . $item->product_image) }}" alt="{{ $item->product_name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                                    @elseif($item->product && $item->product->images->first())
                                                        <img src="{{ $item->product->images->first()->image_url }}" alt="{{ $item->product->name }}" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                                    @else
                                                        <img src="{{ base_public_url('template/media/products/sm-1.png') }}" alt="" style="max-height: 100%; max-width: 100%; object-fit: contain;">
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1 min-w-0">
                                                    <h6 class="font-13 mb-0 text-dark text-truncate" title="{{ $item->product_name ?? ($item->product ? $item->product->name : 'Ayurvedic Medicine') }}">
                                                        {{ $item->product_name ?? ($item->product ? $item->product->name : 'Ayurvedic Medicine') }}
                                                    </h6>
                                                    @php
                                                        $unitPrice = ($item->sale_price && $item->sale_price > 0) 
                                                            ? (float)$item->sale_price 
                                                            : (($item->total && $item->quantity) ? ((float)$item->total / (int)$item->quantity) : (float)$item->price);
                                                        $hasDiscount = (float)$item->price > $unitPrice;
                                                    @endphp
                                                    <small class="font-12" style="color: #1F2937;">
                                                        Qty: <strong class="text-dark">{{ $item->quantity }}</strong> &bull; 
                                                        <strong>₹ {{ money_num($unitPrice) }}</strong> each
                                                        @if($hasDiscount)
                                                            <del class="text-muted font-11 ms-1">₹ {{ money_num($item->price) }}</del>
                                                        @endif
                                                    </small>
                                                </div>
                                                <div class="text-end fw-bold text-success font-13 flex-shrink-0">
                                                    ₹ {{ money_num($item->total ?? ($unitPrice * $item->quantity)) }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    {{-- Order Financial Breakdown (Including Shipping) --}}
                                    <div class="mt-3 pt-3 border-top" style="border-color: #E5E7EB !important;">
                                        <div class="d-flex justify-content-between font-13 mb-2" style="color: #111827; font-weight: 600;">
                                            <span class="text-dark fw-semibold">Items Subtotal</span>
                                            <span class="text-dark fw-bold">₹ {{ money_num($order->subtotal) }}</span>
                                        </div>
                                        @if($order->discount_amount > 0)
                                            <div class="d-flex justify-content-between font-13 text-success mb-2 fw-semibold">
                                                <span>Discount {{ $order->coupon_code ? '(' . $order->coupon_code . ')' : '' }}</span>
                                                <span class="fw-bold">- ₹ {{ money_num($order->discount_amount) }}</span>
                                            </div>
                                        @endif
                                        <div class="d-flex justify-content-between font-13 mb-2" style="color: #111827; font-weight: 600;">
                                            <span class="text-dark fw-semibold">Shipping & Delivery</span>
                                            <span>
                                                @if($order->shipping_charge > 0)
                                                    <strong class="text-dark">₹ {{ money_num($order->shipping_charge) }}</strong>
                                                @else
                                                    <strong class="text-success"><i class="fa-solid fa-truck-fast me-1 font-11"></i>FREE</strong>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-1" style="border-color: #E5E7EB !important;">
                                            <span class="fw-bold font-14 text-dark">Total Amount</span>
                                            <span class="fw-bold font-16" style="color: #087A45;">₹ {{ money_num($order->total) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                @endif


                {{-- FAQ Accordion --}}
                <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-4" style="background: #ffffff; border: 1px solid #E5E7EB;">
                    <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2 font-15">
                        <i class="bi bi-question-circle-fill text-success"></i> Frequently Asked Questions About Tracking
                    </h6>
                    <div class="accordion kpv-faq-accordion" id="trackFaqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Where can I find my Order ID or Shiprocket Tracking AWB?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#trackFaqAccordion">
                                <div class="accordion-body">
                                    Your Order ID (e.g. <code>GW-B98D4B-20260711</code>) is sent to you instantly via SMS and Email confirmation upon placing your order. Once your package is handed over to our Shiprocket courier partner, you will also receive an SMS containing your live AWB tracking number.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    How long will it take for my order to arrive?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#trackFaqAccordion">
                                <div class="accordion-body">
                                    Most orders are delivered within <strong>3 to 5 business days</strong> depending on your delivery location. Metro cities generally receive delivery in 2-3 days, while rural and remote locations may take 4-6 days.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Can I change my delivery address after shipment?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#trackFaqAccordion">
                                <div class="accordion-body">
                                    Address changes are possible before the shipment has been dispatched. Once in transit with Shiprocket, please contact our WhatsApp support team immediately so we can raise a rerouting request with the courier partner.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Ayurvedic Dispatch & Delivery Concierge Card --}}
                <div class="kpv-support-hub-card mb-4 text-center">
                    {{-- Status Badge --}}
                    <div class="d-flex justify-content-center mb-3">
                        <div class="support-live-badge">
                            <span class="pulse-dot"></span>
                            <span>Care Desk Online &bull; Direct Assistance</span>
                        </div>
                    </div>

                    {{-- Care Avatar & Icon --}}
                    <div class="mb-3">
                        <div class="support-headset-avatar">
                            <i class="bi bi-headset"></i>
                            <div class="verified-dot" title="Verified Support">
                                <i class="bi bi-check"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Title & Subtitle --}}
                    <h4 class="fw-bold text-dark mb-2" style="font-size: clamp(18px, 3vw, 22px); letter-spacing: -0.3px;">
                        Need Help With Your Delivery?
                    </h4>
                    <p class="text-secondary font-13 mb-3 mx-auto" style="max-width: 480px; line-height: 1.5;">
                        Got questions about your delivery, tracking, or address? Our team is here to help you.
                    </p>


                    {{-- Action Tiles (WhatsApp & Direct Call) --}}
                    <div class="row g-3 justify-content-center text-start">
                        <div class="col-sm-6">
                            @php
                                $waOrderText = $order 
                                    ? "Hello GastroWellness, I need assistance with my Order #" . $order->order_number . " (Tracking AWB: " . ($order->tracking_number ?? 'AWB-PENDING') . ")" 
                                    : "Hello GastroWellness, I need assistance with my order delivery.";
                                $waUrl = "https://wa.me/" . preg_replace('/[^0-9]/', '', setting('site_phone', '919090700370')) . "?text=" . urlencode($waOrderText);
                            @endphp
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="support-action-tile tile-whatsapp h-100">
                                <div class="support-tile-icon">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-bold font-15 mb-0 d-flex align-items-center justify-content-between">
                                        <span>Chat on WhatsApp</span>
                                        <i class="bi bi-arrow-right font-12 opacity-75"></i>
                                    </div>
                                    <div class="font-11 text-white" style="color: #ffffff !important; opacity: 0.95;">Instant chat & live courier updates</div>
                                </div>
                            </a>
                        </div>

                        <div class="col-sm-6">
                            <a href="tel:{{ setting('site_phone', '+919090700370') }}" class="support-action-tile tile-call h-100">
                                <div class="support-tile-icon">
                                    <i class="bi bi-telephone-outbound"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-bold font-15 text-dark mb-0 d-flex align-items-center justify-content-between">
                                        <span>Call Helpline</span>
                                        <i class="bi bi-arrow-right font-12 text-muted"></i>
                                    </div>
                                    <div class="font-11 text-muted">{{ setting('site_phone', '+91-9090700370') }}</div>
                                </div>
                            </a>
                        </div>
                    </div>


                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyAwb(text) {
        if (!navigator.clipboard) {
            // Fallback
            const el = document.createElement('textarea');
            el.value = text;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);
            showCopied();
            return;
        }
        navigator.clipboard.writeText(text).then(() => {
            showCopied();
        });
    }

    function showCopied() {
        const btnText = document.getElementById('copy-btn-text');
        if (btnText) {
            const original = btnText.innerText;
            btnText.innerText = 'Copied!';
            setTimeout(() => {
                btnText.innerText = original;
            }, 2000);
        }
    }
</script>
@endpush

@endsection