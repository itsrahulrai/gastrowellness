@extends('layouts.app')

@section('title', ($blog->meta_title ?? $blog->title) . ' - GastroWellness')
@section('meta_description', $blog->meta_description ?? $blog->excerpt)

@section('content')

    {{-- Title Banner --}}
    <section class="py-4 page-title-banner border-bottom">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 font-13">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blog.index') }}" class="text-decoration-none text-muted">Articles</a></li>
                    @if($blog->category)
                        <li class="breadcrumb-item"><a href="{{ route('blog.index', ['category' => $blog->category->slug]) }}" class="text-decoration-none text-muted">{{ $blog->category->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active text-success fw-bold" aria-current="page">{{ Str::limit($blog->title, 35) }}</li>
                </ol>
            </nav>
        </div>
    </section>

    {{-- Blog Article Content --}}
    <section class="py-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    
                    <article class="bg-white rounded-4 border shadow-sm p-4 p-md-5 mb-5">
                        
                        {{-- Meta tags --}}
                        <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                            @if($blog->category)
                                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill font-12 fw-bold">
                                    {{ $blog->category->name }}
                                </span>
                            @endif
                            <span class="text-muted font-13"><i class="fa-regular fa-calendar text-success me-1"></i> {{ $blog->published_at ? $blog->published_at->format('M d, Y') : date('M d, Y') }}</span>
                            <span class="text-muted font-13">&bull;</span>
                            <span class="text-muted font-13"><i class="fa-regular fa-eye text-success me-1"></i> {{ $blog->views ?? 1 }} views</span>
                        </div>

                        {{-- Article Title --}}
                        <h1 class="h2 fw-bold mb-4" style="color: var(--kpv-dark); line-height: 1.35; letter-spacing: -0.5px;">{{ $blog->title }}</h1>

                        {{-- Featured Image --}}
                        @if($blog->thumbnail)
                            <div class="mb-4 rounded-4 overflow-hidden border" style="max-height: 440px; background: #f8faf8;">
                                <img src="{{ $blog->thumbnail_url }}" alt="{{ $blog->title }}" class="w-100 h-100 object-fit-cover">
                            </div>
                        @endif

                        {{-- Article Body --}}
                        <div class="article-content font-15 text-muted" style="line-height: 1.85;">
                            {!! $blog->body !!}
                        </div>

                    </article>

                    {{-- Related Posts --}}
                    @if(isset($related) && $related->count())
                        <div class="mt-4">
                            <h4 class="fw-bold mb-4" style="color: var(--kpv-dark);">Related Health Articles</h4>
                            <div class="row g-4">
                                @foreach($related as $post)
                                    <div class="col-md-4">
                                        <div class="bg-white rounded-4 overflow-hidden border shadow-sm h-100 d-flex flex-column" style="border-color: var(--kpv-border) !important;">
                                            <a href="{{ route('blog.show', $post->slug) }}" class="d-block" style="height: 140px; background: #eef3ef;">
                                                <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" class="w-100 h-100 object-fit-cover">
                                            </a>
                                            <div class="p-3 d-flex flex-column flex-grow-1">
                                                <h6 class="fw-bold font-13 mb-1">
                                                    <a href="{{ route('blog.show', $post->slug) }}" class="text-dark text-decoration-none">{{ Str::limit($post->title, 45) }}</a>
                                                </h6>
                                                <small class="text-muted mt-auto pt-2">{{ $post->published_at ? $post->published_at->format('M d, Y') : '' }}</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </section>

@endsection
