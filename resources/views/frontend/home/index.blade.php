@extends('layouts.app')

@section('title', setting('site_name', 'GastroWellness') . ' - Ayurvedic & Gastro Healthcare')

@section('content')

    {{-- ==============================================================
         1. GASTRO EDITORIAL 3D ARC HERO (Exact Match to Design)
    ============================================================== --}}
    @php
        $heroIds = [1, 2, 3, 4, 5, 6, 7];
        $heroProducts = \App\Models\Product::with('category')->whereIn('id', $heroIds)
            ->orderByRaw('FIELD(id, 1, 2, 3, 4, 5, 6, 7)')
            ->get();
        if ($heroProducts->count() < 7) {
            $heroProducts = \App\Models\Product::with('category')->active()->take(7)->get();
        }

        $arcClasses = [
            'gastro-arc-pos-1',
            'gastro-arc-pos-2',
            'gastro-arc-pos-3',
            'gastro-arc-pos-4',
            'gastro-arc-pos-5',
            'gastro-arc-pos-6',
            'gastro-arc-pos-7'
        ];

        $cardMeta = [
            0 => ['tag' => 'GUT HEALTH', 'cat' => 'Gut & Digestion Care', 'tagClass' => '', 'icon' => 'fa-leaf', 'rating' => '4.8', 'reviews' => '10'],
            1 => ['tag' => 'DOCTOR PRESCRIBED', 'cat' => 'Fissure & Piles Relief', 'tagClass' => 'tag-orange', 'icon' => 'fa-user-doctor', 'rating' => '4.7', 'reviews' => '10'],
            2 => ['tag' => 'PILES CARE', 'cat' => 'Piles & Anorectal Care', 'tagClass' => '', 'icon' => 'fa-seedling', 'rating' => '4.8', 'reviews' => '10'],
            3 => ['tag' => 'TOP RATED', 'cat' => 'Wound & Tissue Healing', 'tagClass' => 'tag-gold', 'icon' => '', 'rating' => '4.9', 'reviews' => '10'],
            4 => ['tag' => 'LIVER HEALTH', 'cat' => 'Acidity & Liver Support', 'tagClass' => '', 'icon' => 'fa-shield-halved', 'rating' => '4.7', 'reviews' => '10'],
            5 => ['tag' => 'DOCTOR PRESCRIBED', 'cat' => 'Fatty Liver & Detox', 'tagClass' => 'tag-orange', 'icon' => 'fa-user-doctor', 'rating' => '4.8', 'reviews' => '10'],
            6 => ['tag' => 'FISTULA CARE', 'cat' => 'Liver & Gut Wellness', 'tagClass' => '', 'icon' => 'fa-award', 'rating' => '4.9', 'reviews' => '10'],
        ];
    @endphp

    @php
        $bgDesktop = base_public_url('template/media/bg-img-5.webp') . '?v=' . (file_exists(public_path('template/media/bg-img-5.webp')) ? filemtime(public_path('template/media/bg-img-5.webp')) : time());
        $bgMobile = base_public_url('template/media/mob-bg-home.webp') . '?v=' . (file_exists(public_path('template/media/mob-bg-home.webp')) ? filemtime(public_path('template/media/mob-bg-home.webp')) : time());
    @endphp

    @push('styles')
        {{-- High Priority Preload for LCP Hero Background --}}
        <link rel="preload" as="image" href="{{ $bgMobile }}" media="(max-width: 767px)" fetchpriority="high">
        <link rel="preload" as="image" href="{{ $bgDesktop }}" media="(min-width: 768px)" fetchpriority="high">
    @endpush

    <style>
        .gastro-arc-hero-section {
            background-image: url('{{ $bgDesktop }}');
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
            image-rendering: -webkit-optimize-contrast;
        }
        @media (max-width: 767px) {
            .gastro-arc-hero-section {
                background-image: url('{{ $bgMobile }}') !important;
                background-size: cover !important;
                background-position: center top !important;
                background-repeat: no-repeat !important;
                padding-top: 75px !important;
                padding-bottom: 6px !important;
                min-height: auto !important;
            }
            .gastro-arc-stage-wrap {
                margin-top: 48px !important;
            }
            .gastro-badge-flanked {
                margin-bottom: 8px !important;
            }
            .gastro-hero-features-row {
                margin-bottom: 8px !important;
            }
        }
        @media (max-width: 359px) {
            .gastro-arc-hero-section {
                padding-top: 65px !important;
                padding-bottom: 6px !important;
                min-height: auto !important;
            }
            .gastro-arc-stage-wrap {
                margin-top: 40px !important;
            }
            .gastro-badge-flanked {
                margin-bottom: 6px !important;
            }
            .gastro-hero-features-row {
                margin-bottom: 6px !important;
            }
        }
    </style>

    <section class="gastro-arc-hero-section">
        <div class="container text-center position-relative" style="z-index: 2;">
            
            {{-- Top Badge --}}
            

            {{-- Compact Refined Heading in NEARING font --}}
            <h1 class="gastro-editorial-heading">
                Your Gut Deserves Expert Care
            </h1>

            {{-- Ornamental Gold Line with Botanical Leaf Motif --}}
            <div class="gastro-ornament-wrap">
                <div class="gastro-ornament-line"></div>
                <div class="gastro-ornament-leaf">
                    <svg width="22" height="18" viewBox="0 0 24 20" fill="#4CAF50">
                        <path d="M12 0 C12 6, 17 9, 22 9 C17 11, 14 15, 12 20 C10 15, 7 11, 2 9 C7 9, 12 6, 12 0 Z"/>
                    </svg>
                </div>
                <div class="gastro-ornament-line"></div>
            </div>

            {{-- Flanked Badge --}}
            <div class="gastro-badge-flanked">
                <div class="gastro-flank-line d-none d-sm-block"></div>
                <span class="gastro-editorial-badge m-0">
                    <i class="fa-solid fa-leaf text-success me-2 font-13"></i> AYURVEDIC WELLNESS BACKED BY 22+ YEARS OF EXPERIENCE
                </span>
                <div class="gastro-flank-line d-none d-sm-block"></div>
            </div>

            {{-- 4 Separate Trust Feature Cards with Different Light Colors --}}
            <div class="gastro-hero-features-row">
                {{-- Card 1: Supports Digestion (Light Mint Green) --}}
                <div class="gastro-feature-card gastro-card-green">
                    <div class="gastro-feature-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v20M8 6h8a2.5 2.5 0 0 1 0 5H8a2.5 2.5 0 0 0 0 5h8a2.5 2.5 0 0 1 0 5H8"/>
                        </svg>
                    </div>
                    <div class="gastro-feature-text">
                        <span>Supports</span>
                        <span>Digestion</span>
                    </div>
                </div>

                {{-- Card 2: Reduces Bloating (Light Warm Honey/Gold) --}}
                <div class="gastro-feature-card gastro-card-gold">
                    <div class="gastro-feature-icon">
                        <i class="fa-solid fa-wind"></i>
                    </div>
                    <div class="gastro-feature-text">
                        <span>Reduces</span>
                        <span>Bloating</span>
                    </div>
                </div>

                {{-- Card 3: Relieves Acidity (Light Medical Teal) --}}
                <div class="gastro-feature-card gastro-card-teal">
                    <div class="gastro-feature-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <div class="gastro-feature-text">
                        <span>Relieves</span>
                        <span>Acidity</span>
                    </div>
                </div>

                {{-- Card 4: Natural Ingredients (Light Soft Coral/Peach) --}}
                <div class="gastro-feature-card gastro-card-peach">
                    <div class="gastro-feature-icon">
                        <i class="fa-solid fa-leaf"></i>
                    </div>
                    <div class="gastro-feature-text">
                        <span>Natural</span>
                        <span>Ingredients</span>
                    </div>
                </div>
            </div>



        </div>

        {{-- 3D Arc Product Cards Stage (FULL WIDTH EDGE-TO-EDGE) --}}
        <div class="gastro-arc-stage-wrap">
            
            {{-- Prev / Next Nav Arrows --}}
            <button type="button" class="gastro-arc-nav-btn gastro-arc-prev" id="gastroHeroPrev" aria-label="Previous Products">
                <i class="fa-solid fa-chevron-left font-13"></i>
            </button>
            <button type="button" class="gastro-arc-nav-btn gastro-arc-next" id="gastroHeroNext" aria-label="Next Products">
                <i class="fa-solid fa-chevron-right font-13"></i>
            </button>

            {{-- Curved Arc Track --}}
            <div class="gastro-arc-track" id="gastroHeroTrack">
                @for ($repeat = 0; $repeat < 3; $repeat++)
                    @foreach ($heroProducts as $idx => $prod)
                        @php
                            $arcClass = $arcClasses[$idx] ?? 'gastro-arc-pos-4';
                            $meta = $cardMeta[$idx] ?? ['tag' => 'HERBAL CARE', 'tagClass' => '', 'icon' => 'fa-leaf', 'rating' => '4.8', 'reviews' => '100+'];
                        @endphp
                        <div class="gastro-arc-card {{ $repeat === 0 ? $arcClass : '' }}">
                            
                            {{-- Product Image with Natural Staging --}}
                            <a href="{{ route('product.show', $prod->slug) }}" class="gastro-arc-img-wrap text-decoration-none" title="{{ $prod->name }}">
                                <img src="{{ $prod->thumbnail_url }}" alt="{{ $prod->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/products/no-product.jpg') }}';">
                            </a>

                            {{-- Card Details --}}
                            <div class="gastro-arc-info">
                                <div class="gastro-arc-name" title="{{ $prod->name }}">
                                    <a href="{{ route('product.show', $prod->slug) }}">{{ $prod->name }}</a>
                                </div>
                                <div class="gastro-arc-category">
                                    {{ $prod->category ? $prod->category->name : ($meta['cat'] ?? 'Ayurvedic Wellness') }}
                                </div>
                                {{--
                                <div class="gastro-arc-rating">
                                    <i class="fa-solid fa-star"></i> {{ $meta['rating'] }} <span class="reviews-count">({{ $meta['reviews'] }} reviews)</span>
                                </div>
                                --}}
                                <div class="gastro-arc-bottom-row">
                                    <div class="gastro-arc-prices">
                                        <span class="gastro-arc-price">{{ money($prod->effective_price) }}</span>
                                        @if($prod->sale_price && $prod->sale_price < $prod->price)
                                            <span class="gastro-arc-old-price">{{ money($prod->price) }}</span>
                                        @endif
                                    </div>
                                    <button type="button" class="gastro-arc-cart-btn btn-add-to-cart" data-product-id="{{ $prod->id }}" title="Add {{ $prod->name }} to Cart">
                                        <i class="fa-solid fa-cart-shopping font-12"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endfor
            </div>

        </div>
    </section>


    {{-- ==============================================================
         2. TARGETED SOLUTIONS / SHOP BY HEALTH CONCERN (DYNAMIC FROM DB)
    ============================================================== --}}
    @php
        $concernConfig = [
            'piles' => [
                'subtitle' => 'Soothing care for pain-free living',
                'card_bg' => '#FFF5F6',
                'border_color' => '#FED2D8',
                'arrow_bg' => '#FFE4E6',
                'arrow_color' => '#E11D48',
                'fallback_img' => base_public_url('template/media/concerns/piles-care.png'),
            ],
            'fistula' => [
                'subtitle' => 'Advanced support for lasting relief',
                'card_bg' => '#FFFBF0',
                'border_color' => '#FEE0A5',
                'arrow_bg' => '#FEF3C7',
                'arrow_color' => '#D97706',
                'fallback_img' => base_public_url('template/media/concerns/fistula-care.png'),
            ],
            'fissure' => [
                'subtitle' => 'Gentle healing for comfort',
                'card_bg' => '#F8F6FF',
                'border_color' => '#E2D6FE',
                'arrow_bg' => '#EDE9FE',
                'arrow_color' => '#7C3AED',
                'fallback_img' => base_public_url('template/media/concerns/fissure-care.png'),
            ],
            'pilonidal' => [
                'subtitle' => 'Effective care for recurring issues',
                'card_bg' => '#F0FDF6',
                'border_color' => '#BEF2D4',
                'arrow_bg' => '#D1FAE5',
                'arrow_color' => '#059669',
                'fallback_img' => base_public_url('template/media/concerns/pilonidal-sinus.png'),
            ],
            'ksharsutra' => [
                'subtitle' => 'Ancient wisdom for modern healing',
                'card_bg' => '#F7FCF0',
                'border_color' => '#D4F0B8',
                'arrow_bg' => '#ECFCCB',
                'arrow_color' => '#65A30D',
                'fallback_img' => base_public_url('template/media/concerns/ksharsutra-therapy.png'),
            ],
            'anorectal' => [
                'subtitle' => 'Daily support for better health',
                'card_bg' => '#F0F7FF',
                'border_color' => '#C2E0FD',
                'arrow_bg' => '#E0F2FE',
                'arrow_color' => '#0284C7',
                'fallback_img' => base_public_url('template/media/concerns/anorectal-wellness.png'),
            ],
            'liver' => [
                'subtitle' => 'Cleanse, protect and stay healthy',
                'card_bg' => '#FFF6F0',
                'border_color' => '#FED2B3',
                'arrow_bg' => '#FFEDD5',
                'arrow_color' => '#EA580C',
                'fallback_img' => base_public_url('template/media/concerns/liver-health.png'),
            ],
            'gut' => [
                'subtitle' => 'Balance your gut for a healthier you',
                'card_bg' => '#F0FCF4',
                'border_color' => '#BAF0CC',
                'arrow_bg' => '#DCFCE7',
                'arrow_color' => '#16A34A',
                'fallback_img' => base_public_url('template/media/concerns/gut-health.png'),
            ],
        ];

        $preferredOrder = ['piles', 'fistula', 'fissure', 'pilonidal', 'ksharsutra', 'anorectal', 'liver', 'gut'];

        $categoriesToDisplay = collect();
        if (isset($featuredCategories) && $featuredCategories->isNotEmpty()) {
            $categoriesToDisplay = $featuredCategories->sortBy(function($c) use ($preferredOrder) {
                $slug = strtolower($c->slug . ' ' . $c->name);
                foreach ($preferredOrder as $idx => $key) {
                    if (Str::contains($slug, $key)) {
                        return $idx;
                    }
                }
                return 99;
            });
        }
    @endphp
