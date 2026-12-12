@extends('layouts.app')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description ?? '')

@push('styles')
<style>
    .kpv-policy-hero {
        background: linear-gradient(135deg, #F0F9F3 0%, #FFFFFF 100%);
        border-bottom: 1.5px solid #D1E7D8;
        padding: 34px 0;
    }
    .kpv-policy-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #EFF8F1;
        color: #064E3B;
        border: 1px solid #B8DFC7;
        font-size: 11.5px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 50px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }
    .kpv-policy-nav-card {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 4px 16px rgba(6, 78, 59, 0.04);
    }
    .kpv-policy-nav-title {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #64748B;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid #F1F5F9;
    }
    .kpv-policy-nav-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 12px;
        border-radius: 10px;
        font-size: 0.88rem;
        font-weight: 600;
        color: #1F2937;
        text-decoration: none;
        margin-bottom: 4px;
        transition: all 0.2s ease;
    }
    .kpv-policy-nav-link:hover {
        background: #F4FAF6;
        color: #087A45;
    }
    .kpv-policy-nav-link.active {
        background: #064E3B;
        color: #FFFFFF;
        box-shadow: 0 3px 10px rgba(6, 78, 59, 0.18);
    }
    .kpv-policy-doc-card {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 18px;
        padding: 38px 42px;
        box-shadow: 0 6px 24px rgba(6, 78, 59, 0.04);
    }
    .kpv-policy-content {
        color: #1F2937;
        font-size: 0.98rem;
        line-height: 1.85;
        word-break: break-word;
    }
    .kpv-policy-content h1,
    .kpv-policy-content h2 {
        color: #064E3B;
        font-weight: 800;
        font-size: 1.35rem;
        margin-top: 1.8rem;
        margin-bottom: 0.85rem;
        padding-bottom: 8px;
        border-bottom: 1.5px solid #E6F2EA;
        letter-spacing: -0.2px;
    }
    .kpv-policy-content h1:first-child,
    .kpv-policy-content h2:first-child {
        margin-top: 0;
    }
    .kpv-policy-content h3,
    .kpv-policy-content h4 {
        color: #0F3321;
        font-weight: 700;
        font-size: 1.1rem;
        margin-top: 1.4rem;
        margin-bottom: 0.65rem;
    }
    .kpv-policy-content p {
        margin-bottom: 1.15rem;
        color: #374151;
    }
    .kpv-policy-content ul,
    .kpv-policy-content ol {
        margin-bottom: 1.25rem;
        padding-left: 1.5rem;
        color: #374151;
    }
    .kpv-policy-content li {
        margin-bottom: 0.5rem;
    }
    .kpv-policy-content li::marker {
        color: #087A45;
        font-weight: 700;
    }
    .kpv-policy-content strong,
    .kpv-policy-content b {
        color: #111827;
        font-weight: 700;
    }
    .kpv-policy-content a {
        color: #087A45;
        font-weight: 600;
        text-decoration: underline;
    }
    .kpv-policy-content blockquote {
        background: #EFF8F1;
        border-left: 4px solid #087A45;
        padding: 14px 18px;
        border-radius: 0 10px 10px 0;
        color: #064E3B;
        margin: 1.25rem 0;
    }
    .kpv-policy-content table {
        width: 100%;
        border-collapse: collapse;
        margin: 1.25rem 0;
        font-size: 0.92rem;
    }
    .kpv-policy-content table th {
        background: #EFF8F1;
        color: #064E3B;
        font-weight: 700;
        padding: 10px 12px;
        border: 1px solid #D1E7D8;
        text-align: left;
    }
    .kpv-policy-content table td {
        padding: 10px 12px;
        border: 1px solid #E2E8F0;
    }
    @media (max-width: 767px) {
        .kpv-policy-hero {
            padding: 22px 0;
        }
        .kpv-policy-doc-card {
            padding: 22px 18px;
            border-radius: 14px;
        }
        .kpv-policy-content {
            font-size: 0.94rem;
            line-height: 1.75;
        }
    }
</style>
@endpush

@section('content')
    @php
        $policyPages = \App\Models\Page::where('status', 'published')->orderBy('id')->get(['id', 'title', 'slug']);
        $phoneNum = setting('site_phone', '+91-9090700370');
        $cleanPhone = preg_replace('/[^0-9+]/', '', $phoneNum);
        $cleanWa = preg_replace('/[^0-9]/', '', $phoneNum);
    @endphp

    {{-- Title Banner --}}
    <section class="kpv-policy-hero">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <span class="kpv-policy-badge">
                        <i class="fa-solid fa-shield-check text-success"></i> Official Policy &amp; Information
                    </span>
                    <h1 class="fw-bold mb-1" style="color: #064E3B; font-size: clamp(1.5rem, 2.8vw, 2.1rem);">{{ $page->title }}</h1>
                    @if($page->updated_at)
                        <p class="text-muted font-13 mb-0">
                            <i class="fa-regular fa-clock me-1 text-success"></i> Last Updated: {{ $page->updated_at->format('d M Y') }}
                        </p>
                    @endif
                </div>
                <div class="col-md-4 text-md-end">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-dark fw-semibold"><i class="fa-regular fa-house me-1 text-success"></i>Home</a></li>
                            <li class="breadcrumb-item active text-success fw-bold" aria-current="page">{{ $page->title }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Page Body --}}
    <section class="py-4 py-md-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            <div class="row g-4 align-items-start">

                {{-- Left Quick Navigation Sidebar --}}
                @if($policyPages->count() > 1)
                <div class="col-lg-3">
                    <div class="kpv-policy-nav-card sticky-lg-top" style="top: 95px;">
                        <div class="kpv-policy-nav-title">Quick Navigation</div>
                        <div class="d-flex flex-column">
                            @foreach($policyPages as $pItem)
                                <a href="{{ route('page.show', $pItem->slug) }}"
                                   class="kpv-policy-nav-link {{ $pItem->id === $page->id ? 'active' : '' }}">
                                    <span>{{ $pItem->title }}</span>
                                    <i class="fa-solid fa-angle-right font-12"></i>
                                </a>
                            @endforeach
                        </div>

                        <div class="mt-3 pt-3 border-top">
                            <div class="p-3 rounded-3" style="background: #EFF8F1; border: 1px solid #B8DFC7;">
                                <div class="fw-bold font-13 mb-1" style="color: #064E3B;">Have a Question?</div>
                                <p class="font-12 text-muted mb-2" style="line-height: 1.45;">Speak with our support team for order or policy assistance.</p>
                                <a href="tel:{{ $cleanPhone }}" class="btn btn-sm btn-success w-100 fw-bold rounded-pill mb-1 font-12">
                                    <i class="fa-solid fa-phone me-1"></i> {{ $phoneNum }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Main Content Document Card --}}
                <div class="{{ $policyPages->count() > 1 ? 'col-lg-9' : 'col-lg-10 mx-auto' }}">
                    <div class="kpv-policy-doc-card">
                        <div class="kpv-policy-content">
                            {!! $page->content !!}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
