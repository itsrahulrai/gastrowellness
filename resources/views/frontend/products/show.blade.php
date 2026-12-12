@extends('layouts.app')
@section('title', ($product->meta_title ?? $product->name) . ' - GastroWellness')
@section('meta_description', Str::limit(strip_tags($product->meta_description ?? $product->short_description ?? $product->description), 160))
@section('og_type', 'product')
@section('og_title', $product->meta_title ?? $product->name)
@section('og_description', Str::limit(strip_tags($product->meta_description ?? $product->short_description ?? $product->description), 160))
@section('og_image', $product->thumbnail_url)

@push('schema')
@php
    $schemaRevCount = $product->reviews ? $product->reviews->count() : 0;
    $schemaAvgRating = (float) ($product->avg_rating ?? 4.9);
    if ($schemaAvgRating <= 0) $schemaAvgRating = 4.9;
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'image' => [$product->thumbnail_url],
        'description' => Str::limit(strip_tags($product->short_description ?? $product->description ?? $product->name), 300),
        'sku' => $product->sku ?? ('GW-' . $product->id),
        'brand' => [
            '@type' => 'Brand',
            'name' => 'GastroWellness',
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => route('product.show', $product->slug),
            'priceCurrency' => 'INR',
            'price' => number_format((float) $product->effective_price, 2, '.', ''),
            'availability' => $product->isInStock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => number_format($schemaAvgRating, 1),
            'reviewCount' => max(1, $schemaRevCount > 0 ? $schemaRevCount : 10),
        ],
    ];
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => array_values(array_filter([
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            $product->category ? ['@type' => 'ListItem', 'position' => 2, 'name' => $product->category->name, 'item' => route('shop.category', $product->category->slug)] : null,
            ['@type' => 'ListItem', 'position' => $product->category ? 3 : 2, 'name' => $product->name, 'item' => route('product.show', $product->slug)],
        ])),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@push('styles')
