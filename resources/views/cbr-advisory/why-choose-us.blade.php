@extends('layouts.master')

@php
    $faqs = $faqs ?? [];
    $processSteps = $processSteps ?? [];
    $assetList = [
        'Vehicles',
        'Commercial Vehicles',
        'Trucks',
        'Equipment',
        'Machinery',
        'Construction Equipment',
        'Agricultural Equipment',
        'Medical Equipment',
        'Technology',
        'Specialised Assets',
    ];
    $principles = [
        ['title' => 'Clarity.', 'text' => 'We communicate in straightforward language.'],
        ['title' => 'Professionalism.', 'text' => 'Your enquiry is handled with care and attention.'],
        ['title' => 'Practicality.', 'text' => 'We focus on real business requirements.'],
        ['title' => 'Responsiveness.', 'text' => 'We aim to keep the process moving and the next step clear.'],
        ['title' => 'Relationships.', 'text' => 'We want to build trust beyond a single transaction.'],
    ];
@endphp

@section('title', 'Why Choose CBR Asset Finance | Canberra')
@section('meta_description', 'Discover CBR Asset Finance\'s practical, clear and business-focused approach to vehicle, equipment and machinery finance.')
@section('canonical', site_url('/why-choose-us'))

@section('structured_data')
@if (! empty($faqs))
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($faqs)->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@endif
@endsection

