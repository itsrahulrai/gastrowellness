<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $seoRouteMap = [
            'home'        => 'home',
            'shop'        => 'shop',
            'blog.index'  => 'blog',
            'about'       => 'about',
            'profile'     => 'profile',
            'contact'     => 'contact',
            'faq'         => 'faq',
            'order.track' => 'order.track',
        ];
        $currentRouteName = request()->route()?->getName();
        $matchedSeoKey    = $seoRouteMap[$currentRouteName] ?? null;
        $seoPageData      = null;
        if ($matchedSeoKey) {
            try {
                $seoPageData = \App\Models\SeoPage::cachedMap()[$matchedSeoKey] ?? null;
            } catch (\Throwable $e) {
                $seoPageData = null;
            }
        }

        $rawSeoTitle = !empty($seoPageData['meta_title'])
            ? $seoPageData['meta_title']
            : View::getSection('title', setting('meta_title', 'GastroWellness - Ayurvedic & Gastro Healthcare'));
        $rawSeoTitle = trim(html_entity_decode($rawSeoTitle, ENT_QUOTES, 'UTF-8'));
        $seoTitle = \Illuminate\Support\Str::limit($rawSeoTitle, 60, '');

        $rawSeoDesc = !empty($seoPageData['meta_description'])
            ? $seoPageData['meta_description']
            : View::getSection('meta_description', setting('meta_description', 'Premium Ayurvedic gastro wellness solutions formulated by CPF doctors for piles, fissure, fistula, liver & digestive health.'));
        $rawSeoDesc = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($rawSeoDesc, ENT_QUOTES, 'UTF-8'))));
        $seoDesc = \Illuminate\Support\Str::limit($rawSeoDesc, 158, '...');

        $seoKeywords = !empty($seoPageData['meta_keywords'])
            ? $seoPageData['meta_keywords']
            : View::getSection('meta_keywords', setting('meta_keywords', 'ayurveda, gastro care, piles treatment, fissure, fistula, liver detox, digestive health, gastrowellness'));

        $seoRobots = !empty($seoPageData['meta_robots'])
            ? $seoPageData['meta_robots']
            : View::getSection('meta_robots', setting('meta_robots', 'index, follow'));
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="author" content="GastroWellness">
    <meta name="publisher" content="GastroWellness">
    <meta name="robots" content="{{ $seoRobots }}">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    {{-- OpenGraph & Social Sharing --}}
    <meta property="og:site_name" content="{{ setting('site_name', 'GastroWellness') }}">
    <meta property="og:locale" content="en_IN">
    <meta property="og:title" content="@yield('og_title', $seoTitle)">
    <meta property="og:description" content="@yield('og_description', $seoDesc)">
    <meta property="og:image" content="@yield('og_image', setting('site_logo') ? asset('public/storage/' . setting('site_logo')) : base_public_url('template/media/logo.png'))">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:type" content="@yield('og_type', 'website')">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', $seoTitle)">
    <meta name="twitter:description" content="@yield('og_description', $seoDesc)">
    <meta name="twitter:image" content="@yield('og_image', setting('site_logo') ? asset('public/storage/' . setting('site_logo')) : base_public_url('template/media/logo.png'))">

    {{-- Global Organization & WebSite JSON-LD Schema --}}
    @php
        $seoOrgSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'MedicalOrganization',
            'name' => setting('site_name', 'GastroWellness'),
            'url' => url('/'),
            'logo' => setting('site_logo') ? asset('public/storage/' . setting('site_logo')) : base_public_url('template/media/logo.png'),
            'telephone' => setting('site_phone', '+91-9090700370'),
            'email' => setting('site_email', 'gastrowellness1234@gmail.com'),
            'address' => [
                '@type' => 'PostalAddress',
                'addressCountry' => 'IN',
            ],
        ];
        $seoWebSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => setting('site_name', 'GastroWellness'),
            'url' => url('/'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('/search') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($seoOrgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($seoWebSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')

    {{-- Favicon --}}
    <link rel="shortcut icon" type="image/x-icon" href="{{ setting('site_favicon') ? asset('public/storage/' . setting('site_favicon')) : base_public_url('template/media/favicon.png') }}">

    {{-- Fonts (Optimized single family with display=swap) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Core Layout Stylesheets (Synchronous for zero CLS) --}}
    <link rel="stylesheet" href="{{ base_public_url('template/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ base_public_url('template/css/app.css') }}">
    <link rel="stylesheet" href="{{ base_public_url('template/css/kapiva-theme.css') }}?v={{ file_exists(public_path('template/css/kapiva-theme.css')) ? filemtime(public_path('template/css/kapiva-theme.css')) : time() }}">

    {{-- Non-critical Icons & Sliders (Async loaded to eliminate render-blocking delay) --}}
    <link rel="preload" href="{{ base_public_url('template/css/vendor/font-awesome.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="{{ base_public_url('template/css/vendor/font-awesome.css') }}"></noscript>

    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"></noscript>

    <link rel="stylesheet" href="{{ base_public_url('template/css/vendor/slick-theme.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ base_public_url('template/css/vendor/slick-slider.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ base_public_url('template/css/vendor/slick-animation.css') }}" media="print" onload="this.media='all'">

    @stack('styles')
    
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-NHXKMG64"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>

<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '2700632430354839');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=2700632430354839&ev=PageView&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
</head>

<body class="tt-smooth-scroll">

    <!-- Preloader (Disabled for fast FCP/LCP First Contentful Paint) -->
    <div id="preloader" style="display: none !important;">
        <div class="loading loading07">
            <span data-text="G">G</span>
            <span data-text="A">A</span>
            <span data-text="S">S</span>
            <span data-text="T">T</span>
            <span data-text="R">R</span>
            <span data-text="O">O</span>
        </div>
    </div>

    <!-- Main Wrapper Start -->
    <div id="scroll-container" class="main-wrapper">

        {{-- TOP ANNOUNCEMENT & COUPON STRIP (Only displayed when active coupon exists in database) --}}
        @php
            try {
                $activeCoupons = \App\Models\Coupon::where('is_active', true)
                    ->where(function($q) {
                        $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
                    })
                    ->where(function($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    })
                    ->where(function($q) {
                        $q->whereNull('usage_limit')->orWhereRaw('used_count < usage_limit');
                    })
                    ->orderBy('id', 'desc')
                    ->get()
                    ->filter->isValid();
            } catch (\Throwable $e) {
                $activeCoupons = collect();
            }
        @endphp

        {{-- TOP ANNOUNCEMENT & UTILITY STRIP --}}
        @php
            $hasActiveCoupons = $activeCoupons->isNotEmpty();
            $phoneNum = setting('site_phone', '+91-9090700370');
            $cleanPhone = preg_replace('/[^0-9+]/', '', $phoneNum);
            $cleanWa = preg_replace('/[^0-9]/', '', $phoneNum);
        @endphp

        <!-- <div class="kpv-exact-topbar" id="topAnnouncement">
            <div class="container-fluid px-lg-4 px-2">
                <div class="d-flex align-items-center justify-content-between position-relative">
                    
                    {{-- Left: Luxury Phone Number Pill --}}
                    <div class="topbar-left {{ $hasActiveCoupons ? 'd-none d-md-flex' : 'd-flex' }} align-items-center" style="{{ $hasActiveCoupons ? 'min-width: 210px;' : '' }}">
                        <a href="tel:{{ $cleanPhone }}" class="topbar-phone-pill" title="Helpline: {{ $phoneNum }}">
                            <span class="topbar-phone-icon-pod">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <span class="topbar-phone-label d-none d-sm-inline">Helpline:</span>
                            <span class="topbar-phone-num">{{ $phoneNum }}</span>
                        </a>
                    </div>

                    
                    @if($hasActiveCoupons)
                        <div class="topbar-rotator-wrap d-flex justify-content-center align-items-center flex-grow-1 text-center">
                            @foreach($activeCoupons as $idx => $coupon)
                                @php
                                    $val = (float) $coupon->value;
                                    $formattedVal = ($val == (int)$val) ? (int)$val : rtrim(rtrim(number_format($val, 2), '0'), '.');
                                    $discountLabel = ($coupon->type === 'percentage') 
                                        ? "EXTRA {$formattedVal}% OFF" 
                                        : "FLAT ₹{$formattedVal} OFF";

                                    if ($coupon->min_order_amount > 0) {
                                        $conditionLabel = 'ON ORDERS ABOVE ₹' . number_format($coupon->min_order_amount);
                                    } elseif (!empty($coupon->description) && strtoupper(trim($coupon->description)) !== strtoupper(trim($coupon->code))) {
                                        $conditionLabel = strtoupper(trim($coupon->description));
                                    } else {
                                        $conditionLabel = 'ON ALL ORDERS';
                                    }
                                @endphp
                                <div class="topbar-center topbar-slide {{ $idx === 0 ? 'active' : '' }}" data-slide-index="{{ $idx }}" style="{{ $idx > 0 ? 'display: none !important;' : '' }}">
                                    <span class="topbar-tag-icon"><i class="fa-solid fa-tag"></i></span>
                                    <span class="topbar-text">
                                        <span class="topbar-offer-badge">{{ $discountLabel }}</span>
                                        <span class="topbar-offer-label d-none d-lg-inline">{{ $conditionLabel }}</span>
                                        <span class="topbar-divider d-none d-lg-inline">&bull;</span>
                                        <span class="topbar-use-code">USE CODE:</span>
                                    </span>
                                    
                                    {{-- Interactive Copyable Coupon Pill --}}
                                    <button type="button" class="topbar-coupon-pill" onclick="copyTopCoupon('{{ $coupon->code }}', this)" title="Click to copy coupon code" aria-label="Copy coupon {{ $coupon->code }}">
                                        <span class="coupon-code-txt">{{ $coupon->code }}</span>
                                        <i class="fa-regular fa-copy coupon-copy-icon"></i>
                                    </button>

                                    <a href="{{ route('shop') }}" class="topbar-pill-btn d-none d-sm-inline-flex">SHOP NOW</a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                   
                    <div class="topbar-right d-flex align-items-center justify-content-end" style="{{ $hasActiveCoupons ? 'min-width: 210px;' : '' }}">
                        <div class="topbar-social-icons {{ $hasActiveCoupons ? 'd-none d-md-flex' : 'd-flex' }} align-items-center gap-2">
                            <span class="topbar-social-label d-none d-xl-inline">Follow:</span>
                            <a href="{{ setting('social_facebook') ?: 'https://www.facebook.com/CenterForPilesandFistula' }}" target="_blank" rel="noopener noreferrer" class="topbar-social-btn topbar-social-fb" title="Facebook" aria-label="Facebook">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                            <a href="{{ setting('social_instagram') ?: 'https://www.instagram.com/cpf_centreforpiles' }}" target="_blank" rel="noopener noreferrer" class="topbar-social-btn topbar-social-ig" title="Instagram" aria-label="Instagram">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                            <a href="{{ setting('social_youtube') ?: 'https://www.youtube.com/channel/UCohZYth9o6O_8UBeEagIhFA' }}" target="_blank" rel="noopener noreferrer" class="topbar-social-btn topbar-social-yt" title="YouTube" aria-label="YouTube">
                                <i class="fa-brands fa-youtube"></i>
                            </a>
                            <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer" class="topbar-social-btn topbar-social-wa" title="WhatsApp" aria-label="WhatsApp">
                                <i class="fa-brands fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div> -->

        {{-- EXACT KAPIVA MAIN HEADER (From Image 1) --}}
        <header class="kpv-exact-header sticky-top shadow-sm">
            <div class="container-fluid px-lg-4">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    
                    {{-- Left: Brand Logo (Dynamic from Database) --}}
                    <div class="d-flex align-items-center">
                        <a href="{{ route('home') }}" class="d-inline-flex align-items-center text-decoration-none">
                            @if(setting('site_logo'))
                                <img src="{{ asset('public/storage/' . setting('site_logo')) }}?v={{ file_exists(public_path('storage/' . setting('site_logo'))) ? filemtime(public_path('storage/' . setting('site_logo'))) : time() }}" alt="{{ setting('site_name', config('app.name', 'GastroWellness')) }}" class="kpv-navbar-logo">
                            @else
                                <span class="fw-bold font-24 text-success text-uppercase" style="letter-spacing: 0.5px;">{{ setting('site_name', 'GastroWellness') }}</span>
                            @endif
                        </a>
                    </div>

                    {{-- Center: Wide Search Bar with Search Icon (From Image 1) --}}
                    <div class="kpv-search-container d-none d-sm-block flex-grow-1 mx-2">
                        <form action="{{ route('search') }}" method="GET" class="position-relative">
                            <i class="fa-solid fa-magnifying-glass kpv-search-icon"></i>
                            <input type="search" class="kpv-search-input" name="q" id="search-input" placeholder='Search for "Piles Care"' aria-label="Search products" autocomplete="off">
                            <div id="search-results-dropdown" class="d-none"></div>
                        </form>
                    </div>

                    {{-- Right Action Buttons --}}
                    <div class="d-flex align-items-center gap-2 gap-md-3 position-relative">

                        @auth
                            <div class="dropdown kpv-user-dropdown">
                                <a href="javascript:;" class="kpv-pill-outline dropdown-toggle kpv-user-toggle-pill" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fa-regular fa-user me-1 text-success"></i> {{ Str::words(Auth::user()->name, 1, '') }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end kpv-user-dropdown-menu shadow-lg border-0 p-0" style="border-radius: 16px;">
                                    {{-- User Info Header --}}
                                    <div class="kpv-dropdown-user-header p-3 d-flex align-items-center gap-2">
                                        <div class="kpv-user-avatar-pod">
                                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div class="min-w-0 flex-grow-1">
                                            <div class="fw-bold text-dark font-13 text-truncate mb-0" title="{{ Auth::user()->name }}">
                                                {{ Auth::user()->name }}
                                            </div>
                                            <div class="text-muted font-11 text-truncate">
                                                {{ Auth::user()->phone ?? Auth::user()->email ?? 'Active Member' }}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Menu Items List --}}
                                    <div class="p-2 d-flex flex-column gap-1">
                                        <a class="kpv-dropdown-item d-flex align-items-center justify-content-between p-2 rounded-3 text-decoration-none" href="{{ route('account.dashboard') }}">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="kpv-menu-icon-pod"><i class="fa-solid fa-gauge-high"></i></span>
                                                <span class="font-13 fw-semibold text-dark">Dashboard</span>
                                            </div>
                                            <i class="fa-solid fa-chevron-right text-muted font-10 kpv-item-chevron"></i>
                                        </a>

                                        <a class="kpv-dropdown-item d-flex align-items-center justify-content-between p-2 rounded-3 text-decoration-none" href="{{ route('account.orders') }}">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="kpv-menu-icon-pod"><i class="fa-solid fa-box-open"></i></span>
                                                <span class="font-13 fw-semibold text-dark">My Orders</span>
                                            </div>
                                            <i class="fa-solid fa-chevron-right text-muted font-10 kpv-item-chevron"></i>
                                        </a>

                                        <a class="kpv-dropdown-item d-flex align-items-center justify-content-between p-2 rounded-3 text-decoration-none" href="{{ route('order.track') }}">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="kpv-menu-icon-pod"><i class="fa-solid fa-truck-fast"></i></span>
                                                <span class="font-13 fw-semibold text-dark">Track Shipment</span>
                                            </div>
                                            <span class="badge bg-success-subtle text-success font-10 rounded-pill px-2">Live</span>
                                        </a>

                                        <a class="kpv-dropdown-item d-flex align-items-center justify-content-between p-2 rounded-3 text-decoration-none" href="{{ route('account.profile') }}">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="kpv-menu-icon-pod"><i class="fa-solid fa-user-gear"></i></span>
                                                <span class="font-13 fw-semibold text-dark">Profile Settings</span>
                                            </div>
                                            <i class="fa-solid fa-chevron-right text-muted font-10 kpv-item-chevron"></i>
                                        </a>

                                        <a class="kpv-dropdown-item d-flex align-items-center justify-content-between p-2 rounded-3 text-decoration-none" href="{{ route('wishlist.index') }}">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="kpv-menu-icon-pod"><i class="fa-solid fa-heart"></i></span>
                                                <span class="font-13 fw-semibold text-dark">My Wishlist</span>
                                            </div>
                                            <i class="fa-solid fa-chevron-right text-muted font-10 kpv-item-chevron"></i>
                                        </a>
                                    </div>

                                    <div class="dropdown-divider m-0" style="border-color: #E5E7EB;"></div>

                                    {{-- Logout --}}
                                    <div class="p-2">
                                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                                            @csrf
                                            <button type="submit" class="kpv-dropdown-item kpv-dropdown-logout d-flex align-items-center justify-content-between w-100 p-2 rounded-3 border-0 bg-transparent text-start">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="kpv-menu-icon-pod kpv-icon-logout"><i class="fa-solid fa-arrow-right-from-bracket"></i></span>
                                                    <span class="font-13 fw-bold text-danger">Logout</span>
                                                </div>
                                                <i class="fa-solid fa-arrow-right text-danger font-11"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="kpv-pill-outline">
                                <i class="fa-solid fa-arrow-right-to-bracket font-13"></i>
                                <span>LOGIN</span>
                            </a>
                        @endauth

                        {{-- Track Order Truck --}}
                        <a href="{{ route('order.track') }}" class="kpv-header-icon-btn d-none d-sm-inline-flex" title="Track Order" aria-label="Track Order">
                            <i class="fa-light fa-truck-fast"></i>
                        </a>

                        {{-- Cart Button with Orange Count Badge --}}
                        <a href="javascript:;" class="kpv-header-icon-btn cart-button" title="View Cart" aria-label="View Cart ({{ app(\App\Services\CartService::class)->count() }} items)">
                            <i class="fa-light fa-cart-shopping"></i>
                            <span class="kpv-cart-badge-orange" id="header-cart-count">
                                {{ app(\App\Services\CartService::class)->count() }}
                            </span>
                        </a>

                        {{-- Hamburger 3-line Menu Button (Exact Kapiva side drawer trigger) --}}
                        <button type="button" class="kpv-hamburger" id="btnToggleSideDrawer" aria-label="Open Navigation Menu" title="Menu">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>

                    </div>

                </div>

                {{-- Mobile Search (Centered & Perfectly Symmetrical) --}}
                <div class="kpv-mobile-search-wrap d-block d-sm-none">
                    <form action="{{ route('search') }}" method="GET" class="position-relative">
                        <i class="fa-solid fa-magnifying-glass kpv-search-icon"></i>
                        <input type="search" class="kpv-search-input" name="q" placeholder='Search for "Piles Care"' aria-label="Search products" autocomplete="off">
                    </form>
                </div>
            </div>
        </header>

        <!-- Flash Toast Messages -->
        @if (session('success') || session('error'))
            <div class="toast-container">
                <div class="toast show align-items-center text-white {{ session('success') ? 'bg-success' : 'bg-danger' }} border-0 shadow" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">{{ session('success') ?? session('error') }}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Main Body Content -->
        <main class="main-content-wrapper">
            @yield('content')
        </main>

        <!-- Trust Badges Strip (Kapiva Signature) -->
        <!-- Trust Badges Strip (5 Symmetrical Highlighted Pills) -->
        <section class="kpv-trust-strip" style="background: linear-gradient(135deg, #053D2E 0%, #064E3B 50%, #085A36 100%); border-top: 1px solid rgba(184, 223, 199, 0.25); border-bottom: 1px solid rgba(184, 223, 199, 0.15); padding: 18px 0;">
            <div class="container">
                <div class="gastro-trust-pill-row">
                    {{-- 1. 100% Genuine Medicines --}}
                    <div class="gastro-trust-pill">
                        <span class="gastro-trust-pill-icon"><i class="fa-solid fa-circle-check"></i></span>
                        <span>100% Genuine Medicines</span>
                    </div>

                    {{-- 2. WHO-GMP Certified --}}
                    <div class="gastro-trust-pill">
                        <span class="gastro-trust-pill-icon"><i class="fa-solid fa-award"></i></span>
                        <span>WHO-GMP Certified</span>
                    </div>

                    {{-- 3. Secure SSL Payment --}}
                    <div class="gastro-trust-pill">
                        <span class="gastro-trust-pill-icon"><i class="fa-solid fa-shield-halved"></i></span>
                        <span>Secure SSL Payment</span>
                    </div>

                    {{-- 4. Safe & Effective --}}
                    <div class="gastro-trust-pill">
                        <span class="gastro-trust-pill-icon"><i class="fa-solid fa-shield-heart"></i></span>
                        <span>Safe &amp; Effective</span>
                    </div>

                    {{-- 5. Trusted Healthcare Brand --}}
                    <div class="gastro-trust-pill">
                        <span class="gastro-trust-pill-icon"><i class="fa-solid fa-heart-pulse"></i></span>
                        <span>Trusted Healthcare Brand</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer (Clean Reference Mockup Design) -->
        <footer class="kpv-footer">
            <div class="container position-relative">
                <div class="row row-gap-3 align-items-start">
                    
                    {{-- Column 1: About & Logo --}}
                    <div class="col-lg-4 col-md-6">
                        <a href="{{ route('home') }}" class="d-inline-block mb-2 text-decoration-none">
                            @if(setting('site_logo'))
                                <img src="{{ asset('public/storage/' . setting('site_logo')) }}" alt="{{ setting('site_name', config('app.name', 'GastroWellness')) }}" style="max-height: 65px; width: auto; max-width: 250px; object-fit: contain;">
                            @else
                                <span class="fs-4 fw-bold text-success text-uppercase" style="letter-spacing: 0.5px;">{{ setting('site_name', 'GastroWellness') }}</span>
                            @endif
                        </a>
                        <p class="pe-lg-4 mb-0" style="color: #334155; font-size: 13px; line-height: 1.55; font-weight: 500;">
                            {{ setting('site_tagline', 'Gastro Wellness Pvt. Ltd. is a healthcare-focused pharmaceutical and wellness company dedicated to improving the lives of patients suffering from anorectal disorders, gastrointestinal diseases, and liver-related conditions.') }}
                        </p>
                        <div class="d-flex align-items-center gap-2 mt-3">
                            <a href="https://www.facebook.com/CenterForPilesandFistula" class="kpv-footer-social-btn" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/cpf_centreforpiles" class="kpv-footer-social-btn" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
                            <a href="https://www.youtube.com/channel/UCohZYth9o6O_8UBeEagIhFA" class="kpv-footer-social-btn" target="_blank" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('site_phone', '919212395788')) }}" class="kpv-footer-social-btn" target="_blank" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                        </div>
                    </div>

                    {{-- Column 2: Explore --}}
                    <div class="col-lg-2 col-md-3 col-6">
                        <h5>Explore</h5>
                        <ul class="list-unstyled m-0 kpv-footer-nav-list">
                            <li>
                                <a href="{{ route('home') }}">
                                    <span class="kpv-footer-icon-pod"><i class="fa-solid fa-house"></i></span>
                                    <span>Home</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('shop') }}">
                                    <span class="kpv-footer-icon-pod"><i class="fa-solid fa-grip"></i></span>
                                    <span>All Products</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about') }}">
                                    <span class="kpv-footer-icon-pod"><i class="fa-solid fa-circle-info"></i></span>
                                    <span>About Gastro Care</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('blog.index') }}">
                                    <span class="kpv-footer-icon-pod"><i class="fa-solid fa-newspaper"></i></span>
                                    <span>Ayurveda Articles</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('contact') }}">
                                    <span class="kpv-footer-icon-pod"><i class="fa-solid fa-envelope"></i></span>
                                    <span>Contact Us</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    {{-- Column 3: Care Solutions --}}
                    <div class="col-lg-3 col-md-3 col-6">
                        <h5>Care Solutions</h5>
                        <ul class="list-unstyled m-0 kpv-footer-nav-list">
                            @php
                                $footerCategories = \App\Models\Category::active()->orderBy('name')->take(6)->get();
                            @endphp
                            @foreach ($footerCategories as $cat)
                                @php
                                    $slugLower = strtolower($cat->slug . ' ' . $cat->name);
                                    $iconClass = 'fa-solid fa-leaf';
                                    if (strpos($slugLower, 'fissure') !== false) $iconClass = 'fa-solid fa-shield-halved';
                                    elseif (strpos($slugLower, 'fistula') !== false) $iconClass = 'fa-solid fa-spa';
                                    elseif (strpos($slugLower, 'gut') !== false || strpos($slugLower, 'digestive') !== false) $iconClass = 'fa-solid fa-capsules';
                                    elseif (strpos($slugLower, 'kshar') !== false) $iconClass = 'fa-solid fa-mortar-pestle';
                                    elseif (strpos($slugLower, 'liver') !== false) $iconClass = 'fa-solid fa-heart-pulse';
                                @endphp
                                <li>
                                    <a href="{{ route('shop.category', $cat->slug) }}">
                                        <span class="kpv-footer-icon-pod"><i class="{{ $iconClass }}"></i></span>
                                        <span>{{ $cat->name }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Column 4: Stay Connected / Contact Info --}}
                    <div class="col-lg-3 col-md-6">
                        <h5>Stay Connected</h5>
                        
                        {{-- Address --}}
                        <div class="d-flex align-items-start gap-2 mb-2">
                            <span class="kpv-footer-icon-pod mt-1"><i class="fa-solid fa-location-dot"></i></span>
                            <div style="color: #1E293B; font-size: 13px; line-height: 1.45; font-weight: 500;">
                                {{ setting('site_address', 'Centre For Piles & Fistula, Outer Ring Road, Paschim Vihar, New Delhi - 110063') }}
                            </div>
                        </div>

                        @if(setting('site_phone'))
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="kpv-footer-icon-pod"><i class="fa-solid fa-phone"></i></span>
                            <a href="tel:{{ setting('site_phone') }}" class="kpv-footer-contact-link">{{ setting('site_phone') }}</a>
                        </div>
                        @endif

                        @if(setting('site_email'))
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="kpv-footer-icon-pod"><i class="fa-solid fa-envelope"></i></span>
                            <a href="mailto:{{ setting('site_email') }}" class="kpv-footer-contact-link">{{ setting('site_email') }}</a>
                        </div>
                        @endif

                        {{-- Track Your Order Button --}}
                        <div class="mt-2 pt-1">
                            <a href="{{ route('order.track') }}" class="kpv-footer-track-btn" title="Track Your Order">
                                <i class="fa-solid fa-truck-fast"></i>
                                <span>Track Your Order</span>
                                <i class="fa-solid fa-arrow-right font-11 ms-1"></i>
                            </a>
                        </div>
                    </div>

                </div>

                {{-- Full-Width "Also Available On" Banner Bar --}}
                <div class="kpv-footer-market-banner">
                    {{-- Group 1: Also available on with Amazon & Flipkart --}}
                    <div class="kpv-footer-market-item kpv-market-item-brand">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-cart-shopping fs-5" style="color: #087A45;"></i>
                            <span class="fw-bold font-14 text-nowrap" style="color: #064E3B; white-space: nowrap;">Also available on:</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ setting('amazon_url') ?: 'https://www.amazon.in' }}" target="_blank" rel="noopener noreferrer" class="marketplace-badge" title="Buy Gastro Wellness on Amazon.in">
                                <img src="{{ base_public_url('assets/img/marketplace-amazon.png') }}?v=2" alt="Amazon.in">
                            </a>
                            <a href="{{ setting('flipkart_url') ?: 'https://www.flipkart.com' }}" target="_blank" rel="noopener noreferrer" class="marketplace-badge" title="Buy Gastro Wellness on Flipkart">
                                <img src="{{ base_public_url('assets/img/marketplace-flipkart.png') }}?v=2" alt="Flipkart">
                            </a>
                        </div>
                    </div>

                    {{-- Vertical Divider 1 --}}
                    <div class="kpv-footer-market-divider"></div>

                    {{-- Group 2: Quality You Can Trust --}}
                    <div class="kpv-footer-market-item kpv-market-item-genuine">
                        <i class="fa-solid fa-award fs-5" style="color: #16A05A;"></i>
                        <span class="fw-bold font-14" style="color: #064E3B;">Quality You Can Trust</span>
                    </div>

                    {{-- Vertical Divider 2 --}}
                    <div class="kpv-footer-market-divider"></div>

                    {{-- Group 3: Fast Pan-India Delivery --}}
                    <div class="kpv-footer-market-item kpv-market-item-delivery">
                        <i class="fa-solid fa-truck-fast fs-5" style="color: #16A05A;"></i>
                        <span class="fw-bold font-14" style="color: #064E3B;">Fast Pan-India Delivery</span>
                    </div>
                </div>

            </div>

            {{-- Bottom Dark Green Bar --}}
            <div class="kpv-footer-bottom">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-5 text-center text-md-start mb-2 mb-md-0 text-white kpv-footer-copyright" style="color: #FFFFFF !important; font-weight: 500;">
                            © {{ date('Y') }} {{ setting('site_name', 'Gastro Wellness') }}. All Rights Reserved.
                        </div>
                        <div class="col-md-7 text-center text-md-end text-white">
                            @if(isset($footerPages) && $footerPages->count())
                                @foreach($footerPages as $index => $page)
                                    @if($index > 0)<span class="kpv-footer-bottom-divider">|</span>@endif
                                    <a href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a>
                                @endforeach
                            @else
                                <a href="#">Privacy Policy</a>
                                <span class="kpv-footer-bottom-divider">|</span>
                                <a href="#">Return &amp; Refund Policy</a>
                                <span class="kpv-footer-bottom-divider">|</span>
                                <a href="#">Shipping Policy</a>
                                <span class="kpv-footer-bottom-divider">|</span>
                                <a href="#">Terms &amp; Conditions</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </footer>

    </div>
    <!-- Main Wrapper End -->

    {{-- EXACT KAPIVA SIDE DRAWER (Sleek Ayurvedic Monochrome) --}}
    <div class="kpv-drawer-overlay" id="kapivaDrawerOverlay"></div>
    <aside class="kpv-side-drawer" id="kapivaSideDrawer">
        {{-- Sleek Header: Logo on left, Close button on right --}}
        <div class="kpv-drawer-header">
            <a href="{{ route('home') }}" class="d-inline-block text-decoration-none">
                @if(setting('site_logo'))
                    <img src="{{ asset('public/storage/' . setting('site_logo')) }}" alt="{{ setting('site_name', config('app.name', 'GastroWellness')) }}" class="kpv-drawer-logo">
                @else
                    <span class="fw-bold font-18 text-uppercase" style="color: #064E3B;">{{ setting('site_name', 'GastroWellness') }}</span>
                @endif
            </a>
            <button type="button" class="kpv-drawer-close" id="btnCloseSideDrawer" aria-label="Close Menu">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        {{-- Menu list with circular icons (Gastro Wellness Specific) --}}
        <div class="kpv-drawer-menu-list">
            
            {{-- Home --}}
            <div class="kpv-drawer-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                <a href="{{ route('home') }}" class="kpv-drawer-nav-header text-decoration-none">
                    <div class="d-flex align-items-center">
                        <div class="kpv-drawer-icon-circle"><i class="fa-solid fa-house"></i></div>
                        <span>Home</span>
                    </div>
                    <i class="fa-solid fa-angle-right font-11 text-muted"></i>
                </a>
            </div>

            {{-- About --}}
            <div class="kpv-drawer-nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                <a href="{{ route('about') }}" class="kpv-drawer-nav-header text-decoration-none">
                    <div class="d-flex align-items-center">
                        <div class="kpv-drawer-icon-circle"><i class="fa-solid fa-circle-info"></i></div>
                        <span>About</span>
                    </div>
                    <i class="fa-solid fa-angle-right font-11 text-muted"></i>
                </a>
            </div>

            {{-- Products (Dynamic Sleek Accordion) --}}
            <div class="kpv-drawer-nav-item {{ request()->routeIs('shop*') ? 'active' : '' }}">
                <button class="kpv-drawer-nav-header" type="button" data-bs-toggle="collapse" data-bs-target="#drawerProducts" aria-expanded="true">
                    <div class="d-flex align-items-center">
                        <div class="kpv-drawer-icon-circle"><i class="fa-solid fa-box-open"></i></div>
                        <span>Products</span>
                    </div>
                    <i class="fa-solid fa-chevron-up font-11" id="chevronProducts" style="color: #087A45;"></i>
                </button>
                <div class="collapse show" id="drawerProducts">
                    <div class="kpv-drawer-sublist">
                        @php
                            $drawerCategories = \App\Models\Category::active()->with('subcategories')->orderBy('name')->get();
                        @endphp
                        @foreach($drawerCategories as $cat)
                            @if($cat->subcategories->count())
                                <div>
                                    <div class="kpv-drawer-cat-header">
                                        <a href="{{ route('shop.category', $cat->slug) }}" class="text-decoration-none" style="color: #064E3B;">
                                            {{ $cat->name }}
                                        </a>
                                        <button class="btn btn-sm p-0 border-0" type="button" data-bs-toggle="collapse" data-bs-target="#drawerSubcat-{{ $cat->id }}" aria-expanded="false" style="color: #087A45; width: 20px; height: 20px;">
                                            <i class="fa-solid fa-angle-down font-11"></i>
                                        </button>
                                    </div>
                                    <div class="collapse ps-1 border-start ms-2 my-1" id="drawerSubcat-{{ $cat->id }}" style="border-color: #B8DFC7 !important;">
                                        @foreach($cat->subcategories as $sub)
                                            <a href="{{ route('shop.subcategory', [$cat->slug, $sub->slug]) }}" class="kpv-drawer-subcat-item">
                                                {{ $sub->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('shop.category', $cat->slug) }}" class="kpv-drawer-cat-header">
                                    <span>{{ $cat->name }}</span>
                                    <i class="fa-solid fa-angle-right font-10 text-muted"></i>
                                </a>
                            @endif
                        @endforeach
                        <div>
                            <a href="{{ route('shop') }}" class="kpv-drawer-view-all-btn">
                                <i class="fa-solid fa-arrow-right font-10"></i> View All Products
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Blogs --}}
            <div class="kpv-drawer-nav-item {{ request()->routeIs('blog.*') ? 'active' : '' }}">
                <a href="{{ route('blog.index') }}" class="kpv-drawer-nav-header text-decoration-none">
                    <div class="d-flex align-items-center">
                        <div class="kpv-drawer-icon-circle"><i class="fa-solid fa-newspaper"></i></div>
                        <span>Blogs</span>
                    </div>
                    <i class="fa-solid fa-angle-right font-11 text-muted"></i>
                </a>
            </div>

            {{-- Contact --}}
            <div class="kpv-drawer-nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                <a href="{{ route('contact') }}" class="kpv-drawer-nav-header text-decoration-none">
                    <div class="d-flex align-items-center">
                        <div class="kpv-drawer-icon-circle"><i class="fa-solid fa-envelope"></i></div>
                        <span>Contact</span>
                    </div>
                    <i class="fa-solid fa-angle-right font-11 text-muted"></i>
                </a>
            </div>

            {{-- Track Order --}}
            <div class="my-2 p-2 rounded-2" style="background: #EFF8F1; border: 1px solid #B8DFC7;">
                <a href="{{ route('order.track') }}" class="d-flex align-items-center justify-content-between text-decoration-none" style="color: #087A45;">
                    <div class="d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center rounded-2 me-2" style="width: 26px; height: 26px; background: #FFFFFF; color: #087A45; border: 1px solid #B8DFC7; font-size: 11px;">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <span class="fw-semibold font-13" style="color: #064E3B;">Track Order</span>
                    </div>
                    <span class="badge font-10 px-2 py-1" style="background: #087A45; color: #FFFFFF; border-radius: 4px;">Live</span>
                </a>
            </div>

        </div>

        {{-- Login or Register Buttons --}}
        <div class="mt-2">
            @auth
                <div class="p-2 rounded-2" style="background: #EFF8F1; border: 1px solid #B8DFC7;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold font-13" style="color: #064E3B;"><i class="fa-solid fa-circle-user me-1" style="color: #087A45;"></i> {{ Auth::user()->name }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('account.dashboard') }}" class="btn btn-sm text-white flex-grow-1 font-12 py-1 fw-semibold" style="background: #087A45; border-color: #087A45; border-radius: 6px;">
                            <i class="fa-solid fa-gauge me-1"></i> Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger font-12 py-1 px-2 fw-semibold" style="border-radius: 6px;">
                                <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="row g-2">
                    <div class="col-6">
                        <a href="{{ route('login') }}" class="kpv-drawer-login-btn text-decoration-none">
                            <i class="fa-solid fa-arrow-right-to-bracket font-11"></i> Login
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('register') }}" class="kpv-drawer-reg-btn text-decoration-none">
                            <i class="fa-solid fa-user-plus font-11"></i> Register
                        </a>
                    </div>
                </div>
            @endauth
        </div>

        {{-- Contact Details & Social Media (Sleek Compact Footer) --}}
        <div class="kpv-drawer-contact-card">
            
            {{-- Email ID --}}
            @if(setting('site_email'))
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center justify-content-center rounded-2" style="width: 24px; height: 24px; background: #EFF8F1; color: #087A45; border: 1px solid #B8DFC7; flex-shrink: 0; font-size: 11px;">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <a href="mailto:{{ setting('site_email') }}" class="text-decoration-none font-12" style="color: #064E3B; word-break: break-all;">
                        {{ setting('site_email') }}
                    </a>
                </div>
            @endif

            {{-- Phone Number --}}
            @if(setting('site_phone'))
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center justify-content-center rounded-2" style="width: 24px; height: 24px; background: #EFF8F1; color: #087A45; border: 1px solid #B8DFC7; flex-shrink: 0; font-size: 11px;">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <a href="tel:{{ setting('site_phone') }}" class="text-decoration-none fw-semibold font-12" style="color: #087A45;">
                        {{ setting('site_phone') }}
                    </a>
                </div>
            @endif

            {{-- Address --}}
            @if(setting('site_address'))
                <div class="d-flex align-items-start gap-2 mb-2">
                    <div class="d-flex align-items-center justify-content-center rounded-2" style="width: 24px; height: 24px; background: #EFF8F1; color: #087A45; border: 1px solid #B8DFC7; flex-shrink: 0; font-size: 11px; margin-top: 1px;">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <span class="font-11" style="color: #64748B; line-height: 1.4;">
                        {{ setting('site_address') }}
                    </span>
                </div>
            @endif

            {{-- Social Media: ONLY Facebook and Instagram --}}
            <div class="d-flex align-items-center gap-2 pt-2 border-top" style="border-color: #E2ECE5 !important;">
                <small class="fw-semibold font-11 me-1" style="color: #064E3B;">Follow Us:</small>
                <a href="https://www.facebook.com/CenterForPilesandFistula" target="_blank" class="rounded-2 d-flex align-items-center justify-content-center text-decoration-none" style="width: 28px; height: 28px; background: #EFF8F1; color: #087A45; border: 1px solid #B8DFC7; transition: all 0.2s; font-size: 12px;" title="Facebook" aria-label="Visit our Facebook page">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="https://www.instagram.com/cpf_centreforpiles" target="_blank" class="rounded-2 d-flex align-items-center justify-content-center text-decoration-none" style="width: 28px; height: 28px; background: #EFF8F1; color: #087A45; border: 1px solid #B8DFC7; transition: all 0.2s; font-size: 12px;" title="Instagram" aria-label="Visit our Instagram profile">
                    <i class="fa-brands fa-instagram"></i>
                </a>
            </div>

        </div>
    </aside>


    <!-- Sliding Mini-Cart Drawer (Sidebar Cart) -->
    <aside id="sidebar-cart">
        <div class="title-cart-block d-flex align-items-center justify-content-between">
            <h6 class="m-0 fw-bold d-flex align-items-center gap-2">
                <i class="fa-solid fa-bag-shopping" style="color: #6EE7B7;"></i>
                <span>Shopping Cart</span>
                <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1" id="drawer-cart-count" style="font-size: 12px; background: rgba(255,255,255,0.2) !important; color: #FFFFFF !important;">
                    {{ app(\App\Services\CartService::class)->count() }}
                </span>
            </h6>
            <a href="javascript:;" class="close-button close-popup text-white" aria-label="Close cart">
                <i class="fa-solid fa-xmark"></i>
            </a>
        </div>

        @php
            $cartService = app(\App\Services\CartService::class);
            $drawerItems = $cartService->getItems();
            $drawerTotals = $cartService->totals(session('coupon_code'));
        @endphp

        <div class="cart-items-list" id="drawer-cart-items">
            @include('partials.drawer-cart-items', ['drawerItems' => $drawerItems])
        </div>

        <div class="price-total">
            <div class="d-flex align-items-center justify-content-between w-100 mb-1">
                <div class="d-flex flex-column">
                    <span style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; font-weight: 700; color: #64748B; letter-spacing: 0.6px; text-transform: uppercase;">SUBTOTAL</span>
                    <span style="font-size: 11px; color: #94A3B8;">Taxes included in MRP</span>
                </div>
                <span class="m-0 fw-bold" id="drawer-subtotal" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 18px; color: #064E3B;">{{ money($drawerTotals['subtotal'] ?? 0) }}</span>
            </div>
            <div class="d-flex align-items-center justify-content-between w-100 mb-2 pb-1 border-bottom" style="border-color: #E2ECE5 !important;">
                <!--<span style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 12px; font-weight: 700; color: #64748B; letter-spacing: 0.6px; text-transform: uppercase;">SHIPPING</span>-->
                <!--<span class="m-0 fw-bold font-13" id="drawer-shipping" style="color: {{ ($drawerTotals['shippingCharge'] ?? 0) > 0 ? '#1F2937' : '#087A45' }};">-->
                <!--    @if(($drawerTotals['shippingCharge'] ?? 0) > 0)-->
                <!--        {{ money($drawerTotals['shippingCharge']) }}-->
                <!--    @else-->
                <!--        <i class="fa-solid fa-truck-fast me-1 font-11"></i> FREE-->
                <!--    @endif-->
                <!--</span>-->
            </div>
            <div class="kpv-drawer-actions">
                <a href="{{ route('cart.index') }}" class="kpv-drawer-btn kpv-drawer-btn-secondary">VIEW CART</a>
                <a href="{{ route('checkout.index') }}" class="kpv-drawer-btn kpv-drawer-btn-primary">CHECKOUT &rarr;</a>
            </div>
            <div class="text-center font-12" style="color: #64748B; font-size: 11.5px; margin-top: 2px;">
                <i class="fa-solid fa-shield-check me-1" style="color: #16A05A;"></i> 100% Secure Checkout &bull; Genuine Products
            </div>
        </div>
    </aside>
    <div id="sidebar-cart-curtain" class="close-popup"></div>

    <!-- Back To Top (Removed as requested) -->

    <!-- Template Vendor Scripts -->
    <script src="{{ base_public_url('template/js/vendor/jquery-3.6.3.min.js') }}"></script>
    <script src="{{ base_public_url('template/js/vendor/bootstrap.min.js') }}"></script>
    <script src="{{ base_public_url('template/js/vendor/slick.min.js') }}"></script>
    <script src="{{ base_public_url('template/js/vendor/jquery.countdown.min.js') }}"></script>
    <script src="{{ base_public_url('template/js/vendor/slickAnimation.js') }}"></script>
    <script src="{{ base_public_url('template/js/app.js') }}"></script>

    <!-- Global Cart, Wishlist, Search, Pincode & Kapiva Drawer Handlers -->
    <script>
        // CSRF setup
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // Kapiva Side Drawer Toggle
        $('#btnToggleSideDrawer').on('click', function(e) {
            e.preventDefault();
            $('#kapivaSideDrawer').addClass('active');
            $('#kapivaDrawerOverlay').addClass('active');
            $('body').addClass('overflow-hidden');
        });

        $('#btnCloseSideDrawer, #kapivaDrawerOverlay').on('click', function() {
            $('#kapivaSideDrawer').removeClass('active');
            $('#kapivaDrawerOverlay').removeClass('active');
            $('body').removeClass('overflow-hidden');
        });

        // Accordion chevrons
        $('#drawerProducts').on('show.bs.collapse', function () {
            $('#chevronProducts').removeClass('fa-chevron-down').addClass('fa-chevron-up');
        }).on('hide.bs.collapse', function () {
            $('#chevronProducts').removeClass('fa-chevron-up').addClass('fa-chevron-down');
        });

        // Toast Helper
        function showToast(msg, type = 'success') {
            const id = 'toast-' + Date.now();
            const bg = type === 'success' ? 'bg-success' : (type === 'danger' ? 'bg-danger' : 'bg-warning text-dark');
            const html = `
                <div id="${id}" class="toast show align-items-center text-white ${bg} border-0 mb-2 shadow" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">${msg}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>`;
            let container = document.querySelector('.toast-container');
            if (!container) {
                container = document.createElement('div');
                container.className = 'toast-container';
                document.body.appendChild(container);
            }
            container.insertAdjacentHTML('beforeend', html);
            setTimeout(() => document.getElementById(id)?.remove(), 3500);
        }

        // Dynamic Rotating Search Placeholder (Search for "...")
        (function() {
            const inputs = document.querySelectorAll('.kpv-search-input');
            if (!inputs.length) return;

            const keywords = [
                'Piles Care',
                'Liver Health',
                'Constipation Relief',
                'Acidity & Gas',
                'Fissure & Fistula',
                'Digestion & Gut Care',
                'Ayurvedic Juices',
                'Herbal Health Tablets'
            ];

            let wordIdx = 0;
            let charIdx = 0;
            let isDeleting = false;

            function updatePlaceholder() {
                const currentWord = keywords[wordIdx];
                let currentText = '';

                if (isDeleting) {
                    currentText = currentWord.substring(0, charIdx - 1);
                    charIdx--;
                } else {
                    currentText = currentWord.substring(0, charIdx + 1);
                    charIdx++;
                }

                const placeholder = `Search for "${currentText}"`;
                inputs.forEach(input => {
                    if (document.activeElement !== input || !input.value.trim()) {
                        input.setAttribute('placeholder', placeholder);
                    }
                });

                let speed = isDeleting ? 40 : 85;

                if (!isDeleting && charIdx === currentWord.length) {
                    speed = 2200;
                    isDeleting = true;
                } else if (isDeleting && charIdx === 0) {
                    isDeleting = false;
                    wordIdx = (wordIdx + 1) % keywords.length;
                    speed = 450;
                }

                setTimeout(updatePlaceholder, speed);
            }

            setTimeout(updatePlaceholder, 600);
        })();

        // Live AJAX Search
        let searchTimeout;
        $('#search-input').on('input', function() {
            const q = $(this).val().trim();
            clearTimeout(searchTimeout);
            const $d = $('#search-results-dropdown');
            if (q.length < 2) {
                $d.addClass('d-none').empty();
                return;
            }
            searchTimeout = setTimeout(() => {
                $.get('{{ route("search.ajax") }}', { q }, function(data) {
                    if (!data.length) {
                        $d.html('<div class="p-3 text-muted font-13">No products found</div>').removeClass('d-none');
                        return;
                    }
                    let html = data.map(p => `
                        <a href="${p.url}" class="search-item">
                            <img src="${p.image}" alt="${p.name}">
                            <div class="flex-grow-1">
                                <div class="fw-semibold font-14 text-dark">${p.name}</div>
                                <div class="text-success fw-bold font-13">₹${(parseFloat(p.price) % 1 === 0) ? parseInt(p.price, 10) : parseFloat(p.price).toFixed(2)}</div>
                            </div>
                        </a>
                    `).join('');
                    $d.html(html).removeClass('d-none');
                });
            }, 300);
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.kpv-search-container').length) {
                $('#search-results-dropdown').addClass('d-none');
            }
        });

        // AJAX Add to Cart
        $(document).on('click', '.btn-add-to-cart', function(e) {
            e.preventDefault();
            const btn = $(this);
            const productId = btn.data('product-id');
            const variantId = btn.data('variant-id') || null;
            const qty = parseInt($('#qty-input').val() || btn.data('qty') || 1);

            btn.prop('disabled', true).addClass('opacity-75');

            $.post('{{ route("cart.add") }}', {
                product_id: productId,
                product_variant_id: variantId,
                quantity: qty
            })
            .done(res => {
                if (res.success) {
                    $('#header-cart-count, #drawer-cart-count').text(res.count);
                    if (res.html) {
                        $('#drawer-cart-items').html(res.html);
                    }
                    if (res.subtotal) {
                        $('#drawer-subtotal').html(res.subtotal);
                    }
                    showToast(res.message, 'success');
                    openDrawerCart();
                }
            })
            .fail(() => {
                showToast('Failed to add product to cart. Please try again.', 'danger');
            })
            .always(() => {
                btn.prop('disabled', false).removeClass('opacity-75');
            });
        });

        // Open & Close Drawer Helper Functions (Guaranteed for Desktop & Mobile)
        function openDrawerCart() {
            $("#sidebar-cart").addClass("open").css("right", "0");
            $("#sidebar-cart-curtain").fadeIn(0).css("display", "block").animate({ opacity: 1 }, 200);
        }

        function closeDrawerCart() {
            $("#sidebar-cart").removeClass("open").css("right", "");
            $("#sidebar-cart-curtain").animate({ opacity: 0 }, 200, function() {
                $(this).css("display", "none");
            });
        }

        // Open & refresh cart drawer on header cart button click
        $(document).on('click', '.cart-button', function(e) {
            e.preventDefault();
            openDrawerCart();
            $.get('{{ route("cart.drawer") }}', function(res) {
                if (res.success) {
                    $('#header-cart-count, #drawer-cart-count').text(res.count);
                    if (res.html) {
                        $('#drawer-cart-items').html(res.html);
                    }
                    if (res.subtotal) {
                        $('#drawer-subtotal').html(res.subtotal);
                    }
                }
            });
        });

        // Ensure close buttons & curtain reliably close drawer on all devices
        $(document).on('click', '.close-popup', function(e) {
            e.preventDefault();
            closeDrawerCart();
        });

        // AJAX Buy Now (Add to cart & direct redirect to checkout)
        $(document).on('click', '.btn-buy-now', function(e) {
            e.preventDefault();
            const btn = $(this);
            const productId = btn.data('product-id');
            const variantId = btn.data('variant-id') || null;
            const qty = parseInt(btn.data('qty') || 1);

            btn.prop('disabled', true).addClass('opacity-75');

            $.post('{{ route("cart.add") }}', {
                product_id: productId,
                product_variant_id: variantId,
                quantity: qty
            })
            .done(res => {
                if (res.success) {
                    window.location.href = '{{ route("checkout.index") }}';
                } else {
                    showToast(res.message || 'Error processing request', 'danger');
                    btn.prop('disabled', false).removeClass('opacity-75');
                }
            })
            .fail(() => {
                showToast('Failed to proceed to checkout. Please try again.', 'danger');
                btn.prop('disabled', false).removeClass('opacity-75');
            });
        });

        // Global helper to keep Cart Drawer + Header Badge + Product Page Qty synced without page refresh
        window.syncCartDrawerFromResponse = function(res) {
            if (!res || !res.success) return;
            if (res.count !== undefined) {
                $('#header-cart-count, #drawer-cart-count').text(res.count);
            }
            if (res.html) {
                $('#drawer-cart-items').html(res.html);
            }
            if (res.subtotal || res.formatted_subtotal) {
                $('#drawer-subtotal').text(res.subtotal || res.formatted_subtotal);
            }
        };

        // Drawer Update Cart Item Quantity (AJAX, no page refresh)
        const drawerUpdating = {};
        $(document).on('click', '.btn-drawer-qty', function(e) {
            e.preventDefault();
            const btn = $(this);
            const cartId = btn.data('cart-id');
            const delta = parseInt(btn.data('delta'), 10);
            if (drawerUpdating[cartId]) return;

            const qtyEl = $(`#drawer-qty-${cartId}`);
            const currentQty = parseInt(qtyEl.text(), 10) || 1;
            const newQty = currentQty + delta;

            if (newQty < 1 || newQty > 50) return;

            drawerUpdating[cartId] = true;
            qtyEl.text(newQty);
            $(`#drawer-stepper-${cartId}`).css('opacity', '0.6');

            $.ajax({
                url: '{{ url("/cart") }}/' + cartId,
                type: 'PATCH',
                data: { quantity: newQty }
            }).done(res => {
                if (res.success) {
                    if (res.count !== undefined) {
                        $('#header-cart-count, #drawer-cart-count').text(res.count);
                    }
                    if (res.item_quantity !== undefined) {
                        qtyEl.text(res.item_quantity);
                        $(`#qty-desktop-${cartId}, #qty-mobile-${cartId}`).text(res.item_quantity);

                        // Sync Product Detail page qty input if this product is currently open
                        const productId = $(`#drawer-item-${cartId}`).data('product-id');
                        const productQtyInput = $('#qty-input');
                        const productAddBtn = $('.btn-add-to-cart[data-product-id]').first();
                        if (productId && productQtyInput.length && productAddBtn.data('product-id') == productId) {
                            productQtyInput.val(res.item_quantity);
                        }
                    }
                    if (res.item_line_total) {
                        $(`#drawer-price-${cartId}`).text(res.item_line_total);
                        $(`#total-desktop-${cartId}, #total-mobile-${cartId}`).text(res.item_line_total);
                    }
                    if (res.subtotal || res.formatted_subtotal) {
                        $('#drawer-subtotal').text(res.subtotal || res.formatted_subtotal);
                        $('#summary-subtotal').text(res.formatted_subtotal || res.subtotal);
                    }

                    // Sync Cart Page summary if currently on /cart
                    if ($('#summary-grand-total').length) {
                        if (res.has_discount && res.formatted_discount) {
                            $('#summary-discount-row').show();
                            $('#summary-discount').text('-' + res.formatted_discount);
                        } else if (!res.has_discount) {
                            $('#summary-discount-row').hide();
                        }

                        if (res.is_free_shipping) {
                            $('#summary-shipping')
                                .html('<i class="fa-solid fa-truck-fast me-1"></i> FREE')
                                .addClass('text-success font-13')
                                .removeClass('text-dark');
                        } else if (res.formatted_shipping) {
                            $('#summary-shipping')
                                .text(res.formatted_shipping)
                                .addClass('text-dark')
                                .removeClass('text-success font-13');
                        }

                        if (res.formatted_total) {
                            $('#summary-grand-total, #mobile-total-payable').text(res.formatted_total);
                        }

                        if (res.count !== undefined) {
                            let itemWord = res.count === 1 ? 'Item' : 'Items';
                            let itemWordLower = res.count === 1 ? 'item' : 'items';
                            $('#cart-heading-count').text(`${res.count} ${itemWord} in Cart`);
                            $('#summary-items-count').text(`${res.count} ${itemWordLower}`);
                        }

                        if (typeof syncCouponsList === 'function') {
                            const activeApplied = $('#applied-coupon-wrapper').is(':visible') ? $('#applied-coupon-code-text').text().trim() : null;
                            syncCouponsList(activeApplied);
                        }
                    }
                } else {
                    qtyEl.text(currentQty);
                }
            }).fail(xhr => {
                qtyEl.text(currentQty);
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to update quantity.';
                showToast(msg, 'danger');
            }).always(() => {
                $(`#drawer-stepper-${cartId}`).css('opacity', '1');
                drawerUpdating[cartId] = false;
            });
        });

        // Drawer Remove Cart Item
        $(document).on('click', '.btn-drawer-remove', function(e) {
            e.preventDefault();
            const cartId = $(this).data('cart-id');
            const row = $(`#drawer-item-${cartId}`);
            row.addClass('opacity-50');

            $.ajax({
                url: '{{ url("/cart") }}/' + cartId,
                type: 'DELETE'
            }).done(res => {
                if (res.success) {
                    $('#header-cart-count, #drawer-cart-count').text(res.count);
                    if (res.html) {
                        $('#drawer-cart-items').html(res.html);
                    }
                    if (res.subtotal) {
                        $('#drawer-subtotal').html(res.subtotal);
                    }
                } else {
                    row.removeClass('opacity-50');
                }
            }).fail(() => {
                row.removeClass('opacity-50');
            });
        });

        // Wishlist Toggle
        $(document).on('click', '.btn-wishlist, .kpv-card-wishlist', function(e) {
            e.preventDefault();
            @guest
                window.location.href = '{{ route("login") }}';
                return;
            @endguest

            const btn = $(this);
            const productId = btn.data('product-id');

            $.post('{{ route("wishlist.toggle") }}', { product_id: productId })
            .done(res => {
                if (res.success) {
                    btn.toggleClass('wishlisted', res.inWishlist);
                    btn.find('i').toggleClass('fa-solid text-danger', res.inWishlist).toggleClass('fa-light', !res.inWishlist);
                    showToast(res.message, res.inWishlist ? 'success' : 'warning');
                }
            });
        });
        // Topbar Coupon Copy Function
        window.copyTopCoupon = function(code, el) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code);
            } else {
                var temp = document.createElement('input');
                temp.value = code;
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
            }
            var origHtml = el.innerHTML;
            el.classList.add('copied');
            el.innerHTML = '<span class="coupon-code-txt">COPIED!</span> <i class="fa-solid fa-check"></i>';
            if (typeof showToast === 'function') {
                showToast('Coupon code ' + code + ' copied to clipboard!', 'success');
            }
            setTimeout(function() {
                el.innerHTML = origHtml;
                el.classList.remove('copied');
            }, 2200);
        };

        // Multi-coupon Topbar Rotator (if more than 1 active coupon)
        $(function() {
            var $slides = $('.topbar-slide');
            if ($slides.length > 1) {
                var currentIndex = 0;
                setInterval(function() {
                    $slides.eq(currentIndex).fadeOut(250, function() {
                        $(this).removeClass('active').css('display', 'none');
                        currentIndex = (currentIndex + 1) % $slides.length;
                        $slides.eq(currentIndex).addClass('active').fadeIn(250).css('display', 'inline-flex');
                    });
                }, 4500);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