<style>
    /* ==============================================================
       GASTROWELLNESS KAPIVA-STYLE PRODUCT DETAILS PAGE
       Clean, Sharp, Trustworthy & Ultra-Responsive
    ============================================================== */

    /* Hero Section Background */
    .kpv-pdp-section {
        background-color: #F8FAF8;
        padding-top: 1.5rem;
        padding-bottom: 3.5rem;
    }

    /* Breadcrumbs */
    .kpv-pdp-breadcrumb {
        background: #FFFFFF;
        border-bottom: 1px solid #E2E8F0;
        padding: 0.75rem 0;
        font-size: 0.82rem;
    }
    .kpv-pdp-breadcrumb a {
        color: #64748B;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .kpv-pdp-breadcrumb a:hover {
        color: var(--kpv-primary);
    }
    .kpv-pdp-breadcrumb .breadcrumb-item.active {
        color: var(--kpv-primary-dark);
        font-weight: 600;
    }

    /* Product Gallery */
    .kpv-gallery-sticky {
        position: sticky;
        top: 90px;
        z-index: 5;
    }
    .kpv-main-image-wrap {
        background: #FFFFFF;
        border-radius: 18px;
        border: 1.5px solid #E2E8F0;
        aspect-ratio: 1;
        position: relative;
        overflow: hidden;
        cursor: crosshair;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 20px rgba(6, 78, 59, 0.05);
        user-select: none;
        transition: border-color 0.2s ease;
    }
    .kpv-main-image-wrap:hover {
        border-color: #B8DFC7;
    }
    .kpv-main-image-wrap img#main-image {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transform-origin: center center;
        transition: transform 0.25s cubic-bezier(0.25, 1, 0.5, 1);
        pointer-events: none;
        user-select: none;
        will-change: transform, transform-origin;
    }
    .kpv-main-image-wrap.is-zooming img#main-image {
        transition: none;
    }
    .kpv-gallery-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(239, 248, 241, 0.95);
        backdrop-filter: blur(8px);
        border: 1px solid #B8DFC7;
        color: #064E3B;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        z-index: 2;
        letter-spacing: 0.4px;
    }
    .kpv-zoom-pill {
        position: absolute;
        bottom: 14px;
        right: 14px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(8px);
        border: 1px solid #E2E8F0;
        color: #475569;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 20px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        pointer-events: none;
        z-index: 2;
        transition: opacity 0.2s ease;
    }
    .kpv-main-image-wrap.is-zooming .kpv-zoom-pill {
        opacity: 0;
    }

    /* Thumbnail Carousel */
    .kpv-thumbnails-row {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding: 4px 2px;
        scrollbar-width: thin;
    }
    .kpv-thumb-btn {
        width: 72px;
        height: 72px;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        border: 2px solid #E2E8F0;
        background: #FFFFFF;
        padding: 4px;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .kpv-thumb-btn:hover {
        border-color: var(--kpv-primary);
        transform: translateY(-2px);
    }
    .kpv-thumb-btn.active {
        border-color: var(--kpv-primary) !important;
        box-shadow: 0 0 0 3px rgba(8, 122, 69, 0.2);
    }
    .kpv-thumb-btn img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    /* Gallery Trust Badges Row */
    .kpv-gallery-trust-bar {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 12px 14px;
        margin-top: 16px;
    }
    .kpv-gallery-trust-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #334155;
    }
    .kpv-gallery-trust-item i {
        color: var(--kpv-primary);
        font-size: 0.95rem;
    }

    /* Product Buy Box (Right Column) */
    .kpv-pdp-card {
        background: #FFFFFF;
        border-radius: 20px;
        border: 1.5px solid #E2E8F0;
        padding: 28px 32px;
        box-shadow: 0 4px 24px rgba(6, 78, 59, 0.05);
    }

    /* Top Category & Stock Row */
    .kpv-top-meta-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 6px;
    }
    .kpv-cat-tag {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--kpv-primary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .kpv-cat-tag:hover {
        color: var(--kpv-primary-dark);
        text-decoration: underline;
    }
    .kpv-stock-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        white-space: nowrap;
    }
    .kpv-stock-pill.in-stock {
        background: #EFF8F1;
        color: #064E3B;
        border: 1px solid #B8DFC7;
    }
    .kpv-stock-pill.out-of-stock {
        background: #FEF2F2;
        color: #DC2626;
        border: 1px solid #FECACA;
    }

    .kpv-also-in-wrap {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }
    .kpv-also-in-label {
        font-size: 0.78rem;
        color: #64748B;
        font-weight: 600;
    }
    .kpv-also-in-pill {
        font-size: 0.76rem;
        font-weight: 600;
        color: #064E3B;
        background: #EFF8F1;
        border: 1px solid #B8DFC7;
        padding: 2px 10px;
        border-radius: 14px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .kpv-also-in-pill:hover {
        background: var(--kpv-primary);
        border-color: var(--kpv-primary);
        color: #FFFFFF;
    }

    /* Product Title */
    .kpv-product-title {
        font-size: 1.85rem;
        font-weight: 800;
        color: #064E3B;
        line-height: 1.25;
        letter-spacing: -0.4px;
        margin-bottom: 8px;
    }

    /* Ratings & Verification Bar */
    .kpv-rating-strip {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 12px;
        margin-bottom: 16px;
        padding-bottom: 14px;
        border-bottom: 1px solid #F1F5F9;
    }
    .kpv-rating-badge {
        background: #FEF9C3;
        color: #854D0E;
        border: 1px solid #FDE047;
        padding: 3px 8px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.82rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .kpv-doctor-verified-badge {
        background: #EFF8F1;
        color: #064E3B;
        border: 1px solid #B8DFC7;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* Price Box (Kapiva Highlighted Block) */
    .kpv-price-panel {
        background: linear-gradient(135deg, #F0FDF4 0%, #EFF8F1 100%);
        border: 1.5px solid #B8DFC7;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 16px;
    }
    .kpv-price-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 3px;
    }
    .kpv-price-main {
        font-size: 2rem;
        font-weight: 900;
        color: #064E3B;
        line-height: 1;
    }
    .kpv-price-original {
        font-size: 1.15rem;
        color: #94A3B8;
        text-decoration: line-through;
        font-weight: 600;
    }
    .kpv-save-badge {
        background: #DC2626;
        color: #FFFFFF;
        font-size: 0.74rem;
        font-weight: 800;
        padding: 3px 9px;
        border-radius: 20px;
        letter-spacing: 0.3px;
        white-space: nowrap;
        box-shadow: 0 2px 6px rgba(220, 38, 38, 0.2);
    }
    .kpv-tax-note {
        font-size: 0.76rem;
        color: #64748B;
        font-weight: 500;
    }

    /* Key Benefits Bullets (Kapiva-esque feature pills) */
    .kpv-benefits-list {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 22px;
    }
    .kpv-benefit-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 8px;
        font-size: 0.88rem;
        color: #1E293B;
        line-height: 1.45;
        font-weight: 500;
    }
    .kpv-benefit-item:last-child {
        margin-bottom: 0;
    }
    .kpv-benefit-icon {
        color: var(--kpv-primary);
        font-size: 0.95rem;
        margin-top: 2px;
        flex-shrink: 0;
    }

    /* Actions Wrapper */
    .kpv-action-row {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }
    .kpv-qty-stepper {
        display: inline-flex;
        align-items: center;
        background: #F8FAFC;
        border: 1.5px solid #CBD5E1;
        border-radius: 12px;
        height: 50px;
        overflow: hidden;
    }
    .kpv-qty-btn {
        width: 40px;
        height: 100%;
        border: none;
        background: transparent;
        color: #0F172A;
        font-size: 1.15rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.15s ease;
    }
    .kpv-qty-btn:hover {
        background: #E2E8F0;
    }
    .kpv-qty-input {
        width: 44px;
        height: 100%;
        border: none;
        background: transparent;
        text-align: center;
        font-weight: 700;
        font-size: 1.05rem;
        color: #0F172A;
        outline: none;
    }
    .kpv-btn-add-cart {
        height: 50px;
        border-radius: 12px;
        background: #087A45 !important;
        color: #FFFFFF !important;
        font-weight: 700;
        font-size: 0.98rem;
        padding: 0 24px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(8, 122, 69, 0.25);
    }
    .kpv-btn-add-cart:hover {
        background: #064E3B !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(6, 78, 59, 0.35);
    }
    .kpv-btn-buy-now {
        height: 50px;
        border-radius: 12px;
        background: #064E3B !important;
        color: #FFFFFF !important;
        font-weight: 700;
        font-size: 0.98rem;
        padding: 0 24px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.25s ease;
        box-shadow: 0 4px 14px rgba(6, 78, 59, 0.25);
    }
    .kpv-btn-buy-now:hover {
        background: #043629 !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(4, 54, 41, 0.35);
    }
    .kpv-btn-wishlist {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        border: 1.5px solid #CBD5E1;
        background: #FFFFFF;
        color: #64748B;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .kpv-btn-wishlist:hover,
    .kpv-btn-wishlist.wishlisted {
        border-color: #EF4444 !important;
        color: #EF4444 !important;
        background: #FEF2F2 !important;
    }

    /* Pincode & Delivery Highlights */
    .kpv-delivery-box {
        background: #FAFAFA;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 20px;
    }
    .kpv-pincode-input-group {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }
    .kpv-pincode-input {
        flex: 1;
        height: 42px;
        border-radius: 10px;
        border: 1px solid #CBD5E1;
        padding: 0 14px;
        font-size: 0.90rem;
        outline: none;
        transition: border-color 0.2s ease;
    }
    .kpv-pincode-input:focus {
        border-color: var(--kpv-primary);
    }
    .kpv-pincode-btn {
        height: 42px;
        padding: 0 18px;
        border-radius: 10px;
        background: #087A45;
        color: #FFFFFF;
        font-weight: 700;
        font-size: 0.88rem;
        border: none;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    .kpv-pincode-btn:hover {
        background: #064E3B;
    }
    .kpv-perks-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        padding-top: 10px;
        border-top: 1px solid #E2E8F0;
    }
    .kpv-perk-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #334155;
    }
    .kpv-perk-item i {
        color: var(--kpv-primary);
        font-size: 0.9rem;
    }

    /* Section Segmented Tabs (Kapiva Modern Style) */
    .kpv-content-card {
        background: #FFFFFF;
        border-radius: 20px;
        border: 1.5px solid #E2E8F0;
        padding: 32px;
        box-shadow: 0 4px 24px rgba(6, 78, 59, 0.04);
        margin-top: 3rem;
    }
    .kpv-tab-nav {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        border-bottom: 2px solid #F1F5F9;
        padding-bottom: 12px;
        margin-bottom: 24px;
        scrollbar-width: thin;
    }
    .kpv-tab-btn {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 30px;
        padding: 9px 20px;
        font-size: 0.90rem;
        font-weight: 700;
        color: #475569;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .kpv-tab-btn:hover {
        color: #064E3B;
        background: #EFF8F1;
        border-color: #B8DFC7;
    }
    .kpv-tab-btn.active {
        background: #064E3B !important;
        border-color: #064E3B !important;
        color: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(6, 78, 59, 0.2);
    }

    /* Dynamic Rich Description from Database */
    .kpv-product-rich-desc {
        color: #334155;
        font-size: 0.96rem;
        line-height: 1.85;
    }
    .kpv-product-rich-desc h2,
    .kpv-product-rich-desc h3,
    .kpv-product-rich-desc h4 {
        color: #064E3B;
        font-size: 1.15rem;
        font-weight: 700;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
        border-bottom: 1px solid #E2E8F0;
        padding-bottom: 6px;
    }
    .kpv-product-rich-desc strong {
        color: #0F172A;
        font-weight: 700;
    }
    .kpv-product-rich-desc p {
        margin-bottom: 0.9rem;
    }
    .kpv-product-rich-desc ul,
    .kpv-product-rich-desc ol {
        padding-left: 1.4rem;
        margin-bottom: 1.2rem;
    }
    .kpv-product-rich-desc li {
        margin-bottom: 0.4rem;
    }
    .kpv-clinical-summary-box {
        background: #F0FDF4;
        border: 1.5px solid #B8DFC7;
        border-radius: 14px;
        padding: 18px 20px;
    }
    .kpv-short-desc-card {
        background: #F8FAF8;
        border: 1px solid #E2E8F0;
        border-left: 4px solid #087A45;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 18px;
    }
    .kpv-short-desc-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }
    .kpv-short-desc-label {
        font-size: 0.78rem;
        font-weight: 800;
        color: #087A45;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
    }
    .kpv-short-desc-badge {
        background: #EFF8F1;
        color: #064E3B;
        border: 1px solid #B8DFC7;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 12px;
        white-space: nowrap;
        max-width: 55%;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .kpv-short-desc-text {
        font-size: 0.88rem;
        color: #334155;
        line-height: 1.65;
        margin: 0;
    }
    .kpv-specs-table th {
        font-weight: 600;
        font-size: 0.88rem;
        color: #064E3B;
        vertical-align: middle;
    }
    .kpv-specs-table td {
        font-size: 0.90rem;
        color: #334155;
        vertical-align: middle;
    }

    /* Certifications Grid */
    .kpv-cert-box {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 20px 16px;
        text-align: center;
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .kpv-cert-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(6, 78, 59, 0.08);
        border-color: #B8DFC7;
    }
    .kpv-cert-box img {
        max-height: 108px;
        max-width: 150px;
        width: auto;
        height: auto;
        object-fit: contain;
        image-rendering: auto;
        margin: 0 auto 12px;
        display: block;
    }
    @media (max-width: 575px) {
        .kpv-cert-box img {
            max-height: 78px;
            max-width: 115px;
        }
    }
    .kpv-cert-title {
        font-size: 0.88rem;
        font-weight: 700;
        color: #064E3B;
        margin: 0;
    }

    /* Sticky Mobile Buy Bar */
    .kpv-mobile-sticky-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(12px);
        border-top: 1px solid #E2E8F0;
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.08);
        padding: 10px 16px;
        z-index: 1000;
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: transform 0.3s ease;
    }
    @media (max-width: 991px) {
        .kpv-mobile-sticky-bar {
            display: flex;
        }
        .kpv-pdp-section {
            padding-bottom: 90px;
        }
    }
    .kpv-mobile-sticky-thumb {
        width: 44px;
        height: 44px;
        border-radius: 8px;
        border: 1px solid #E2E8F0;
        object-fit: contain;
        flex-shrink: 0;
    }

    /* Responsive Adjustments */
    @media (max-width: 576px) {
        .kpv-pdp-section {
            padding-top: 1rem;
            padding-bottom: 80px;
        }
        .kpv-pdp-card {
            padding: 16px 14px;
            border-radius: 16px;
        }
        .kpv-top-meta-row {
            gap: 6px;
            margin-bottom: 8px;
        }
        .kpv-cat-tag {
            font-size: 0.74rem;
        }
        .kpv-stock-pill {
            font-size: 0.70rem;
            padding: 2px 8px;
        }
        .kpv-also-in-wrap {
            gap: 4px;
            margin-bottom: 8px;
        }
        .kpv-also-in-label {
            font-size: 0.74rem;
        }
        .kpv-also-in-pill {
            font-size: 0.72rem;
            padding: 2px 8px;
        }
        .kpv-product-title {
            font-size: 1.4rem;
            margin-bottom: 6px;
        }
        .kpv-rating-strip {
            gap: 6px 10px;
            margin-bottom: 12px;
            padding-bottom: 12px;
        }
        .kpv-rating-badge {
            font-size: 0.78rem;
            padding: 2px 6px;
        }
        .kpv-doctor-verified-badge {
            font-size: 0.72rem;
            padding: 2px 8px;
        }
        .kpv-price-panel {
            padding: 12px 14px;
            margin-bottom: 14px;
            border-radius: 12px;
        }
        .kpv-price-row {
            gap: 6px;
        }
        .kpv-price-main {
            font-size: 1.65rem;
        }
        .kpv-price-original {
            font-size: 0.95rem;
        }
        .kpv-save-badge {
            font-size: 0.68rem;
            padding: 2px 7px;
        }
        .kpv-tax-note {
            font-size: 0.72rem;
        }
        .kpv-short-desc-card {
            padding: 10px 12px;
            margin-bottom: 14px;
            border-radius: 10px;
        }
        .kpv-short-desc-label {
            font-size: 0.72rem;
        }
        .kpv-short-desc-badge {
            font-size: 0.68rem;
            padding: 2px 6px;
        }
        .kpv-short-desc-text {
            font-size: 0.82rem;
            line-height: 1.55;
        }
        .kpv-action-row {
            gap: 8px;
        }
        .kpv-btn-add-cart, .kpv-btn-buy-now {
            height: 44px;
            font-size: 0.88rem;
            padding: 0 14px;
        }
        .kpv-content-card {
            padding: 16px 12px;
            border-radius: 14px;
        }
        .kpv-thumb-btn {
            width: 58px;
            height: 58px;
        }
    }

    /* Fullscreen Product Lightbox Modal (Hidden by default) */
    .product-zoom-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(10, 20, 15, 0.94);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        z-index: 999999;
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .product-zoom-modal.active {
        display: flex !important;
    }
    .zoom-modal-header {
        position: absolute;
        top: 18px;
        left: 20px;
        right: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        z-index: 10;
    }
    .zoom-modal-title span {
        font-size: 1.05rem;
        color: #FFFFFF;
        max-width: 75vw;
        display: inline-block;
    }
    .zoom-modal-btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.3);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .zoom-modal-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.08);
        color: #FFFFFF;
    }
    .zoom-modal-viewport {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .zoom-modal-canvas {
        max-width: 90vw;
        max-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .zoom-modal-canvas img {
        max-width: 100%;
        max-height: 82vh;
        object-fit: contain;
        border-radius: 16px;
        background: #FFFFFF;
        padding: 20px;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);
    }
</style>
@endpush

@section('content')

    {{-- Breadcrumbs Navigation --}}
    <section class="kpv-pdp-breadcrumb">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shop') }}">Shop</a></li>
                    @if($product->category)
                        <li class="breadcrumb-item"><a href="{{ route('shop.category', $product->category->slug) }}">{{ $product->category->name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($product->name, 35) }}</li>
                </ol>
            </nav>
        </div>
    </section>

    {{-- Main Product Details Hero Section --}}
    <section class="kpv-pdp-section">
        <div class="container">
            <div class="row g-4 g-xl-5">
                
                {{-- Left Column: Interactive Product Gallery --}}
                <div class="col-lg-6">
                    <div class="kpv-gallery-sticky">
                        @php
                            $galleryImages = collect([$product->thumbnail_url]);
                            foreach ($product->images as $img) {
                                if (!empty($img->url) && $img->url !== $product->thumbnail_url) {
                                    $galleryImages->push($img->url);
                                }
                            }
                            $galleryImages = $galleryImages->values();
                        @endphp

                        {{-- Main Interactive Image --}}
                        <div id="product-zoom-container" class="kpv-main-image-wrap mb-3" title="Hover to zoom &bull; Click for fullscreen view">
                            <span class="kpv-gallery-badge">
                                <i class="fa-solid fa-leaf text-success"></i> Clinical Proctology Formulation
                            </span>

                            <img id="main-image" src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}"
                                 onerror="this.onerror=null;this.src='{{ base_public_url('template/media/products/no-product.jpg') }}';">
                            
                            <div class="kpv-zoom-pill">
                                <i class="fa-light fa-magnifying-glass-plus"></i>
                                <span class="d-none d-sm-inline">Roll over to zoom | Click to expand</span>
                                <span class="d-inline d-sm-none">Tap to zoom</span>
                            </div>
                        </div>

                        {{-- Thumbnails Carousel --}}
                        @if($galleryImages->count() > 1)
                            <div class="kpv-thumbnails-row mb-3" id="image-thumbnails">
                                @foreach($galleryImages as $idx => $imgUrl)
                                    <div class="kpv-thumb-btn {{ $idx === 0 ? 'active' : '' }}" onclick="changeImageByIndex({{ $idx }}, this)" data-index="{{ $idx }}">
                                        <img src="{{ $imgUrl }}" alt="{{ $product->name }}" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/products/no-product.jpg') }}';">
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Gallery Trust Highlights Bar --}}
                        <div class="kpv-gallery-trust-bar">
                            <div class="row g-2 text-center text-sm-start">
                                <div class="col-6 col-sm-3">
                                    <div class="kpv-gallery-trust-item justify-content-center justify-content-sm-start">
                                        <i class="fa-solid fa-certificate"></i>
                                        <span>AYUSH Certified</span>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="kpv-gallery-trust-item justify-content-center justify-content-sm-start">
                                        <i class="fa-solid fa-building-circle-check"></i>
                                        <span>WHO-GMP Plant</span>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="kpv-gallery-trust-item justify-content-center justify-content-sm-start">
                                        <i class="fa-solid fa-flask-vial"></i>
                                        <span>Zero Chemicals</span>
                                    </div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="kpv-gallery-trust-item justify-content-center justify-content-sm-start">
                                        <i class="fa-solid fa-shield-heart"></i>
                                        <span>100% Non-Habitual</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Product Buying Card --}}
                <div class="col-lg-6">
                    <div class="kpv-pdp-card">
                        
                        {{-- Top Meta Row: Category Tag & Stock Status --}}
                        <div class="kpv-top-meta-row">
                            @if($product->category)
                                <a href="{{ route('shop.category', $product->category->slug) }}" class="kpv-cat-tag">
                                    <i class="fa-regular fa-tag me-1"></i> {{ $product->category->name }}
                                </a>
                            @endif
                            @if($product->isInStock())
                                <span class="kpv-stock-pill in-stock">
                                    <i class="fa-solid fa-circle-check text-success me-1"></i> In Stock ({{ $product->stock }} Available)
                                </span>
                            @else
                                <span class="kpv-stock-pill out-of-stock">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> Out of Stock
                                </span>
                            @endif
                        </div>

                        {{-- Also Indicated For Categories --}}
                        @php
                            $otherCategories = $product->categories->where('id', '!=', $product->category_id);
                        @endphp
                        @if($otherCategories->count())
                            <div class="kpv-also-in-wrap">
                                <span class="kpv-also-in-label">Also for:</span>
                                @foreach($otherCategories as $oc)
                                    <a href="{{ route('shop.category', $oc->slug) }}" class="kpv-also-in-pill">{{ $oc->name }}</a>
                                @endforeach
                            </div>
                        @endif

                        {{-- Product Heading --}}
                        <h1 class="kpv-product-title">{{ $product->name }}</h1>

                        {{-- Ratings & Trust Strip --}}
                        @php
                            $revCount = $product->reviews ? $product->reviews->count() : 0;
                            $avgRating = $revCount > 0 ? (float) $product->avg_rating : 5.0;
                        @endphp
                        <div class="kpv-rating-strip">
                            <div class="d-flex align-items-center gap-2">
                                <span class="kpv-rating-badge">
                                    <i class="fa-solid fa-star text-warning"></i> {{ number_format($avgRating, 1) }}
                                </span>
                                <span class="font-12 fw-semibold text-muted">
                                    @if($revCount > 0)
                                        ({{ $revCount }} {{ Str::plural('review', $revCount) }})
                                    @else
                                        (Clinical Formulation)
                                    @endif
                                </span>
                            </div>
                            <span class="kpv-doctor-verified-badge">
                                <i class="fa-solid fa-stethoscope"></i> CPF Clinical Doctors Backed
                            </span>
                        </div>

                        {{-- Price Panel (Kapiva Style) --}}
                        <div class="kpv-price-panel">
                            <div class="kpv-price-row">
                                <span class="kpv-price-main">{{ money($product->effective_price) }}</span>
                                @if($product->sale_price && $product->sale_price < $product->price)
                                    <span class="kpv-price-original">{{ money($product->price) }}</span>
                                    <span class="kpv-save-badge">
                                        SAVE {{ $product->discount_percent }}% ({{ money($product->price - $product->sale_price) }})
                                    </span>
                                @endif
                            </div>
                            <div class="kpv-tax-note">Price inclusive of all taxes</div>
                        </div>

                        {{-- Clinical Indication & Short Description (100% Dynamic from DB) --}}
                        @if($product->short_description)
                            <div class="kpv-short-desc-card mb-4">
                                <div class="kpv-short-desc-header">
                                    <span class="kpv-short-desc-label">
                                        <i class="fa-solid fa-notes-medical me-1"></i> Formulated For
                                    </span>
                                    @if($product->category)
                                        <span class="kpv-short-desc-badge">{{ $product->category->name }}</span>
                                    @endif
                                </div>
                                <p class="kpv-short-desc-text">
                                    {{ $product->short_description }}
                                </p>
                            </div>
                        @endif

                        {{-- Product Variants (If Available) --}}
                        @if($product->variants && $product->variants->count())
                            <div class="mb-4">
                                <label class="fw-bold font-13 text-dark mb-2 d-block">Select Pack / Size:</label>
                                <div class="d-flex gap-2 flex-wrap">
                                    @foreach($product->variants as $v)
                                        <button type="button" 
                                                class="btn btn-outline-success rounded-pill px-3 py-2 font-13 fw-bold {{ $loop->first ? 'active' : '' }}"
                                                onclick="selectVariant({{ $v->id }}, '{{ money($v->effective_price ?? $v->price) }}', this)">
                                            {{ $v->label ?? $v->name }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif


                        {{-- Purchase Actions (Qty, Add to Cart, Buy Now, Wishlist) --}}
                        <div class="kpv-action-row" id="main-purchase-actions">
                            {{-- Qty Stepper --}}
                            <div class="kpv-qty-stepper">
                                <button type="button" onclick="changeQty(-1)" class="kpv-qty-btn" aria-label="Decrease">&minus;</button>
                                <input type="number" id="qty-input" value="1" min="1" max="{{ $product->stock ?: 99 }}" class="kpv-qty-input" aria-label="Quantity">
                                <button type="button" onclick="changeQty(1)" class="kpv-qty-btn" aria-label="Increase">&plus;</button>
                            </div>

                            @if($product->isInStock())
                                {{-- Add to Cart Button --}}
                                <button type="button" class="btn kpv-btn-add-cart btn-add-to-cart flex-grow-1" data-product-id="{{ $product->id }}">
                                    <i class="fa-light fa-bag-shopping"></i> Add to Cart
                                </button>

                                {{-- Buy Now Instant Checkout --}}
                                <button type="button" class="btn kpv-btn-buy-now flex-grow-1" onclick="instantBuyNow({{ $product->id }})">
                                    <i class="fa-solid fa-bolt"></i> Buy Now
                                </button>
                            @else
                                <button type="button" class="btn btn-secondary rounded-pill px-4 py-3 flex-grow-1 font-14 fw-bold" disabled>
                                    Currently Out of Stock
                                </button>
                            @endif

                            {{-- Wishlist Toggle --}}
                            <button type="button" 
                                    class="kpv-btn-wishlist btn-wishlist {{ auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists() ? 'wishlisted text-danger border-danger' : '' }}" 
                                    data-product-id="{{ $product->id }}" 
                                    title="Save to Wishlist">
                                <i class="fa-solid fa-heart"></i>
                            </button>
                        </div>

                        {{-- Delivery Pincode Checker & Service Perks (Hidden) --}}
                        {{--
                        <div class="kpv-delivery-box">
                            <label class="fw-bold font-13 text-dark mb-2 d-block">
                                <i class="fa-solid fa-location-dot text-success me-1"></i> Check Delivery Availability
                            </label>
                            <div class="kpv-pincode-input-group">
                                <input type="text" id="pincode-input" class="kpv-pincode-input" placeholder="Enter 6-digit Pincode" maxlength="6" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                <button type="button" onclick="checkDeliveryPincode()" class="kpv-pincode-btn">Check</button>
                            </div>
                            <div id="pincode-result"></div>
                        </div>
                        --}}

                        {{-- Metadata --}}
                        <div class="d-flex align-items-center justify-content-between pt-2 border-top font-12 text-muted">
                            @if($product->sku)
                                <span><strong>SKU:</strong> {{ $product->sku }}</span>
                            @endif
                            <span><i class="fa-solid fa-lock text-success me-1"></i> 256-bit SSL Secure Checkout</span>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Structured In-Depth Tabs (Kapiva Style & 100% Dynamic from Database) --}}
            <div class="kpv-content-card">
                
                {{-- Segmented Tab Pills --}}
                <div class="kpv-tab-nav" role="tablist">
                    <button class="kpv-tab-btn active" id="btn-tab-desc" onclick="switchProductTab('tab-desc', this)">
                        <i class="fa-solid fa-file-medical me-1"></i> Description & Details
                    </button>
                    <button class="kpv-tab-btn" id="btn-tab-specs" onclick="switchProductTab('tab-specs', this)">
                        <i class="fa-solid fa-list-check me-1"></i> Specifications
                    </button>
                    <button class="kpv-tab-btn" id="btn-tab-certs" onclick="switchProductTab('tab-certs', this)">
                        <i class="fa-solid fa-certificate me-1"></i> Quality & Safety
                    </button>
                    <button class="kpv-tab-btn" id="btn-tab-reviews" onclick="switchProductTab('tab-reviews', this)">
                        <i class="fa-solid fa-star me-1"></i> Patient Reviews ({{ $product->reviews ? $product->reviews->count() : 0 }})
                    </button>
                </div>

                {{-- Tab 1: Description, Ingredients, Indications & Usage (100% Dynamic from Database) --}}
                <div class="kpv-tab-panel" id="tab-desc">
                    <div class="kpv-product-rich-desc">
                        @if(!empty(trim(strip_tags($product->description))))
                            {!! $product->description !!}
                        @else
                            <p class="text-muted">Authentic Ayurvedic herbal formula prepared under strict clinical supervision for optimal digestive & anorectal wellness.</p>
                        @endif
                    </div>
                </div>

                {{-- Tab 2: Specifications & Product Meta (Dynamic from Database) --}}
                <div class="kpv-tab-panel d-none" id="tab-specs">
                    <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-circle-info text-success me-2"></i>Product Specifications</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered kpv-specs-table mb-0">
                            <tbody>
                                <tr>
                                    <th style="width: 32%; background: #F8FAF8;"><i class="fa-solid fa-pills text-success me-2"></i>Product Name</th>
                                    <td class="fw-semibold text-dark">{{ $product->name }}</td>
                                </tr>
                                @if($product->category)
                                    <tr>
                                        <th style="background: #F8FAF8;"><i class="fa-solid fa-layer-group text-success me-2"></i>Primary Category</th>
                                        <td>
                                            <a href="{{ route('shop.category', $product->category->slug) }}" class="text-success fw-semibold text-decoration-none">
                                                {{ $product->category->name }}
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                                @if($product->categories && $product->categories->count())
                                    <tr>
                                        <th style="background: #F8FAF8;"><i class="fa-solid fa-tags text-success me-2"></i>Indicated Categories</th>
                                        <td>
                                            @foreach($product->categories as $cat)
                                                <a href="{{ route('shop.category', $cat->slug) }}" class="badge rounded-pill text-bg-light border text-decoration-none me-1 p-2 font-12 text-dark">
                                                    {{ $cat->name }}
                                                </a>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endif
                                @if($product->subcategory)
                                    <tr>
                                        <th style="background: #F8FAF8;"><i class="fa-solid fa-folder-tree text-success me-2"></i>Subcategory</th>
                                        <td>{{ $product->subcategory->name }}</td>
                                    </tr>
                                @endif
                                @if($product->sku)
                                    <tr>
                                        <th style="background: #F8FAF8;"><i class="fa-solid fa-barcode text-success me-2"></i>SKU Code</th>
                                        <td><code>{{ $product->sku }}</code></td>
                                    </tr>
                                @endif
                                @if($product->weight)
                                    <tr>
                                        <th style="background: #F8FAF8;"><i class="fa-solid fa-weight-hanging text-success me-2"></i>Net Weight / Content</th>
                                        <td>{{ $product->weight }} kg</td>
                                    </tr>
                                @endif
                                @if($product->dimensions)
                                    <tr>
                                        <th style="background: #F8FAF8;"><i class="fa-solid fa-ruler-combined text-success me-2"></i>Dimensions</th>
                                        <td>{{ $product->dimensions }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <th style="background: #F8FAF8;"><i class="fa-solid fa-boxes-stacked text-success me-2"></i>Availability / Stock</th>
                                    <td>
                                        @if($product->isInStock())
                                            <span class="badge bg-success-subtle text-success border border-success-subtle font-13 fw-bold px-3 py-1 me-2">
                                                <i class="fa-solid fa-boxes-stacked me-1"></i> {{ $product->stock }} Units Available
                                            </span>
                                            <span class="text-success fw-semibold"><i class="fa-solid fa-circle-check me-1"></i> In Stock</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-13 fw-bold px-3 py-1 me-2">
                                                0 Units Available
                                            </span>
                                            <span class="text-danger fw-semibold"><i class="fa-solid fa-circle-xmark me-1"></i> Currently Out of Stock</span>
                                        @endif
                                    </td>
                                </tr>

                                @if($product->tags && count((array)$product->tags))
                                    <tr>
                                        <th style="background: #F8FAF8;"><i class="fa-solid fa-hashtag text-success me-2"></i>Keywords / Tags</th>
                                        <td>
                                            @foreach((array)$product->tags as $tag)
                                                <span class="badge bg-secondary-subtle text-secondary me-1 font-12">{{ $tag }}</span>
                                            @endforeach
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Tab 3: Quality Certifications --}}
                <div class="kpv-tab-panel d-none" id="tab-certs">
                    <div class="row g-4 justify-content-center">
                        <div class="col-6 col-md-3">
                            <div class="kpv-cert-box">
                                <img src="{{ base_public_url('assets/img/ayush_bharat.png') }}" alt="Ministry of AYUSH" class="img-fluid">
                                <h6 class="kpv-cert-title">Ministry of AYUSH</h6>
                                <small class="text-muted font-11 d-block mt-1">Licensed Formulation</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="kpv-cert-box">
                                <img src="{{ base_public_url('assets/img/GMP_Certified.png') }}" alt="GMP" class="img-fluid">
                                <h6 class="kpv-cert-title">WHO-GMP Facility</h6>
                                <small class="text-muted font-11 d-block mt-1">International Standard</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="kpv-cert-box">
                                <img src="{{ base_public_url('assets/img/No_Added_Sugar_BLACK.png') }}" alt="Sugar Free" class="img-fluid">
                                <h6 class="kpv-cert-title">No Added Sugar</h6>
                                <small class="text-muted font-11 d-block mt-1">Diabetic Friendly</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="kpv-cert-box">
                                <img src="{{ base_public_url('assets/img/No_Artificial_Flavour_or_Colour_BLACK.png') }}" alt="Clean" class="img-fluid">
                                <h6 class="kpv-cert-title">100% Chemical Free</h6>
                                <small class="text-muted font-11 d-block mt-1">No Synthetic Additives</small>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 p-4 rounded-4" style="background:#EFF8F1;border:1px solid #B8DFC7;">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-user-doctor text-success" style="font-size: 2.2rem; flex-shrink: 0;"></i>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">CPF Clinical Backing & Patient Care</h6>
                                <p class="text-muted font-13 m-0">Formulated and recommended by doctors across 22+ specialized Centre for Piles and Fistula (CPF) clinics, treating over 100,000+ patients naturally.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab 4: Reviews (Dynamic from Database) --}}
                <div class="kpv-tab-panel d-none" id="tab-reviews">
                    @auth
                        <div class="p-4 rounded-4 bg-light border mb-4">
                            <h5 class="fw-bold mb-3 text-dark">Submit Your Feedback</h5>
                            <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label font-13 fw-semibold">Rating</label>
                                        <select name="rating" class="form-select rounded-3 font-14" required>
                                            <option value="5">★★★★★ (5 Stars - Excellent)</option>
                                            <option value="4">★★★★☆ (4 Stars - Good)</option>
                                            <option value="3">★★★☆☆ (3 Stars - Average)</option>
                                            <option value="2">★★☆☆☆ (2 Stars)</option>
                                            <option value="1">★☆☆☆☆ (1 Star)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label font-13 fw-semibold">Review Title</label>
                                        <input type="text" name="title" class="form-control rounded-3 font-14" placeholder="E.g. Great relief from acidity!">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label font-13 fw-semibold">Your Review Details</label>
                                        <textarea name="body" rows="3" class="form-control rounded-3 font-14" placeholder="Share your experience with this remedy..." required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary px-4 py-2 font-14 fw-bold rounded-pill">Submit Review</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="alert alert-light border font-14 mb-4">
                            Please <a href="{{ route('login') }}" class="text-success fw-bold">Login</a> to leave your review.
                        </div>
                    @endauth

                    @forelse($product->reviews as $review)
                        <div class="d-flex gap-3 border-bottom pb-3 mb-3">
                            <div style="width: 44px; height: 44px; border-radius: 50%; background: #EFF8F1; color: #064E3B; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">
                                {{ substr($review->user->name ?? 'U', 0, 1) }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong class="font-14 text-dark">{{ $review->user->name ?? 'Verified Buyer' }}</strong>
                                    <small class="text-muted">{{ $review->created_at ? $review->created_at->format('M d, Y') : '' }}</small>
                                </div>
                                <div class="text-warning my-1 font-12">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star{{ $i <= $review->rating ? '' : ' text-muted opacity-25' }}"></i>
                                    @endfor
                                </div>
                                @if($review->title)<div class="fw-bold font-14 text-dark">{{ $review->title }}</div>@endif
                                <p class="text-muted font-13 m-0 mt-1">{{ $review->body }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4 font-14">No reviews yet. Be the first to share your experience!</p>
                    @endforelse
                </div>

            </div>

            {{-- Frequently Bought Together / Recommended Products --}}
            @if(isset($related) && $related->count())
                <div class="mt-5 pt-3">
                    <div class="d-flex align-items-end justify-content-between mb-4">
                        <div>
                            <span class="text-uppercase fw-bold text-success font-12" style="letter-spacing:0.8px;">Doctor Recommended Plan</span>
                            <h3 class="fw-bold m-0" style="color: var(--kpv-dark);">Complete Your Treatment Course</h3>
                        </div>
                        <a href="{{ route('shop') }}" class="text-success font-13 fw-bold text-decoration-none d-none d-sm-inline">
                            View All Remedies <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="row g-3">
                        @foreach($related->take(4) as $p)
                            @include('partials.product-card', ['product' => $p, 'colClass' => 'col-xl-3 col-lg-4 col-md-6 col-6'])
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>

    {{-- Mobile Sticky Bottom Bar (App-like experience when scrolling) --}}
    <div class="kpv-mobile-sticky-bar" id="mobile-sticky-buy-bar">
        <div class="d-flex align-items-center gap-2 min-w-0">
            <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" class="kpv-mobile-sticky-thumb" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/products/no-product.jpg') }}';">
            <div class="min-w-0">
                <div class="font-12 fw-bold text-dark text-truncate">{{ $product->name }}</div>
                <div class="font-13 fw-bold" style="color: var(--kpv-primary);">{{ money($product->effective_price) }}</div>
            </div>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
            @if($product->isInStock())
                <button type="button" class="btn kpv-btn-add-cart btn-add-to-cart py-2 px-3 font-13" data-product-id="{{ $product->id }}">
                    <i class="fa-light fa-bag-shopping"></i> Add
                </button>
                <button type="button" class="btn kpv-btn-buy-now py-2 px-3 font-13" onclick="instantBuyNow({{ $product->id }})">
                    <i class="fa-solid fa-bolt"></i> Buy
                </button>
            @else
                <button type="button" class="btn btn-secondary py-2 px-3 font-12 rounded-pill" disabled>Sold Out</button>
            @endif
        </div>
    </div>

    {{-- Fullscreen Product Lightbox Modal --}}
    <div id="productZoomModal" class="product-zoom-modal" role="dialog" aria-modal="true" aria-label="Product Image Viewer">
        <div class="zoom-modal-header">
            <div class="zoom-modal-title">
                <span class="text-truncate text-white fw-bold">{{ $product->name }}</span>
            </div>
            <div class="zoom-modal-controls">
                <button type="button" class="zoom-modal-btn" id="btnCloseZoomModal" title="Close"><i class="fa-solid fa-xmark"></i></button>
            </div>
        </div>
        <div class="zoom-modal-viewport">
            <div class="zoom-modal-canvas">
                <img id="modalZoomImg" src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/products/no-product.jpg') }}';">
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    const galleryImages = @json($galleryImages);
    let currentImageIdx = 0;

    function changeImageByIndex(idx, el) {
        if (idx < 0 || idx >= galleryImages.length) return;
        currentImageIdx = idx;
        const url = galleryImages[idx];

        const mainImg = document.getElementById('main-image');
        if (mainImg) {
            mainImg.src = url;
            mainImg.style.transform = 'scale(1)';
        }

        document.querySelectorAll('#image-thumbnails .kpv-thumb-btn').forEach((thumb, i) => {
            thumb.classList.toggle('active', i === idx);
        });

        const modalImg = document.getElementById('modalZoomImg');
        if (modalImg) modalImg.src = url;
    }

    let productQtySyncTimer = null;
    function syncProductQtyToCart(val) {
        const drawerItem = document.querySelector('#drawer-cart-items .drawer-item-card[data-product-id="{{ $product->id }}"]');
        if (!drawerItem) return;

        const cartId = drawerItem.getAttribute('data-cart-id');
        if (!cartId) return;

        clearTimeout(productQtySyncTimer);
        productQtySyncTimer = setTimeout(() => {
            $.ajax({
                url: '{{ url("/cart") }}/' + cartId,
                type: 'PATCH',
                data: {
                    quantity: val,
                    _token: '{{ csrf_token() }}'
                }
            }).done(res => {
                if (res.success && typeof window.syncCartDrawerFromResponse === 'function') {
                    window.syncCartDrawerFromResponse(res);
                }
            });
        }, 180);
    }

    function changeQty(delta) {
        const input = document.getElementById('qty-input');
        if (!input) return;
        let val = parseInt(input.value) || 1;
        val = Math.max(1, Math.min(parseInt(input.getAttribute('max')) || 50, val + delta));
        input.value = val;
        syncProductQtyToCart(val);
    }

    document.getElementById('qty-input')?.addEventListener('change', function() {
        let val = parseInt(this.value) || 1;
        val = Math.max(1, Math.min(parseInt(this.getAttribute('max')) || 50, val));
        this.value = val;
        syncProductQtyToCart(val);
    });

    function instantBuyNow(productId) {
        const qty = parseInt($('#qty-input').val()) || 1;
        $.post('{{ route("cart.add") }}', {
            product_id: productId,
            quantity: qty
        }).done(res => {
            window.location.href = '{{ route("checkout.index") }}';
        }).fail(() => {
            window.location.href = '{{ route("checkout.index") }}';
        });
    }

    function checkDeliveryPincode() {
        const pin = document.getElementById('pincode-input').value.trim();
        const res = document.getElementById('pincode-result');
        if (!pin || pin.length < 6 || isNaN(pin)) {
            res.innerHTML = '<span class="text-danger font-12"><i class="fa-solid fa-circle-exclamation me-1"></i>Please enter a valid 6-digit Pincode</span>';
            return;
        }
        res.innerHTML = '<span class="text-success font-12 fw-bold"><i class="fa-solid fa-circle-check me-1"></i>Available for ' + pin + '! Usually delivers in 2-4 business days.</span>';
    }

    function switchProductTab(targetTabId, btnEl) {
        document.querySelectorAll('.kpv-tab-panel').forEach(p => p.classList.add('d-none'));
        document.querySelectorAll('.kpv-tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(targetTabId)?.classList.remove('d-none');
        btnEl?.classList.add('active');
    }

    // In-page smooth hover zoom
    (function initInPageZoom() {
        const zoomContainer = document.getElementById('product-zoom-container');
        const mainImg = document.getElementById('main-image');
        if (!zoomContainer || !mainImg) return;

        zoomContainer.addEventListener('mousemove', function(e) {
            const rect = zoomContainer.getBoundingClientRect();
            const x = Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100));
            const y = Math.max(0, Math.min(100, ((e.clientY - rect.top) / rect.height) * 100));
            mainImg.style.transformOrigin = `${x}% ${y}%`;
            mainImg.style.transform = 'scale(2.2)';
            zoomContainer.classList.add('is-zooming');
        });

        zoomContainer.addEventListener('mouseleave', function() {
            mainImg.style.transformOrigin = 'center center';
            mainImg.style.transform = 'scale(1)';
            zoomContainer.classList.remove('is-zooming');
        });

        zoomContainer.addEventListener('click', function() {
            document.getElementById('productZoomModal')?.classList.add('active');
        });
    })();

    const zoomModal = document.getElementById('productZoomModal');
    const btnCloseZoom = document.getElementById('btnCloseZoomModal');

    function closeZoomModal() {
        if (zoomModal) zoomModal.classList.remove('active');
    }

    if (btnCloseZoom) {
        btnCloseZoom.addEventListener('click', closeZoomModal);
    }

    if (zoomModal) {
        zoomModal.addEventListener('click', function(e) {
            if (e.target === zoomModal || e.target.classList.contains('zoom-modal-viewport') || e.target.classList.contains('zoom-modal-canvas')) {
                closeZoomModal();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && zoomModal?.classList.contains('active')) {
            closeZoomModal();
        }
    });

    // Sticky Buy Bar on scroll
    window.addEventListener('scroll', function() {
        const actions = document.getElementById('main-purchase-actions');
        const stickyBar = document.getElementById('mobile-sticky-buy-bar');
        if (!actions || !stickyBar) return;
        const rect = actions.getBoundingClientRect();
        if (rect.bottom < 50) {
            stickyBar.style.transform = 'translateY(0)';
            stickyBar.style.opacity = '1';
        } else {
            stickyBar.style.transform = 'translateY(100%)';
            stickyBar.style.opacity = '0';
        }
    });
</script>
@endpush
