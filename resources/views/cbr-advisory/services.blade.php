@extends('layouts.master')

@php
    $pageFaqs = config('cbr-asset-finance.services_page_faqs', []);
    $industries = [
        ['title' => 'Construction & Civil', 'copy' => 'Machinery, vehicles and specialised site equipment.'],
        ['title' => 'Transport & Logistics', 'copy' => 'Trucks, trailers, vans and commercial fleets.'],
        ['title' => 'Trades & Services', 'copy' => 'Utes, vans, tools and trade equipment.'],
        ['title' => 'Agriculture', 'copy' => 'Tractors, implements and productive farm assets.'],
        ['title' => 'Healthcare', 'copy' => 'Medical, dental and allied-health equipment.'],
        ['title' => 'Manufacturing', 'copy' => 'Production machinery and specialised plant.'],
        ['title' => 'Hospitality', 'copy' => 'Commercial equipment for day-to-day operations.'],
        ['title' => 'Retail', 'copy' => 'Eligible business vehicles and equipment.'],
        ['title' => 'Professional Services', 'copy' => 'Vehicles, technology and office systems.'],
    ];
@endphp

@section('title', 'Asset Finance Services Canberra | CBR Asset Finance')
@section('meta_description', 'Explore vehicle, equipment, machinery, truck and specialist asset finance solutions with CBR Asset Finance in Canberra.')
@section('canonical', site_url('/services'))

