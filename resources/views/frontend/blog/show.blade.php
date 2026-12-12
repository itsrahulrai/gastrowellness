@extends('layouts.app')

@section('title', ($blog->meta_title ?? $blog->title) . ' - GastroWellness')
@section('meta_description', Str::limit(strip_tags($blog->meta_description ?? $blog->excerpt ?? $blog->body), 160))
@section('og_type', 'article')
@section('og_title', $blog->meta_title ?? $blog->title)
@section('og_description', Str::limit(strip_tags($blog->meta_description ?? $blog->excerpt ?? $blog->body), 160))
@section('og_image', $blog->thumbnail_url)

@push('schema')
@php
    $blogSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => route('blog.show', $blog->slug),
        ],
        'headline' => $blog->title,
        'description' => Str::limit(strip_tags($blog->meta_description ?? $blog->excerpt ?? $blog->body), 200),
        'image' => [$blog->thumbnail_url],
        'datePublished' => ($blog->published_at ?? $blog->created_at)?->toIso8601String(),
        'dateModified' => $blog->updated_at?->toIso8601String(),
        'author' => [
            '@type' => 'Organization',
            'name' => $blog->author_name ?? 'CPF Clinical Medical Board',
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'GastroWellness',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => setting('site_logo') ? asset('public/storage/' . setting('site_logo')) : base_public_url('template/media/logo.png'),
            ],
        ],
    ];
    $blogBreadcrumb = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Health Blogs', 'item' => route('blog.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $blog->title, 'item' => route('blog.show', $blog->slug)],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($blogSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($blogBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@push('styles')
<style>
    /* ==============================================================
       BLOG DETAIL VIEW LUXURY STYLING
    ============================================================== */
    .kpv-blog-article-card {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 20px;
        padding: 36px;
        box-shadow: 0 4px 24px rgba(6, 78, 59, 0.04);
        margin-bottom: 36px;
    }
    .kpv-article-featured-img {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #E2E8F0;
        max-height: 480px;
        background: #F8FAF8;
        margin-bottom: 28px;
    }
    .kpv-article-featured-img img {
        width: 100%;
        height: 100%;
        max-height: 480px;
        object-fit: cover;
    }
    .kpv-article-body {
        font-size: 1.05rem;
        line-height: 1.88;
        color: #1F2937;
    }
    .kpv-article-body p {
        margin-bottom: 1.35rem;
    }
    .kpv-article-body h2,
    .kpv-article-body h3 {
        color: #064E3B;
        font-weight: 800;
        margin-top: 2rem;
        margin-bottom: 1rem;
        letter-spacing: -0.3px;
    }
    .kpv-article-body h4 {
        color: #0F3321;
        font-weight: 700;
        margin-top: 1.5rem;
        margin-bottom: 0.8rem;
    }
    .kpv-article-body ul,
    .kpv-article-body ol {
        margin-bottom: 1.5rem;
        padding-left: 1.5rem;
    }
    .kpv-article-body li {
        margin-bottom: 0.6rem;
    }
    .kpv-article-body blockquote {
        background: #EFF8F1;
        border-left: 4px solid #087A45;
        padding: 16px 20px;
        border-radius: 0 12px 12px 0;
        font-style: italic;
        color: #064E3B;
        margin: 1.5rem 0;
    }

    /* Social Share Bar */
    .kpv-share-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.80rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .kpv-share-wa {
        background: #25D366;
        color: #FFFFFF;
    }
    .kpv-share-wa:hover {
        background: #1eb956;
        color: #FFFFFF;
        transform: translateY(-1px);
    }
    .kpv-share-fb {
        background: #1877F2;
        color: #FFFFFF;
    }
    .kpv-share-fb:hover {
        background: #1263d0;
        color: #FFFFFF;
        transform: translateY(-1px);
    }
    .kpv-share-copy {
        background: #F1F5F9;
        color: #334155;
        border: 1px solid #CBD5E1;
    }
    .kpv-share-copy:hover {
        background: #087A45;
        color: #FFFFFF;
        border-color: #087A45;
    }

    /* Author Callout Box */
    .kpv-author-review-box {
        background: #F8FAF8;
        border: 1.5px solid #B8DFC7;
        border-radius: 14px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        margin-top: 36px;
    }
    .kpv-author-avatar {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #087A45;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(8, 122, 69, 0.2);
    }

    /* Bottom Doctor Consultation Banner */
    .kpv-article-cta-box {
        background: linear-gradient(135deg, #064E3B 0%, #0F3321 100%);
        color: #FFFFFF;
        border-radius: 16px;
        padding: 30px;
        margin-top: 32px;
        text-align: center;
        box-shadow: 0 8px 30px rgba(6, 78, 59, 0.18);
    }

    @media (max-width: 767px) {
        .kpv-blog-article-card {
            padding: 20px 16px;
        }
        .kpv-article-body {
            font-size: 0.98rem;
        }
    }

    /* ==============================================================
       SIDEBAR WIDGETS & OVERFLOW CONSTRAINTS
    ============================================================== */
    .kpv-blog-sidebar-card {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 24px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
        overflow: hidden;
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
    .kpv-trending-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px dashed #E2E8F0;
        text-decoration: none;
        width: 100%;
        max-width: 100%;
    }
    .kpv-trending-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .kpv-trending-thumb {
        width: 68px;
        height: 56px;
        border-radius: 8px;
        object-fit: cover;
        flex-shrink: 0;
        background: #F1F5F9;
    }
    .kpv-trending-info {
        flex: 1 1 0%;
        min-width: 0;
        overflow: hidden;
    }
    .kpv-trending-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.35;
        margin-bottom: 4px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
        transition: color 0.2s ease;
    }
    .kpv-trending-item:hover .kpv-trending-title {
        color: #087A45;
    }
    .kpv-rec-product-mini {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        border-radius: 10px;
        background: #F8FAF8;
        border: 1px solid #E2E8F0;
        text-decoration: none;
        margin-bottom: 10px;
        transition: all 0.2s ease;
        width: 100%;
        max-width: 100%;
    }
    .kpv-rec-product-mini:hover {
        border-color: #087A45;
        background: #EFF8F1;
    }
    .kpv-rec-product-thumb {
        width: 44px;
        height: 44px;
        border-radius: 6px;
        background: #FFFFFF;
        object-fit: contain;
        flex-shrink: 0;
        padding: 2px;
    }
    .kpv-rec-product-info {
        flex: 1 1 0%;
        min-width: 0;
        overflow: hidden;
    }
</style>
@endpush

@section('content')

    {{-- Breadcrumb Banner --}}
    <section class="py-3 bg-white border-bottom">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 font-13 align-items-center">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fa-solid fa-house me-1"></i>Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog.index') }}" class="text-decoration-none text-muted">Knowledge Hub</a></li>
                    @if($blog->category)
                        <li class="breadcrumb-item"><a href="{{ route('blog.index', ['category' => $blog->category->slug]) }}" class="text-decoration-none text-muted">{{ $blog->category->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active text-success fw-bold text-truncate" style="max-width: 280px;" aria-current="page">{{ $blog->title }}</li>
                </ol>
            </nav>
        </div>
    </section>

    {{-- Article & Sidebar Section --}}
    <section class="py-5" style="background-color: #F8FAF8;">
        <div class="container">
            <div class="row g-4">
                
                {{-- LEFT COLUMN: ARTICLE CONTENT --}}
                <div class="col-lg-8">
                    
                    <article class="kpv-blog-article-card">
                        
                        {{-- Meta Row --}}
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            @if($blog->category)
                                <a href="{{ route('blog.index', ['category' => $blog->category->slug]) }}" class="badge bg-success-subtle text-success px-3 py-1.5 rounded-pill font-12 fw-bold text-decoration-none border border-success-subtle">
                                    {{ $blog->category->name }}
                                </a>
                            @endif
                            <span class="badge bg-light text-muted border font-11 px-2.5 py-1 rounded-pill">
                                <i class="fa-solid fa-circle-check text-success me-1"></i> Medically Reviewed
                            </span>
                            <span class="text-muted font-12 ms-auto">
                                <i class="fa-regular fa-clock text-success me-1"></i> {{ $blog->read_time }}
                            </span>
                        </div>

                        {{-- Title --}}
                        <h1 class="h2 fw-bold mb-3" style="color: #064E3B; line-height: 1.35; letter-spacing: -0.5px;">
                            {{ $blog->title }}
                        </h1>

                        {{-- Editorial byline --}}
                        <div class="d-flex align-items-center justify-content-between pb-3 mb-4 border-bottom flex-wrap gap-2 font-13 text-muted">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 13px;">
                                    <i class="fa-solid fa-user-doctor"></i>
                                </div>
                                <div>
                                    <strong class="text-dark">CPF Clinical Team</strong>
                                    <span class="ms-1">&bull; {{ $blog->published_at ? $blog->published_at->format('M d, Y') : date('M d, Y') }}</span>
                                </div>
                            </div>
                            <div>
                                <span><i class="fa-regular fa-eye text-success me-1"></i> {{ number_format($blog->views) }} views</span>
                            </div>
                        </div>

                        {{-- Featured Image --}}
                        <div class="kpv-article-featured-img">
                            <img src="{{ $blog->thumbnail_url }}" alt="{{ $blog->title }}" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/blogs/1.png') }}';">
                        </div>

                        {{-- Article Body Content --}}
                        <div class="kpv-article-body">
                            {!! $blog->body !!}
                        </div>

                        {{-- Tags --}}
                        @if(!empty($blog->tags) && is_array($blog->tags))
                            <div class="pt-4 mt-4 border-top">
                                <span class="fw-bold font-13 text-dark me-2"><i class="fa-solid fa-tags text-success me-1"></i> Related Tags:</span>
                                @foreach($blog->tags as $t)
                                    <span class="badge bg-light text-muted border font-12 fw-normal px-2.5 py-1 me-1 mb-1">{{ $t }}</span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Social Share Strip --}}
                        <div class="d-flex align-items-center justify-content-between pt-4 mt-4 border-top flex-wrap gap-2">
                            <span class="fw-bold font-13 text-dark">
                                <i class="fa-solid fa-share-nodes text-success me-1"></i> Share this Guide:
                            </span>
                            <div class="d-flex align-items-center gap-2">
                                <a href="https://wa.me/?text={{ urlencode($blog->title . ' - ' . url()->current()) }}" target="_blank" class="kpv-share-btn kpv-share-wa">
                                    <i class="fa-brands fa-whatsapp"></i> WhatsApp
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="kpv-share-btn kpv-share-fb">
                                    <i class="fa-brands fa-facebook-f"></i> Facebook
                                </a>
                                <button type="button" onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied to clipboard!');" class="kpv-share-btn kpv-share-copy">
                                    <i class="fa-regular fa-copy"></i> Copy Link
                                </button>
                            </div>
                        </div>

                        {{-- Medical Verification Box --}}
                        <div class="kpv-author-review-box">
                            <div class="kpv-author-avatar">
                                <i class="fa-solid fa-stethoscope"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1 font-14">Clinical Fact-Check & Verification</h6>
                                <p class="text-muted font-12 m-0" style="line-height: 1.55;">
                                    This guide is authored and reviewed by the medical board at <strong>Centre for Piles & Fistula (CPF)</strong> & <strong>Gastro Wellness</strong> to ensure accurate, safe, and classical Ayurvedic recommendations.
                                </p>
                            </div>
                        </div>

                        {{-- In-article Consultation CTA --}}
                        <div class="kpv-article-cta-box">
                            <span class="badge bg-warning text-dark font-11 fw-bold px-3 py-1 mb-2">
                                <i class="fa-solid fa-user-doctor me-1"></i> EXPERT CLINICAL ADVICE
                            </span>
                            <h4 class="fw-bold text-white mb-2">Facing Similar Symptoms or Pain?</h4>
                            <p class="text-white font-13 mb-4" style="max-width: 520px; margin: 0 auto 20px;">
                                Consult directly with CPF gastro specialists for non-surgical Ayurvedic treatment, personalized herbal prescriptions, and dietary roadmaps.
                            </p>
                            @php
                                $phoneNum = setting('site_phone', '+91-9090700370');
                                $cleanPhone = preg_replace('/[^0-9+]/', '', $phoneNum);
                                $cleanWa = preg_replace('/[^0-9]/', '', $phoneNum);
                            @endphp
                            <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                                <a href="tel:{{ $cleanPhone }}" class="btn btn-light font-13 fw-bold text-success px-4 py-2 rounded-pill shadow-sm">
                                    <i class="fa-solid fa-phone me-1"></i> Call {{ $phoneNum }}
                                </a>
                                <a href="https://wa.me/{{ $cleanWa }}?text=Hello%20Doctor,%20I%20am%20reading%20article%20'{{ urlencode($blog->title) }}'%20and%20need%20guidance" target="_blank" class="btn btn-success font-13 fw-bold px-4 py-2 rounded-pill border border-light-subtle shadow-sm">
                                    <i class="fa-brands fa-whatsapp me-1"></i> WhatsApp Helpline
                                </a>
                            </div>
                        </div>

                    </article>

                    {{-- Related Posts --}}
                    @if(isset($related) && $related->count())
                        <div class="mt-5">
                            <h4 class="fw-bold mb-4" style="color: #064E3B;">
                                <i class="fa-solid fa-book-bookmark text-success me-2"></i> Related Health Articles
                            </h4>
                            <div class="row g-4">
                                @foreach($related as $post)
                                    <div class="col-md-4">
                                        <div class="bg-white rounded-4 overflow-hidden border shadow-sm h-100 d-flex flex-column" style="transition: transform 0.25s ease;">
                                            <a href="{{ route('blog.show', $post->slug) }}" class="d-block" style="aspect-ratio: 16/10; background: #eef3ef; overflow: hidden;">
                                                <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-100 h-100 object-fit-cover" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/blogs/1.png') }}';">
                                            </a>
                                            <div class="p-3 d-flex flex-column flex-grow-1">
                                                <h6 class="fw-bold font-13 mb-2" style="line-height: 1.4;">
                                                    <a href="{{ route('blog.show', $post->slug) }}" class="text-dark text-decoration-none hover-success">{{ Str::limit($post->title, 50) }}</a>
                                                </h6>
                                                <div class="d-flex align-items-center justify-content-between mt-auto pt-2 border-top font-11 text-muted">
                                                    <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : '' }}</span>
                                                    <span class="text-success fw-bold">Read &rarr;</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                {{-- RIGHT COLUMN: SIDEBAR --}}
                <div class="col-lg-4">

                    {{-- 1. Doctor Helpline Widget --}}
                    <div class="kpv-blog-helpline-card" style="background: linear-gradient(135deg, #064E3B 0%, #0F3321 100%); color: #FFFFFF; border-radius: 16px; padding: 24px 20px; margin-bottom: 24px; box-shadow: 0 8px 24px rgba(6, 78, 59, 0.2);">
                        <span class="badge bg-warning text-dark font-11 fw-bold px-2.5 py-1 mb-2">
                            <i class="fa-solid fa-shield-halved me-1"></i> FREE CONSULTATION
                        </span>
                        <h5 class="fw-bold text-white mb-2" style="line-height: 1.35;">
                            Speak with CPF Gastro Specialists
                        </h5>
                        <p class="font-13 mb-3 text-white" style="line-height: 1.55;">
                            Confidential expert diagnosis & holistic herbal treatment for your digestive wellness.
                        </p>
                        <div class="d-flex flex-column gap-2">
                            <a href="tel:{{ $cleanPhone }}" class="btn btn-light w-100 font-13 fw-bold text-success py-2 d-flex align-items-center justify-content-center gap-2 rounded-pill shadow-sm">
                                <i class="fa-solid fa-phone"></i> Call {{ $phoneNum }}
                            </a>
                            <a href="https://wa.me/{{ $cleanWa }}?text=Hello%20Doctor,%20I%20need%20CPF%20consultation" target="_blank" class="btn btn-success w-100 font-13 fw-bold py-2 d-flex align-items-center justify-content-center gap-2 rounded-pill border border-light-subtle shadow-sm">
                                <i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp
                            </a>
                        </div>
                    </div>

                    {{-- 2. Categories Widget --}}
                    <div class="kpv-blog-sidebar-card">
                        <h6 class="kpv-blog-sidebar-title">
                            <i class="fa-solid fa-folder-tree text-success"></i> Health Topics
                        </h6>
                        <div class="d-flex flex-column gap-1">
                            @foreach($categories as $cat)
                                <a href="{{ route('blog.index', ['category' => $cat->slug]) }}" class="d-flex align-items-center justify-content-between py-2 text-decoration-none font-13 px-2 rounded {{ $blog->blog_category_id === $cat->id ? 'bg-light text-success fw-bold' : 'text-dark' }}">
                                    <span><i class="fa-solid fa-angle-right font-11 text-success me-2"></i> {{ $cat->name }}</span>
                                    <span class="badge {{ $blog->blog_category_id === $cat->id ? 'bg-success text-white' : 'bg-light text-muted border' }} font-11">{{ $cat->blogs_count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- 3. Trending Articles --}}
                    @if(isset($trendingBlogs) && $trendingBlogs->isNotEmpty())
                        <div class="kpv-blog-sidebar-card">
                            <h6 class="kpv-blog-sidebar-title">
                                <i class="fa-solid fa-fire text-danger"></i> Trending Guides
                            </h6>
                            <div class="d-flex flex-column">
                                @foreach($trendingBlogs as $trend)
                                    <a href="{{ route('blog.show', $trend->slug) }}" class="kpv-trending-item">
                                        <img src="{{ $trend->thumbnail_url }}" alt="{{ $trend->title }}" class="kpv-trending-thumb" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/blogs/1.png') }}';">
                                        <div class="kpv-trending-info">
                                            <div class="kpv-trending-title">{{ $trend->title }}</div>
                                            <div class="font-11 text-muted d-flex align-items-center gap-2">
                                                <span>{{ $trend->published_at ? $trend->published_at->format('M d') : '' }}</span>
                                                <span>&bull;</span>
                                                <span><i class="fa-regular fa-eye me-1"></i> {{ number_format($trend->views) }} views</span>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- 4. Recommended Formulations --}}
                    @if(isset($recommendedProducts) && $recommendedProducts->isNotEmpty())
                        <div class="kpv-blog-sidebar-card">
                            <h6 class="kpv-blog-sidebar-title">
                                <i class="fa-solid fa-mortar-pestle text-success"></i> Recommended Formulations
                            </h6>
                            <div class="d-flex flex-column">
                                @foreach($recommendedProducts as $recProd)
                                    <a href="{{ route('product.show', $recProd->slug) }}" class="kpv-rec-product-mini">
                                        <img src="{{ $recProd->thumbnail_url }}" alt="{{ $recProd->name }}" class="kpv-rec-product-thumb" onerror="this.onerror=null;this.src='{{ asset('images/no-image.png') }}';">
                                        <div class="kpv-rec-product-info">
                                            <div class="font-12 fw-bold text-dark text-truncate">{{ $recProd->name }}</div>
                                            <div class="font-12 fw-bold text-success">{{ money($recProd->effective_price) }}</div>
                                        </div>
                                        <span class="btn btn-sm btn-outline-success font-11 py-1 px-2 rounded-pill flex-shrink-0">View</span>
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
