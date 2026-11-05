@extends('layouts.app')

@section('title', $page->meta_title ?: $page->title)
@section('meta_description', $page->meta_description ?? '')

@section('content')

    {{-- Title Banner --}}
    <section class="py-4 page-title-banner border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h2 class="fw-bold mb-1" style="color: var(--kpv-dark);">{{ $page->title }}</h2>
                </div>
                <div class="col-md-5 text-md-end mt-2 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                            <li class="breadcrumb-item active text-success fw-bold" aria-current="page">{{ $page->title }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Page Body --}}
    <section class="py-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="p-4 p-md-5 bg-white rounded-4 border shadow-sm font-15 text-muted" style="line-height: 1.85; border-color: var(--kpv-border) !important;">
                        {!! $page->content !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
