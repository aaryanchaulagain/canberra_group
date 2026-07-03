@extends('layouts.canberra-account')

@section('meta_title', ($article->meta_title ?: $article->title).' | Canberra Accountants')
@section('meta_description', $article->meta_description ?: $article->excerpt)
@section('canonical', site_url('/insights/'.$article->slug))
@section('og_image', $article->image ? asset($article->image) : '')

@section('content')
    <section class="bg-navy-950 py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="text-sm text-slate-400">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ site_url('/') }}" class="hover:text-gold-400 transition">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ site_url('/insights') }}" class="hover:text-gold-400 transition">Insights</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="text-slate-300" aria-current="page">{{ $article->title }}</li>
                </ol>
            </nav>

            <div class="mt-8 text-center">
                @if ($article->category)
                    <p class="text-sm font-medium text-gold-400">{{ insight_category_label($article->category) }}</p>
                @endif
                @if ($article->published_at)
                    <time class="mt-2 block text-sm text-slate-400" datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('d M Y') }}</time>
                @endif
                <h1 class="mt-4 font-serif text-3xl sm:text-4xl text-white leading-tight">{{ $article->title }}</h1>
                @if ($article->excerpt)
                    <p class="mt-4 text-slate-300 leading-relaxed">{{ $article->excerpt }}</p>
                @endif
            </div>
        </div>
    </section>

    <article class="py-16 bg-white">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($article->image)
                <div class="mb-10 flex justify-center rounded-xl border border-slate-100 bg-slate-50 p-4">
                    <img
                        src="{{ asset($article->image) }}"
                        alt="{{ $article->title }}"
                        class="max-h-80 w-auto object-contain rounded-lg"
                        loading="lazy"
                    >
                </div>
            @endif

            <div class="prose prose-slate prose-lg max-w-none leading-relaxed">
                {!! $article->content !!}
            </div>

            <div class="mt-14 rounded-2xl border border-slate-200 bg-slate-50 p-6 sm:p-8 text-center">
                <h2 class="font-serif text-2xl text-navy-900">Need help with your tax or accounts?</h2>
                <p class="mt-3 text-sm text-slate-600 leading-relaxed">Talk to our team for clear, practical advice tailored to your situation.</p>
                <a href="{{ site_url('/contact#consultation-form') }}" class="btn btn-primary btn-lg mt-6">Book a consultation</a>
            </div>

            <div class="mt-10 pt-8 border-t border-slate-200">
                <a href="{{ site_url('/insights') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gold-600 hover:text-gold-500 transition">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to all articles
                </a>
            </div>
        </div>
    </article>

    @push('scripts')
        @php
            $schema = array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $article->title,
                'description' => $article->meta_description ?: $article->excerpt,
                'datePublished' => $article->published_at?->toIso8601String(),
                'dateModified' => $article->updated_at?->toIso8601String(),
                'mainEntityOfPage' => site_url('/insights/'.$article->slug),
                'author' => [
                    '@type' => 'Organization',
                    'name' => 'Canberra Accountants',
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => 'Canberra Accountants',
                ],
                'image' => $article->image ? asset($article->image) : null,
            ], fn ($value) => $value !== null && $value !== '');
        @endphp
        <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush
@endsection
