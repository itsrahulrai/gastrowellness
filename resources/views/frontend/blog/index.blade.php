@extends('layouts.app')

@section('title', 'Ayurvedic Health & Gastro Knowledge Hub - GastroWellness')
@section('meta_description', 'Doctor-backed clinical articles and Ayurvedic guides on digestive care, gut microbiome, piles & fissure treatment, and holistic wellness.')

@push('styles')
<style>
    /* ==============================================================
       AYURVEDIC KNOWLEDGE HUB (BLOG INDEX) LUXURY STYLING
    ============================================================== */
    .kpv-blog-hero-section {
        background: linear-gradient(135deg, #091C12 0%, #0F3321 50%, #064E3B 100%);
        color: #FFFFFF;
        padding: 56px 0 46px;
        position: relative;
        overflow: hidden;
    }
    .kpv-blog-hero-section::before {
        content: "";
        position: absolute;
        top: -40%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(134, 239, 172, 0.12) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .kpv-blog-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #86EFAC;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-bottom: 14px;
    }
    .kpv-blog-hero-title {
        font-size: 2.25rem;
        font-weight: 800;
        color: #FFFFFF;
        letter-spacing: -0.5px;
        line-height: 1.25;
        margin-bottom: 12px;
    }
    .kpv-blog-hero-desc {
        color: rgba(255, 255, 255, 0.82);
        font-size: 1rem;
        max-width: 680px;
        margin: 0 auto 24px;
        line-height: 1.6;
    }

    /* Hero Search Bar */
    .kpv-blog-search-form {
        max-width: 560px;
        margin: 0 auto;
        position: relative;
    }
    .kpv-blog-search-input-wrap {
        display: flex;
        align-items: center;
        background: #FFFFFF;
        border-radius: 30px;
        padding: 4px 6px 4px 18px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.25);
    }
    .kpv-blog-search-input {
        border: none;
        outline: none;
        background: transparent;
        flex: 1;
        font-size: 0.92rem;
        color: #111827;
        font-weight: 500;
    }
    .kpv-blog-search-input::placeholder {
        color: #9CA3AF;
        font-weight: 400;
    }
    .kpv-blog-search-btn {
        background: #087A45;
        color: #FFFFFF;
        border: none;
        border-radius: 24px;
        padding: 8px 22px;
        font-weight: 700;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.2s ease, transform 0.15s ease;
    }
    .kpv-blog-search-btn:hover {
        background: #064E3B;
        transform: scale(1.02);
    }

    /* Category Navigation Bar */
    .kpv-blog-cat-bar {
        background: #FFFFFF;
        border-bottom: 1.5px solid #E2E8F0;
        padding: 12px 0;
        position: sticky;
        top: 70px;
        z-index: 1020;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }
    .kpv-cat-pill-scroller {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none;
        -ms-overflow-style: none;
        padding: 4px 2px;
    }
    .kpv-cat-pill-scroller::-webkit-scrollbar {
        display: none;
    }
    .kpv-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #F1F5F9;
        color: #334155;
        border: 1px solid #CBD5E1;
        border-radius: 20px;
        padding: 6px 14px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .kpv-cat-pill:hover {
        background: #EFF8F1;
        border-color: #B8DFC7;
        color: #087A45;
    }
    .kpv-cat-pill.active {
        background: #087A45;
        border-color: #087A45;
        color: #FFFFFF;
        box-shadow: 0 2px 8px rgba(8, 122, 69, 0.25);
    }
    .kpv-cat-pill-count {
        background: rgba(0, 0, 0, 0.08);
        padding: 1px 7px;
        border-radius: 10px;
        font-size: 0.72rem;
        font-weight: 700;
    }
    .kpv-cat-pill.active .kpv-cat-pill-count {
        background: rgba(255, 255, 255, 0.25);
        color: #FFFFFF;
    }

    /* Featured Article Card */
    .kpv-featured-article-card {
        background: #FFFFFF;
        border: 1.5px solid #CBD5E1;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 6px 24px rgba(6, 78, 59, 0.06);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        margin-bottom: 32px;
    }
    .kpv-featured-article-card:hover {
        transform: translateY(-2px);
        border-color: #087A45;
        box-shadow: 0 12px 32px rgba(6, 78, 59, 0.12);
    }
    .kpv-featured-img-wrap {
        position: relative;
        overflow: hidden;
        min-height: 320px;
        background: #EFF8F1;
    }
    .kpv-featured-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .kpv-featured-article-card:hover .kpv-featured-img-wrap img {
        transform: scale(1.04);
    }

    /* Standard Article Grid Card */
    .kpv-article-card {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .kpv-article-card:hover {
        transform: translateY(-4px);
        border-color: #087A45;
        box-shadow: 0 10px 28px rgba(8, 122, 69, 0.12);
    }
    .kpv-article-thumb-wrap {
        position: relative;
        aspect-ratio: 16/10;
        background: #F1F5F9;
        overflow: hidden;
    }
    .kpv-article-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .kpv-article-card:hover .kpv-article-thumb-wrap img {
        transform: scale(1.06);
    }
    .kpv-article-category-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(6, 78, 59, 0.92);
        backdrop-filter: blur(4px);
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        z-index: 2;
    }
    .kpv-article-readtime {
        position: absolute;
        bottom: 10px;
        right: 12px;
        background: rgba(0, 0, 0, 0.65);
        backdrop-filter: blur(4px);
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 4px;
        z-index: 2;
    }
    .kpv-article-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #064E3B;
        line-height: 1.4;
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .kpv-article-title:hover {
        color: #087A45;
    }
    .kpv-article-excerpt {
        font-size: 0.85rem;
        color: #4B5563;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 14px;
    }
    .kpv-article-read-link {
        color: #087A45;
        font-weight: 700;
        font-size: 0.85rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: gap 0.2s ease, color 0.2s ease;
    }
    .kpv-article-read-link:hover {
        color: #064E3B;
        gap: 8px;
    }

    /* Right Sidebar Widgets */
    .kpv-blog-sidebar-card {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
    }
    .kpv-blog-sidebar-title {
        font-size: 0.95rem;
        font-weight: 800;
        color: #064E3B;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 1.5px solid #F1F5F9;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Doctor Helpline Banner */
    .kpv-blog-helpline-card {
        background: linear-gradient(135deg, #064E3B 0%, #0F3321 100%);
        color: #FFFFFF;
        border-radius: 16px;
        padding: 24px 20px;
        margin-bottom: 24px;
        box-shadow: 0 8px 24px rgba(6, 78, 59, 0.2);
        position: relative;
        overflow: hidden;
    }
    .kpv-blog-helpline-card::after {
        content: "";
        position: absolute;
        bottom: -20px;
        right: -20px;
        width: 120px;
        height: 120px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 50%;
    }

    /* Trending Mini Item */
    .kpv-trending-item {
        display: flex;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px dashed #E2E8F0;
        text-decoration: none;
    }
    .kpv-trending-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .kpv-trending-thumb {
        width: 72px;
        height: 60px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        background: #F1F5F9;
    }
    .kpv-trending-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.35;
        margin-bottom: 4px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }
    .kpv-trending-item:hover .kpv-trending-title {
        color: #087A45;
    }

    /* Recommended Product Mini Card */
    .kpv-rec-product-mini {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #F8FAF8;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 10px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .kpv-rec-product-mini:hover {
        background: #EFF8F1;
        border-color: #087A45;
        transform: translateX(3px);
    }
    .kpv-rec-product-thumb {
        width: 50px;
        height: 50px;
        object-fit: contain;
        background: #FFFFFF;
        border-radius: 8px;
        padding: 4px;
    }

    /* Mobile Responsive */
    @media (max-width: 767px) {
        .kpv-blog-hero-section {
            padding: 36px 0 28px;
        }
        .kpv-blog-hero-title {
            font-size: 1.6rem;
        }
        .kpv-blog-cat-bar {
            top: 60px;
        }
    }
</style>
@endpush

@section('content')

    {{-- HERO BANNER (Ayurvedic Gut & Gastro Knowledge Hub) --}}
    <section class="kpv-blog-hero-section text-center">
        <div class="container position-relative">
            <span class="kpv-blog-hero-badge">
                <i class="fa-solid fa-user-doctor"></i> CPF Doctor Knowledge Hub
            </span>
            <h1 class="kpv-blog-hero-title">
                Ayurvedic Digestive & Gastro Health Articles
            </h1>
            <p class="kpv-blog-hero-desc">
                Doctor-authored guides, clinical herbal insights, and non-surgical solutions for Piles, Fissures, Acidity, and Gut Wellness.
            </p>

            {{-- Search Bar --}}
            <form action="{{ route('blog.index') }}" method="GET" class="kpv-blog-search-form">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div class="kpv-blog-search-input-wrap">
                    <i class="fa-solid fa-magnifying-glass text-muted me-2 font-14"></i>
                    <input type="text" name="search" class="kpv-blog-search-input" placeholder="Search guides on Piles, Acidity, Triphala, Gut Health..." value="{{ request('search') }}">
                    <button type="submit" class="kpv-blog-search-btn">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- CATEGORY TOPIC PILLS (Horizontal Scrollable Filter Bar) --}}
    <div class="kpv-blog-cat-bar">
        <div class="container">
            <div class="kpv-cat-pill-scroller">
                <a href="{{ route('blog.index', array_filter(['search' => request('search')])) }}" class="kpv-cat-pill {{ !request('category') ? 'active' : '' }}">
                    <i class="fa-solid fa-border-all"></i>
                    <span>All Topics</span>
                    <span class="kpv-cat-pill-count">{{ $categories->sum('blogs_count') }}</span>
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('blog.index', array_filter(['category' => $cat->slug, 'search' => request('search')])) }}" class="kpv-cat-pill {{ request('category') === $cat->slug ? 'active' : '' }}">
                        <span>{{ $cat->name }}</span>
                        <span class="kpv-cat-pill-count">{{ $cat->blogs_count }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- MAIN BLOG LISTING & SIDEBAR --}}
    <section class="py-5" style="background-color: #F8FAF8;">
        <div class="container">

            {{-- Search results indicator --}}
            @if(request('search'))
                <div class="mb-4 d-flex align-items-center justify-content-between p-3 bg-white rounded-3 border">
                    <div>
                        <span class="text-muted font-13">Search results for:</span>
                        <strong class="text-dark font-15 ms-1">"{{ request('search') }}"</strong>
                        <span class="badge bg-success ms-2">{{ $blogs->total() }} Articles</span>
                    </div>
                    <a href="{{ route('blog.index', array_filter(['category' => request('category')])) }}" class="btn btn-sm btn-outline-danger font-12 py-1 px-3 rounded-pill">
                        <i class="fa-solid fa-xmark me-1"></i> Clear Search
                    </a>
                </div>
            @endif

            <div class="row g-4">
                
                {{-- LEFT COLUMN: ARTICLES (Featured & Grid) --}}
                <div class="col-lg-8">

                    {{-- 1. FEATURED ARTICLE (Only shown on Page 1 when no search is performed) --}}
                    @if(isset($featuredBlog) && $featuredBlog)
                        <div class="kpv-featured-article-card">
                            <div class="row g-0">
                                <div class="col-md-6 kpv-featured-img-wrap">
                                    <a href="{{ route('blog.show', $featuredBlog->slug) }}" class="d-block w-100 h-100">
                                        <img src="{{ $featuredBlog->thumbnail_url }}" alt="{{ $featuredBlog->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/blogs/1.png') }}';">
                                    </a>
                                </div>
                                <div class="col-md-6 p-4 p-lg-5 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                                            <span class="badge bg-success text-white font-11 px-2.5 py-1 rounded-pill fw-bold">
                                                <i class="fa-solid fa-star me-1 text-warning"></i> FEATURED
                                            </span>
                                            @if($featuredBlog->category)
                                                <span class="badge bg-light text-success border border-success-subtle font-11 px-2.5 py-1 rounded-pill fw-bold">
                                                    {{ $featuredBlog->category->name }}
                                                </span>
                                            @endif
                                            <span class="text-muted font-12">
                                                <i class="fa-regular fa-clock me-1 text-success"></i> {{ $featuredBlog->read_time }}
                                            </span>
                                        </div>

                                        <h3 class="fw-bold mb-3" style="font-size: 1.35rem; line-height: 1.35;">
                                            <a href="{{ route('blog.show', $featuredBlog->slug) }}" class="text-dark text-decoration-none hover-success">
                                                {{ $featuredBlog->title }}
                                            </a>
                                        </h3>

                                        <p class="text-muted font-13 mb-4" style="line-height: 1.65;">
                                            {{ Str::limit($featuredBlog->excerpt ?? strip_tags($featuredBlog->body), 140) }}
                                        </p>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 12px; font-weight: 700;">
                                                <i class="fa-solid fa-user-doctor"></i>
                                            </div>
                                            <div>
                                                <span class="d-block font-12 fw-bold text-dark">CPF Editorial Team</span>
                                                <span class="font-11 text-muted">{{ $featuredBlog->published_at ? $featuredBlog->published_at->format('M d, Y') : date('M d, Y') }}</span>
                                            </div>
                                        </div>

                                        <a href="{{ route('blog.show', $featuredBlog->slug) }}" class="btn btn-sm btn-success px-3 py-1.5 rounded-pill font-13 fw-bold">
                                            Read Guide &rarr;
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- 2. MAIN ARTICLES GRID --}}
                    <div class="row g-4">
                        @forelse($blogs as $blog)
                            <div class="col-md-6">
                                <article class="kpv-article-card">
                                    <div class="kpv-article-thumb-wrap">
                                        @if($blog->category)
                                            <span class="kpv-article-category-badge">{{ $blog->category->name }}</span>
                                        @endif
                                        <span class="kpv-article-readtime">
                                            <i class="fa-regular fa-clock me-1"></i> {{ $blog->read_time }}
                                        </span>
                                        <a href="{{ route('blog.show', $blog->slug) }}" class="d-block w-100 h-100">
                                            <img src="{{ $blog->thumbnail_url }}" alt="{{ $blog->title }}" loading="lazy" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/blogs/1.png') }}';">
                                        </a>
                                    </div>

                                    <div class="p-4 d-flex flex-column flex-grow-1">
                                        <div class="d-flex align-items-center gap-2 font-12 text-muted mb-2">
                                            <span><i class="fa-regular fa-calendar text-success me-1"></i> {{ $blog->published_at ? $blog->published_at->format('M d, Y') : date('M d, Y') }}</span>
                                            <span>&bull;</span>
                                            <span><i class="fa-regular fa-eye text-success me-1"></i> {{ number_format($blog->views) }} views</span>
                                        </div>

                                        <h4 class="mb-2">
                                            <a href="{{ route('blog.show', $blog->slug) }}" class="kpv-article-title">
                                                {{ $blog->title }}
                                            </a>
                                        </h4>

                                        <p class="kpv-article-excerpt flex-grow-1">
                                            {{ Str::limit($blog->excerpt ?? strip_tags($blog->body), 110) }}
                                        </p>

                                        <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-auto">
                                            <span class="font-12 text-muted fw-semibold">
                                                <i class="fa-solid fa-circle-check text-success me-1"></i> Medically Verified
                                            </span>
                                            <a href="{{ route('blog.show', $blog->slug) }}" class="kpv-article-read-link">
                                                <span>Read Article</span>
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5 bg-white rounded-4 border p-5 shadow-sm">
                                    <div style="width: 72px; height: 72px; border-radius: 50%; background: #EFF8F1; color: #087A45; display: inline-flex; align-items: center; justify-content: center; font-size: 2rem; margin-bottom: 16px;">
                                        <i class="fa-solid fa-book-open"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-2">No Articles Found</h5>
                                    <p class="text-muted font-14 mb-4">We couldn't find any articles matching your search criteria. Try browsing our other topics.</p>
                                    <a href="{{ route('blog.index') }}" class="btn btn-success px-4 py-2 rounded-pill font-13 fw-bold">
                                        View All Health Articles
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    {{-- PAGINATION --}}
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $blogs->links() }}
                    </div>

                </div>

                {{-- RIGHT COLUMN: STICKY SIDEBAR --}}
                <div class="col-lg-4">

                    {{-- 1. Search Box Widget --}}
                    <div class="kpv-blog-sidebar-card">
                        <h6 class="kpv-blog-sidebar-title">
                            <i class="fa-solid fa-magnifying-glass text-success"></i> Search Knowledge Base
                        </h6>
                        <form action="{{ route('blog.index') }}" method="GET">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control font-13" placeholder="Keywords, symptoms, herbs..." value="{{ request('search') }}">
                                <button type="submit" class="btn btn-success font-13 px-3">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- 2. CPF Clinical Doctor Helpline Widget --}}
                    <div class="kpv-blog-helpline-card">
                        <span class="badge bg-warning text-dark font-11 fw-bold px-2.5 py-1 mb-2">
                            <i class="fa-solid fa-shield-halved me-1"></i> FREE DOCTOR CONSULTATION
                        </span>
                        <h5 class="fw-bold text-white mb-2" style="line-height: 1.35;">
                            Facing Anorectal or Digestive Discomfort?
                        </h5>
                        <p class="font-13 mb-3 text-white" style="line-height: 1.55;">
                            Get confidential diagnosis & dietary advice directly from CPF Ayurvedic specialists.
                        </p>
                        @php
                            $phoneNum = setting('site_phone', '+91-9090700370');
                            $cleanPhone = preg_replace('/[^0-9+]/', '', $phoneNum);
                            $cleanWa = preg_replace('/[^0-9]/', '', $phoneNum);
                        @endphp
                        <div class="d-flex flex-column gap-2">
                            <a href="tel:{{ $cleanPhone }}" class="btn btn-light w-100 font-13 fw-bold text-success py-2 d-flex align-items-center justify-content-center gap-2 rounded-pill shadow-sm">
                                <i class="fa-solid fa-phone"></i> Call {{ $phoneNum }}
                            </a>
                            <a href="https://wa.me/{{ $cleanWa }}?text=Hello%20Doctor,%20I%20am%20reading%20your%20articles%20and%20need%20gastro%20guidance" target="_blank" class="btn btn-success w-100 font-13 fw-bold py-2 d-flex align-items-center justify-content-center gap-2 rounded-pill border border-light-subtle shadow-sm">
                                <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
                            </a>
                        </div>
                    </div>

                    {{-- 3. Topics & Categories Widget --}}
                    <div class="kpv-blog-sidebar-card">
                        <h6 class="kpv-blog-sidebar-title">
                            <i class="fa-solid fa-folder-tree text-success"></i> Health Topics
                        </h6>
                        <div class="d-flex flex-column gap-1">
                            <a href="{{ route('blog.index') }}" class="d-flex align-items-center justify-content-between py-2 text-decoration-none font-13 px-2 rounded {{ !request('category') ? 'bg-light text-success fw-bold' : 'text-dark' }}">
                                <span><i class="fa-solid fa-angle-right font-11 text-success me-2"></i> All Topics</span>
                                <span class="badge bg-light text-muted border font-11">{{ $categories->sum('blogs_count') }}</span>
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('blog.index', ['category' => $cat->slug]) }}" class="d-flex align-items-center justify-content-between py-2 text-decoration-none font-13 px-2 rounded {{ request('category') === $cat->slug ? 'bg-light text-success fw-bold' : 'text-dark' }}">
                                    <span><i class="fa-solid fa-angle-right font-11 text-success me-2"></i> {{ $cat->name }}</span>
                                    <span class="badge {{ request('category') === $cat->slug ? 'bg-success text-white' : 'bg-light text-muted border' }} font-11">{{ $cat->blogs_count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- 4. Trending Most-Read Articles --}}
                    @if(isset($trendingBlogs) && $trendingBlogs->isNotEmpty())
                        <div class="kpv-blog-sidebar-card">
                            <h6 class="kpv-blog-sidebar-title">
                                <i class="fa-solid fa-fire text-danger"></i> Trending Guides
                            </h6>
                            <div class="d-flex flex-column">
                                @foreach($trendingBlogs as $tIndex => $trend)
                                    <a href="{{ route('blog.show', $trend->slug) }}" class="kpv-trending-item">
                                        <img src="{{ $trend->thumbnail_url }}" alt="{{ $trend->title }}" class="kpv-trending-thumb" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/blogs/1.png') }}';">
                                        <div class="flex-grow-1 min-width-0">
                                            <div class="kpv-trending-title">{{ $trend->title }}</div>
                                            <div class="font-11 text-muted d-flex align-items-center gap-2">
                                                <span>{{ $trend->published_at ? $trend->published_at->format('M d') : '' }}</span>
                                                <span>&bull;</span>
                                                <span><i class="fa-regular fa-eye me-1"></i> {{ number_format($trend->views) }}</span>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- 5. Doctor Recommended Formulations --}}
                    @if(isset($recommendedProducts) && $recommendedProducts->isNotEmpty())
                        <div class="kpv-blog-sidebar-card">
                            <h6 class="kpv-blog-sidebar-title">
                                <i class="fa-solid fa-mortar-pestle text-success"></i> Recommended Remedies
                            </h6>
                            <div class="d-flex flex-column">
                                @foreach($recommendedProducts as $recProd)
                                    <a href="{{ route('product.show', $recProd->slug) }}" class="kpv-rec-product-mini">
                                        <img src="{{ $recProd->thumbnail_url }}" alt="{{ $recProd->name }}" class="kpv-rec-product-thumb" onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}';">
                                        <div class="flex-grow-1 min-width-0">
                                            <div class="font-13 fw-bold text-dark text-truncate">{{ $recProd->name }}</div>
                                            <div class="font-12 fw-bold text-success">{{ money($recProd->effective_price) }}</div>
                                        </div>
                                        <span class="btn btn-sm btn-outline-success font-11 py-1 px-2 rounded-pill flex-shrink-0">
                                            View
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

            </div>
        </div>
    </section>

@endsection
