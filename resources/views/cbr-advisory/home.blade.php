@extends('layouts.master')

@section('title', 'Asset Finance Canberra | Vehicle & Equipment Finance')
@section('meta_description', 'Explore vehicle, equipment, machinery and commercial asset finance solutions with CBR Asset Finance in Canberra. Speak with our finance team today.')
@section('canonical', site_url('/'))

@section('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FinancialService',
    'name' => 'CBR Asset Finance',
    'description' => 'Flexible asset finance solutions for vehicles, machinery, equipment and commercial assets.',
    'url' => site_url('/'),
    'areaServed' => ['Canberra', 'ACT', 'Australia'],
    'parentOrganization' => [
        '@type' => 'Organization',
        'name' => 'Canberra Financial Group',
        'url' => site_url('/', \App\Enums\SiteKey::MainSite),
    ],
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@if ($faqs->isNotEmpty())
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faqs->map(fn ($faq) => [
        '@type' => 'Question',
        'name' => $faq->question,
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => strip_tags($faq->answer),
        ],
    ])->values()->all(),
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@endif
@endsection

@section('content')
    <section class="af-dark relative overflow-hidden">
        <div class="container-site relative py-20 lg:py-28">
            <div class="grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div>
                    <p class="af-eyebrow">CBR Asset Finance</p>
                    <h1 class="af-hero-title mt-5 max-w-4xl font-display font-semibold text-white">
                        Finance the Assets That Move Your Business Forward
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-relaxed text-slate-300">
                        Flexible asset finance solutions for vehicles, machinery and equipment, backed by practical guidance from finance specialists who understand Australian businesses.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ site_route('quote') }}" class="btn btn-primary btn-lg">Get a Finance Quote</a>
                        <a href="{{ site_route('services') }}" class="btn btn-secondary btn-lg border-white/20 bg-transparent text-white hover:bg-white/10">Explore Finance Solutions</a>
                    </div>
                    <a href="{{ site_route('contact') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                        Speak with a Specialist
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="af-panel">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[color:var(--af-copper-soft)]">Finance Solutions</p>
                    <div class="mt-5 grid gap-3">
                        @foreach ([
                            ['Vehicle Finance', 'Cars, utes, vans and commercial vehicles', 'vehicle-finance'],
                            ['Equipment Finance', 'Essential equipment for growing businesses', 'equipment-finance'],
                            ['Machinery Finance', 'Heavy machinery and specialised assets', 'machinery-finance'],
                            ['Commercial Finance', 'Structured solutions tailored to your business', 'business-asset-finance'],
                        ] as [$title, $text, $slug])
                            <a href="{{ site_route('services.show', ['service' => $slug]) }}" class="af-panel-row group">
                                <span class="mt-1 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[color:var(--af-copper)]/15 text-[color:var(--af-copper-soft)]">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </span>
                                <span>
                                    <span class="block text-base font-semibold text-white group-hover:text-[color:var(--af-copper-soft)]">{{ $title }}</span>
                                    <span class="mt-1 block text-sm leading-relaxed text-slate-300">{{ $text }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="af-trust">
        <div class="container-site py-8">
            <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($trustStrip as $item)
                    <li class="af-trust-item">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[color:var(--af-copper)]/12 text-[color:var(--af-copper)]" aria-hidden="true">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Asset Finance Built Around Your Business</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-4xl">Asset Finance Solutions Built Around Your Business</h2>
                <p class="mt-5 text-base leading-relaxed text-slate-600">
                    Whether you are purchasing your first commercial vehicle, replacing essential machinery or investing in equipment to support expansion, we can help you explore finance options suited to your goals and circumstances.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($featuredSolutions as $solution)
                    <article class="af-solution-card">
                        <h3 class="text-xl font-semibold text-navy-900">{{ $solution['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $solution['summary'] }}</p>
                        <ul class="mt-5 space-y-2 text-sm text-slate-600">
                            @foreach ($solution['assets'] as $asset)
                                <li class="flex gap-2">
                                    <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-[color:var(--af-copper)]" aria-hidden="true"></span>
                                    {{ $asset }}
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ site_route('services.show', ['service' => $solution['slug']]) }}" class="mt-auto pt-6 text-sm font-semibold text-navy-900 transition hover:text-[color:var(--af-copper)]">
                            {{ $solution['cta'] }} →
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding bg-[color:var(--af-paper)]">
        <div class="container-site">
            <x-ui.section-heading
                eyebrow="Asset Types"
                title="What Can Asset Finance Be Used For?"
                description="Depending on eligibility and lender criteria, finance may be explored for a wide range of business and commercial assets."
            />
            <div class="mt-10 flex flex-wrap gap-3">
                @foreach ($assetCategories as $category)
                    <span class="af-chip">{{ $category }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <x-ui.section-heading
                    align="left"
                    eyebrow="Industries"
                    title="Asset Finance Across Australian Industries"
                    description="Supporting businesses in Canberra and across Australia, subject to availability."
                />
                <a href="{{ site_route('industries') }}" class="text-sm font-semibold text-navy-900 hover:text-[color:var(--af-copper)]">View industries →</a>
            </div>
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (array_slice($industries, 0, 6) as $industry)
                    <article class="rounded-3xl border border-surface-200 bg-[color:var(--af-paper)] p-6">
                        <h3 class="text-lg font-semibold text-navy-900">{{ $industry['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $industry['summary'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="af-dark section-padding">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow">How It Works</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-4xl">A Clearer Way to Finance Your Next Asset</h2>
                <p class="mt-4 text-slate-300">We guide you through the process without guaranteeing approval. Suitability depends on your circumstances and lender criteria.</p>
            </div>
            <div class="mt-12 grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($processSteps as $step)
                    <article class="af-step">
                        <p class="text-sm font-semibold tracking-[0.2em] text-[color:var(--af-copper-soft)]">{{ $step['step'] }}</p>
                        <h3 class="mt-4 text-xl font-semibold text-white">{{ $step['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">{{ $step['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="grid gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:items-center">
                <div>
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">New & Used</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-4xl">Finance for New and Used Assets</h2>
                    <p class="mt-5 leading-relaxed text-slate-600">
                        Asset finance may be available for both new and eligible used vehicles, equipment and machinery. The appropriate finance structure can depend on the asset, its age, your business circumstances and the lender's criteria.
                    </p>
                    <a href="{{ site_route('quote') }}" class="btn btn-primary mt-8">Discuss Your Asset</a>
                </div>
                <div class="rounded-[2rem] border border-surface-200 bg-[color:var(--af-paper)] p-8">
                    <h3 class="text-lg font-semibold text-navy-900">Understanding Asset Finance Options</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">Depending on your circumstances and the lender, different finance structures may be available.</p>
                    <div class="mt-6 space-y-4">
                        @foreach ($financeStructures as $structure)
                            <div class="border-b border-surface-200 pb-4 last:border-0 last:pb-0">
                                <h4 class="text-sm font-semibold text-navy-900">{{ $structure['title'] }}</h4>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $structure['text'] }}</p>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-6 text-xs leading-relaxed text-slate-500">Speak with your accountant or tax adviser regarding the tax treatment of any finance arrangement.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-[color:var(--af-paper)]">
        <div class="container-site">
            <x-ui.section-heading
                eyebrow="Why CBR Asset Finance"
                title="Practical Asset Finance Support Without the Complexity"
            />
            <div class="mt-12 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($whyChoose as $item)
                    <article class="rounded-3xl border border-surface-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-navy-900">{{ $item['title'] }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $item['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if (($testimonials ?? collect())->isNotEmpty())
        <section class="af-dark section-padding">
            <div class="container-site">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="af-eyebrow">Client Experiences</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-5xl">Relationships Built Beyond the Transaction.</h2>
                </div>
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <blockquote class="rounded-[1.5rem] border border-white/10 bg-white/5 p-7">
                            <p class="font-display text-xl leading-relaxed text-white">“{{ $testimonial->review }}”</p>
                            <footer class="mt-6 flex items-center gap-3">
                                @if ($testimonial->image)
                                    <img src="{{ public_upload_url($testimonial->image) }}" alt="" class="h-11 w-11 rounded-full object-cover">
                                @else
                                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[color:var(--af-copper)]/20 text-sm font-semibold text-[color:var(--af-copper-soft)]">{{ $testimonial->initials() }}</span>
                                @endif
                                <span>
                                    <span class="block font-semibold text-white">{{ $testimonial->name }}</span>
                                    <span class="mt-0.5 block text-sm text-slate-400">
                                        {{ collect([$testimonial->position, $testimonial->company])->filter()->implode(' · ') }}
                                    </span>
                                </span>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section-padding bg-white">
        <div class="container-site">
            <x-ui.section-heading
                eyebrow="Canberra Financial Group"
                title="More Than Asset Finance"
                description="Part of a broader group helping clients across accounting, home lending and asset finance."
            />
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Canberra Accounts', 'Accounting, taxation and business services.', 'canberra-account'],
                    ['CBR Home Loan', 'Home lending and property finance support.', 'cbr-home-loan'],
                    ['CBR Asset Finance', 'Vehicle, equipment and business asset finance.', 'cbr-advisory'],
                ] as [$name, $copy, $key])
                    <a href="{{ site_url($key) }}" class="af-solution-card {{ $key === 'cbr-advisory' ? 'ring-1 ring-[color:var(--af-copper)]/40' : '' }}">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[color:var(--af-copper)]">{{ $key === 'cbr-advisory' ? 'You are here' : 'Group brand' }}</p>
                        <h3 class="mt-3 text-xl font-semibold text-navy-900">{{ $name }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $copy }}</p>
                    </a>
                @endforeach
            </div>
            <div class="mt-8 text-center">
                <a href="{{ site_url('main-site') }}" class="btn btn-secondary">Explore Canberra Financial Group</a>
            </div>
        </div>
    </section>

    @if ($articles->isNotEmpty())
        <section class="section-padding bg-[color:var(--af-paper)]">
            <div class="container-site">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <x-ui.section-heading align="left" eyebrow="Resources" title="Guides for clearer asset finance decisions" />
                    <a href="{{ site_route('resources') }}" class="text-sm font-semibold text-navy-900 hover:text-[color:var(--af-copper)]">Browse resources →</a>
                </div>
                <div class="mt-12 grid gap-6 md:grid-cols-3">
                    @foreach ($articles as $article)
                        <a href="{{ site_route('resources.show', ['article' => $article->slug]) }}" class="af-solution-card">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">{{ $article->category ?? 'Guide' }}</p>
                            <h3 class="mt-3 text-lg font-semibold text-navy-900">{{ $article->title }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $article->excerpt }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($faqs->isNotEmpty())
        <section class="section-padding bg-white">
            <div class="container-site max-w-4xl">
                <x-ui.section-heading eyebrow="FAQ" title="Common questions about asset finance" />
                <div class="mt-10 space-y-3" x-data="{ open: 0 }">
                    @foreach ($faqs as $index => $faq)
                        <div class="rounded-2xl border border-surface-200 bg-[color:var(--af-paper)]">
                            <button type="button" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left" @click="open = open === {{ $index }} ? null : {{ $index }}" :aria-expanded="(open === {{ $index }}).toString()">
                                <span class="font-semibold text-navy-900">{{ $faq->question }}</span>
                                <svg class="h-5 w-5 shrink-0 text-[color:var(--af-copper)] transition" :class="{ 'rotate-180': open === {{ $index }} }" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open === {{ $index }}" x-cloak class="border-t border-surface-200 px-5 py-4 text-sm leading-relaxed text-slate-600">
                                {!! nl2br(e($faq->answer)) !!}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section-padding bg-[color:var(--af-paper)]">
        <div class="container-site">
            <div class="af-cta-band text-white">
                <div class="max-w-3xl">
                    <p class="af-eyebrow">Next Step</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-4xl">Planning Your Next Asset Purchase?</h2>
                    <p class="mt-4 text-slate-300">Whether you're purchasing a vehicle, upgrading equipment or investing in machinery, speak with CBR Asset Finance about your funding options.</p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ site_route('quote') }}" class="btn btn-primary btn-lg">Get a Finance Quote</a>
                        <a href="{{ site_route('contact') }}" class="btn btn-secondary btn-lg border-white/20 bg-transparent text-white hover:bg-white/10">Speak With a Specialist</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
