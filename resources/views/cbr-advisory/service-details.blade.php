@extends('layouts.master')

    @php
    $guide = $guide ?? [];
    $assets = $guide['assets'] ?? [];
    $suitable = $guide['suitable'] ?? [];
    $benefits = $guide['benefits'] ?? [
        ['title' => 'Flexible Finance Options', 'text' => 'Explore structures that may suit how your business acquires and uses assets.'],
        ['title' => 'Access to Multiple Lenders', 'text' => 'Consider options across a range of lenders, subject to eligibility and criteria.'],
        ['title' => 'Personal Support', 'text' => 'Speak with a finance specialist who understands Australian business requirements.'],
        ['title' => 'Straightforward Process', 'text' => 'Clear steps from enquiry through application, assessment and settlement.'],
    ];
    $faqs = $guide['faqs'] ?? [];
    $category = $guide['category'] ?? 'Asset Finance';
    $heroTitle = $guide['hero'] ?? $service->title;
    $intro = $guide['intro'] ?? $service->full_description;
    $introSecondary = $guide['intro_secondary'] ?? null;
    $metaDescription = $guide['meta'] ?? $service->short_description;
    $heroImage = $guide['image'] ?? 'images/cbr-advisory/about/hero-asset.svg';
    $heroImageAlt = $guide['image_alt'] ?? ($service->title.' — CBR Asset Finance');
    $quoteAssetType = $guide['quote_asset_type'] ?? 'Other';
    $processSteps = config('cbr-asset-finance.process_steps', []);
    $disclaimer = config('cbr-asset-finance.compliance.disclaimer');
    $contactPhone = site_setting('contact_phone');
    $quoteUrl = site_route('quote').'?'.http_build_query([
        'service' => $service->slug,
        'finance_type' => $service->title,
        'asset_type' => $quoteAssetType,
    ]);
    $contactUrl = site_route('contact').'?'.http_build_query([
        'service' => $service->slug,
        'topic' => $service->title,
    ]);
    $pageTitle = $service->title.' | CBR Asset Finance';
@endphp

@section('title', $pageTitle)
@section('meta_description', $metaDescription)
@section('canonical', site_url('/services/'.$service->slug))
@section('og_image', asset($heroImage))

@section('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => site_url('/services')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $service->title, 'item' => site_url('/services/'.$service->slug)],
    ],
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $service->title,
    'description' => $metaDescription,
    'provider' => [
        '@type' => 'Organization',
        'name' => 'CBR Asset Finance',
        'url' => site_url('/'),
    ],
    'areaServed' => 'AU',
    'url' => site_url('/services/'.$service->slug),
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@if (! empty($faqs))
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => collect($faqs)->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq['q'],
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => $faq['a'],
        ],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@endif
@endsection

