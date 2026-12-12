@extends('layouts.app')

@section('title', 'Shopping Cart - GastroWellness')
@section('meta_robots', 'noindex, nofollow')

@push('styles')
<style>
    /* ==============================================================
       GASTROWELLNESS KAPIVA-INSPIRED CART PAGE
       Ultra-Responsive, Clean, Sharp & Conversion-Optimized
    ============================================================== */

    .kpv-cart-section {
        background-color: #F8FAF8;
        padding-top: 2rem;
        padding-bottom: 4rem;
        min-height: 75vh;
    }

    /* Breadcrumbs Banner */
    .kpv-cart-breadcrumb {
        background: #FFFFFF;
        border-bottom: 1px solid #E2E8F0;
        padding: 0.85rem 0;
        font-size: 0.82rem;
    }
    .kpv-cart-breadcrumb a {
        color: #64748B;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .kpv-cart-breadcrumb a:hover {
        color: var(--kpv-primary);
    }
    .kpv-cart-breadcrumb .breadcrumb-item.active {
        color: var(--kpv-primary-dark);
        font-weight: 700;
    }

    /* Cart Main White Cards */
    .kpv-cart-card {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(6, 78, 59, 0.04);
        margin-bottom: 20px;
    }

    /* Desktop Table */
    .kpv-cart-table {
        margin: 0;
        vertical-align: middle;
    }
    .kpv-cart-table thead th {
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #111827;
        border-bottom: 1.5px solid #CBD5E1;
        padding: 0 12px 14px 12px;
    }
    .kpv-cart-table tbody tr {
        border-bottom: 1px solid #F1F5F9;
        transition: background 0.2s ease;
    }
    .kpv-cart-table tbody tr:last-child {
        border-bottom: none;
    }
    .kpv-cart-table tbody td {
        padding: 16px 12px;
        vertical-align: middle;
    }

    /* Product Thumbnail & Details */
    .kpv-cart-thumb-box {
        width: 76px;
        height: 76px;
        border-radius: 14px;
        background: #F8FAF8;
        border: 1.5px solid #E2E8F0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 6px;
        flex-shrink: 0;
        overflow: hidden;
        transition: border-color 0.2s ease;
    }
    .kpv-cart-thumb-box:hover {
        border-color: #B8DFC7;
    }
    .kpv-cart-thumb-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        transition: transform 0.25s ease;
    }
    .kpv-cart-thumb-box:hover img {
        transform: scale(1.06);
    }
    .kpv-cart-item-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #064E3B;
        text-decoration: none;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }
    .kpv-cart-item-title:hover {
        color: var(--kpv-primary);
    }

    /* Quantity Stepper (Kapiva Style) */
    .kpv-cart-qty-stepper {
        display: inline-flex;
        align-items: center;
        background: #F8FAF8;
        border: 1.5px solid #CBD5E1;
        border-radius: 10px;
        height: 36px;
        overflow: hidden;
        user-select: none;
    }
    .kpv-cart-qty-btn {
        width: 32px;
        height: 100%;
        background: transparent;
        border: none;
        color: #111827;
        font-size: 1rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }
    .kpv-cart-qty-btn:hover {
        background: #087A45;
        color: #FFFFFF;
    }
    .kpv-cart-qty-val {
        min-width: 34px;
        text-align: center;
        font-weight: 800;
        font-size: 0.90rem;
        color: #111827;
        padding: 0 4px;
    }

    /* Delete Button */
    .kpv-btn-remove-item {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: transparent;
        border: none;
        color: #111827;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .kpv-btn-remove-item:hover {
        background: #FEE2E2;
        color: #DC2626;
        transform: scale(1.1);
    }

    /* Mobile Stacked Cart Card */
    .kpv-mobile-cart-card {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 12px;
        box-shadow: 0 2px 12px rgba(6, 78, 59, 0.03);
    }
    .kpv-mobile-card-top {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }
    .kpv-mobile-card-divider {
        height: 1px;
        background: #F1F5F9;
        margin: 12px 0;
    }
    .kpv-mobile-card-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Coupon Box */
    .kpv-coupon-box {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 4px 20px rgba(6, 78, 59, 0.04);
        margin-bottom: 20px;
    }
    .kpv-coupon-input-group {
        display: flex;
        align-items: center;
        background: #FFFFFF;
        border: 1.5px solid #CBD5E1;
        border-radius: 10px;
        padding: 4px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .kpv-coupon-input-group:focus-within {
        border-color: #087A45;
        box-shadow: 0 0 0 3px rgba(8, 122, 69, 0.12);
    }
    .kpv-coupon-icon {
        color: #087A45;
        font-size: 0.95rem;
        padding-left: 12px;
        padding-right: 6px;
        display: flex;
        align-items: center;
        flex-shrink: 0;
    }
    .kpv-coupon-input {
        flex: 1;
        min-width: 0;
        height: 40px;
        border: none;
        outline: none;
        background: transparent;
        padding: 0 8px;
        font-size: 0.90rem;
        font-weight: 600;
        color: #1E293B;
        text-transform: uppercase;
    }
    .kpv-coupon-input::placeholder {
        text-transform: none;
        font-weight: 500;
        color: #4B5563;
        font-size: 0.85rem;
    }
    .kpv-coupon-btn {
        height: 40px;
        padding: 0 22px;
        border-radius: 8px;
        background: #087A45;
        color: #FFFFFF;
        font-weight: 700;
        font-size: 0.88rem;
        border: none;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s ease, transform 0.15s ease;
    }
    .kpv-coupon-btn:hover {
        background: #064E3B;
    }
    .kpv-coupon-btn:active {
        transform: scale(0.98);
    }
    .kpv-applied-coupon-pill {
        background: #EFF8F1;
        border: 1px solid #B8DFC7;
        color: #064E3B;
        padding: 8px 14px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        margin-top: 10px;
        font-size: 0.86rem;
    }

    /* Cart Trust Strip */
    .kpv-cart-trust-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 14px;
    }
    .kpv-cart-trust-pill {
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        border-radius: 12px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.80rem;
        font-weight: 700;
        color: #111827;
    }
    .kpv-cart-trust-pill i {
        color: #087A45;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    /* Order Summary Card (Right Column) */
    .kpv-summary-card {
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        border-radius: 20px;
        padding: 26px 24px;
        box-shadow: 0 4px 24px rgba(6, 78, 59, 0.05);
        position: sticky;
        top: 90px;
    }
    .kpv-summary-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #064E3B;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1.5px solid #F1F5F9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .kpv-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 0.92rem;
        font-weight: 600;
        color: #111827;
    }
    .kpv-summary-row strong {
        color: #000000;
        font-weight: 800;
    }
    .kpv-total-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        padding-top: 16px;
        margin-top: 16px;
        border-top: 1.5px solid #E2E8F0;
        margin-bottom: 22px;
    }
    .kpv-total-label {
        font-size: 1.05rem;
        font-weight: 800;
        color: #064E3B;
    }
    .kpv-total-amount {
        font-size: 1.75rem;
        font-weight: 900;
        color: #087A45;
        line-height: 1;
    }

    /* Checkout & Continue Buttons */
    .kpv-btn-checkout {
        width: 100%;
        height: 52px;
        background: linear-gradient(135deg, #087A45 0%, #064E3B 100%);
        color: #FFFFFF !important;
        font-weight: 700;
        font-size: 1rem;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        box-shadow: 0 4px 16px rgba(8, 122, 69, 0.28);
        transition: all 0.25s ease;
        margin-bottom: 10px;
    }
    .kpv-btn-checkout:hover {
        background: linear-gradient(135deg, #064E3B 0%, #043629 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(6, 78, 59, 0.35);
        color: #FFFFFF !important;
    }
    .kpv-btn-continue {
        width: 100%;
        height: 44px;
        background: #FFFFFF;
        color: #087A45 !important;
        border: 1.5px solid #B8DFC7;
        font-weight: 700;
        font-size: 0.90rem;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .kpv-btn-continue:hover {
        background: #EFF8F1;
        border-color: #087A45;
        color: #064E3B !important;
    }

    /* Mobile Sticky Bottom Bar */
    .kpv-mobile-cart-bottom-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-top: 1px solid #E2E8F0;
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.08);
        padding: 12px 16px;
        z-index: 1000;
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    /* Security & Payment Badges Box */
    .kpv-security-badge-card {
        margin-top: 18px;
        padding: 14px 12px;
        background: #F8FAF8;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        text-align: center;
    }
    .kpv-security-badge-header {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 0.80rem;
        font-weight: 800;
        color: #111827;
        margin-bottom: 10px;
    }
    .kpv-security-badge-header i {
        color: #087A45;
        font-size: 0.95rem;
    }
    .kpv-pay-badges-grid {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .kpv-pay-pill {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 6px;
        height: 28px;
        padding: 0 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        transition: transform 0.15s ease, border-color 0.15s ease;
    }
    .kpv-pay-pill:hover {
        transform: translateY(-1px);
        border-color: #B8DFC7;
    }
    .pay-upi-text {
        font-weight: 900;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        font-style: italic;
    }

    @media (max-width: 767px) {
        .kpv-mobile-cart-bottom-bar {
            display: flex;
        }
        .kpv-cart-section {
            padding-top: 1rem !important;
            padding-bottom: 20px !important;
            min-height: auto !important;
        }
        .kpv-cart-breadcrumb {
            padding: 0.55rem 0 !important;
        }
        .kpv-coupon-box {
            padding: 14px 12px;
            border-radius: 12px;
            margin-bottom: 14px;
        }
        .kpv-coupon-input-group {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            padding: 3px 3px 3px 8px;
            border-radius: 8px;
            background: #FFFFFF;
        }
        .kpv-coupon-icon {
            padding-left: 4px;
            padding-right: 4px;
            font-size: 0.88rem;
        }
        .kpv-coupon-input {
            width: 100% !important;
            height: 38px;
            font-size: 0.82rem;
            padding: 0 4px;
            box-sizing: border-box;
        }
        .kpv-coupon-input::placeholder {
            font-size: 0.78rem;
        }
        .kpv-coupon-btn {
            width: auto !important;
            height: 38px;
            padding: 0 16px;
            border-radius: 6px !important;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .kpv-cart-trust-row {
            grid-template-columns: 1fr;
            margin-top: 10px;
            margin-bottom: 14px;
        }
        .kpv-summary-card {
            padding: 18px 14px;
            border-radius: 14px;
            margin-bottom: 8px;
        }
        .kpv-btn-checkout {
            height: 46px;
            font-size: 0.95rem;
            border-radius: 8px !important;
        }
        .kpv-security-badge-card {
            margin-top: 14px;
            padding: 10px 8px;
            border-radius: 10px;
        }
        .kpv-pay-badges-grid {
            gap: 5px;
        }
        .kpv-pay-pill {
            height: 25px;
            padding: 0 6px;
        }
        .kpv-whatsapp-float {
            bottom: 78px !important;
            right: 16px !important;
            width: 46px !important;
            height: 46px !important;
            font-size: 24px !important;
        }
    }

    /* ==============================================================
       APPLIED COUPON CARD STYLES
    ============================================================== */
    .kpv-applied-coupon-card {
        background: #EFF8F1;
        border: 1.5px solid #86EFAC;
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 6px;
        box-shadow: 0 2px 8px rgba(6, 78, 59, 0.05);
        animation: kpvFadeInDown 0.3s ease;
    }
    @keyframes kpvFadeInDown {
        0% { opacity: 0; transform: translateY(-8px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .kpv-applied-check-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #DCFCE7;
        color: #16A34A;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .kpv-applied-badge {
        background: #087A45;
        color: #FFFFFF;
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.6px;
        padding: 2px 7px;
        border-radius: 4px;
        text-transform: uppercase;
    }
    .kpv-btn-remove-coupon {
        background: #FEE2E2;
        color: #DC2626;
        border: 1px solid #FECACA;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .kpv-btn-remove-coupon:hover {
        background: #DC2626;
        color: #FFFFFF;
        border-color: #DC2626;
        transform: scale(1.03);
    }

    /* ==============================================================
       AVAILABLE COUPONS & OFFERS IN CART
    ============================================================== */
    .kpv-available-coupons-wrap {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px dashed #D1D5DB;
    }
    .kpv-available-coupons-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }
    .kpv-available-coupons-title {
        font-size: 0.82rem;
        font-weight: 700;
        color: #064E3B;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .kpv-available-coupons-count {
        background: #EFF8F1;
        color: #087A45;
        border: 1px solid #B8DFC7;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
    }
    .kpv-coupon-item-card {
        background: #FFFFFF;
        border: 1.5px dashed #B8DFC7;
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        transition: all 0.2s ease;
        position: relative;
    }
    .kpv-coupon-item-card:hover {
        border-color: #087A45;
        background: #F8FAF8;
        box-shadow: 0 4px 12px rgba(8, 122, 69, 0.08);
    }
    .kpv-coupon-item-card.is-applied {
        background: #F0FDF4;
        border-color: #16A34A;
        border-style: solid;
    }
    .kpv-coupon-item-card.is-locked {
        background: #F9FAFB;
        border-color: #E5E7EB;
        opacity: 0.92;
    }
    .kpv-coupon-item-main {
        flex: 1;
        min-width: 0;
    }
    .kpv-coupon-code-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #EFF8F1;
        border: 1px dashed #087A45;
        color: #087A45;
        font-weight: 800;
        font-size: 0.80rem;
        padding: 2px 8px;
        border-radius: 6px;
        letter-spacing: 0.5px;
    }
    .kpv-coupon-item-discount {
        font-size: 0.88rem;
        font-weight: 800;
        color: #111827;
    }
    .kpv-coupon-item-desc {
        font-size: 0.78rem;
        color: #4B5563;
        margin-top: 2px;
        line-height: 1.35;
    }
    .kpv-coupon-item-condition {
        font-size: 0.76rem;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .kpv-coupon-apply-btn {
        background: #FFFFFF;
        color: #087A45;
        border: 1.5px solid #087A45;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.78rem;
        padding: 5px 16px;
        cursor: pointer;
        transition: all 0.18s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .kpv-coupon-apply-btn:hover {
        background: #087A45;
        color: #FFFFFF;
        box-shadow: 0 2px 6px rgba(8, 122, 69, 0.2);
    }
    .kpv-coupon-applied-btn {
        background: #087A45;
        color: #FFFFFF;
        border: 1.5px solid #087A45;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.76rem;
        padding: 4px 12px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        cursor: default;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .kpv-coupon-locked-btn {
        background: #F3F4F6;
        color: #9CA3AF;
        border: 1px solid #D1D5DB;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.74rem;
        padding: 4px 12px;
        cursor: not-allowed;
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* ==============================================================
       EXACT MATCH: LUXURY AYURVEDIC CELEBRATION TOAST MODAL
       (Matching User Reference Image + Ultra Mobile Responsive)
    ============================================================== */
    @keyframes kpvToastIn {
        0% {
            opacity: 0;
            transform: translate(-50%, -60%) scale(0.75);
        }
        60% {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1.03);
        }
        100% {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }
    }
    @keyframes kpvToastOut {
        0% {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }
        100% {
            opacity: 0;
            transform: translate(-50%, -40%) scale(0.85);
        }
    }
    @keyframes highlightFlash {
        0% { background: rgba(52, 211, 153, 0.35); transform: scale(1.03); }
        100% { background: transparent; transform: scale(1); }
    }

    .kpv-celebration-toast {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999999;
        display: none;
        pointer-events: auto;
        width: 100%;
        max-width: 790px;
        padding: 0 16px;
    }
    .kpv-celebration-toast.show {
        display: block !important;
        animation: kpvToastIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }
    .kpv-celebration-toast.hide {
        animation: kpvToastOut 0.4s ease forwards;
    }

    .kpv-celebration-card-wrapper {
        position: relative;
        background: linear-gradient(135deg, #025940 0%, #06734F 55%, #0B8F64 100%);
        border: 2.5px solid rgba(255, 255, 255, 0.45);
        border-radius: 32px;
        padding: 24px 34px 28px 34px;
        box-shadow: 0 25px 65px rgba(2, 89, 64, 0.45), 0 0 45px rgba(11, 143, 100, 0.35);
        overflow: hidden;
        color: #FFFFFF;
    }

    /* Bottom Decorative Waves */
    .kpv-cel-wave-bg {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        width: 100%;
        height: 55px;
        pointer-events: none;
        z-index: 1;
    }

    /* Decorative Corner Herbal Leaves */
    .kpv-leaf-decor {
        position: absolute;
        pointer-events: none;
        z-index: 2;
    }
    .kpv-leaf-tl {
        top: -8px;
        left: -8px;
        width: 80px;
        height: 80px;
    }
    .kpv-leaf-tr {
        top: -12px;
        right: -8px;
        width: 75px;
        height: 75px;
    }
    .kpv-leaf-br {
        bottom: -10px;
        right: -8px;
        width: 80px;
        height: 80px;
    }

    /* Circular White Close Button */
    .kpv-cel-close-btn {
        position: absolute;
        top: 18px;
        right: 22px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #FFFFFF;
        border: none;
        color: #064E3B;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
        transition: transform 0.2s ease, background 0.2s ease;
        z-index: 10;
    }
    .kpv-cel-close-btn:hover {
        transform: scale(1.12);
        background: #F8FAF8;
        color: #025940;
    }

    /* Top Strip: Sparkles + Title + Divider Line */
    .kpv-cel-top-strip {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
        z-index: 3;
        padding-right: 36px;
    }
    .kpv-cel-tag-text {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 0.82rem;
        font-weight: 800;
        letter-spacing: 0.9px;
        color: #FFFFFF;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .kpv-cel-sparkle-stars {
        color: #FDE047;
        font-size: 1.05rem;
        filter: drop-shadow(0 0 4px rgba(253, 224, 71, 0.65));
    }
    .kpv-cel-tag-line {
        flex: 1;
        height: 1px;
        background: linear-gradient(90deg, rgba(255, 255, 255, 0.45) 0%, rgba(255, 255, 255, 0) 100%);
    }

    /* Main Row */
    .kpv-cel-main-row {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        z-index: 3;
    }

    /* Left Popper Icon Box */
    .kpv-cel-popper-box {
        width: 76px;
        height: 76px;
        border-radius: 22px;
        background: #EBF8F1;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.14);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Center Info */
    .kpv-cel-center-info {
        flex: 1;
        min-width: 0;
    }
    .kpv-cel-title {
        font-size: 1.85rem;
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.15;
        letter-spacing: -0.3px;
    }
    .kpv-cel-check-circle {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #D1F2DF;
        color: #064E3B;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.80rem;
        font-weight: 900;
        flex-shrink: 0;
    }
    .kpv-cel-subtitle-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        font-size: 0.95rem;
        color: #D1FAE5;
        margin-top: 5px;
    }
    .kpv-cel-sub-text {
        font-weight: 500;
    }
    .kpv-cel-code-pill {
        background: #FFFFFF;
        color: #064E3B;
        font-weight: 800;
        font-size: 0.90rem;
        padding: 3px 12px;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        display: inline-block;
        letter-spacing: 0.5px;
    }

    /* Vertical Divider */
    .kpv-cel-divider-v {
        width: 1.5px;
        height: 66px;
        background: rgba(255, 255, 255, 0.30);
        flex-shrink: 0;
    }

    /* Right Savings Card */
    .kpv-cel-savings-card {
        background: #F4FAF5;
        border-radius: 20px;
        padding: 12px 26px;
        text-align: center;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        flex-shrink: 0;
        min-width: 180px;
    }
    .kpv-cel-saved-label {
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.8px;
        color: #064E3B;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .kpv-cel-saved-amount {
        font-size: 2.15rem;
        font-weight: 900;
        color: #044F35;
        line-height: 1;
        letter-spacing: -0.5px;
    }

    /* Mobile Responsiveness */
    @media (max-width: 767px) {
        .kpv-celebration-toast {
            max-width: 95vw;
            padding: 0 8px;
        }
        .kpv-celebration-card-wrapper {
            padding: 16px 16px 20px 16px;
            border-radius: 24px;
        }
        .kpv-leaf-tl, .kpv-leaf-tr, .kpv-leaf-br {
            width: 48px;
            height: 48px;
        }
        .kpv-cel-close-btn {
            top: 12px;
            right: 12px;
            width: 28px;
            height: 28px;
            font-size: 0.85rem;
        }
        .kpv-cel-top-strip {
            margin-bottom: 12px;
            padding-right: 32px;
        }
        .kpv-cel-tag-text {
            font-size: 0.70rem;
        }
        .kpv-cel-main-row {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        .kpv-cel-divider-v {
            display: none;
        }
        .kpv-cel-popper-box {
            width: 52px;
            height: 52px;
            border-radius: 16px;
        }
        .kpv-cel-popper-box svg {
            width: 34px;
            height: 34px;
        }
        .kpv-cel-title {
            font-size: 1.40rem;
        }
        .kpv-cel-subtitle-row {
            font-size: 0.84rem;
        }
        .kpv-cel-code-pill {
            font-size: 0.80rem;
            padding: 2px 9px;
        }
        .kpv-cel-savings-card {
            padding: 10px 14px;
            width: 100%;
            border-radius: 16px;
            min-width: auto;
        }
        .kpv-cel-saved-amount {
            font-size: 1.70rem;
        }
    }
    .highlight-flash {
        animation: highlightFlash 1.2s ease;
        border-radius: 8px;
    }
    .highlight-flash {
        animation: highlightFlash 1.2s ease;
        border-radius: 8px;
    }
</style>
@endpush

@section('content')

    {{-- Title & Breadcrumbs Banner --}}
    <section class="py-4 page-title-banner border-bottom bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h2 class="fw-bold mb-1" style="color: var(--kpv-dark);">
                        <i class="fa-solid fa-bag-shopping me-2 text-success"></i> Your Shopping Cart
                    </h2>
                    <p class="font-14 m-0" style="color: #111827; font-weight: 500;">Take a moment to review your selected products before proceeding to checkout.</p>
                </div>
                <div class="col-md-5 text-md-end mt-2 mt-md-0 d-flex align-items-center justify-content-md-end gap-3 flex-wrap">
                    @if($items->isNotEmpty())
                        <span class="badge px-3 py-2 rounded-pill font-13" id="cart-heading-count" style="background: #EFF8F1; color: #064E3B; border: 1px solid #B8DFC7; font-weight: 700;">
                            {{ $items->sum('quantity') }} {{ Str::plural('Item', $items->sum('quantity')) }} in Cart
                        </span>
                    @endif
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color: #111827; font-weight: 600;"><i class="fa-regular fa-house me-1 text-success"></i>Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('shop') }}" class="text-decoration-none" style="color: #111827; font-weight: 600;">Shop</a></li>
                            <li class="breadcrumb-item active text-success fw-bold" aria-current="page">Cart</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Cart Body --}}
    <section class="kpv-cart-section">
        <div class="container">

            @if($items->isEmpty())
                {{-- Empty State --}}
                <div class="text-center py-5 bg-white rounded-4 border p-4 p-md-5 shadow-sm" style="max-width: 620px; margin: 2rem auto;">
                    <div class="mb-3 text-muted">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: #EFF8F1; color: #087A45; display: inline-flex; align-items: center; justify-content: center; font-size: 2.2rem; margin-bottom: 12px;">
                            <i class="fa-light fa-basket-shopping"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-2" style="color: #064E3B;">Your Cart is Empty</h3>
                    <p class="text-muted font-14 mb-4" style="line-height: 1.6;">
                        You haven't added any Ayurvedic treatments or wellness formulations to your cart yet. Explore our doctor-curated remedies.
                    </p>
                    <a href="{{ route('shop') }}" class="btn kpv-btn-checkout font-15 fw-bold" style="max-width: 260px; margin: 0 auto;">
                        <i class="fa-solid fa-bag-shopping me-2"></i> Start Shopping Now
                    </a>
                </div>
            @else
                <div class="row g-4">
                    
                    {{-- Left Column: Items List & Coupons --}}
                    <div class="col-lg-8">

                        {{-- 1. Desktop Cart Table (Visible on md and up) --}}
                        <div class="kpv-cart-card d-none d-md-block">
                            <div class="table-responsive">
                                <table class="table kpv-cart-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 45%;">Product</th>
                                            <th class="text-center" style="width: 15%;">Price</th>
                                            <th class="text-center" style="width: 20%;">Quantity</th>
                                            <th class="text-end" style="width: 15%;">Total</th>
                                            <th class="text-end" style="width: 5%;"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items as $item)
                                            <tr id="cart-row-desktop-{{ $item->id }}">
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <a href="{{ route('product.show', $item->product->slug) }}" class="kpv-cart-thumb-box">
                                                            <img src="{{ $item->product->thumbnail_url }}" alt="{{ $item->product->name }}" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/products/no-product.jpg') }}';">
                                                        </a>
                                                        <div>
                                                            <a href="{{ route('product.show', $item->product->slug) }}" class="kpv-cart-item-title mb-1">
                                                                {{ $item->product->name }}
                                                            </a>
                                                            @if($item->productVariant)
                                                                <span class="badge font-11 mb-1" style="background: #F1F5F9; color: #111827; border: 1px solid #CBD5E1; font-weight: 600;">{{ $item->productVariant->label }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center font-14 fw-bold text-dark">
                                                    {{ money($item->effective_price) }}
                                                </td>
                                                <td class="text-center">
                                                    <div class="kpv-cart-qty-stepper" id="stepper-desktop-{{ $item->id }}">
                                                        <button type="button" onclick="changeCartQty({{ $item->id }}, -1)" class="kpv-cart-qty-btn" aria-label="Decrease">&minus;</button>
                                                        <span id="qty-desktop-{{ $item->id }}" class="kpv-cart-qty-val">{{ $item->quantity }}</span>
                                                        <button type="button" onclick="changeCartQty({{ $item->id }}, 1)" class="kpv-cart-qty-btn" aria-label="Increase">&plus;</button>
                                                    </div>
                                                </td>
                                                <td class="text-end font-15 fw-bold" style="color: #087A45;" id="total-desktop-{{ $item->id }}">
                                                    {{ money($item->line_total) }}
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" onclick="removeCartItem({{ $item->id }})" class="kpv-btn-remove-item" title="Remove {{ $item->product->name }}">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- 2. Mobile Stacked Cart Cards (Visible on screens < 768px) --}}
                        <div class="d-block d-md-none mb-3">
                            @foreach($items as $item)
                                <div class="kpv-mobile-cart-card" id="cart-card-mobile-{{ $item->id }}">
                                    <div class="kpv-mobile-card-top">
                                        <a href="{{ route('product.show', $item->product->slug) }}" class="kpv-cart-thumb-box" style="width: 66px; height: 66px;">
                                            <img src="{{ $item->product->thumbnail_url }}" alt="{{ $item->product->name }}" onerror="this.onerror=null;this.src='{{ base_public_url('template/media/products/no-product.jpg') }}';">
                                        </a>
                                        <div class="flex-grow-1" style="min-width: 0;">
                                            <div class="d-flex justify-content-between align-items-start gap-2">
                                                <a href="{{ route('product.show', $item->product->slug) }}" class="kpv-cart-item-title font-14 mb-1">
                                                    {{ $item->product->name }}
                                                </a>
                                                <button type="button" onclick="removeCartItem({{ $item->id }})" class="kpv-btn-remove-item" style="width: 30px; height: 30px; flex-shrink: 0;" title="Remove">
                                                    <i class="fa-solid fa-trash-can font-14"></i>
                                                </button>
                                            </div>
                                            @if($item->productVariant)
                                                <span class="badge font-11 mb-1" style="background: #F1F5F9; color: #111827; border: 1px solid #CBD5E1; font-weight: 600;">{{ $item->productVariant->label }}</span>
                                            @endif
                                            <div class="font-12" style="color: #111827; font-weight: 600;">
                                                Price: <strong style="color: #000000; font-weight: 800;">{{ money($item->effective_price) }}</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="kpv-mobile-card-divider"></div>

                                    <div class="kpv-mobile-card-bottom">
                                        {{-- Quantity Stepper --}}
                                        <div class="kpv-cart-qty-stepper" id="stepper-mobile-{{ $item->id }}">
                                            <button type="button" onclick="changeCartQty({{ $item->id }}, -1)" class="kpv-cart-qty-btn" aria-label="Decrease">&minus;</button>
                                            <span id="qty-mobile-{{ $item->id }}" class="kpv-cart-qty-val">{{ $item->quantity }}</span>
                                            <button type="button" onclick="changeCartQty({{ $item->id }}, 1)" class="kpv-cart-qty-btn" aria-label="Increase">&plus;</button>
                                        </div>

                                        {{-- Subtotal --}}
                                        <div>
                                            <span class="font-12 me-1" style="color: #111827; font-weight: 800;">Total:</span>
                                            <strong class="font-15" style="color: #087A45; font-weight: 800;" id="total-mobile-{{ $item->id }}">
                                                {{ money($item->line_total) }}
                                            </strong>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Coupon Card --}}
                        <div class="kpv-coupon-box">
                            <h6 class="fw-bold mb-3" style="color: #064E3B; font-size: 0.95rem;">
                                <i class="fa-solid fa-tags text-success me-2"></i> Have a Discount Coupon?
                            </h6>

                            {{-- Input Form (Hidden when coupon is already applied) --}}
                            <div class="kpv-coupon-input-group" id="coupon-input-group" style="{{ session('coupon_code') ? 'display: none !important;' : '' }}">
                                <span class="kpv-coupon-icon"><i class="fa-solid fa-ticket"></i></span>
                                <input type="text" id="coupon-input" class="kpv-coupon-input" placeholder="Enter coupon code (e.g. GASTRO10)" value="{{ session('coupon_code') }}">
                                <button type="button" onclick="applyCouponCode()" class="kpv-coupon-btn" id="btn-apply-coupon">
                                    Apply
                                </button>
                            </div>

                            {{-- Applied Coupon Card (Shown when coupon is active) --}}
                            <div id="applied-coupon-wrapper" style="{{ session('coupon_code') ? '' : 'display: none;' }}">
                                <div class="kpv-applied-coupon-card">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="kpv-applied-check-icon">
                                            <i class="fa-solid fa-circle-check"></i>
                                        </div>
                                        <div>
                                            <div class="d-flex align-items-center gap-2">
                                                <strong class="font-14 text-dark" id="applied-coupon-code-text">{{ session('coupon_code') }}</strong>
                                                <span class="kpv-applied-badge">APPLIED</span>
                                            </div>
                                            <small class="text-success fw-bold font-12 d-block mt-1" id="applied-coupon-savings-text">
                                                <i class="fa-solid fa-sparkles me-1"></i> Coupon discount applied to your order!
                                            </small>
                                        </div>
                                    </div>
                                    <button type="button" onclick="removeCouponCode()" class="kpv-btn-remove-coupon" id="btn-remove-coupon" title="Remove this coupon">
                                        <i class="fa-solid fa-trash-can me-1"></i> Remove
                                    </button>
                                </div>
                            </div>

                            <div id="coupon-message" class="mt-2 font-13"></div>

                            {{-- Available Coupons List --}}
                            @if(isset($activeCoupons) && $activeCoupons->isNotEmpty())
                                @php
                                    $currentSubtotal = (float) ($totals['subtotal'] ?? 0);
                                    $appliedCode = strtoupper(trim(session('coupon_code', '')));
                                @endphp
                                <div class="kpv-available-coupons-wrap">
                                    <div class="kpv-available-coupons-header">
                                        <span class="kpv-available-coupons-title">
                                            <i class="fa-solid fa-sparkles text-success"></i> Available Offers
                                        </span>
                                        <span class="kpv-available-coupons-count">
                                            {{ $activeCoupons->count() }} {{ \Illuminate\Support\Str::plural('Offer', $activeCoupons->count()) }}
                                        </span>
                                    </div>

                                    <div class="kpv-coupon-list">
                                        @foreach($activeCoupons as $c)
                                            @php
                                                $codeUpper = strtoupper(trim($c->code));
                                                $isApplied = ($appliedCode === $codeUpper);
                                                $minOrder = (float) ($c->min_order_amount ?? 0);
                                                $isEligible = ($currentSubtotal >= $minOrder);
                                                $diff = $minOrder - $currentSubtotal;
                                            @endphp
                                            <div class="kpv-coupon-item-card {{ $isApplied ? 'is-applied' : (!$isEligible ? 'is-locked' : '') }}" id="coupon-card-{{ $codeUpper }}" data-code="{{ $codeUpper }}" data-min="{{ $minOrder }}">
                                                <div class="kpv-coupon-item-main">
                                                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                                        <span class="kpv-coupon-code-badge">
                                                            <i class="fa-solid fa-ticket-simple"></i> {{ $codeUpper }}
                                                        </span>
                                                        <span class="kpv-coupon-item-discount">
                                                            @if($c->type === 'percentage')
                                                                Save {{ rtrim(rtrim(number_format($c->value, 2), '0'), '.') }}%
                                                                @if($c->max_discount_amount)
                                                                    <span class="font-11 text-muted fw-normal">(up to ₹{{ number_format($c->max_discount_amount, 0) }})</span>
                                                                @endif
                                                            @else
                                                                Flat ₹{{ number_format($c->value, 0) }} OFF
                                                            @endif
                                                        </span>
                                                    </div>

                                                    @if($c->description)
                                                        <div class="kpv-coupon-item-desc">{{ $c->description }}</div>
                                                    @endif

                                                    <div class="kpv-coupon-item-condition">
                                                        @if($isApplied)
                                                            <span class="text-success fw-bold font-12">
                                                                <i class="fa-solid fa-circle-check me-1"></i> Coupon code applied
                                                            </span>
                                                        @elseif($minOrder > 0)
                                                            @if($isEligible)
                                                                <span class="text-success font-12 fw-semibold">
                                                                    <i class="fa-solid fa-circle-check me-1"></i> Valid on orders above ₹{{ number_format($minOrder, 0) }}
                                                                </span>
                                                            @else
                                                                <span class="text-danger font-12 fw-medium">
                                                                    <i class="fa-solid fa-lock text-muted me-1"></i> Add <strong>₹{{ money_num($diff) }}</strong> more to unlock
                                                                </span>
                                                            @endif
                                                        @else
                                                            <span class="text-success font-12 fw-semibold">
                                                                <i class="fa-solid fa-circle-check me-1"></i> Valid on all orders
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="kpv-coupon-item-action">
                                                    @if($isApplied)
                                                        <span class="kpv-coupon-applied-btn">
                                                            <i class="fa-solid fa-check"></i> Applied
                                                        </span>
                                                    @elseif($isEligible)
                                                        <button type="button" 
                                                                class="kpv-coupon-apply-btn" 
                                                                onclick="applyDirectCoupon('{{ $codeUpper }}')" 
                                                                data-code="{{ $codeUpper }}">
                                                            Apply
                                                        </button>
                                                    @else
                                                        <button type="button" 
                                                                disabled 
                                                                class="kpv-coupon-locked-btn" 
                                                                title="Add ₹{{ money_num($diff) }} more items to your cart to use this offer">
                                                            <i class="fa-solid fa-lock me-1"></i> Locked
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Cart Clinical Trust Strip --}}
                        <div class="kpv-cart-trust-row">
                            <div class="kpv-cart-trust-pill">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>100% Genuine Ayurvedic Remedies</span>
                            </div>
                            <div class="kpv-cart-trust-pill">
                                <i class="fa-solid fa-user-doctor"></i>
                                <span>CPF Doctor Backed Formulations</span>
                            </div>
                            <div class="kpv-cart-trust-pill">
                                <i class="fa-solid fa-box-check"></i>
                                <span>Discreet & Secure Packaging</span>
                            </div>
                        </div>

                    </div>

                    {{-- Right Column: Order Summary --}}
                    <div class="col-lg-4">
                        <div class="kpv-summary-card">
                            <div class="kpv-summary-title">
                                <span>Order Summary</span>
                                <span class="badge rounded-pill font-11 fw-bold" id="summary-items-count" style="background:#EFF8F1;color:#064E3B;border:1px solid #B8DFC7;">
                                    {{ $items->sum('quantity') }} {{ Str::plural('item', $items->sum('quantity')) }}
                                </span>
                            </div>

                            <div class="kpv-summary-row">
                                <span>Cart Subtotal</span>
                                <strong id="summary-subtotal">{{ money($totals['subtotal']) }}</strong>
                            </div>

                            <div class="kpv-summary-row" id="summary-discount-row" style="{{ $totals['discount'] > 0 ? '' : 'display: none;' }}">
                                <span class="text-success"><i class="fa-solid fa-tag me-1"></i> Coupon Discount</span>
                                <strong class="text-danger" id="summary-discount">-{{ money($totals['discount']) }}</strong>
                            </div>

                            <div class="kpv-summary-row">
                                <span>Estimated Delivery</span>
                                @if($totals['shippingCharge'] > 0)
                                    <strong class="text-dark" id="summary-shipping">{{ money($totals['shippingCharge']) }}</strong>
                                @else
                                    <strong class="text-success font-13" id="summary-shipping">
                                        <i class="fa-solid fa-truck-fast me-1"></i> FREE
                                    </strong>
                                @endif
                            </div>

                            <div class="kpv-total-row">
                                <div>
                                    <div class="kpv-total-label">Grand Total</div>
                                    <small class="font-11 d-block" style="color: #111827; font-weight: 600;">Inclusive of all applicable taxes</small>
                                </div>
                                <div class="kpv-total-amount" id="summary-grand-total">
                                    {{ money($totals['total']) }}
                                </div>
                            </div>

                            {{-- Checkout Action --}}
                            <a href="{{ route('checkout.index') }}" class="kpv-btn-checkout">
                                Proceed to Checkout <i class="fa-solid fa-arrow-right"></i>
                            </a>

                            <a href="{{ route('shop') }}" class="kpv-btn-continue">
                                <i class="fa-solid fa-cart-plus"></i> Continue Shopping
                            </a>

                            {{-- Security Trust Badge Card --}}
                            <div class="kpv-security-badge-card">
                                <div class="kpv-security-badge-header">
                                    <i class="fa-solid fa-shield-check"></i>
                                    <span>256-Bit SSL Encrypted &amp; Safe Checkout</span>
                                </div>
                                <div class="kpv-pay-badges-grid">
                                    <span class="kpv-pay-pill" title="UPI">
                                        <span class="pay-upi-text"><span style="color:#097939;">U</span><span style="color:#ED752E;">PI</span></span>
                                    </span>
                                    <span class="kpv-pay-pill" title="Google Pay">
                                        <i class="fa-brands fa-google-pay" style="color:#1F1F1F;font-size:1.35rem;"></i>
                                    </span>
                                    <span class="kpv-pay-pill" title="PhonePe">
                                        <span style="color:#5f259f;font-weight:800;font-size:0.75rem;letter-spacing:-0.2px;">PhonePe</span>
                                    </span>
                                    <span class="kpv-pay-pill" title="Paytm">
                                        <span style="color:#002970;font-weight:900;font-size:0.76rem;">pay<span style="color:#00BAF2;">tm</span></span>
                                    </span>
                                    <span class="kpv-pay-pill" title="Visa">
                                        <i class="fa-brands fa-cc-visa" style="color:#1A1F71;font-size:1.25rem;"></i>
                                    </span>
                                    <span class="kpv-pay-pill" title="Mastercard">
                                        <i class="fa-brands fa-cc-mastercard" style="color:#EB001B;font-size:1.25rem;"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Mobile Fixed Bottom Checkout Bar --}}
                <div class="kpv-mobile-cart-bottom-bar" id="mobile-cart-bar">
                    <div>
                        <div class="font-11 text-uppercase fw-bold" style="color: #111827; letter-spacing: 0.4px;">Total Payable</div>
                        <div class="font-18 fw-bold" id="mobile-total-payable" style="color: #064E3B; line-height: 1.1;">
                            {{ money($totals['total']) }}
                        </div>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn kpv-btn-checkout font-13 fw-bold" style="width: auto; height: 42px; margin: 0; padding: 0 20px; border-radius: 8px;">
                        Checkout <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>

            @endif

        </div>
    </section>

    {{-- Ultra-Premium Full-Screen Celebration Modal (Exact match to User Reference Image) --}}
    <div id="kpv-celebration-toast" class="kpv-celebration-toast">
        <div class="kpv-celebration-card-wrapper">
            
            {{-- Decorative Corner Herbal Leaves (SVGs matching Ayurvedic Kapiva style) --}}
            <svg class="kpv-leaf-decor kpv-leaf-tl" viewBox="0 0 100 100" fill="none">
                <path d="M-10,-10 C20,30 30,60 20,85 C5,60 10,25 -10,-10 Z" fill="#22C55E"/>
                <path d="M-5,10 C35,25 55,45 60,70 C40,60 20,45 -5,10 Z" fill="#16A34A"/>
                <path d="M10,-10 C45,10 70,30 85,55 C65,50 40,30 10,-10 Z" fill="#4ADE80" opacity="0.9"/>
                <path d="M-10,-10 Q25,35 60,70" stroke="#15803D" stroke-width="1.5" fill="none"/>
            </svg>

            <svg class="kpv-leaf-decor kpv-leaf-tr" viewBox="0 0 100 100" fill="none">
                <path d="M110,-10 C80,30 70,60 80,85 C95,60 90,25 110,-10 Z" fill="#22C55E"/>
                <path d="M105,10 C65,25 45,45 40,70 C60,60 80,45 105,10 Z" fill="#16A34A"/>
                <path d="M90,-10 C55,10 30,30 15,55 C35,50 60,30 90,-10 Z" fill="#4ADE80" opacity="0.9"/>
            </svg>

            <svg class="kpv-leaf-decor kpv-leaf-br" viewBox="0 0 100 100" fill="none">
                <path d="M110,110 C80,70 70,40 80,15 C95,40 90,75 110,110 Z" fill="#22C55E"/>
                <path d="M105,90 C65,75 45,55 40,30 C60,40 80,55 105,90 Z" fill="#16A34A"/>
                <path d="M90,110 C55,90 30,70 15,45 C35,50 60,70 90,110 Z" fill="#4ADE80" opacity="0.85"/>
            </svg>

            {{-- Subtle Wave Hills at Bottom --}}
            <svg class="kpv-cel-wave-bg" viewBox="0 0 800 120" preserveAspectRatio="none">
                <path d="M0,75 C200,105 450,45 650,85 C730,100 770,95 800,90 L800,120 L0,120 Z" fill="rgba(255,255,255,0.08)"></path>
                <path d="M0,90 C250,55 480,110 680,75 C740,85 780,100 800,95 L800,120 L0,120 Z" fill="rgba(255,255,255,0.12)"></path>
            </svg>

            {{-- Circular White Close Button --}}
            <button type="button" class="kpv-cel-close-btn" onclick="closeCelebrationToast()" title="Dismiss" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>

            {{-- Top Strip: Sparkles + SPECIAL SAVINGS UNLOCKED + Divider Line --}}
            <div class="kpv-cel-top-strip">
                <div class="kpv-cel-tag-text">
                    <span class="kpv-cel-sparkle-stars">&#10024;</span>
                    <span>SPECIAL SAVINGS UNLOCKED</span>
                </div>
                <div class="kpv-cel-tag-line"></div>
            </div>

            {{-- Main Content Row --}}
            <div class="kpv-cel-main-row">
            

                {{-- Center Details: Title + Checkmark + Subtitle with Coupon Code Pill --}}
                <div class="kpv-cel-center-info">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h2 class="kpv-cel-title m-0">Coupon Applied!</h2>
                       
                    </div>
                    <div class="kpv-cel-subtitle-row">
                        <span class="kpv-cel-sub-text">Coupon</span>
                        <span class="kpv-cel-code-pill" id="celebration-toast-code">{{ session('coupon_code', 'GASTRO10') }}</span>
                        <span class="kpv-cel-sub-text">applied successfully!</span>
                    </div>
                </div>

                {{-- Vertical Divider --}}
                <div class="kpv-cel-divider-v"></div>

                {{-- Right Savings Card: — YOU SAVED — ₹99.97 --}}
                <div class="kpv-cel-savings-card">
                    <div class="kpv-cel-saved-label">&mdash; YOU SAVED &mdash;</div>
                    <div class="kpv-cel-saved-amount" id="celebration-toast-amount">₹99.97</div>
                </div>

            </div>

        </div>
    </div>

@endsection

@push('scripts')
{{-- High Performance Full-Screen Confetti Engine --}}
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
<script>
    let isUpdating = {};
    let celebrationTimer = null;

    function changeCartQty(id, delta) {
        if (isUpdating[id]) return;

        let currentQty = parseInt($(`#qty-desktop-${id}`).text()) || parseInt($(`#qty-mobile-${id}`).text()) || 1;
        let newQty = currentQty + delta;
        if (newQty < 1 || newQty > 50) return;

        updateCartItem(id, newQty, currentQty);
    }

    function updateCartItem(id, qty, previousQty = null) {
        if (qty < 1 || qty > 50) return;
        if (isUpdating[id]) return;
        isUpdating[id] = true;

        if (previousQty === null) {
            previousQty = parseInt($(`#qty-desktop-${id}`).text()) || parseInt($(`#qty-mobile-${id}`).text()) || 1;
        }

        // Optimistic UI updates
        $(`#qty-desktop-${id}`).text(qty);
        $(`#qty-mobile-${id}`).text(qty);
        $(`#stepper-desktop-${id}, #stepper-mobile-${id}`).css('opacity', '0.6');

        $.ajax({
            url: '{{ url("cart") }}/' + id,
            method: 'PATCH',
            data: { 
                quantity: qty,
                _token: '{{ csrf_token() }}'
            }
        }).done(res => {
            if (res.success) {
                // Correct quantity from server if clamped
                if (res.item_quantity !== undefined) {
                    $(`#qty-desktop-${id}`).text(res.item_quantity);
                    $(`#qty-mobile-${id}`).text(res.item_quantity);
                }

                // Update line total on desktop and mobile
                if (res.item_line_total) {
                    $(`#total-desktop-${id}`).text(res.item_line_total);
                    $(`#total-mobile-${id}`).text(res.item_line_total);
                }

                // Update Order Summary
                if (res.formatted_subtotal) {
                    $('#summary-subtotal').text(res.formatted_subtotal);
                }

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
                    $('#summary-grand-total').text(res.formatted_total);
                    $('#mobile-total-payable').text(res.formatted_total);
                }

                // Update badge item counts & sync drawer
                if (res.count !== undefined) {
                    $('#header-cart-count, #drawer-cart-count').text(res.count);
                    let itemWord = res.count === 1 ? 'Item' : 'Items';
                    let itemWordLower = res.count === 1 ? 'item' : 'items';
                    $('#cart-heading-count').text(`${res.count} ${itemWord} in Cart`);
                    $('#summary-items-count').text(`${res.count} ${itemWordLower}`);
                }
                if (res.html) {
                    $('#drawer-cart-items').html(res.html);
                }
                if (res.subtotal || res.formatted_subtotal) {
                    $('#drawer-subtotal').text(res.subtotal || res.formatted_subtotal);
                }

                // Sync available coupon cards when subtotal updates
                if (typeof syncCouponsList === 'function') {
                    const activeApplied = $('#applied-coupon-wrapper').is(':visible') ? $('#applied-coupon-code-text').text().trim() : null;
                    syncCouponsList(activeApplied);
                }
            } else {
                $(`#qty-desktop-${id}`).text(previousQty);
                $(`#qty-mobile-${id}`).text(previousQty);
            }
        }).fail(xhr => {
            $(`#qty-desktop-${id}`).text(previousQty);
            $(`#qty-mobile-${id}`).text(previousQty);
            let errMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Could not update quantity';
            alert(errMsg);
        }).always(() => {
            $(`#stepper-desktop-${id}, #stepper-mobile-${id}`).css('opacity', '1');
            isUpdating[id] = false;
        });
    }

    function removeCartItem(id) {
        $(`#cart-row-desktop-${id}, #cart-card-mobile-${id}`).css('opacity', '0.5');

        $.ajax({
            url: '{{ url("cart") }}/' + id,
            method: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            }
        }).done(res => {
            if (res.success) {
                $(`#cart-row-desktop-${id}, #cart-card-mobile-${id}`).fadeOut(250, function() {
                    location.reload();
                });
            } else {
                location.reload();
            }
        }).fail(() => {
            location.reload();
        });
    }

    function applyCouponCode() {
        const codeInput = document.getElementById('coupon-input');
        const code = codeInput ? codeInput.value.trim() : '';
        const msg = document.getElementById('coupon-message');
        const btn = document.getElementById('btn-apply-coupon');

        if (!code) {
            msg.className = 'mt-2 font-13 text-danger';
            msg.innerHTML = '<i class="fa-solid fa-circle-exclamation me-1"></i> Please enter a coupon code.';
            return;
        }

        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
        }
        msg.className = 'mt-2 font-13 text-muted';
        msg.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Verifying coupon...';

        $.post('{{ route("cart.coupon.apply") }}', { 
            coupon_code: code,
            _token: '{{ csrf_token() }}'
        })
        .done(res => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = 'Apply';
            }

            if (res.success) {
                // Hide input box so user cannot re-apply multiple times!
                $('#coupon-input-group').hide();
                $('#applied-coupon-code-text').text(res.coupon_code || code.toUpperCase());
                if (res.formatted_discount) {
                    $('#applied-coupon-savings-text').html('<i class="fa-solid fa-sparkles me-1"></i> You saved ' + res.formatted_discount + ' with this coupon!');
                }
                $('#applied-coupon-wrapper').fadeIn(250);
                if (msg) msg.innerHTML = '';

                // Update Order Summary dynamically
                if (res.formatted_subtotal) {
                    $('#summary-subtotal').text(res.formatted_subtotal);
                }
                if (res.formatted_discount) {
                    $('#summary-discount-row').show().addClass('highlight-flash');
                    $('#summary-discount').text('-' + res.formatted_discount);
                    setTimeout(() => $('#summary-discount-row').removeClass('highlight-flash'), 1200);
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
                    $('#summary-grand-total').text(res.formatted_total);
                    $('#mobile-total-payable').text(res.formatted_total);
                }

                // Update available coupon list state
                if (typeof syncCouponsList === 'function') {
                    syncCouponsList(res.coupon_code || code.toUpperCase());
                }

                // Trigger celebratory animation across the website!
                launchFullWebsiteCelebration(res.coupon_code || code.toUpperCase(), res.formatted_discount || ('₹' + (res.discount || 0)));

            } else {
                msg.className = 'mt-2 font-13 ' + (res.already_applied ? 'text-warning fw-semibold' : 'text-danger');
                msg.innerHTML = '<i class="fa-solid ' + (res.already_applied ? 'fa-circle-info' : 'fa-circle-exclamation') + ' me-1"></i> ' + res.message;
            }
        })
        .fail(xhr => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = 'Apply';
            }
            let errText = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Invalid or expired coupon code.';
            msg.className = 'mt-2 font-13 text-danger';
            msg.innerHTML = '<i class="fa-solid fa-circle-exclamation me-1"></i> ' + errText;
        });
    }

    function removeCouponCode() {
        const msg = document.getElementById('coupon-message');
        const removeBtn = document.getElementById('btn-remove-coupon');
        if (removeBtn) removeBtn.disabled = true;

        $.ajax({
            url: '{{ route("cart.coupon.remove") }}',
            method: 'DELETE',
            data: { _token: '{{ csrf_token() }}' }
        }).done(res => {
            if (removeBtn) removeBtn.disabled = false;
            if (res.success) {
                // Show input group again and hide applied card
                $('#applied-coupon-wrapper').hide();
                $('#coupon-input-group').fadeIn(250);
                $('#coupon-input').val('');
                if (msg) msg.innerHTML = '';

                // Hide discount row in summary
                $('#summary-discount-row').hide();

                // Update Order Summary
                if (res.formatted_subtotal) $('#summary-subtotal').text(res.formatted_subtotal);
                if (res.formatted_shipping) {
                    if (res.is_free_shipping) {
                        $('#summary-shipping').html('<i class="fa-solid fa-truck-fast me-1"></i> FREE').addClass('text-success font-13').removeClass('text-dark');
                    } else {
                        $('#summary-shipping').text(res.formatted_shipping).addClass('text-dark').removeClass('text-success font-13');
                    }
                }
                if (res.formatted_total) {
                    $('#summary-grand-total').text(res.formatted_total);
                    $('#mobile-total-payable').text(res.formatted_total);
                }

                // Sync available coupon cards back to unlocked/locked state
                if (typeof syncCouponsList === 'function') {
                    syncCouponsList(null);
                }
            } else {
                location.reload();
            }
        }).fail(() => {
            location.reload();
        });
    }

    function applyDirectCoupon(code) {
        const input = document.getElementById('coupon-input');
        if (input) {
            input.value = code;
        }
        applyCouponCode();
    }

    function syncCouponsList(appliedCode) {
        const subtotalText = $('#summary-subtotal').text().replace(/[^0-9.]/g, '');
        const currentSubtotal = parseFloat(subtotalText) || 0;

        $('.kpv-coupon-item-card').each(function() {
            const card = $(this);
            const cardCode = card.data('code') || '';
            const minOrder = parseFloat(card.data('min') || 0);
            const isEligible = (currentSubtotal >= minOrder);

            if (appliedCode && cardCode.toString().toUpperCase() === appliedCode.toString().toUpperCase()) {
                card.addClass('is-applied').removeClass('is-locked');
                card.find('.kpv-coupon-item-action').html('<span class="kpv-coupon-applied-btn"><i class="fa-solid fa-check"></i> Applied</span>');
                card.find('.kpv-coupon-item-condition').html('<span class="text-success fw-bold font-12"><i class="fa-solid fa-circle-check me-1"></i> Coupon code applied</span>');
            } else {
                card.removeClass('is-applied');
                if (isEligible) {
                    card.removeClass('is-locked');
                    card.find('.kpv-coupon-item-action').html('<button type="button" class="kpv-coupon-apply-btn" onclick="applyDirectCoupon(\'' + cardCode + '\')" data-code="' + cardCode + '">Apply</button>');
                    card.find('.kpv-coupon-item-condition').html(minOrder > 0 ? '<span class="text-success font-12 fw-semibold"><i class="fa-solid fa-circle-check me-1"></i> Valid on orders above ₹' + Math.round(minOrder) + '</span>' : '<span class="text-success font-12 fw-semibold"><i class="fa-solid fa-circle-check me-1"></i> Valid on all orders</span>');
                } else {
                    card.addClass('is-locked');
                    let rawDiff = minOrder - currentSubtotal;
                    let diff = (Math.abs(rawDiff - Math.round(rawDiff)) < 0.01) ? Math.round(rawDiff).toString() : rawDiff.toFixed(2);
                    card.find('.kpv-coupon-item-action').html('<button type="button" disabled class="kpv-coupon-locked-btn" title="Add ₹' + diff + ' more items to your cart to use this offer"><i class="fa-solid fa-lock me-1"></i> Locked</button>');
                    card.find('.kpv-coupon-item-condition').html('<span class="text-danger font-12 fw-medium"><i class="fa-solid fa-lock text-muted me-1"></i> Add <strong>₹' + diff + '</strong> more to unlock</span>');
                }
            }
        });
    }

    function closeCelebrationToast() {
        clearTimeout(celebrationTimer);
        const toast = $('#kpv-celebration-toast');
        toast.addClass('hide');
        setTimeout(() => toast.removeClass('show hide'), 400);
    }

    function launchFullWebsiteCelebration(code, savings) {
        clearTimeout(celebrationTimer);

        // 1. Ultra-Premium Celebration Modal
        const toast = $('#kpv-celebration-toast');
        $('#celebration-toast-code').text(code);
        $('#celebration-toast-amount').text(savings);
        
        toast.removeClass('hide').addClass('show');

        celebrationTimer = setTimeout(() => {
            closeCelebrationToast();
        }, 3600);

        // 2. High-Energy Multi-Layered Confetti Cannons
        if (typeof confetti === 'function') {
            const count = 200;
            const defaults = {
                origin: { y: 0.7 },
                zIndex: 99999999
            };

            function fire(particleRatio, opts) {
                confetti(Object.assign({}, defaults, opts, {
                    particleCount: Math.floor(count * particleRatio)
                }));
            }

            // Burst cannons
            fire(0.25, {
                spread: 30,
                startVelocity: 55,
                colors: ['#087A45', '#10B981', '#F59E0B']
            });
            fire(0.2, {
                spread: 60,
                colors: ['#34D399', '#6EE7B7', '#FBBF24']
            });
            fire(0.35, {
                spread: 100,
                decay: 0.91,
                scalar: 0.8,
                colors: ['#064E3B', '#10B981', '#EC4899', '#3B82F6']
            });
            fire(0.1, {
                spread: 120,
                startVelocity: 25,
                decay: 0.92,
                scalar: 1.2,
                colors: ['#F59E0B', '#EF4444', '#087A45']
            });
            fire(0.1, {
                spread: 120,
                startVelocity: 45,
                colors: ['#087A45', '#34D399', '#FBBF24']
            });

            // Extra continuous sparkles across top
            let end = Date.now() + 1800;
            let interval = setInterval(function() {
                if (Date.now() > end) {
                    return clearInterval(interval);
                }
                confetti({
                    startVelocity: 35,
                    spread: 360,
                    ticks: 60,
                    origin: { x: Math.random(), y: Math.random() - 0.2 },
                    colors: ['#087A45', '#10B981', '#34D399', '#FBBF24', '#F43F5E']
                });
            }, 250);
        }
    }
</script>
@endpush
