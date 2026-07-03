@extends('layouts.cbr-home-loan')

@section('meta_title', 'Mortgage Brokers Canberra | CBR Home Loan')
@section('meta_description', 'Expert home loan brokers helping first home buyers, investors and refinancers across Australia. Compare lenders with CBR Home Loan.')
@section('canonical', site_url('/'))

@section('content')
    {{-- Hero --}}
    <section class="hl-hero">
        <div class="hl-hero__mesh" aria-hidden="true"></div>
        <div class="hl-hero__content">
            <div class="hl-hero__grid">
                <div>
                    <p class="hl-eyebrow text-gold-400">Canberra Home Loan Specialists</p>
                    <h1 class="hl-hero__title">Clear Home Loan Advice You Can Trust</h1>
                    <p class="hl-hero__lead">We compare lenders and structure finance for first home buyers, investors and refinancers — with transparent guidance at every step.</p>
                    <div class="mt-8 flex flex-wrap gap-3 sm:gap-4">
                        <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--gold">Apply Now</a>
                        <a href="{{ site_url('/calculators') }}" class="hl-btn hl-btn--outline">Try Our Calculators</a>
                    </div>
                </div>

                <div class="hl-hero__panel">
                    <h2 class="hl-hero__panel-title">Why borrowers choose us</h2>
                    <div class="space-y-3">
                        <div class="hl-hero__stat">
                            <div class="hl-hero__stat-icon">✓</div>
                            <p class="hl-hero__stat-text"><strong>Lender choice</strong> Access to a wide panel of banks and lenders to find a suitable fit.</p>
                        </div>
                        <div class="hl-hero__stat">
                            <div class="hl-hero__stat-icon">$</div>
                            <p class="hl-hero__stat-text"><strong>Clear advice</strong> Straightforward explanations without confusing finance jargon.</p>
                        </div>
                        <div class="hl-hero__stat">
                            <div class="hl-hero__stat-icon">⚡</div>
                            <p class="hl-hero__stat-text"><strong>End-to-end support</strong> From pre-approval through to settlement and beyond.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Services --}}
    <section class="hl-section">
        <div class="hl-container">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="hl-eyebrow">Our Services</p>
                <h2 class="hl-heading">Home Loan Solutions</h2>
                <p class="hl-subtext mx-auto">Practical lending support tailored to your goals — without the jargon.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse ($services as $service)
                    <x-cbr-home-loan.service-card :service="$service" />
                @empty
                    <p class="col-span-full text-center text-slate-500">Services coming soon.</p>
                @endforelse
            </div>
            <div class="text-center mt-10">
                <a href="{{ site_url('/services') }}" class="hl-btn hl-btn--outline-dark">View All Services</a>
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="hl-section hl-section--muted">
        <div class="hl-container">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <p class="hl-eyebrow">How It Works</p>
                    <h2 class="hl-heading">Your Home Loan Journey</h2>
                    <p class="hl-subtext">A straightforward process designed to keep you informed and confident.</p>
                </div>
                <div class="space-y-6">
                    @foreach ([
                        ['Discovery call', 'We learn about your goals, income and property plans.'],
                        ['Loan strategy', 'We compare suitable lenders and explain your options clearly.'],
                        ['Application support', 'We prepare and lodge your application with ongoing updates.'],
                        ['Settlement', 'We stay with you through approval, valuation and settlement.'],
                    ] as $index => [$title, $text])
                        <div class="hl-process-step hl-card !p-5">
                            <span class="hl-process-step__num">{{ $index + 1 }}</span>
                            <div>
                                <h3 class="font-semibold text-navy-900">{{ $title }}</h3>
                                <p class="text-sm text-slate-600 mt-1">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Why choose us --}}
    <section class="hl-section">
        <div class="hl-container">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="hl-eyebrow">Why CBR Home Loan</p>
                <h2 class="hl-heading">Broker Support That Puts You First</h2>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['Wide lender panel', 'Access to a broad range of banks and lenders to find suitable options.'],
                    ['Clear communication', 'Plain-language updates so you always know what happens next.'],
                    ['Local expertise', 'Canberra-based brokers who understand ACT and national lending.'],
                    ['End-to-end guidance', 'From pre-approval through to settlement and beyond.'],
                ] as [$title, $text])
                    <div class="hl-card text-center">
                        <h3 class="font-serif text-lg font-semibold text-navy-900">{{ $title }}</h3>
                        <p class="text-sm text-slate-600 mt-2">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Calculators preview --}}
    <section class="hl-section hl-section--dark">
        <div class="hl-container">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="hl-eyebrow">Tools</p>
                <h2 class="hl-heading">Plan With Confidence</h2>
                <p class="hl-subtext mx-auto">Use our calculators for a quick estimate — then speak with a broker for personalised advice.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach ([
                    ['Borrowing Power', 'Estimate how much you may be able to borrow.', '/calculators/borrowing-power'],
                    ['Loan Repayment', 'See indicative monthly repayments.', '/calculators/loan-repayment'],
                    ['Refinance Savings', 'Compare potential annual savings.', '/calculators/refinance-savings'],
                ] as [$title, $text, $url])
                    <a href="{{ site_url($url) }}" class="hl-card bg-white/5 border-white/10 hover:bg-white/10 !text-white group">
                        <h3 class="font-serif text-lg font-semibold group-hover:text-gold-400 transition">{{ $title }}</h3>
                        <p class="text-sm text-slate-300 mt-2">{{ $text }}</p>
                        <span class="hl-card__link text-gold-400">Open calculator &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- First home buyer --}}
    <section class="hl-section">
        <div class="hl-container grid lg:grid-cols-2 gap-10 items-center">
            <div>
                <p class="hl-eyebrow">First Home Buyers</p>
                <h2 class="hl-heading">Support for Your First Purchase</h2>
                <p class="hl-subtext">Grants, deposits and lender requirements can feel overwhelming. We help you understand eligibility, compare options and move forward with clarity.</p>
                <a href="{{ site_url('/services/first-home-buyer-loans') }}" class="hl-btn hl-btn--primary mt-6">First Home Buyer Loans</a>
            </div>
            <div class="hl-card bg-slate-50 border-gold-500/20">
                <ul class="space-y-3 text-sm text-slate-700">
                    @foreach (['Deposit and LMI guidance', 'Government scheme awareness', 'Pre-approval preparation', 'Auction and private treaty support'] as $item)
                        <li class="flex gap-3"><span class="text-gold-600">&#10003;</span>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Refinance --}}
    <section class="hl-section hl-section--muted">
        <div class="hl-container grid lg:grid-cols-2 gap-10 items-center">
            <div class="hl-card order-2 lg:order-1">
                <ul class="space-y-3 text-sm text-slate-700">
                    @foreach (['Rate and feature comparison', 'Equity access strategies', 'Debt consolidation review', 'Break cost assessment'] as $item)
                        <li class="flex gap-3"><span class="text-gold-600">&#10003;</span>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="order-1 lg:order-2">
                <p class="hl-eyebrow">Refinancing</p>
                <h2 class="hl-heading">Review Your Existing Loan</h2>
                <p class="hl-subtext">If your circumstances have changed, a loan review may identify better rates, improved features or smarter structure.</p>
                <a href="{{ site_url('/services/refinancing') }}" class="hl-btn hl-btn--primary mt-6">Refinancing Options</a>
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    @if ($testimonials->isNotEmpty())
        <section class="hl-section">
            <div class="hl-container">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <p class="hl-eyebrow">Client Stories</p>
                    <h2 class="hl-heading">What Clients Say</h2>
                </div>
                <div class="grid md:grid-cols-3 gap-6">
                    @foreach ($testimonials as $testimonial)
                        <x-cbr-home-loan.testimonial-card :testimonial="$testimonial" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- FAQ preview --}}
    @if ($faqs->isNotEmpty())
        <section class="hl-section hl-section--muted">
            <div class="hl-container max-w-3xl">
                <div class="text-center mb-10">
                    <p class="hl-eyebrow">FAQs</p>
                    <h2 class="hl-heading">Common Questions</h2>
                </div>
                <x-cbr-home-loan.faq-accordion :faqs="$faqs" />
                <div class="text-center mt-8">
                    <a href="{{ site_url('/faqs') }}" class="hl-btn hl-btn--outline-dark">View All FAQs</a>
                </div>
            </div>
        </section>
    @endif

    {{-- Lead CTA --}}
    <section class="hl-section hl-section--dark" id="apply">
        <div class="hl-container max-w-3xl">
            <div class="text-center mb-10">
                <p class="hl-eyebrow">Get Started</p>
                <h2 class="hl-heading">Request a Free Loan Assessment</h2>
                <p class="hl-subtext mx-auto">Tell us about your plans and a broker will be in touch to discuss suitable next steps.</p>
            </div>
            <div class="hl-card">
                <x-cbr-home-loan.apply-form id="home-apply" />
            </div>
        </div>
    </section>
@endsection