@section('content')
    {{-- Premium hero --}}
    <section class="af-dark relative overflow-hidden">
        <div class="container-site relative py-12 md:py-16 lg:py-20">
            <nav aria-label="Breadcrumb" class="text-sm text-slate-400">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ site_route('home') }}" class="hover:text-[color:var(--af-copper-soft)]">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ site_route('services') }}" class="hover:text-[color:var(--af-copper-soft)]">Services</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-slate-200">{{ $service->title }}</li>
                </ol>
            </nav>

            <div class="mt-8 grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:gap-14">
                <div>
                    <p class="af-eyebrow">{{ $category }}</p>
                    <h1 class="af-service-detail-h1 mt-5 max-w-3xl font-display font-semibold text-white">
                        {{ $heroTitle }}
                    </h1>
                    <p class="mt-6 max-w-2xl text-base leading-relaxed text-slate-300 md:text-lg">
                        {{ $service->short_description ?: \Illuminate\Support\Str::limit($intro, 220) }}
                    </p>
                    @if ($introSecondary)
                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-400">
                            {{ \Illuminate\Support\Str::limit($introSecondary, 180) }}
                        </p>
                    @endif
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                        <a href="{{ $quoteUrl }}" class="btn btn-primary btn-lg min-h-14 justify-center px-6">Get a Finance Quote</a>
                        <a href="{{ $contactUrl }}" class="btn btn-secondary btn-lg min-h-14 justify-center border-white/20 bg-transparent px-6 text-white hover:bg-white/10">Talk to a Finance Specialist</a>
                    </div>
                    <ul class="af-service-trust mt-8" aria-label="Trust indicators">
                        <li>Subject to eligibility &amp; lender criteria</li>
                        <li>New &amp; used assets may be considered</li>
                        <li>Part of Canberra Financial Group</li>
                    </ul>
                </div>

                <div class="af-service-hero-media">
                    <img
                        src="{{ asset($heroImage) }}"
                        alt="{{ $heroImageAlt }}"
                        width="960"
                        height="720"
                        decoding="async"
                        fetchpriority="high"
                        class="af-service-hero-media__img"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Introduction --}}
    <section class="af-services-section bg-white">
        <div class="container-site grid gap-8 lg:grid-cols-[0.85fr_1.35fr] lg:gap-16">
            <div>
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Introduction</p>
                <h2 class="af-service-detail-h2 mt-4 font-display font-semibold text-navy-900">{{ $service->title }} Explained</h2>
            </div>
            <div class="space-y-5 text-base leading-relaxed text-slate-700 md:text-lg">
                <p>{{ $intro }}</p>
                @if ($introSecondary)
                    <p>{{ $introSecondary }}</p>
                @endif
                <p class="text-sm leading-relaxed text-slate-500 md:text-base">
                    Lending availability remains subject to eligibility, assessment and lender criteria. Approval is not guaranteed.
                </p>
            </div>
        </div>
    </section>

    {{-- What we can help finance --}}
    @if ($assets)
        <section class="af-services-section bg-[color:var(--af-paper)]">
            <div class="container-site">
                <div class="max-w-3xl">
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">Eligible Assets</p>
                    <h2 class="af-service-detail-h2 mt-4 font-display font-semibold text-navy-900">What We Can Help Finance</h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-600 md:text-lg">
                        Depending on eligibility and lender criteria, finance may be explored for assets such as:
                    </p>
                </div>
                <ul class="af-service-asset-grid mt-10">
                    @foreach ($assets as $asset)
                        <li class="af-service-asset-card">
                            <span class="af-service-asset-card__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            </span>
                            <span class="af-service-asset-card__title">{{ $asset }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Who this is for --}}
    @if ($suitable)
        <section class="af-dark af-services-section">
            <div class="container-site">
                <div class="max-w-3xl">
                    <p class="af-eyebrow">Who This Is For</p>
                    <h2 class="af-service-detail-h2 mt-4 font-display font-semibold text-white">Built Around Australian Business Needs</h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-300 md:text-lg">
                        This finance pathway may suit businesses and operators such as:
                    </p>
                </div>
                <ul class="mt-10 grid gap-4 sm:grid-cols-2">
                    @foreach ($suitable as $item)
                        <li class="rounded-2xl border border-white/10 bg-white/[0.03] px-5 py-5 text-base leading-relaxed text-slate-200">
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Benefits --}}
    <section class="af-services-section bg-white">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Benefits</p>
                <h2 class="af-service-detail-h2 mt-4 font-display font-semibold text-navy-900">Why Speak With CBR Asset Finance</h2>
            </div>
            <ul class="mt-10 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($benefits as $benefit)
                    <li class="af-service-benefit-card">
                        <h3 class="font-display text-xl font-semibold text-navy-900">{{ $benefit['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600 md:text-base">{{ $benefit['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- How it works --}}
    @if ($processSteps)
        <section class="af-services-section bg-[color:var(--af-paper)]">
            <div class="container-site">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">How It Works</p>
                    <h2 class="af-service-detail-h2 mt-4 font-display font-semibold text-navy-900">A Clear Path Forward</h2>
                </div>
                <ol class="af-about-timeline af-services-timeline mt-12 md:mt-14">
                    @foreach ($processSteps as $step)
                        <li class="af-about-timeline__item">
                            <span class="af-about-timeline__node" aria-hidden="true"></span>
                            <p class="font-display text-2xl text-[color:var(--af-copper)]">{{ $step['step'] ?? str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                            <h3 class="mt-3 text-base font-semibold text-navy-900 md:text-lg">{{ $step['title'] }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600 md:text-base">{{ $step['text'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- FAQ --}}
    @if ($faqs)
        <section class="af-services-section bg-white">
            <div class="container-site max-w-4xl">
                <div class="text-center">
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">FAQ</p>
                    <h2 class="af-service-detail-h2 mt-4 font-display font-semibold text-navy-900">{{ $service->title }} FAQs</h2>
                </div>
                <div class="mt-10 space-y-3" x-data="{ open: 0 }">
                    @foreach ($faqs as $index => $faq)
                        <div class="rounded-2xl border border-[#E5E9EF] bg-[color:var(--af-paper)]">
                            <h3>
                                <button
                                    type="button"
                                    id="faq-btn-{{ $index }}"
                                    class="flex min-h-14 w-full items-center justify-between gap-4 px-5 py-4 text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[color:var(--af-copper)]"
                                    @click="open = open === {{ $index }} ? null : {{ $index }}"
                                    :aria-expanded="(open === {{ $index }}).toString()"
                                    aria-controls="faq-panel-{{ $index }}"
                                >
                                    <span class="text-base font-semibold text-navy-900">{{ $faq['q'] }}</span>
                                    <svg class="h-5 w-5 shrink-0 text-[color:var(--af-copper)] transition" :class="{ 'rotate-180': open === {{ $index }} }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                            </h3>
                            <div
                                id="faq-panel-{{ $index }}"
                                role="region"
                                aria-labelledby="faq-btn-{{ $index }}"
                                x-show="open === {{ $index }}"
                                x-cloak
                                x-collapse
                                class="border-t border-[#E5E9EF] px-5 py-4 text-base leading-relaxed text-slate-600"
                            >{{ $faq['a'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Related services --}}
    @if ($relatedServices->isNotEmpty())
        <section class="af-services-section bg-[#EEF1F4]">
            <div class="container-site">
                <div class="max-w-3xl">
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">Related Services</p>
                    <h2 class="af-service-detail-h2 mt-4 font-display font-semibold text-navy-900">Explore Related Finance Solutions</h2>
                </div>
                <div class="af-service-related-rail mt-10">
                    @foreach ($relatedServices->take(3) as $related)
                        <a href="{{ site_route('services.show', ['service' => $related->slug]) }}" class="af-services-related group">
                            <span>
                                <span class="block font-display text-xl text-navy-900 transition group-hover:text-[color:var(--af-copper)]">{{ $related->title }}</span>
                                <span class="mt-2 block text-sm leading-relaxed text-slate-600 md:text-base">{{ \Illuminate\Support\Str::limit($related->short_description, 110) }}</span>
                            </span>
                            <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition group-hover:gap-3 group-hover:text-[color:var(--af-copper)]">
                                Explore <span aria-hidden="true">→</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Final CTA --}}
    <section class="af-about-final" data-af-final-cta>
        <div class="container-site relative z-10 py-16 text-center md:py-24 lg:py-28">
            <p class="af-eyebrow">Next Step</p>
            <h2 class="af-service-detail-h2 mx-auto mt-4 max-w-3xl font-display font-semibold text-white">
                Ready to Finance Your Next Business Asset?
            </h2>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-slate-300 md:text-lg">
                Tell us what you are looking to purchase and we will help you explore finance options suited to your circumstances and lender criteria.
            </p>
            <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row sm:gap-4">
                <a href="{{ $quoteUrl }}" class="btn btn-primary btn-lg min-h-14 w-full justify-center px-8 sm:w-auto">Get a Finance Quote</a>
                <a href="{{ $contactUrl }}" class="inline-flex min-h-12 items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                    Talk to a Finance Specialist <span aria-hidden="true">→</span>
                </a>
            </div>
            @if ($disclaimer)
                <p class="mx-auto mt-10 max-w-3xl text-xs leading-relaxed text-slate-400">{{ $disclaimer }}</p>
            @endif
        </div>
    </section>

    {{-- Mobile sticky CTA --}}
    <div
        class="af-service-sticky-cta lg:hidden"
        x-data="afServiceStickyCta()"
        x-show="visible"
        x-cloak
        x-transition.opacity.duration.200ms
        role="region"
        aria-label="Get a finance quote"
    >
        <div class="af-service-sticky-cta__inner">
            <p class="af-service-sticky-cta__label">Need finance?</p>
            <div class="af-service-sticky-cta__actions">
                @if ($contactPhone)
                    <a href="tel:{{ preg_replace('/\s+/', '', $contactPhone) }}" class="af-service-sticky-cta__secondary">Call Us</a>
                @else
                    <a href="{{ $contactUrl }}" class="af-service-sticky-cta__secondary">Contact</a>
                @endif
                <a href="{{ $quoteUrl }}" class="btn btn-primary af-service-sticky-cta__primary">Get a Quote</a>
            </div>
        </div>
    </div>
@endsection
