@extends('layouts.app')

@section('title', 'Ayurvedic Health & Wellness Articles - GastroWellness')
@section('meta_description', 'Read clinical articles and Ayurvedic guides on digestive care, gut health, piles treatment, and holistic lifestyle.')

@section('content')

    {{-- Title Banner --}}
    <section class="py-4 page-title-banner border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill font-12 fw-bold mb-2">Doctor Knowledge Base</span>
                    <h2 class="fw-bold mb-1" style="color: var(--kpv-dark);">Ayurvedic Health & Gastro Articles</h2>
                    <p class="text-muted font-14 m-0">Evidence-backed Ayurvedic guides to improve your digestive well-being.</p>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                            <li class="breadcrumb-item active text-success fw-bold" aria-current="page">Articles</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Blog Listing --}}
    <section class="py-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            <div class="row g-4">
                
                {{-- Blog Posts --}}
                <div class="col-lg-8">
                    <div class="row g-4">
                        @forelse($blogs as $blog)
                            <div class="col-md-6">
                                <div class="bg-white rounded-4 overflow-hidden border shadow-sm h-100 d-flex flex-column" style="border-color: var(--kpv-border) !important; transition: transform .3s ease;">
                                    <a href="{{ route('blog.show', $blog->slug) }}" class="d-block overflow-hidden" style="aspect-ratio: 16/10; background: #eef3ef;">
                                        <img src="{{ $blog->thumbnail_url }}" alt="{{ $blog->title }}" class="w-100 h-100 object-fit-cover" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/blogs/blog-1.png') }}';">
                                    </a>
                                    <div class="p-4 d-flex flex-column flex-grow-1">
                                        @if($blog->category)
                                            <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill font-11 fw-bold mb-2" style="width: fit-content;">
                                                {{ $blog->category->name }}
                                            </span>
                                        @endif
                                        <h5 class="fw-bold mb-2">
                                            <a href="{{ route('blog.show', $blog->slug) }}" class="text-dark text-decoration-none">{{ Str::limit($blog->title, 55) }}</a>
                                        </h5>
                                        <p class="text-muted font-13 mb-3 flex-grow-1" style="line-height: 1.6;">
                                            {{ Str::limit(strip_tags($blog->excerpt ?? $blog->body), 100) }}
                                        </p>
                                        <div class="d-flex align-items-center justify-content-between pt-3 border-top font-12 text-muted">
                                            <span><i class="fa-regular fa-calendar text-success me-1"></i> {{ $blog->published_at ? $blog->published_at->format('M d, Y') : date('M d, Y') }}</span>
                                            <a href="{{ route('blog.show', $blog->slug) }}" class="text-success fw-bold text-decoration-none">Read Article &rarr;</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5 bg-white rounded-4 border p-5">
                                <p class="text-muted m-0 font-14">No articles published in this category yet.</p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $blogs->links() }}
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="col-lg-4">
                    {{-- Categories --}}
                    <div class="bg-white rounded-4 border shadow-sm p-4 mb-4">
                        <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--kpv-dark);"><i class="fa-light fa-folder me-2 text-success"></i> Topics & Categories</h6>
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('blog.index') }}" class="d-flex justify-content-between align-items-center py-2 text-decoration-none font-14 {{ !request('category') ? 'text-success fw-bold' : 'text-dark' }}">
                                <span><i class="fa-solid fa-angle-right font-11 me-2 text-success"></i> All Topics</span>
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('blog.index', ['category' => $cat->slug]) }}" class="d-flex justify-content-between align-items-center py-2 text-decoration-none font-14 {{ request('category') === $cat->slug ? 'text-success fw-bold' : 'text-dark' }} border-top">
                                    <span><i class="fa-solid fa-angle-right font-11 me-2 text-success"></i> {{ $cat->name }}</span>
                                    <span class="badge bg-light text-muted font-11">{{ $cat->blogs_count }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Clinic Consultation Widget --}}
                    <div class="p-4 rounded-4 text-white shadow-sm" style="background: linear-gradient(135deg, #064E3B 0%, #064E3B 100%);">
                        <span class="badge bg-warning text-dark font-11 fw-bold px-2 py-1 mb-2">CPF CLINICAL HELPLINE</span>
                        <h5 class="fw-bold text-white mb-2">Need Expert Gastro Guidance?</h5>
                        <p class="text-white-50 font-13 mb-3">Consult with Ayurvedic gastro specialists at Centre for Piles & Fistula.</p>
                        @if(setting('site_phone'))
                            <a href="tel:{{ setting('site_phone') }}" class="cus-btn-accent w-100 text-center py-2 font-13">
                                <i class="fa-regular fa-phone me-1"></i> Call {{ setting('site_phone') }}
                            </a>
                        @else
                            <a href="{{ route('contact') }}" class="cus-btn-accent w-100 text-center py-2 font-13">
                                Contact Clinic
                            </a>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection
