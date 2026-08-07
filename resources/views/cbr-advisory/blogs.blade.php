@extends('layouts.master')

@php
    $featured = $featured ?? null;
    $latest = $latest ?? collect();
    $resourceNav = $resourceNav ?? [];
    $resourceTopics = $resourceTopics ?? [];
    $activeCategory = $activeCategory ?? '';
    $featuredMinutes = $featured
        ? max(1, (int) ceil(str_word_count(strip_tags($featured->content ?? '')) / 200))
        : null;
@endphp

@section('title', 'Asset Finance Resources & Guides | CBR Asset Finance')
@section('meta_description', 'Explore practical guides and insights about vehicle finance, equipment finance, machinery finance and business asset finance from CBR Asset Finance.')
@section('canonical', site_url('/resources'))

@section('content')
    {{-- Hero --}}
    <section class="af-dark relative overflow-hidden">
        <div class="container-site relative grid gap-10 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:items-center lg:py-20">
            <div>
                <p class="af-eyebrow">Resources &amp; Insights</p>
                <h1 class="af-resources-hero-title mt-5 max-w-2xl font-display font-semibold text-white">
                    Practical Asset Finance Guides for Better Business Decisions.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-300 md:text-lg">
                    Explore practical guides, explanations and insights designed to help Australian businesses better understand vehicle, equipment, machinery and commercial asset finance.
                </p>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-slate-400">
                    Our resources are intended to make common finance concepts easier to understand and help you prepare for conversations about your next business asset.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#latest-articles" class="btn btn-primary btn-lg">Explore Latest Articles</a>
                    <a href="{{ site_route('contact') }}" class="btn btn-secondary btn-lg border-white/20 bg-transparent text-white hover:bg-white/10">Talk to Our Team</a>
                </div>
            </div>

            @if ($featured)
                <a href="{{ site_route('resources.show', ['article' => $featured->slug]) }}" class="af-resources-featured-card group">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[color:var(--af-copper-soft)]">Featured Guide</p>
                    <h2 class="mt-4 font-display text-2xl font-semibold text-white transition group-hover:text-[color:var(--af-copper-soft)] md:text-3xl">
                        {{ $featured->title }}
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300">{{ $featured->excerpt }}</p>
                    <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition group-hover:gap-3">
                        Read Guide <span aria-hidden="true">→</span>
                    </span>
                </a>
            @endif
        </div>
    </section>

    {{-- Category nav --}}
    <nav class="border-b border-surface-200 bg-white" aria-label="Resource categories">
        <div class="container-site">
            <ul class="af-resources-nav flex gap-6 overflow-x-auto py-4 text-sm font-semibold whitespace-nowrap">
                @foreach ($resourceNav as $item)
                    @php $isActive = ($activeCategory === ($item['value'] ?? '')); @endphp
                    <li>
                        <a
                            href="{{ ($item['value'] ?? '') === '' ? site_route('resources') : site_route('resources').'?category='.urlencode($item['value']) }}"
                            class="af-resources-nav__link {{ $isActive ? 'af-resources-nav__link--active' : '' }}"
                            @if ($isActive) aria-current="page" @endif
                        >{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>

    {{-- Featured editorial --}}
    @if ($featured && $activeCategory === '')
        <section class="af-resources-section bg-[#F8F8F5]">
            <div class="container-site grid gap-10 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:gap-14">
                <div class="overflow-hidden rounded-[1.5rem]">
                    @if ($featured->image)
                        <img src="{{ public_upload_url($featured->image) }}" alt="" class="aspect-[16/11] w-full object-cover" loading="lazy" decoding="async">
                    @else
                        <img src="{{ asset('images/cbr-advisory/about/machinery.svg') }}" alt="" class="aspect-[16/11] w-full object-cover" loading="lazy" decoding="async">
                    @endif
                </div>
                <div>
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">Featured Resource</p>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-[0.14em] text-[color:var(--af-copper)]">
                        {{ insight_category_label($featured->category) }}
                    </p>
                    <h2 class="mt-3 font-display text-3xl font-semibold text-navy-900 md:text-4xl">{{ $featured->title }}</h2>
                    <p class="mt-5 leading-relaxed text-slate-600">{{ $featured->excerpt }}</p>
                    <p class="mt-4 text-sm text-slate-500">
                        @if ($featuredMinutes){{ $featuredMinutes }} min read · @endif
                        CBR Asset Finance Team
                    </p>
                    <a href="{{ site_route('resources.show', ['article' => $featured->slug]) }}" class="mt-7 inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition hover:gap-3 hover:text-[color:var(--af-copper)]">
                        Read the Full Guide <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Latest articles --}}
    <section id="latest-articles" class="af-resources-section scroll-mt-28 bg-white">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow !text-[color:var(--af-copper)]">Latest Articles</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Latest Asset Finance Insights &amp; Guides</h2>
            </div>

            <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($latest as $article)
                    @php
                        $mins = max(1, (int) ceil(str_word_count(strip_tags($article->content ?? '')) / 200));
                    @endphp
                    <article class="af-resources-card group">
                        <a href="{{ site_route('resources.show', ['article' => $article->slug]) }}" class="block overflow-hidden">
                            @if ($article->image)
                                <img src="{{ public_upload_url($article->image) }}" alt="" class="af-resources-card__image aspect-[16/9] w-full object-cover" loading="lazy" decoding="async">
                            @else
                                <div class="af-resources-card__image flex aspect-[16/9] items-center justify-center bg-gradient-to-br from-[color:var(--af-navy)] to-[color:var(--af-navy-soft)]">
                                    <span class="font-display text-xl text-[color:var(--af-copper-soft)]">CBR Asset Finance</span>
                                </div>
                            @endif
                        </a>
                        <div class="flex flex-1 flex-col p-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.13em] text-[color:var(--af-copper)]">
                                {{ insight_category_label($article->category) }}
                            </p>
                            <h3 class="mt-3 font-display text-xl text-navy-900 transition group-hover:text-[color:var(--af-copper)]">
                                <a href="{{ site_route('resources.show', ['article' => $article->slug]) }}">{{ $article->title }}</a>
                            </h3>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit(strip_tags($article->excerpt), 140) }}</p>
                            <div class="mt-5 flex items-center justify-between gap-3">
                                <span class="text-xs text-slate-500">{{ $mins }} min read</span>
                                <a href="{{ site_route('resources.show', ['article' => $article->slug]) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-navy-900 transition hover:gap-2 hover:text-[color:var(--af-copper)]">
                                    Read Article <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-[1.25rem] border border-surface-200 bg-[#F8F8F5] px-6 py-10 text-center text-slate-600">
                        No resources match this topic yet. <a href="{{ site_route('resources') }}" class="font-semibold text-navy-900 underline">View all resources</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Topics --}}
    <section class="af-dark af-resources-section">
        <div class="container-site">
            <div class="max-w-3xl">
                <p class="af-eyebrow">Explore by Topic</p>
                <h2 class="mt-4 font-display text-3xl font-semibold text-white md:text-5xl">Find the Information That Matters to You.</h2>
            </div>
            <div class="mt-10 border-t border-white/10">
                @foreach ($resourceTopics as $topic)
                    @php
                        $href = ($topic['href'] ?? '') === 'resources'
                            ? (empty($topic['params']['category'] ?? null)
                                ? site_route('resources')
                                : site_route('resources').'?category='.urlencode($topic['params']['category']))
                            : site_route($topic['href'], $topic['params'] ?? []);
                    @endphp
                    <a href="{{ $href }}" class="af-resources-topic group">
                        <span class="font-display text-xl text-white transition group-hover:text-[color:var(--af-copper-soft)] md:text-2xl">{{ $topic['label'] }}</span>
                        <span class="text-[color:var(--af-copper-soft)] transition group-hover:translate-x-1" aria-hidden="true">→</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Disclaimer --}}
    <section class="border-y border-surface-200 bg-white py-10">
        <div class="container-site max-w-4xl">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">General Information Only</p>
            <p class="mt-3 text-sm leading-relaxed text-slate-600">
                The information provided in these resources is general in nature and does not take into account your personal or business circumstances. Finance availability, terms and eligibility depend on individual circumstances and lender criteria. Where appropriate, seek professional accounting, tax or financial advice.
            </p>
        </div>
    </section>

    {{-- CTA --}}
    <section class="af-resources-section bg-[#F8F8F5]">
        <div class="container-site max-w-3xl text-center">
            <p class="af-eyebrow !text-[color:var(--af-copper)]">Still Have Questions?</p>
            <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-5xl">Have a Question About Financing an Asset?</h2>
            <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-600">
                Our resources are a useful starting point, but every business and asset purchase is different. If you're planning to purchase a vehicle, equipment or machinery, speak with CBR Asset Finance about your requirements.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg">Talk to Our Team</a>
                <a href="{{ site_route('services') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-navy-900 transition hover:gap-3 hover:text-[color:var(--af-copper)]">
                    Explore Services <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>
@endsection