@section('structured_data')
@if (! empty($pageFaqs))
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($pageFaqs)->map(fn ($faq) => [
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
        <div class="container-site relative grid gap-10 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:py-20">
            <div>
                <p class="af-eyebrow">Our Services</p>
                <h1 class="af-services-hero-title mt-5 max-w-2xl font-display font-semibold text-white">
                    Asset Finance Solutions Built Around Your Business.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 md:text-lg">
                    From business vehicles and commercial trucks to machinery, technology and specialist equipment, CBR Asset Finance helps Australian businesses explore funding options for the assets they need to operate and grow.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg">Discuss Your Finance Needs</a>
                    <a href="{{ site_route('quote') }}" class="btn btn-secondary btn-lg border-white/20 bg-transparent text-white hover:bg-white/10">Get a Finance Quote</a>
                </div>
            </div>

            <div class="af-services-index">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[color:var(--af-copper-soft)]">Explore Finance Solutions</p>
                <div class="mt-5 space-y-1">
                    @foreach ([
                        ['01', 'Vehicle Finance', 'Cars, utes, vans and business vehicles', 'vehicle-finance'],
                        ['02', 'Equipment Finance', 'Trade, commercial and specialist equipment', 'equipment-finance'],
                        ['03', 'Machinery Finance', 'Heavy and specialised machinery', 'machinery-finance'],
                        ['04', 'Truck Finance', 'Trucks, trailers and transport assets', 'truck-finance'],
                        ['05', 'Specialist Equipment', 'Medical, agricultural and technology assets', 'medical-equipment-finance'],
                        ['06', 'Asset Refinance', 'Explore options for eligible existing assets', 'asset-refinance'],
                    ] as [$num, $title, $copy, $slug])
                        <a href="{{ site_route('services.show', ['service' => $slug]) }}" class="af-services-index__row group">
                            <span class="font-display text-sm text-[color:var(--af-copper)]">{{ $num }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-semibold text-white group-hover:text-[color:var(--af-copper-soft)]">{{ $title }}</span>
                                <span class="mt-0.5 block text-xs text-slate-400">{{ $copy }}</span>
                            </span>
                            <span class="text-[color:var(--af-copper-soft)] transition group-hover:translate-x-1" aria-hidden="true">→</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Intro --}}
    <section class="af-services-section bg-[#F8F8F6]">
        <div class="container-site grid gap-10 lg:grid-cols-[0.9fr_1.4fr] lg:gap-16">
            <div>
                <p class="af-eyebrow !text-[color:var(--af-copper)]">What We Finance</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">The Assets Your Business Depends On.</h2>
            </div>
            <div>
                <p class="text-lg leading-relaxed text-slate-700">
                    At CBR Asset Finance, we help businesses explore finance solutions for a broad range of vehicles, equipment and machinery.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    Whether you're replacing an existing work vehicle, expanding a commercial fleet, investing in new equipment or acquiring specialised machinery, the right finance structure can help you plan the purchase while preserving flexibility within your business.
                </p>
                <p class="mt-4 leading-relaxed text-slate-600">
                    Available options depend on the asset, your circumstances and relevant lender criteria, so our approach starts with understanding what you're purchasing and why it matters to your business.
                </p>
                <div class="mt-8 divide-y divide-surface-200 border-y border-surface-200">
                    @foreach (['New Assets', 'Used Assets', 'Business Vehicles', 'Commercial Equipment', 'Specialised Machinery'] as $item)
                        <p class="py-3 text-sm font-semibold text-navy-900">{{ $item }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Vehicle & Transport --}}
    <section class="af-services-section bg-white">
        <div class="container-site">
            <p class="af-eyebrow !text-[color:var(--af-copper)]">Vehicle &amp; Transport Finance</p>
            <h2 class="mt-4 max-w-3xl font-display text-3xl font-semibold text-navy-900 md:text-5xl">Finance That Keeps Your Business Moving.</h2>

            <div class="mt-12 grid gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:items-start lg:gap-14">
                <div class="af-about-photo overflow-hidden rounded-[1.5rem]">
                    <img src="{{ asset('images/cbr-advisory/about/vehicle.svg') }}" alt="" class="aspect-[5/4] w-full object-cover" loading="lazy" decoding="async">
                </div>
                <div class="space-y-10">
                    @foreach ([
                        [
                            'title' => 'Vehicle Finance',
                            'copy' => 'Finance options for eligible cars, utes, vans, SUVs and light commercial vehicles used by Australian businesses.',
                            'assets' => ['Cars', 'Utes', 'Vans', 'SUVs', 'Light commercial vehicles', 'Selected fleet vehicles'],
                            'cta' => 'Explore Vehicle Finance',
                            'slug' => 'vehicle-finance',
                        ],
                        [
                            'title' => 'Commercial Vehicle Finance',
                            'copy' => 'Finance solutions for businesses acquiring commercial transport assets such as work vans, delivery vehicles and specialised business vehicles.',
                            'assets' => [],
                            'cta' => 'Explore Commercial Vehicle Finance',
                            'slug' => 'commercial-vehicle-finance',
                        ],
                        [
                            'title' => 'Truck Finance',
                            'copy' => 'Explore finance options for trucks, trailers and other commercial transport assets used across logistics, construction, agriculture and service industries.',
                            'assets' => ['Prime movers', 'Rigid trucks', 'Trailers', 'Delivery trucks', 'Commercial transport vehicles'],
                            'cta' => 'Explore Truck Finance',
                            'slug' => 'truck-finance',
                        ],
                    ] as $block)
                        <article class="border-b border-surface-200 pb-10 last:border-0 last:pb-0">
                            <h3 class="font-display text-2xl text-navy-900 md:text-3xl">{{ $block['title'] }}</h3>
                            <p class="mt-3 leading-relaxed text-slate-600">{{ $block['copy'] }}</p>
                            @if ($block['assets'])
                                <p class="mt-4 text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">May include</p>
                                <ul class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($block['assets'] as $asset)
                                        <li class="af-about-chip">{{ $asset }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            <a href="{{ site_route('services.show', ['service' => $block['slug']]) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition hover:gap-3 hover:text-[color:var(--af-copper)]">
                                {{ $block['cta'] }} <span aria-hidden="true">→</span>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Equipment & Machinery --}}
    <section class="af-services-section bg-white border-t border-surface-100">
        <div class="container-site">
            <p class="af-eyebrow !text-[color:var(--af-copper)]">Equipment &amp; Machinery</p>
            <h2 class="mt-4 max-w-3xl font-display text-3xl font-semibold text-navy-900 md:text-5xl">Finance for the Equipment That Powers Your Work.</h2>

            <div class="mt-12 grid gap-8 lg:grid-cols-3">
                @foreach ([
                    [
                        'title' => 'Equipment Finance',
                        'copy' => 'Finance options for equipment used across professional, trade, commercial and specialist business operations.',
                        'assets' => ['Trade equipment', 'Hospitality equipment', 'Office systems', 'Material handling equipment', 'Manufacturing equipment', 'Specialist tools'],
                        'cta' => 'Explore Equipment Finance',
                        'slug' => 'equipment-finance',
                        'image' => 'equipment.svg',
                    ],
                    [
                        'title' => 'Machinery Finance',
                        'copy' => 'Finance solutions for businesses acquiring heavy, specialist or productive machinery.',
                        'assets' => ['Excavators', 'Loaders', 'Forklifts', 'Cranes', 'Skid steers', 'Manufacturing machinery', 'Industrial equipment'],
                        'cta' => 'Explore Machinery Finance',
                        'slug' => 'machinery-finance',
                        'image' => 'machinery.svg',
                    ],
                    [
                        'title' => 'Construction Equipment Finance',
                        'copy' => 'Explore finance options for construction and civil equipment used to support projects, site operations and business expansion.',
                        'assets' => ['Excavators', 'Loaders', 'Skid steers', 'Compact machinery', 'Material handling equipment', 'Selected site equipment'],
                        'cta' => 'Explore Construction Equipment Finance',
                        'slug' => 'construction-equipment-finance',
                        'image' => 'machinery.svg',
                    ],
                ] as $block)
                    <article class="af-services-editorial">
                        <div class="overflow-hidden rounded-[1.25rem]">
                            <img src="{{ asset('images/cbr-advisory/about/'.$block['image']) }}" alt="" class="aspect-[16/10] w-full object-cover" loading="lazy" decoding="async">
                        </div>
                        <h3 class="mt-6 font-display text-2xl text-navy-900">{{ $block['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $block['copy'] }}</p>
                        <ul class="mt-4 space-y-1.5 text-sm text-slate-600">
                            @foreach ($block['assets'] as $asset)
                                <li class="flex gap-2"><span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-[color:var(--af-copper)]" aria-hidden="true"></span>{{ $asset }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ site_route('services.show', ['service' => $block['slug']]) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition hover:gap-3 hover:text-[color:var(--af-copper)]">
                            {{ $block['cta'] }} <span aria-hidden="true">→</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Specialist --}}
    <section class="af-services-section bg-[#EEF1F4]">
        <div class="container-site">
            <p class="af-eyebrow !text-[color:var(--af-copper)]">Specialist Asset Finance</p>
            <h2 class="mt-4 max-w-3xl font-display text-3xl font-semibold text-navy-900 md:text-5xl">Finance Solutions for Specialised Industries.</h2>

            <div class="mt-12 grid gap-8 lg:grid-cols-3">
                @foreach ([
                    [
                        'title' => 'Agricultural Equipment Finance',
                        'copy' => 'Finance options for eligible machinery and productive assets used across agricultural operations.',
                        'assets' => ['Tractors', 'Implements', 'Agricultural machinery', 'Farm vehicles', 'Material handling equipment'],
                        'cta' => 'Explore Agricultural Equipment Finance',
                        'slug' => 'agricultural-equipment-finance',
                    ],
                    [
                        'title' => 'Medical Equipment Finance',
                        'copy' => 'Finance options for eligible equipment used by medical, dental and allied-health practices.',
                        'assets' => ['Medical equipment', 'Dental equipment', 'Diagnostic equipment', 'Practice technology', 'Specialist treatment equipment'],
                        'cta' => 'Explore Medical Equipment Finance',
                        'slug' => 'medical-equipment-finance',
                    ],
                    [
                        'title' => 'Technology & Office Equipment Finance',
                        'copy' => 'Finance options for eligible technology and office assets required to support professional and commercial operations.',
                        'assets' => ['Computers', 'Servers', 'Communications equipment', 'Office systems', 'Professional technology', 'Specialist business equipment'],
                        'cta' => 'Explore Technology Finance',
                        'slug' => 'technology-equipment-finance',
                    ],
                ] as $block)
                    <article class="rounded-[1.25rem] border border-surface-200 bg-white p-7">
                        <h3 class="font-display text-2xl text-navy-900">{{ $block['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $block['copy'] }}</p>
                        <ul class="mt-4 space-y-1.5 text-sm text-slate-600">
                            @foreach ($block['assets'] as $asset)
                                <li class="flex gap-2"><span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-[color:var(--af-copper)]" aria-hidden="true"></span>{{ $asset }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ site_route('services.show', ['service' => $block['slug']]) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition hover:gap-3 hover:text-[color:var(--af-copper)]">
                            {{ $block['cta'] }} <span aria-hidden="true">→</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Flexible options --}}
    <section class="af-dark af-services-section">
        <div class="container-site">
            <p class="af-eyebrow">Flexible Finance Options</p>
            <h2 class="mt-4 max-w-3xl font-display text-3xl font-semibold text-white md:text-5xl">More Ways to Finance Your Business Assets.</h2>

            <div class="mt-12 grid gap-8 lg:grid-cols-2">
                <article class="rounded-[1.5rem] border border-white/10 bg-white/5 p-8">
                    <h3 class="font-display text-2xl text-white md:text-3xl">New &amp; Used Asset Finance</h3>
                    <p class="mt-4 leading-relaxed text-slate-300">
                        Asset finance may be available for both new and eligible used vehicles, equipment and machinery.
                    </p>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper-soft)]">Options may depend on</p>
                    <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach (['Asset type', 'Asset age', 'Asset condition', 'Purchase value', 'Business circumstances', 'Lender requirements'] as $item)
                            <li class="text-sm text-slate-300">{{ $item }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ site_route('services.show', ['service' => 'new-used-asset-finance']) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                        Discuss a New or Used Asset <span aria-hidden="true">→</span>
                    </a>
                </article>

                <article class="rounded-[1.5rem] border border-white/10 bg-white/5 p-8">
                    <h3 class="font-display text-2xl text-white md:text-3xl">Asset Refinance</h3>
                    <p class="mt-4 leading-relaxed text-slate-300">
                        Businesses may sometimes explore refinancing eligible existing assets to restructure existing finance or support broader business funding requirements.
                    </p>
                    <p class="mt-4 leading-relaxed text-slate-300">
                        Refinancing is not automatically suitable for every business, and the outcome depends on the asset, existing finance arrangements, borrower circumstances and lender criteria.
                    </p>
                    <a href="{{ site_route('services.show', ['service' => 'asset-refinance']) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                        Explore Asset Refinance <span aria-hidden="true">→</span>
                    </a>
                </article>
            </div>
        </div>
    </section>

    {{-- Industries --}}
    <section class="af-services-section bg-white">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Industry Experience</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Asset Finance Across Australian Industries.</h2>
            </div>
            <div class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($industries as $industry)
                    <a href="{{ site_route('industries') }}" class="af-services-industry group">
                        <span>
                            <span class="block font-semibold text-navy-900 group-hover:text-[color:var(--af-copper)]">{{ $industry['title'] }}</span>
                            <span class="mt-1 block text-sm text-slate-600">{{ $industry['copy'] }}</span>
                        </span>
                        <span class="text-[color:var(--af-copper)] transition group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="af-services-section bg-[#F8F8F6]">
        <div class="container-site">
            <div class="mx-auto max-w-3xl text-center">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Our Process</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">A Clearer Way to Finance Your Next Asset.</h2>
            </div>
            <ol class="af-about-timeline af-services-timeline mt-14">
                @foreach ([
                    ['01', 'Tell Us What You Need', 'Let us know what you\'re looking to purchase and how it will be used.'],
                    ['02', 'Understand Your Circumstances', 'We discuss the asset, business requirements and relevant details.'],
                    ['03', 'Explore Finance Options', 'Available structures and options are considered based on your circumstances and lender requirements.'],
                    ['04', 'Move Forward', 'Once approved and documentation is completed, you can proceed with acquiring the asset.'],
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

    {{-- Why --}}
    <section class="af-dark af-services-section">
        <div class="container-site">
            <div class="mx-auto max-w-3xl text-center">
                <p class="af-eyebrow">Why Choose Us</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-5xl">Why Businesses Choose CBR Asset Finance.</h2>
            </div>
            <div class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-5">
                @foreach ([
                    ['01', 'Business-Focused Approach'],
                    ['02', 'Clear Communication'],
                    ['03', 'Wide Range of Asset Types'],
                    ['04', 'Personal Support'],
                    ['05', 'Part of Canberra Financial Group'],
                ] as [$num, $title])
                    <article class="border-t border-white/15 pt-5">
                        <p class="font-display text-3xl text-[color:var(--af-copper)]">{{ $num }}</p>
                        <h3 class="mt-4 text-lg font-semibold text-white">{{ $title }}</h3>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section class="af-services-section bg-white">
        <div class="container-site max-w-4xl">
            <div class="text-center">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">FAQ</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Asset Finance Frequently Asked Questions</h2>
            </div>
            <div class="mt-10 space-y-3" x-data="{ open: 0 }">
                @foreach ($pageFaqs as $index => $faq)
                    <div class="rounded-2xl border border-surface-200 bg-[#F8F8F6]">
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
        <div class="container-site relative z-10 py-20 text-center md:py-28">
            <p class="af-eyebrow">Ready to Move Forward?</p>
            <h2 class="mx-auto mt-4 max-w-3xl font-display text-3xl font-semibold text-white md:text-5xl">Let's Finance the Asset Your Business Needs Next.</h2>
            <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-300">
                Whether you're purchasing a vehicle, replacing equipment or investing in machinery, speak with CBR Asset Finance about your finance options.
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
