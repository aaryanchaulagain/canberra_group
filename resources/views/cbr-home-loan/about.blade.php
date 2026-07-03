@extends('layouts.cbr-home-loan')

@section('meta_title', 'About CBR Home Loan | Mortgage Brokers')
@section('meta_description', 'Learn about CBR Home Loan — our broker approach, team and commitment to responsible lending across Australia.')
@section('canonical', site_url('/about'))

@section('content')
    <section class="hl-page-hero">
        <div class="hl-container">
            <h1>About CBR Home Loan</h1>
            <p>Independent mortgage broking with a focus on clarity, compliance and client outcomes.</p>
        </div>
    </section>

    <section class="hl-section">
        <div class="hl-container grid lg:grid-cols-2 gap-12 items-start">
            <div>
                <p class="hl-eyebrow">Who We Are</p>
                <h2 class="hl-heading">Your Partner in Property Finance</h2>
                <p class="hl-subtext">CBR Home Loan is part of Canberra Financial Group. We help Australian families and investors navigate lending with practical advice and access to a wide panel of lenders.</p>
                <p class="mt-4 text-slate-600 leading-relaxed">We do not make promises about approval or rates. Instead, we focus on understanding your situation, presenting suitable options, and supporting you through the application process.</p>
            </div>
            <div class="hl-card bg-slate-50">
                <h3 class="font-serif text-xl font-semibold text-navy-900 mb-4">Our Approach</h3>
                <ol class="space-y-4">
                    @foreach ([
                        'Listen first — understand your goals and constraints.',
                        'Compare lenders — shortlist products that fit your needs.',
                        'Explain clearly — no pressure, no misleading claims.',
                        'Support through approval, valuation and settlement.',
                    ] as $index => $step)
                        <li class="flex gap-3 text-sm text-slate-700">
                            <span class="hl-process-step__num !h-8 !w-8 text-xs">{{ $index + 1 }}</span>
                            <span class="pt-1">{{ $step }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    @if ($team->isNotEmpty())
        <section class="hl-section hl-section--muted">
            <div class="hl-container">
                <div class="text-center max-w-2xl mx-auto mb-12">
                    <p class="hl-eyebrow">Our Team</p>
                    <h2 class="hl-heading">Meet Your Brokers</h2>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($team as $member)
                        <x-cbr-home-loan.team-card :member="$member" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="hl-section">
        <div class="hl-container max-w-3xl">
            <div class="text-center mb-8">
                <p class="hl-eyebrow">Trust & Compliance</p>
                <h2 class="hl-heading">Responsible Broking Standards</h2>
            </div>
            <div class="hl-card space-y-4 text-sm text-slate-600 leading-relaxed">
                <p>CBR Home Loan operates as a mortgage broking service. We act in your interests by assessing your needs and presenting lending options from our panel. Final credit decisions are made by lenders.</p>
                <p>We maintain appropriate licensing and compliance processes. Our Credit Guide explains how we are remunerated, our obligations, and how to access dispute resolution.</p>
                <p>Please read our <a href="{{ site_url('/credit-guide') }}" class="text-gold-600 hover:underline">Credit Guide</a> and <a href="{{ site_url('/complaints') }}" class="text-gold-600 hover:underline">Complaints process</a> before applying.</p>
            </div>
            <div class="text-center mt-8">
                <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--primary">Speak With a Broker</a>
            </div>
        </div>
    </section>
@endsection