@section('content')
    {{-- Hero --}}
    <section class="af-dark relative overflow-hidden">
        <div class="container-site relative grid gap-10 py-16 lg:grid-cols-[1.15fr_0.85fr] lg:items-center lg:py-20">
            <div>
                <p class="af-eyebrow">Why CBR Asset Finance</p>
                <h1 class="af-why-hero-title mt-5 max-w-2xl font-display font-semibold text-white">
                    Asset Finance Should Feel Clearer.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 md:text-lg">
                    Financing an important business asset can involve significant decisions. Our approach is built around understanding your requirements, communicating clearly and helping you explore finance options with greater confidence.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg">Talk to Our Team</a>
                    <a href="{{ site_route('services') }}" class="btn btn-secondary btn-lg border-white/20 bg-transparent text-white hover:bg-white/10">Explore Our Services</a>
                </div>
            </div>

            <aside class="af-why-panel" aria-label="What you can expect">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[color:var(--af-copper-soft)]">What You Can Expect</p>
                <ol class="mt-5 space-y-1">
                    @foreach ([
                        ['01', 'Business-Focused'],
                        ['02', 'Clear Communication'],
                        ['03', 'Personal Support'],
                        ['04', 'Practical Approach'],
                        ['05', 'Connected Expertise'],
                    ] as [$num, $title])
                        <li class="af-why-panel__row">
                            <span class="font-display text-sm text-[color:var(--af-copper)]">{{ $num }}</span>
                            <span class="text-sm font-semibold text-white">{{ $title }}</span>
                        </li>
                    @endforeach
                </ol>
            </aside>
        </div>
    </section>

    {{-- Opening statement --}}
    <section class="af-why-section bg-white">
        <div class="container-site mx-auto max-w-3xl text-center">
            <p class="af-why-statement font-display font-semibold text-navy-900">
                Good finance starts with understanding the business behind the asset.
            </p>
            <p class="mt-8 leading-relaxed text-slate-600">
                At CBR Asset Finance, we do not believe every customer or business should be treated the same way.
            </p>
            <p class="mt-4 leading-relaxed text-slate-600">
                The right starting point is understanding what you are buying, how the asset will be used, your circumstances and what you want the purchase to achieve.
            </p>
            <p class="mt-4 leading-relaxed text-slate-600">
                That gives us a clearer foundation for discussing finance options and helping you understand the next steps.
            </p>
        </div>
    </section>

    {{-- 01 Business-focused --}}
    <section class="af-why-section bg-[#F8F8F5]">
        <div class="container-site grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">
            <div>
                <p class="font-display text-6xl text-[color:var(--af-copper)] md:text-7xl">01</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-4xl">We Start With Your Business, Not Just the Asset.</h2>
            </div>
            <div>
                <p class="text-lg leading-relaxed text-slate-700">
                    A vehicle, machine or piece of equipment is usually being purchased for a reason.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    It may help you increase capacity, replace ageing equipment, take on new work, improve efficiency or support the next stage of your business.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    We take the time to understand that commercial purpose before discussing the finance enquiry.
                </p>
                <div class="mt-8 border-t border-surface-200 pt-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">What We Consider</p>
                    <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach (['The asset', 'How it will be used', 'Your business requirements', 'Your preferred timing', 'Relevant finance considerations'] as $item)
                            <li class="flex gap-3 text-sm text-slate-700">
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-[color:var(--af-copper)]" aria-hidden="true"></span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 02 Clear communication --}}
    <section class="af-dark af-why-section">
        <div class="container-site grid gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">
            <div>
                <p class="font-display text-6xl text-[color:var(--af-copper)] md:text-7xl">02</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-4xl">Finance Without Unnecessary Complexity.</h2>
            </div>
            <div>
                <p class="text-lg leading-relaxed text-slate-300">
                    Finance can involve terminology, documents and decisions that are unfamiliar to many customers.
                </p>
                <p class="mt-4 leading-relaxed text-slate-300">
                    Our aim is to make the process easier to understand by communicating clearly, explaining relevant information and making the next step visible throughout the enquiry.
                </p>
                <blockquote class="af-about-quote mt-10">
                    <p class="font-display text-2xl leading-snug text-white md:text-3xl">Clear information leads to better-informed decisions.</p>
                </blockquote>
            </div>
        </div>
    </section>

    {{-- 03 Personal service --}}
    <section class="af-why-section bg-white">
        <div class="container-site grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-14">
            <div class="overflow-hidden rounded-[1.5rem]">
                <img
                    src="{{ asset('images/cbr-advisory/about/ceo-placeholder.svg') }}"
                    alt="CBR Asset Finance team conversation placeholder"
                    class="aspect-[5/4] w-full object-cover"
                    loading="lazy"
                    decoding="async"
                >
            </div>
            <div>
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Personal Service</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-4xl">People First. Process Second.</h2>
                <p class="mt-5 leading-relaxed text-slate-600">
                    We believe good finance service should still feel personal.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    Rather than leaving clients to navigate the process alone, our aim is to remain accessible, responsive and clear about what information is required and what happens next.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    Whether you are exploring your first business vehicle or investing in additional machinery, you should feel comfortable asking questions throughout the process.
                </p>
                <a href="{{ site_route('contact') }}" class="mt-7 inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition hover:gap-3 hover:text-[color:var(--af-copper)]">
                    Speak With Our Team <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- 04 Broad asset coverage --}}
    <section class="af-why-section bg-[#F8F8F5]">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Broad Asset Coverage</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">From Work Vehicles to Specialist Machinery.</h2>
                <p class="mt-5 leading-relaxed text-slate-600">
                    CBR Asset Finance can assist with finance enquiries across a broad range of eligible business assets.
                </p>
            </div>
            <ul class="af-why-assets mt-10">
                @foreach ($assetList as $asset)
                    <li>{{ $asset }}</li>
                @endforeach
            </ul>
            <a href="{{ site_route('services') }}" class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition hover:gap-3 hover:text-[color:var(--af-copper)]">
                Explore All Finance Solutions <span aria-hidden="true">→</span>
            </a>
        </div>
    </section>

    {{-- 05 Practical approach --}}
    <section class="af-dark af-why-section">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow">Practical Approach</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-5xl">Focused on What Makes Sense for Your Circumstances.</h2>
                <p class="mt-5 leading-relaxed text-slate-300">
                    There is no single finance structure that is appropriate for every customer.
                </p>
                <p class="mt-4 leading-relaxed text-slate-300">
                    The options available can depend on factors such as the asset, business circumstances, transaction and lender requirements.
                </p>
                <p class="mt-4 leading-relaxed text-slate-300">
                    Our role is to help make the enquiry easier to navigate and communicate relevant considerations clearly so you can make a more informed decision.
                </p>
            </div>
            <div class="af-industries-principles af-industries-principles--dark mt-12">
                @foreach ([
                    ['Understand', 'the requirement'],
                    ['Consider', 'the options'],
                    ['Communicate', 'the next steps'],
                ] as [$title, $text])
                    <div class="af-industries-principles__item">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper-soft)]">{{ $title }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-300">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 06 Connected expertise --}}
    <section class="af-why-section bg-white">
        <div class="container-site">
            <div class="mx-auto max-w-3xl text-center">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Part of Canberra Financial Group</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Specialised Asset Finance. Part of a Broader Group.</h2>
                <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-600">
                    CBR Asset Finance is part of Canberra Financial Group, alongside specialist businesses focused on accounting and home lending.
                </p>
                <p class="mx-auto mt-4 max-w-2xl leading-relaxed text-slate-600">
                    This structure allows each business to maintain its own area of expertise while remaining connected through a broader financial services group.
                </p>
            </div>

            <div class="mt-12 grid gap-5 md:grid-cols-3">
                <a href="{{ site_url('canberra-account') }}" class="af-why-group-card">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Group brand</p>
                    <h3 class="mt-4 font-display text-2xl text-navy-900">Canberra Accounts</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">Accounting, taxation and business services.</p>
                </a>
                <a href="{{ site_url('cbr-home-loan') }}" class="af-why-group-card">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">Group brand</p>
                    <h3 class="mt-4 font-display text-2xl text-navy-900">CBR Home Loan</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">Home lending and property finance support.</p>
                </a>
                <div class="af-why-group-card af-why-group-card--current" aria-current="page">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">You are here</p>
                    <h3 class="mt-4 font-display text-2xl text-navy-900">CBR Asset Finance</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">Vehicle, equipment and machinery finance.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Principles --}}
    <section class="af-why-section bg-[#F8F8F5]">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Our Principles</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">What You Can Expect From Us.</h2>
            </div>
            <div class="mt-10 divide-y divide-surface-200 border-y border-surface-200">
                @foreach ($principles as $principle)
                    <article class="grid gap-3 py-8 md:grid-cols-[0.7fr_1.3fr] md:gap-10">
                        <h3 class="font-display text-3xl text-navy-900 md:text-4xl">{{ $principle['title'] }}</h3>
                        <p class="self-center leading-relaxed text-slate-600">{{ $principle['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="af-why-section bg-white">
        <div class="container-site">
            <div class="mx-auto max-w-3xl text-center">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">What Working With Us Looks Like</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Simple Steps. Clear Communication.</h2>
            </div>
            <ol class="af-about-timeline af-why-timeline mt-14">
                @foreach ([
                    ['01', 'Start a Conversation', 'Tell us what you are looking to finance.'],
                    ['02', 'Understand the Requirement', 'We discuss your circumstances and asset.'],
                    ['03', 'Explore Relevant Options', 'Finance options may be considered based on eligibility and lender criteria.'],
                    ['04', 'Review the Details', 'Understand relevant terms and considerations.'],
                    ['05', 'Move Forward', 'Proceed once the chosen arrangement is approved and documentation is completed.'],
                ] as [$num, $title, $text])
                    <li class="af-about-timeline__item">
                        <span class="af-about-timeline__node" aria-hidden="true"></span>
                        <p class="font-display text-2xl text-[color:var(--af-copper)]">{{ $num }}</p>
                        <h3 class="mt-3 text-base font-semibold text-navy-900">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="af-why-section bg-[#F8F8F5]">
        <div class="container-site max-w-4xl">
            <div class="text-center">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">FAQ</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Common Questions</h2>
            </div>
            <div class="mt-10 space-y-3" x-data="{ open: 0 }">
                @foreach ($faqs as $index => $faq)
                    <div class="rounded-2xl border border-surface-200 bg-white">
                        <button type="button" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left" @click="open = open === {{ $index }} ? null : {{ $index }}" :aria-expanded="(open === {{ $index }}).toString()">
                            <span class="font-semibold text-navy-900">{{ $faq['q'] }}</span>
                            <svg class="h-5 w-5 shrink-0 text-[color:var(--af-copper)] transition" :class="{ 'rotate-180': open === {{ $index }} }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="open === {{ $index }}" x-cloak class="border-t border-surface-200 px-5 py-4 text-sm leading-relaxed text-slate-600">{{ $faq['a'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="af-about-final">
        <div class="pointer-events-none absolute inset-0 opacity-30" aria-hidden="true" style="background: url('{{ asset('images/cbr-advisory/about/machinery.svg') }}') center/cover no-repeat;"></div>
        <div class="container-site relative z-10 py-20 text-center md:py-28">
            <p class="af-eyebrow">Let's Start With a Conversation</p>
            <h2 class="mx-auto mt-4 max-w-3xl font-display text-3xl font-semibold text-white md:text-5xl">Ready to Talk About Your Next Asset?</h2>
            <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-300">
                Tell us what you're planning to purchase and what you want the asset to help your business achieve.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ site_route('quote') }}" class="btn btn-primary btn-lg">Get a Finance Quote</a>
                <a href="{{ site_route('contact') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                    Speak With Our Team <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>
@endsection
