@extends('layouts.app')

@section('title', 'Frequently Asked Questions (FAQ) - GastroWellness')

@section('content')

    {{-- Title Banner --}}
    <section class="py-4 page-title-banner border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill font-12 fw-bold mb-2">Help & Answers</span>
                    <h2 class="fw-bold mb-1" style="color: var(--kpv-dark);">Frequently Asked Questions</h2>
                    <p class="text-muted font-14 m-0">Find answers about our remedies, delivery, and clinical care.</p>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0 pe-lg-5">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                            <li class="breadcrumb-item active text-success fw-bold" aria-current="page">FAQ</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ Content --}}
    <section class="py-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    
                    <div class="accordion accordion-flush bg-white rounded-4 border shadow-sm p-3 p-md-4" id="faqAccordion">
                        
                        <div class="accordion-item border-bottom py-2">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed fw-bold font-15 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    Are GastroWellness formulations 100% Ayurvedic and safe?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted font-14" style="line-height: 1.7;">
                                    Yes. All our herbal remedies are prepared strictly following classical Ayurvedic protocols and manufactured in licensed WHO-GMP certified facilities under expert proctologist supervision. They are 100% natural and free from steroids or habit-forming substances.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-bottom py-2">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed fw-bold font-15 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    How long does delivery take?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted font-14" style="line-height: 1.7;">
                                    Orders are dispatched within 24 hours. Delivery takes 2-4 business days in metro cities and 3-6 business days in other parts of India. All packages are shipped in discreet, secure packaging.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-bottom py-2">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed fw-bold font-15 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    Is Cash on Delivery (COD) available?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted font-14" style="line-height: 1.7;">
                                    Yes! We provide Cash on Delivery (COD) across serviceable pin codes in India, alongside UPI, cards, and net banking options.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-bottom py-2">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed fw-bold font-15 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                    Can I speak to a doctor before purchasing?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted font-14" style="line-height: 1.7;">
                                    Absolutely. You can call our medical helpline directly or book an appointment at any of our Centre for Piles & Fistula (CPF) clinics in Delhi-NCR for expert doctor consultation.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item py-2">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed fw-bold font-15 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                                    How should I take the medicines?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-muted font-14" style="line-height: 1.7;">
                                    Dosage instructions are clearly printed on each product box and label. For severe or prolonged conditions, please consult our doctors for personalized regimen guidelines.
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Help Box --}}
                    <div class="mt-4 p-4 rounded-4 bg-white border text-center">
                        <h6 class="fw-bold mb-1 text-dark">Still have questions?</h6>
                        <p class="text-muted font-13 mb-3">Our support team is available Mon-Sun to assist you.</p>
                        <a href="{{ route('contact') }}" class="cus-btn py-2">Contact Us</a>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection
