@extends('layouts.app')

@section('title', 'About Us - Gastro Wellness Pvt. Ltd.')
@section('meta_description', 'Gastro Wellness Pvt. Ltd. brings 22+ years of clinical excellence from Centre for Piles and Fistula (CPF) with doctor-formulated Ayurvedic care.')

@push('styles')
<style>
    /* Monochromatic Palette Accent Bar */
    .about-accent-bar {
        width: 44px;
        height: 3px;
        background: #087A45;
        border-radius: 2px;
        margin-top: 6px;
        margin-bottom: 18px;
    }

    /* Monochromatic Clean Cards */
    .about-card-white {
        background: #FFFFFF;
        border: 1px solid #B8DFC7;
        border-radius: 22px;
        box-shadow: 0 4px 20px rgba(6, 78, 59, 0.04);
        padding: 32px 34px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .about-card-white:hover {
        box-shadow: 0 8px 24px rgba(6, 78, 59, 0.07);
    }

    .about-card-mint {
        background: #EFF8F1;
        border: 1px solid #B8DFC7;
        border-radius: 22px;
        padding: 32px 34px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .about-card-mint:hover {
        box-shadow: 0 6px 20px rgba(6, 78, 59, 0.06);
    }
    
    /* Left Hero Callout Boxes */
    .cpf-callout-card {
        background: #EFF8F1;
        border: 1px solid #B8DFC7;
        border-left: 4px solid #087A45 !important;
        border-radius: 12px;
        padding: 16px 20px;
        margin-top: 22px;
        margin-bottom: 14px;
    }
    .cpf-benefit-pill {
        background: #EFF8F1;
        border: 1px solid #B8DFC7;
        border-radius: 10px;
        padding: 11px 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: #1E293B;
    }

    /* Right Deep Forest Green Card */
    .about-focus-card-dark {
        background: #064E3B;
        border: 1px solid #087A45;
        border-radius: 24px;
        padding: 34px 28px;
        box-shadow: 0 12px 36px rgba(6, 78, 59, 0.18);
    }
    .focus-white-pill {
        background: #FFFFFF;
        border-radius: 12px;
        padding: 11px 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 600;
        color: #064E3B;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        transition: transform 0.15s ease, background-color 0.15s ease;
    }
    .focus-white-pill:hover {
        transform: translateY(-2px);
        background: #F8FCF9;
    }
    .focus-white-pill i {
        color: #087A45;
        font-size: 14px;
        flex-shrink: 0;
    }
    .consult-solutions-btn {
        background: #EFF8F1;
        color: #064E3B;
        font-weight: 750;
        font-size: 13.5px;
        border-radius: 10px;
        padding: 11px 24px;
        border: 1px solid #B8DFC7;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .consult-solutions-btn:hover {
        background: #FFFFFF;
        color: #087A45;
        border-color: #087A45;
        transform: translateY(-1px);
    }

    /* Illustrated Gut Health & Gut-Brain Cards (User Mockup Match) */
    .gut-illustrated-card {
        border-radius: 24px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .gut-illustrated-card:hover {
        box-shadow: 0 10px 30px rgba(6, 78, 59, 0.09) !important;
        transform: translateY(-2px);
    }
    .gut-card-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 2.15rem;
        font-weight: 800;
        color: #064E3B;
        letter-spacing: -0.4px;
        line-height: 1.25;
    }
    .gut-illus-col {
        border-right: 1px solid #D2EBD9;
    }

    /* Benefits Pills (Forest Green #064E3B with White Text) */
    .benefit-item-pill {
        background: #064E3B !important;
        border: 1px solid #087A45 !important;
        border-radius: 12px !important;
        padding: 13px 20px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        color: #FFFFFF !important;
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        box-shadow: 0 4px 12px rgba(6, 78, 59, 0.14) !important;
        transition: all 0.2s ease !important;
    }
    .benefit-item-pill:hover {
        background: #087A45 !important;
        color: #FFFFFF !important;
        transform: translateY(-2px) !important;
        border-color: #B8DFC7 !important;
        box-shadow: 0 6px 18px rgba(6, 78, 59, 0.22) !important;
    }
    .benefit-item-pill span {
        color: #FFFFFF !important;
    }
    .benefit-item-pill i {
        color: #B8DFC7 !important;
        font-size: 15px !important;
    }

    /* Promise Capsules */
    .promise-capsule {
        background: #FFFFFF;
        color: #064E3B;
        font-weight: 750;
        font-size: 14.5px;
        border-radius: 50px;
        padding: 12px 28px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid #B8DFC7;
        transition: transform 0.2s ease;
    }
    .promise-capsule:hover {
        transform: translateY(-2px);
    }

    /* Clinic Network Card */
    .clinic-box-mint {
        background: #EFF8F1;
        border: 1px solid #B8DFC7;
        border-radius: 12px;
        padding: 16px;
        transition: all 0.2s ease;
    }
    .clinic-box-mint:hover {
        background: #E6F5EA;
        border-color: #087A45;
    }

    /* Gastro Concern Heading (Exact Match with Homepage 'Best Selling Gastro Remedies') */
    .gastro-concern-heading {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        font-size: 26px !important;
        font-weight: 800 !important;
        color: #064E3B !important;
        letter-spacing: -0.4px !important;
        line-height: 1.25 !important;
        text-transform: none !important;
    }
    .about-focus-card-dark .gastro-concern-heading {
        color: #FFFFFF !important;
    }

    @media (max-width: 767.98px) {
        .gastro-concern-heading {
            font-size: 20px !important;
            line-height: 1.3 !important;
        }
        /* Section Spacing on Mobile */
        .page-title-banner {
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }
        .about-main-section {
            padding-top: 1.25rem !important;
            padding-bottom: 1.75rem !important;
        }
        .about-hero-row {
            margin-bottom: 1.75rem !important;
        }

        /* Heading Typography on Mobile */
        .about-hero-title {
            font-size: 1.45rem !important;
            line-height: 1.28 !important;
            margin-bottom: 0.75rem !important;
            letter-spacing: -0.2px !important;
        }
        .banner-page-title {
            font-size: 1.35rem !important;
            line-height: 1.25 !important;
        }
        .about-card-white h4,
        .about-card-mint h4 {
            font-size: 1.25rem !important;
        }
        .gut-info-title {
            font-size: 1.25rem !important;
            line-height: 1.3 !important;
        }
        .gut-info-accent {
            margin: 6px 0 12px !important;
            height: 2.5px !important;
        }
        .about-accent-bar {
            margin-bottom: 12px !important;
        }

        /* Compact Container & Card Paddings */
        .about-card-white,
        .about-card-mint {
            padding: 18px 16px !important;
            border-radius: 16px !important;
            margin-bottom: 1.25rem !important;
        }
        .gut-info-card {
            border-radius: 16px !important;
            margin-bottom: 1.25rem !important;
        }
        .gut-info-content {
            padding: 16px 14px !important;
        }
        .about-focus-card-dark {
            padding: 20px 16px !important;
            border-radius: 18px !important;
        }
        .cpf-callout-card {
            padding: 12px 14px !important;
            margin-bottom: 0.75rem !important;
        }
        .cpf-benefit-pill {
            padding: 9px 12px !important;
            margin-bottom: 1rem !important;
        }
        .benefit-item-pill {
            padding: 10px 14px !important;
            font-size: 13px !important;
        }
        .focus-white-pill {
            padding: 8px 10px !important;
            font-size: 12px !important;
        }
        .consult-solutions-btn {
            padding: 9px 18px !important;
            font-size: 12.5px !important;
        }
        .promise-capsule {
            width: 100%;
            margin-bottom: 8px;
        }
    }
</style>
@endpush

@section('content')

    {{-- Title Banner with Background Image --}}
    <section class="py-3 py-md-4 page-title-banner border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill font-12 fw-bold mb-1 mb-md-2">Our Healthcare Journey</span>
                    <h1 class="fw-bold mb-1 banner-page-title" style="color: var(--kpv-dark); font-size: clamp(1.5rem, 2.5vw, 2rem); line-height: 1.25;">About Gastro Wellness</h1>
                    <p class="font-13 font-md-14 m-0" style="color: #1E293B; font-weight: 450; line-height: 1.6;">22+ Years of Clinical Excellence in Digestive, Liver & Anorectal Health.</p>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0 pe-lg-5">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color: #1E293B; font-weight: 500;"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                            <li class="breadcrumb-item active fw-bold" aria-current="page" style="color: #064E3B;">About Us</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Main About Content (Clean Pure White Background) --}}
    <section class="py-3 py-md-5 bg-white about-main-section">
        <div class="container" style="max-width: 1140px;">
            
            {{-- BLOCK 1: Hero Section (Monochrome Palette) --}}
            <div class="row align-items-center g-3 g-md-4 g-lg-5 mb-4 mb-md-5 about-hero-row">
                
                {{-- Left Column --}}
                <div class="col-lg-6">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 mb-md-3" style="background: #EFF8F1; border: 1px solid #B8DFC7; color: #087A45; font-size: 11.5px; font-weight: 750; letter-spacing: 0.3px;">
                        <i class="fa-solid fa-leaf"></i> ABOUT GASTRO WELLNESS
                    </div>
                    
                    <h2 class="gastro-concern-heading mb-2 mb-md-3">
                        Trusted Gastroenterology & Proctology Care
                    </h2>
                    
                    <p class="font-14 mb-3" style="color: #111827; line-height: 1.85;">
                        <strong style="color: #064E3B;">Gastro Wellness Pvt. Ltd.</strong> is a healthcare-focused pharmaceutical and wellness company dedicated to improving the lives of patients suffering from anorectal disorders, gastrointestinal diseases, and liver-related conditions.
                    </p>
                    
                    <p class="font-14 mb-3" style="color: #111827; line-height: 1.85;">
                        Backed by more than <strong style="color: #064E3B;">22 years of clinical excellence</strong> and the trusted foundation of <strong style="color: #064E3B;">Centre for Piles and Fistula (CPF)</strong>, our mission is to provide effective, trusted, and doctor-recommended healthcare solutions that improve quality of life and promote long-term digestive wellness.
                    </p>

                    {{-- Featured Callout Box (Soft Mint + Left Border) --}}
                    <div class="cpf-callout-card">
                        <div class="fw-bold font-14 mb-2" style="color: #064E3B; line-height: 1.45;">
                            Centre for Piles, Fistula, Gastro & Liver — Delhi NCR's First Integrated Centre for Anorectal Care
                        </div>
                        <p class="font-13 m-0" style="color: #111827; line-height: 1.65;">
                            We are the first centre in Delhi/NCR to offer time-tested Ayurvedic therapies combined with Modern Advanced Laser treatments for complete cure of all ano-rectal disorders like Piles, Fistula, Fissure, Rectal Polyp, Pilonidal Sinus etc.
                        </p>
                    </div>

                    {{-- Cashless / 20-min Facility Pill --}}
                    <div class="cpf-benefit-pill">
                        <i class="fa-solid fa-circle-check text-success flex-shrink-0" style="color: #087A45 !important;"></i>
                        <span class="font-13 fw-semibold" style="color: #111827;">
                            At CPF, get a cashless treatment facility, No-Cost EMI options, and get treated in just a <strong style="color: #064E3B;">20-minute procedure</strong>.
                        </span>
                    </div>
                </div>

                {{-- Right Column: Deep Forest Green Healthcare Focus Card --}}
                <div class="col-lg-6">
                    <div class="about-focus-card-dark">
                        <h4 class="gastro-concern-heading text-white mb-1">Our Healthcare Focus</h4>
                        <p class="font-13 mb-4" style="color: rgba(255, 255, 255, 0.88);">
                            Targeted treatments developed specifically for:
                        </p>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="focus-white-pill">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Piles (Hemorrhoids)</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="focus-white-pill">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Fissure & Fistula</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="focus-white-pill">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Constipation</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="focus-white-pill">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Digestive Disorders</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="focus-white-pill">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Acidity & Gas</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="focus-white-pill">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Liver health and Wellness</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="focus-white-pill">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Fatty Liver</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="focus-white-pill">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Gut Health & Wellness</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <a href="{{ route('shop') }}" class="consult-solutions-btn">
                                <span>Consult Solutions</span>
                                <i class="fa-solid fa-chevron-right font-11"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- BLOCK 2: Why Gut Health Matters (Live Text + 3D Illustration) --}}
            <div class="gut-info-card mb-4">
                <div class="row align-items-center g-0">
                    {{-- Illustration Column Left --}}
                    <div class="col-md-4 col-lg-3 text-center p-3 p-md-4 d-flex align-items-center justify-content-center">
                        <img src="{{ base_public_url('template/media/gut-health-illustration.png') }}?v=3"
                             onerror="this.onerror=null; this.src='/gastrowellness/public/template/media/gut-health-illustration.png';"
                             alt="Why Gut Health Matters" class="img-fluid gut-info-img">
                    </div>

                    {{-- Live HTML Text Column Right --}}
                    <div class="col-md-8 col-lg-9 p-4 p-md-5 gut-info-content">
                        <h3 class="gastro-concern-heading m-0">Why Gut Health Matters</h3>
                        <div class="gut-info-accent"></div>
                        <p class="gut-info-text mb-3">
                            We believe that <strong class="gut-info-highlight">every disease begins with the gut.</strong> A healthy digestive system is the foundation of a healthy life. Your gut is home to trillions of beneficial microorganisms that play a vital role in digestion, immunity, metabolism, and overall physical and emotional wellness.
                        </p>
                        <p class="gut-info-text mb-0">
                            When your digestive system is balanced, your body functions more efficiently, helping you feel healthier, more energetic, and mentally stronger every day.
                        </p>
                    </div>
                </div>
            </div>

            {{-- BLOCK 3: The Gut–Brain Connection (Live Text + 3D Illustration) --}}
            <div class="gut-info-card mb-4">
                <div class="row align-items-center g-0">
                    {{-- Illustration Column Left --}}
                    <div class="col-md-4 col-lg-3 text-center p-3 p-md-4 d-flex align-items-center justify-content-center">
                        <img src="{{ base_public_url('template/media/gut-brain-illustration.png') }}?v=3"
                             onerror="this.onerror=null; this.src='/gastrowellness/public/template/media/gut-brain-illustration.png';"
                             alt="The Gut–Brain Connection" class="img-fluid gut-info-img">
                    </div>

                    {{-- Live HTML Text Column Right --}}
                    <div class="col-md-8 col-lg-9 p-4 p-md-5 gut-info-content">
                        <h3 class="gastro-concern-heading m-0">The Gut–Brain Connection</h3>
                        <div class="gut-info-accent"></div>
                        <p class="gut-info-text mb-3">
                            Modern scientific research has established the powerful <strong class="gut-info-highlight">Gut–Brain Axis</strong>—a continuous communication between your digestive system and your brain.
                        </p>
                        <p class="gut-info-text mb-0">
                            A balanced gut microbiome can positively influence <strong class="gut-info-highlight">mood, stress response, sleep quality, cognitive function,</strong> and overall mental well-being. Caring for your gut means caring for your entire body.
                        </p>
                    </div>
                </div>
            </div>

            {{-- BLOCK 4: Benefits of a Healthy Gut (Mint Card with White Pills) --}}
            <div class="about-card-mint mb-4">
                <h4 class="gastro-concern-heading m-0">Benefits of a Healthy Gut</h4>
                <div class="about-accent-bar"></div>
                
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="benefit-item-pill">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Stronger Immunity</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="benefit-item-pill">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Better Digestion</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="benefit-item-pill">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Improved Metabolism</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="benefit-item-pill">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Weight Management</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="benefit-item-pill">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Higher Energy Levels</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="benefit-item-pill">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Reduced Inflammation</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="benefit-item-pill">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Better Sleep</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="benefit-item-pill">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Mental Wellness</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BLOCK 5: Our Mission (White Card) --}}
            <div class="about-card-white mb-5">
                <h4 class="gastro-concern-heading m-0">Our Mission</h4>
                <div class="about-accent-bar"></div>
                <p class="font-15 mb-0" style="color: #111827; line-height: 1.85; font-weight: 450;">
                    At <strong style="color: #064E3B;">Gastro Wellness Pvt. Ltd.</strong>, through innovation, clinical expertise, and an unwavering commitment to patient care, we strive to deliver healthcare solutions that support healing, provide comfort, and promote long-term wellness.
                </p>
            </div>

            {{-- BLOCK 6: Our Promise Banner (Desktop & Mobile Separate Images) --}}
            <div class="mb-5 text-center">
                {{-- Desktop Version --}}
                <img src="{{ base_public_url('template/media/our-promise-web.png') }}?v=3"
                     onerror="this.onerror=null; this.src='/gastrowellness/public/template/media/our-promise-web.png';"
                     alt="Our Promise - Your Health, Our Priority. Your Wellness, Our Mission."
                     class="img-fluid rounded-4 w-100 shadow-sm d-none d-md-block"
                     style="max-width: 100%; border: 1px solid #B8DFC7; margin: 0 auto;">

                {{-- Mobile Version (High-DPI Retina Ready - Smooth Anti-aliased) --}}
                <img src="{{ base_public_url('template/media/our-promise-mob.png') }}?v=3"
                     onerror="this.onerror=null; this.src='/gastrowellness/public/template/media/our-promise-mob.png';"
                     alt="Our Promise - Your Health, Our Priority. Your Wellness, Our Mission."
                     class="img-fluid rounded-4 shadow-sm d-block d-md-none mx-auto"
                     style="max-width: 480px; width: 100%; border: 1px solid #B8DFC7;">
            </div>

            {{-- BLOCK 7: Physical Consultation Network (Centre for Piles & Fistula) --}}
            <div class="about-card-white mb-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                    <div>
                        <h4 class="gastro-concern-heading m-0">Centre for Piles & Fistula (Clinic Network)</h4>
                        <div class="about-accent-bar mb-0"></div>
                    </div>
                    <div>
                        <a href="tel:+919090700370" class="btn text-white px-4 py-2 font-13 fw-bold shadow-sm" style="background: #087A45; border: 1px solid #064E3B; border-radius: 10px !important;">
                            <i class="fa-solid fa-phone me-1"></i> Helpline: +91-9090700370
                        </a>
                    </div>
                </div>
                <p class="font-14 mb-4" style="color: #111827; font-weight: 500;">
                    In-clinic proctology consultations and doctor-verified treatments across Delhi-NCR:
                </p>

                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <div class="clinic-box-mint h-100">
                            <div class="fw-bold font-14 mb-1" style="color: #064E3B;"><i class="fa-solid fa-location-dot me-1" style="color: #087A45;"></i> Rohini (H.O.)</div>
                            <p class="font-12 mb-2" style="color: #111827;">A1/30, Sector-15, Rohini, Near Alok Kunj Bus Stand, Delhi 110085</p>
                            <small class="fw-bold font-11" style="color: #087A45;"><i class="fa-solid fa-clock me-1"></i> Mon-Sun: 10 AM - 8 PM</small>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="clinic-box-mint h-100">
                            <div class="fw-bold font-14 mb-1" style="color: #064E3B;"><i class="fa-solid fa-location-dot me-1" style="color: #087A45;"></i> Paschim Vihar</div>
                            <p class="font-12 mb-2" style="color: #111827;">A-8 Shubham Enclave, Outer Ring Road, Opp. Radisson Blu, Delhi 110063</p>
                            <small class="fw-bold font-11" style="color: #087A45;"><i class="fa-solid fa-clock me-1"></i> Mon-Sun: 11 AM - 8 PM</small>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="clinic-box-mint h-100">
                            <div class="fw-bold font-14 mb-1" style="color: #064E3B;"><i class="fa-solid fa-location-dot me-1" style="color: #087A45;"></i> Tilak Nagar</div>
                            <p class="font-12 mb-2" style="color: #111827;">B-14, F/F, WZ-6/7, Ganesh Nagar, Main Najafgarh Road, Delhi 110018</p>
                            <small class="fw-bold font-11" style="color: #087A45;"><i class="fa-solid fa-clock me-1"></i> Mon-Sun: 8 AM - 8 PM</small>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="clinic-box-mint h-100">
                            <div class="fw-bold font-14 mb-1" style="color: #064E3B;"><i class="fa-solid fa-location-dot me-1" style="color: #087A45;"></i> Indirapuram</div>
                            <p class="font-12 mb-2" style="color: #111827;">A-203, Rajhans Plaza, Opp. Aditya Mall, Indirapuram, Ghaziabad 201014</p>
                            <small class="fw-bold font-11" style="color: #087A45;"><i class="fa-solid fa-clock me-1"></i> Sat: 7:00 PM - 8:30 PM</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

@endsection