<!-- 
    <section class="gastro-concern-section">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gastro-concern-header mb-3">
                <div>
                    <span class="gastro-concern-tag">Targeted Solutions</span>
                    <h3 class="gastro-concern-heading">Shop By Health Concern</h3>
                </div>
                <div>
                    <a href="{{ route('shop') }}" class="gastro-concern-all-link">
                        <span>View All</span>
                        <i class="fa-solid fa-arrow-right font-11"></i>
                    </a>
                </div>
            </div>

            <div class="row g-3 gastro-concern-row">
                @if ($categoriesToDisplay->isNotEmpty())
                    @foreach ($categoriesToDisplay as $cat)
                        @php
                            $matchedKey = null;
                            $catStr = strtolower($cat->slug . ' ' . $cat->name);
                            foreach ($preferredOrder as $key) {
                                if (Str::contains($catStr, $key)) {
                                    $matchedKey = $key;
                                    break;
                                }
                            }
                            $conf = $matchedKey && isset($concernConfig[$matchedKey]) ? $concernConfig[$matchedKey] : [
                                'subtitle' => $cat->description ? Str::limit(strip_tags($cat->description), 35) : 'Holistic Ayurvedic care & relief',
                                'card_bg' => '#F6F9F6',
                                'border_color' => '#DCE5DD',
                                'arrow_bg' => '#EBF5EC',
                                'arrow_color' => '#1A5D38',
                                'fallback_img' => base_public_url('template/media/category/c-1.png'),
                            ];

                            // Dynamic image directly from database
                            $displayImg = $cat->image ? $cat->image_url : ($conf['fallback_img'] ?? base_public_url('template/media/category/c-1.png'));
                        @endphp
                        <div class="col-xl-3 col-lg-3 col-md-6 gastro-concern-col">
                            <a href="{{ route('shop.category', $cat->slug) }}" class="gastro-concern-card" style="background-color: {{ $conf['card_bg'] }}; border-color: {{ $conf['border_color'] }};">
                                <div class="concern-icon-wrapper">
                                    <img src="{{ $displayImg }}" alt="{{ $cat->name }}" class="concern-icon-img" loading="lazy" onerror="this.onerror=null;this.src='{{ $conf['fallback_img'] ?? base_public_url('template/media/category/c-1.png') }}';">
                                </div>
                                <div class="concern-text-content">
                                    <div class="concern-title">{{ $cat->name }}</div>
                                    <div class="concern-desc">{{ $conf['subtitle'] }}</div>
                                </div>
                                <div class="concern-arrow-btn" style="background: {{ $conf['arrow_bg'] }}; color: {{ $conf['arrow_color'] }};">
                                    <svg width="12" height="12" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3.33334 8H12.6667M12.6667 8L8.00001 3.33334M12.6667 8L8.00001 12.6667" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- Mobile Modern Scroller Controls (Active Dots + Counter + Touch/Arrow Controls) --}}
            <div class="gastro-concern-mobile-footer d-flex d-md-none align-items-center justify-content-between mt-2 pt-1 px-1">
                <div class="gastro-concern-dots d-flex align-items-center gap-1">
                    @foreach ($categoriesToDisplay as $idx => $c)
                        <span class="concern-dot {{ $idx === 0 ? 'active' : '' }}" data-index="{{ $idx }}"></span>
                    @endforeach
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="font-11 fw-bold text-dark">
                        <span id="concern-current-num" style="color: #064E3B;">1</span> / {{ $categoriesToDisplay->count() }}
                    </span>
                    <div class="d-flex align-items-center gap-1">
                        <button type="button" class="gastro-concern-nav-btn" onclick="scrollConcernCards(-1)" aria-label="Previous Concern">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button type="button" class="gastro-concern-nav-btn" onclick="scrollConcernCards(1)" aria-label="Next Concern">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <script>
        (function() {
            const row = document.querySelector('.gastro-concern-row');
            if (!row) return;

            window.scrollConcernCards = function(dir) {
                const card = row.querySelector('.gastro-concern-col');
                const step = card ? (card.offsetWidth + 16) : row.offsetWidth;
                row.scrollBy({ left: dir * step, behavior: 'smooth' });
            };

            const dots = document.querySelectorAll('.gastro-concern-dots .concern-dot');
            const counterEl = document.getElementById('concern-current-num');
            const cards = row.querySelectorAll('.gastro-concern-col');

            dots.forEach((dot, idx) => {
                dot.style.cursor = 'pointer';
                dot.addEventListener('click', function() {
                    const card = row.querySelector('.gastro-concern-col');
                    const step = card ? (card.offsetWidth + 16) : row.offsetWidth;
                    row.scrollTo({ left: idx * step, behavior: 'smooth' });
                });
            });

            if (cards.length > 0 && dots.length > 0) {
                let ticking = false;
                row.addEventListener('scroll', function() {
                    if (!ticking) {
                        window.requestAnimationFrame(function() {
                            const scrollLeft = row.scrollLeft;
                            const cardWidth = (cards[0].offsetWidth + 16) || row.offsetWidth;
                            const activeIdx = Math.min(Math.round(scrollLeft / cardWidth), cards.length - 1);
                            
                            dots.forEach((dot, i) => {
                                dot.classList.toggle('active', i === activeIdx);
                            });
                            if (counterEl) {
                                counterEl.textContent = (activeIdx + 1);
                            }
                            ticking = false;
                        });
                        ticking = true;
                    }
                }, { passive: true });
            }
        })();
    </script>


    {{-- ==============================================================
         3. CLINICAL HERITAGE & HEALTHCARE FOCUS (CPF 22+ YEARS) - ABOUT GASTRO WELLNESS
    ============================================================== --}}
    <!-- <section class="py-5 bg-white border-top border-bottom" style="border-color: #B8DFC7 !important;">
        <div class="container">
            <div class="row align-items-center g-5">
                
                {{-- Left Side: Heritage & Story (Exact Original Text, Sharp & Clean Presentation) --}}
                <div class="col-lg-6">
                    <span class="badge px-3 py-2 rounded-pill mb-3" style="background: #EFF8F1; color: #087A45; border: 1px solid #B8DFC7; font-weight: 700; font-size: 12.5px; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-leaf me-1"></i> ABOUT GASTRO WELLNESS
                    </span>

                    <h2 class="gastro-concern-heading mb-3">
                        Trusted Gastroenterology &amp; Proctology Care
                    </h2>

                    <p class="mb-3" style="color: #334155; font-size: 15px; line-height: 1.75;">
                        <strong style="color: #064E3B;">Gastro Wellness Pvt. Ltd.</strong> is a healthcare-focused pharmaceutical and wellness company dedicated to improving the lives of patients suffering from anorectal disorders, gastrointestinal diseases, and liver-related conditions.
                    </p>

                    <p class="mb-4" style="color: #334155; font-size: 15px; line-height: 1.75;">
                        Backed by more than <strong style="color: #064E3B;">22 years of clinical excellence</strong> and the trusted foundation of <strong style="color: #064E3B;">Centre for Piles and Fistula (CPF)</strong>, our mission is to provide effective, trusted, and doctor-recommended healthcare solutions that improve quality of life and promote long-term digestive wellness.
                    </p>

                    <div class="p-4 rounded-3 mb-4 shadow-sm" style="background: #EFF8F1; border: 1px solid #B8DFC7; border-left: 4px solid #087A45;">
                        <div class="fw-bold mb-2" style="color: #064E3B; font-size: 15px; line-height: 1.45;">
                            Centre for Piles, Fistula, Gastro &amp; Liver &mdash; Delhi NCR's First Integrated Centre for Anorectal Care
                        </div>
                        <p class="mb-0" style="color: #475569; font-size: 14px; line-height: 1.7;">
                            We are the first centre in Delhi/NCR to offer time-tested Ayurvedic therapies combined with Modern Advanced Laser treatments for complete cure of all ano-rectal disorders like Piles, Fistula, Fissure, Rectal Polyp, Pilonidal Sinus etc.
                        </p>
                    </div>

                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: #FFFFFF; border: 1.5px solid #B8DFC7; box-shadow: 0 2px 8px rgba(6, 78, 59, 0.05);">
                        <i class="fa-solid fa-circle-check fs-5 flex-shrink-0" style="color: #16A05A;"></i>
                        <span style="color: #064E3B; font-size: 14px; font-weight: 600; line-height: 1.5;">
                            At CPF, get a cashless treatment facility, No-Cost EMI options, and get treated in just a 20-minute procedure.
                        </span>
                    </div>
                </div>

                {{-- Right Side: Health Focus Grid (Same Design, New 8 Care Focus Areas) --}}
                <div class="col-lg-6">
                    <div class="p-4 p-md-5 rounded-4" style="background: linear-gradient(135deg, #064E3B 0%, #087A45 100%); color: #FFFFFF; box-shadow: 0 15px 35px rgba(6, 78, 59, 0.25);">
                        <h4 class="gastro-concern-heading text-white mb-2" style="font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important; font-size: 24px !important; font-weight: 800 !important; letter-spacing: -0.4px !important; color: #FFFFFF !important;">Our Healthcare Focus</h4>
                        <p class="text-white mb-4 font-14" style="font-family: 'Plus Jakarta Sans', sans-serif !important; color: #E2ECE5 !important; font-size: 14.5px !important; font-weight: 500 !important; opacity: 1;">Targeted treatments developed specifically for:</p>
                        
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="gastro-focus-box">
                                    <i class="fa-solid fa-circle-check fs-5 flex-shrink-0"></i>
                                    <span>Piles (Hemorrhoids)</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="gastro-focus-box">
                                    <i class="fa-solid fa-circle-check fs-5 flex-shrink-0"></i>
                                    <span>Fissure &amp; Fistula</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="gastro-focus-box">
                                    <i class="fa-solid fa-circle-check fs-5 flex-shrink-0"></i>
                                    <span>Constipation</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="gastro-focus-box">
                                    <i class="fa-solid fa-circle-check fs-5 flex-shrink-0"></i>
                                    <span>Digestive Disorders</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="gastro-focus-box">
                                    <i class="fa-solid fa-circle-check fs-5 flex-shrink-0"></i>
                                    <span>Acidity &amp; Gas</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="gastro-focus-box">
                                    <i class="fa-solid fa-circle-check fs-5 flex-shrink-0"></i>
                                    <span>Liver health and Wellness</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="gastro-focus-box">
                                    <i class="fa-solid fa-circle-check fs-5 flex-shrink-0"></i>
                                    <span>Fatty Liver</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="gastro-focus-box">
                                    <i class="fa-solid fa-circle-check fs-5 flex-shrink-0"></i>
                                    <span>Gut Health &amp; Wellness</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 text-center text-sm-start">
                            <a href="{{ route('shop') }}" class="cus-btn-accent">
                                Consult Solutions <i class="fa-solid fa-angle-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section> -->


    {{-- ==============================================================
         4. BEST SELLERS & TOP DOCTOR RECOMMENDED MEDICINES
    ============================================================== --}}
    @if ($bestSellers->count() || $trendingProducts->count())
        <section class="gastro-bestsellers-section" style="background-color: #EFF8F1; border-top: 1px solid #B8DFC7; border-bottom: 1px solid #B8DFC7;">
            <div class="container">
                <div class="d-flex align-items-end justify-content-between mb-4">
                    <div>
                        <span class="gastro-section-tag">Doctor Recommended Formulations</span>
                        <h3 class="gastro-concern-heading mb-1">Best Selling Gastro Remedies</h3>
                        <p class="mb-0" style="color: #0F172A; font-size: 14.5px; font-weight: 500;">
                            Clinically trusted formulations chosen by thousands of patients across India for fast, natural relief.
                        </p>
                    </div>
                    <a href="{{ route('shop') }}" class="gastro-concern-all-link d-none d-sm-inline-flex">
                        <span>All Products</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="row g-3">
                    @php $displayProducts = $bestSellers->count() ? $bestSellers : $trendingProducts; @endphp
                    @foreach ($displayProducts->take(8) as $product)
                        @include('partials.product-card', ['product' => $product, 'colClass' => 'col-xl-3 col-lg-4 col-md-6 col-6'])
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('shop') }}" class="gastro-view-all-btn">
                        <span>View All Products</span>
                        <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif





    {{-- ==============================================================
         5. SPECIAL PROMO / DAILY DEALS (WITH TIMER)
    ============================================================== --}}
    @if ($saleProducts->count())
        <section class="gastro-deals-section position-relative overflow-hidden" style="background: linear-gradient(135deg, #064E3B 0%, #087A45 100%); color: #FFFFFF;">
            <div class="container">
                <div class="row align-items-center mb-3 mb-md-4">
                    <div class="col-12 text-start mb-2 mb-md-0">
                        <span class="badge px-3 py-1 rounded-pill fw-bold font-12 mb-2" style="background: #B8DFC7; color: #064E3B; font-family: 'Plus Jakarta Sans', sans-serif !important; letter-spacing: 0.6px;">EXCLUSIVE WELLNESS DEALS</span>
                        <h2 class="gastro-concern-heading text-white mb-1" style="font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important; font-size: 26px !important; font-weight: 800 !important; letter-spacing: -0.4px !important; line-height: 1.25 !important; color: #FFFFFF !important;">Your Health Deserves the Best</h2>
                        <p class="text-white mb-0" style="font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important; color: #E2ECE5 !important; font-size: 14.5px !important; font-weight: 500 !important; opacity: 1;">Explore Ayurvedic wellness essentials at special prices.</p>
                    </div>
                </div>

                <div class="row g-2 g-md-3">
                    @foreach ($saleProducts->take(4) as $product)
                        @include('partials.product-card', ['product' => $product, 'colClass' => 'col-xl-3 col-lg-4 col-md-6 col-6'])
                    @endforeach
                </div>

                {{-- Bottom CTA Button --}}
                <div class="text-center mt-3 mt-md-4">
                    <a href="{{ route('shop') }}" class="cus-btn-accent">
                        View All Sale Deals &rarr;
                    </a>
                </div>
            </div>
        </section>
    @endif


    {{-- ==============================================================
         6. OFFICIAL CERTIFICATIONS (AYUSH, GMP, CLEAN STANDARDS)
    ============================================================== --}}
    <section class="py-4 py-md-5" style="background: #EFF8F1; border-top: 1px solid #B8DFC7; border-bottom: 1px solid #B8DFC7;">
        <div class="container">
            <div class="text-start mb-3 mb-md-4">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 gastro-cert-header-badge" style="background: #FFFFFF; border: 1px solid #B8DFC7; color: #087A45; font-weight: 700; font-size: 12.5px;">
                    <i class="fa-solid fa-circle-check" style="color: #16A05A;"></i> 100% VERIFIED & DOCTOR RECOMMENDED
                </div>
                <h2 class="gastro-concern-heading mb-1">Our Quality Standards &amp; Certifications</h2>
                <p class="mb-0 gastro-cert-subtitle" style="color: #0F172A; max-width: 720px; font-size: 14.5px; font-weight: 500;">
                    We hold ourselves to the highest pharmacological benchmarks so you can be confident about purity, potency, and safety.
                </p>
            </div>

            <div class="row g-2 g-md-4 justify-content-center">
                {{-- AYUSH --}}
                <div class="col-6 col-lg-3">
                    <div class="gastro-cert-card">
                        <div>
                            <span class="gastro-cert-badge">Govt. Verified</span>
                            <div class="gastro-cert-img-pod">
                                <img src="{{ base_public_url('assets/img/ayush_bharat.png') }}" alt="Ministry of AYUSH" loading="lazy" decoding="async" width="80" height="80">
                            </div>
                            <h6 class="gastro-cert-title">Ministry of AYUSH</h6>
                            <p class="gastro-cert-desc">Certified herbal protocols</p>
                        </div>
                        <div class="gastro-cert-check">
                            <i class="fa-solid fa-circle-check"></i> 100% Certified
                        </div>
                    </div>
                </div>

                {{-- GMP --}}
                <div class="col-6 col-lg-3">
                    <div class="gastro-cert-card">
                        <div>
                            <span class="gastro-cert-badge">Manufacturing Standard</span>
                            <div class="gastro-cert-img-pod">
                                <img src="{{ base_public_url('assets/img/GMP_Certified.png') }}" alt="GMP Certified" loading="lazy" decoding="async">
                            </div>
                            <h6 class="gastro-cert-title">WHO-GMP Facility</h6>
                            <p class="gastro-cert-desc">Strict hygienic production</p>
                        </div>
                        <div class="gastro-cert-check">
                            <i class="fa-solid fa-circle-check"></i> WHO Approved
                        </div>
                    </div>
                </div>

                {{-- Zero Sugar --}}
                <div class="col-6 col-lg-3">
                    <div class="gastro-cert-card">
                        <div>
                            <span class="gastro-cert-badge">Pure &amp; Safe</span>
                            <div class="gastro-cert-img-pod">
                                <img src="{{ base_public_url('assets/img/No_Added_Sugar_BLACK.png') }}" alt="No Added Sugar" loading="lazy" decoding="async">
                            </div>
                            <h6 class="gastro-cert-title">No Added Sugar</h6>
                            <p class="gastro-cert-desc">Diabetic safe ingredients</p>
                        </div>
                        <div class="gastro-cert-check">
                            <i class="fa-solid fa-circle-check"></i> 0% Added Sugar
                        </div>
                    </div>
                </div>

                {{-- Chemical Free --}}
                <div class="col-6 col-lg-3">
                    <div class="gastro-cert-card">
                        <div>
                            <span class="gastro-cert-badge">100% Clean</span>
                            <div class="gastro-cert-img-pod">
                                <img src="{{ base_public_url('assets/img/No_Artificial_Flavour_or_Colour_BLACK.png') }}" alt="No Artificial Colors" loading="lazy" decoding="async">
                            </div>
                            <h6 class="gastro-cert-title">No Harmful Chemicals</h6>
                            <p class="gastro-cert-desc">Zero artificial colors or flavours</p>
                        </div>
                        <div class="gastro-cert-check">
                            <i class="fa-solid fa-circle-check"></i> 100% Pure Herbs
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ==============================================================
         7. PATIENT STORIES & TESTIMONIALS
    ============================================================== --}}
    @if ($testimonials->count())
        <section class="py-5 bg-white">
            <div class="container">
                <div class="text-center mb-5">
                    <span class="badge px-3 py-1 rounded-pill mb-2" style="background: var(--kpv-primary-subtle); color: var(--kpv-primary); font-weight: 700; font-size: 12px;">
                        💬 VERIFIED PATIENT STORIES
                    </span>
                    <h2 class="fw-bold" style="color: var(--kpv-dark);">Trusted by Over 50,000+ Customers</h2>
                    <p class="text-muted" style="max-width: 580px; margin: 0 auto; font-size: 14.5px;">
                        Read real recovery stories and feedback from patients across the country.
                    </p>
                </div>

                <div class="row g-4">
                    @foreach ($testimonials->take(3) as $t)
                        <div class="col-lg-4 col-md-6">
                            <div class="p-4 rounded-4 h-100 border shadow-sm" style="background: #FAFCFA; border-color: var(--kpv-border) !important;">
                                <div class="text-warning mb-3 font-14">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i class="fa-solid fa-star{{ $i < $t->rating ? '' : ' text-muted opacity-25' }}"></i>
                                    @endfor
                                    <span class="badge ms-2 font-11" style="background: #EFF8F1; color: #087A45; border: 1px solid #B8DFC7;">Verified Buyer</span>
                                </div>
                                <p class="text-muted font-14" style="line-height: 1.7; min-height: 75px;">
                                    "{{ Str::limit($t->message, 180) }}"
                                </p>
                                <div class="d-flex align-items-center gap-3 pt-3 border-top">
                                    <div style="width: 44px; height: 44px; border-radius: 50%; background: #EFF8F1; color: #087A45; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                        {{ substr($t->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold font-14 text-dark">{{ $t->name }}</div>
                                        <small class="text-muted">{{ $t->designation ?? 'Verified Patient' }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif


    {{-- ==============================================================
         8. LATEST AYURVEDA & HEALTHCARE BLOGS
    ============================================================== --}}
    @if ($latestBlogs->count())
        <section class="py-5" style="background-color: var(--kpv-bg);">
            <div class="container">
                <div class="d-flex align-items-end justify-content-between mb-4">
                    <div>
                        <span class="text-uppercase fw-bold font-12" style="color: #087A45; letter-spacing: 1px;">Doctor Knowledge Hub</span>
                        <h3 class="fw-bold m-0" style="color: var(--kpv-dark);">Latest Gut Health & Ayurveda Articles</h3>
                    </div>
                    <a href="{{ route('blog.index') }}" class="text-success fw-bold text-decoration-none font-14 d-none d-sm-inline">
                        View All Articles &rarr;
                    </a>
                </div>

                <div class="row g-4">
                    @foreach ($latestBlogs as $blog)
                        <div class="col-lg-4 col-md-6">
                            <div class="bg-white rounded-4 overflow-hidden border shadow-sm h-100 d-flex flex-column" style="border-color: var(--kpv-border) !important;">
                                <a href="{{ route('blog.show', $blog->slug) }}" class="d-block overflow-hidden" style="aspect-ratio: 16/9; background: #eef3ef;">
                                    <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/blogs/blog-1.png') }}';">
                                </a>
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <div class="d-flex align-items-center gap-3 font-12 text-muted mb-2">
                                        <span><i class="fa-regular fa-calendar text-success me-1"></i> {{ $blog->published_at ? $blog->published_at->format('M d, Y') : date('M d, Y') }}</span>
                                        <span>&bull;</span>
                                        <span><i class="fa-regular fa-clock text-success me-1"></i> 4 min read</span>
                                    </div>
                                    <h5 class="fw-bold mb-2">
                                        <a href="{{ route('blog.show', $blog->slug) }}" class="text-dark text-decoration-none">{{ Str::limit($blog->title, 65) }}</a>
                                    </h5>
                                    <p class="text-muted font-13 mb-3 flex-grow-1">
                                        {{ Str::limit(strip_tags($blog->content ?? $blog->excerpt), 110) }}
                                    </p>
                                    <a href="{{ route('blog.show', $blog->slug) }}" class="text-success fw-bold text-decoration-none font-13">
                                        Read Full Guide &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const track = document.getElementById('gastroHeroTrack');
    if (!track) return;

    const cardWidth = 228;
    const cardGap = 26;
    const step = cardWidth + cardGap; // 254px
    const totalOriginalCards = 7;
    const oneSetWidth = totalOriginalCards * step; // 1778px
    let autoSlideTimer = null;
    let isHovered = false;
    let isSliding = false;

    // Update 3D arc transforms and dynamically curve cards on both Desktop & Mobile
    function updateArc() {
        if (!track) return;
        track.scrollTop = 0; // Lock vertical scroll permanently

        const cards = track.querySelectorAll('.gastro-arc-card');
        if (!cards.length) return;

        const isMobile = window.innerWidth < 768;
        const trackRect = track.getBoundingClientRect();
        const centerX = trackRect.left + trackRect.width / 2;
        
        let closestCard = null;
        let minDistance = Infinity;

        // Card step for relative distance calculations
        const currentStep = isMobile ? (cards[0].offsetWidth + (window.innerWidth <= 359 ? 10 : 12)) : step;

        cards.forEach(card => {
            const cardRect = card.getBoundingClientRect();
            const cardCenter = cardRect.left + cardRect.width / 2;
            const dist = Math.abs(centerX - cardCenter);

            if (dist < minDistance) {
                minDistance = dist;
                closestCard = card;
            }

            // Relative offset in card units from center (-4 to +4)
            const rel = Math.max(-4, Math.min(4, (cardCenter - centerX) / currentStep));

            if (isMobile) {
                // Curved Arc for Mobile View (gentle parabolic curve maintaining clean card spacing)
                const yOffset = (rel * rel * 4.2);
                const rot = Math.max(-5, Math.min(5, rel * 3.2));
                const scale = Math.max(0.96, Math.min(1.02, 1.01 - (Math.abs(rel) * 0.02)));

                if (!card.matches(':hover')) {
                    card.style.transform = `translate3d(0, ${yOffset.toFixed(1)}px, 0) rotate(${rot.toFixed(1)}deg) scale(${scale.toFixed(2)})`;
                }
            } else {
                // Desktop Arc Curve
                const yOffset = -2 + (rel * rel * 4.8);
                const rot = Math.max(-6.5, Math.min(6.5, rel * 2.2));
                const scale = Math.max(0.93, Math.min(1.07, 1.06 - (Math.abs(rel) * 0.035)));

                if (!card.matches(':hover')) {
                    card.style.transform = `translate3d(0, ${yOffset.toFixed(1)}px, 0) rotate(${rot.toFixed(1)}deg) scale(${scale.toFixed(2)})`;
                }
            }
        });

        // Keep all cards with clean neutral border - no yellow outline
        cards.forEach(c => c.classList.remove('highlighted-center'));
    }

    // Snappy, silky smooth slide transition (Fast, crisp, natural deceleration)
    function snappySlideTo(targetX, duration = 460, callback) {
        if (!track) return;
        const startX = track.scrollLeft;
        const distance = targetX - startX;
        const startTime = performance.now();
        isSliding = true;

        function stepFrame(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // easeOutCubic: snappy quick response that glides smoothly into place
            const ease = 1 - Math.pow(1 - progress, 3);
            track.scrollLeft = startX + (distance * ease);
            track.scrollTop = 0;
            updateArc();

            if (progress < 1) {
                requestAnimationFrame(stepFrame);
            } else {
                track.scrollLeft = targetX;
                track.scrollTop = 0;
                updateArc();
                isSliding = false;
                if (callback) callback();
            }
        }

        requestAnimationFrame(stepFrame);
    }

    // Manual slide to next card (instant response on button click)
    function manualSlideNext() {
        if (isSliding || !track) return;

        const isMobile = window.innerWidth < 768;
        const cards = track.querySelectorAll('.gastro-arc-card');
        const currentStep = isMobile ? (cards[0] ? cards[0].offsetWidth + (window.innerWidth <= 359 ? 8 : 12) : 175) : step;
        const currentOneSet = isMobile ? (currentStep * totalOriginalCards) : oneSetWidth;

        // If approaching the end of the cloned sets, seamlessly wrap around
        if (track.scrollLeft >= currentOneSet * 2) {
            track.scrollLeft -= currentOneSet;
        }

        snappySlideTo(track.scrollLeft + currentStep, 420);
    }

    // Auto-slide to next card (timer based, pauses when hovering)
    function autoSlideNext() {
        if (isHovered || isSliding || !track) return;
        manualSlideNext();
    }

    // Slide to previous card smoothly
    function manualSlidePrev() {
        if (isSliding || !track) return;

        const isMobile = window.innerWidth < 768;
        const cards = track.querySelectorAll('.gastro-arc-card');
        const currentStep = isMobile ? (cards[0] ? cards[0].offsetWidth + (window.innerWidth <= 359 ? 8 : 12) : 175) : step;
        const currentOneSet = isMobile ? (currentStep * totalOriginalCards) : oneSetWidth;

        // If approaching start, seamlessly wrap forward
        if (track.scrollLeft <= 30) {
            track.scrollLeft += currentOneSet;
        }

        snappySlideTo(track.scrollLeft - currentStep, 420);
    }

    function startAutoSlide() {
        if (autoSlideTimer) clearInterval(autoSlideTimer);
        autoSlideTimer = setInterval(autoSlideNext, 2800);
    }

    function stopAutoSlide() {
        if (autoSlideTimer) {
            clearInterval(autoSlideTimer);
            autoSlideTimer = null;
        }
    }

    // Scroll listeners: keep vertical scroll locked to 0 and recalculate 3D arc
    track.addEventListener('scroll', () => {
        track.scrollTop = 0;
        if (!isSliding) {
            requestAnimationFrame(updateArc);
        }
    }, { passive: true });

    track.addEventListener('wheel', () => {
        track.scrollTop = 0;
    }, { passive: true });

    // Pause timer ONLY when hovering cards
    $(document).on('mouseenter', '.gastro-arc-card', function() {
        isHovered = true;
    });
    $(document).on('mouseleave', '.gastro-arc-card', function() {
        isHovered = false;
    });

    // Touch support: pause when touching, resume shortly after
    track.addEventListener('touchstart', () => {
        isHovered = true;
    }, { passive: true });
    track.addEventListener('touchend', () => {
        setTimeout(() => { isHovered = false; }, 2000);
    }, { passive: true });

    // Prev / Next button clicks (always active, not blocked by isHovered)
    $('#gastroHeroPrev').on('click', function(e) {
        e.preventDefault();
        manualSlidePrev();
        startAutoSlide();
    });

    $('#gastroHeroNext').on('click', function(e) {
        e.preventDefault();
        manualSlideNext();
        startAutoSlide();
    });

    // Initial setup: center the track on card 4 on desktop, align to first set on mobile
    setTimeout(() => {
        track.scrollTop = 0;
        const cards = track.querySelectorAll('.gastro-arc-card');
        if (window.innerWidth >= 768 && cards.length >= 4) {
            const card4 = cards[3];
            const trackRect = track.getBoundingClientRect();
            const targetScroll = card4.offsetLeft - (trackRect.width / 2) + (card4.offsetWidth / 2);
            track.scrollLeft = Math.max(0, targetScroll);
        } else {
            track.scrollLeft = 0;
        }
        updateArc();
        startAutoSlide();
    }, 200);

    // Responsive recalculation
    window.addEventListener('resize', () => {
        requestAnimationFrame(updateArc);
    }, { passive: true });
});
</script>
@endpush
