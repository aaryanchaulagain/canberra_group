@extends('layouts.master')

@php
    $relatedArticles = $relatedArticles ?? collect();
    $relatedServices = $relatedServices ?? collect();
    $readingMinutes = $readingMinutes ?? max(1, (int) ceil(str_word_count(strip_tags($article->content ?? '')) / 200));
    $categoryLabel = insight_category_label($article->category);
@endphp

@section('title', ($article->meta_title ?: $article->title).' | CBR Asset Finance')
@section('meta_title', $article->meta_title ?? $article->title)
@section('meta_description', $article->meta_description ?? $article->excerpt)
@section('canonical', site_route('resources.show', ['article' => $article->slug]))
@section('og_type', 'article')

@section('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $article->title,
    'description' => $article->meta_description ?? $article->excerpt,
    'datePublished' => optional($article->published_at)->toAtomString(),
    'dateModified' => optional($article->updated_at)->toAtomString(),
    'author' => [
        '@type' => 'Organization',
        'name' => 'CBR Asset Finance',
    ],
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'CBR Asset Finance',
    ],
    'mainEntityOfPage' => site_route('resources.show', ['article' => $article->slug]),
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => site_url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Resources', 'item' => site_url('/resources')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title, 'item' => site_route('resources.show', ['article' => $article->slug])],
    ],
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) !!}
</script>
@endsection

@section('content')
    <section class="af-dark">
        <div class="container-site py-14 lg:py-16">
            <nav aria-label="Breadcrumb" class="text-sm text-slate-400">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ site_route('home') }}" class="hover:text-[color:var(--af-copper-soft)]">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ site_route('resources') }}" class="hover:text-[color:var(--af-copper-soft)]">Resources</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-slate-200">{{ \Illuminate\Support\Str::limit($article->title, 48) }}</li>
                </ol>
            </nav>

            @if ($categoryLabel)
                <p class="af-eyebrow mt-8">{{ $categoryLabel }}</p>
            @endif
            <h1 class="af-resources-hero-title mt-4 max-w-4xl font-display font-semibold text-white">{{ $article->title }}</h1>
            <p class="mt-5 max-w-3xl text-base leading-relaxed text-slate-300 md:text-lg">{{ $article->excerpt }}</p>
            <p class="mt-5 text-sm text-slate-400">
                {{ $readingMinutes }} min read
                @if ($article->published_at)
                    · <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('d F Y') }}</time>
                @endif
                · CBR Asset Finance Team
            </p>
        </div>
    </section>

    <article class="af-resources-section bg-white">
        <div class="container-site grid gap-12 lg:grid-cols-[minmax(0,1fr)_280px] lg:items-start">
            <div>
                <div class="mb-10 overflow-hidden rounded-[1.4rem]">
                    @if ($article->image)
                        <img src="{{ public_upload_url($article->image) }}" alt="" class="aspect-[16/9] w-full object-cover" decoding="async">
                    @else
                        <img src="{{ asset('images/cbr-advisory/about/equipment.svg') }}" alt="" class="aspect-[16/9] w-full object-cover" decoding="async">
                    @endif
                </div>

                <div class="af-article-body prose prose-slate max-w-[48rem]">
                    {!! $article->content !!}
                </div>

                <aside class="mt-10 rounded-[1.25rem] border border-surface-200 bg-[#F8F8F5] p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">Key Takeaway</p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        This guide is general information only. Finance availability depends on your circumstances and lender criteria. Speak with CBR Asset Finance about your enquiry, and seek accounting or tax advice where appropriate.
                    </p>
                </aside>

                @if ($relatedServices->isNotEmpty())
                    <section class="mt-12 rounded-[1.5rem] border border-white/10 bg-[color:var(--af-navy)] p-7 text-white md:p-9">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper-soft)]">Related Finance Solutions</p>
                        <h2 class="mt-3 font-display text-2xl font-semibold text-white md:text-3xl">Explore related services</h2>
                        <ul class="mt-6 space-y-3">
                            @foreach ($relatedServices as $service)
                                <li>
                                    <a href="{{ site_route('services.show', ['service' => $service->slug]) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-200 transition hover:gap-3 hover:text-[color:var(--af-copper-soft)]">
                                        {{ $service->title }} <span aria-hidden="true">→</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ site_route('contact') }}" class="btn btn-primary mt-8">Talk to Our Team</a>
                    </section>
                @endif
            </div>

            <aside class="hidden lg:block">
                <div class="af-article-sidebar sticky top-28 rounded-[1.25rem] border border-surface-200 bg-[#F8F8F5] p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[color:var(--af-copper)]">Related Services</p>
                    <ul class="mt-4 space-y-3">
                        @foreach ($relatedServices->take(4) as $service)
                            <li>
                                <a href="{{ site_route('services.show', ['service' => $service->slug]) }}" class="text-sm font-semibold text-navy-900 transition hover:text-[color:var(--af-copper)]">
                                    {{ $service->title }}
                                </a>
                            </li>
                        @endforeach
                        <li>
                            <a href="{{ site_route('contact') }}" class="text-sm font-semibold text-navy-900 transition hover:text-[color:var(--af-copper)]">Contact Us</a>
                        </li>
                        <li>
                            <a href="{{ site_route('resources') }}" class="text-sm font-semibold text-navy-900 transition hover:text-[color:var(--af-copper)]">All Resources</a>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    </article>

    @if ($relatedArticles->isNotEmpty())
        <section class="af-resources-section bg-[#F8F8F5]">
            <div class="container-site">
                <div class="max-w-3xl">
                    <p class="af-eyebrow !text-[color:var(--af-copper)]">Keep Reading</p>
                    <h2 class="mt-4 font-display text-3xl font-semibold text-navy-900 md:text-4xl">Related Articles</h2>
                </div>
                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($relatedArticles as $related)
                        <a href="{{ site_route('resources.show', ['article' => $related->slug]) }}" class="af-resources-card group !shadow-none">
                            <div class="flex flex-1 flex-col p-6">
                                <p class="text-xs font-semibold uppercase tracking-[0.13em] text-[color:var(--af-copper)]">
                                    {{ insight_category_label($related->category) }}
                                </p>
                                <h3 class="mt-3 font-display text-xl text-navy-900 group-hover:text-[color:var(--af-copper)]">{{ $related->title }}</h3>
                                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ \Illuminate\Support\Str::limit(strip_tags($related->excerpt), 110) }}</p>
                                <span class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-navy-900">Read Article →</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="af-about-final">
        <div class="container-site relative z-10 py-20 text-center md:py-24">
            <p class="af-eyebrow">Ready to Discuss Your Asset?</p>
            <h2 class="mx-auto mt-4 max-w-3xl font-display text-3xl font-semibold text-white md:text-5xl">Have a Question About Financing an Asset?</h2>
            <p class="mx-auto mt-5 max-w-2xl leading-relaxed text-slate-300">
                Speak with CBR Asset Finance about your requirements, or continue exploring our educational guides.
            </p>
            <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg">Talk to Our Team</a>
                <a href="{{ site_route('resources') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[color:var(--af-copper-soft)] transition hover:gap-3">
                    Back to Resources <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>
@endsection
