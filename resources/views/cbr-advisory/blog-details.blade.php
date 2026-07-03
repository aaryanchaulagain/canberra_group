@extends('layouts.master')

@section('title', $article->title)
@section('meta_title', $article->meta_title ?? $article->title)
@section('meta_description', $article->meta_description ?? $article->excerpt)
@section('canonical', site_route('resources.show', ['article' => $article->slug]))
@section('og_type', 'article')

@section('content')
    <x-ui.page-hero
        :title="$article->title"
        :description="$article->excerpt"
        :breadcrumbs="[__('Home') => site_route('home'), __('Resources') => site_route('resources'), $article->title => null]"
    />

    <article class="section-padding bg-white">
        <div class="container-site max-w-3xl">
            <time class="text-sm font-medium text-gold-600" datetime="{{ $article->published_at?->toDateString() }}">
                {{ $article->published_at?->format('d F Y') }}
            </time>

            @if ($article->image)
                <div class="mt-4 mb-6 mx-auto w-full max-w-[220px]">
                    <div class="overflow-hidden rounded-xl border border-surface-200 bg-surface-50 p-3">
                        <img
                            src="{{ public_upload_url($article->image) }}"
                            alt="{{ $article->title }}"
                            class="mx-auto h-28 w-auto max-w-full object-contain"
                            loading="lazy"
                        >
                    </div>
                </div>
            @endif

            <div class="prose prose-slate mt-6 max-w-none leading-relaxed [&_img]:mx-auto [&_img]:my-4 [&_img]:h-auto [&_img]:max-h-40 [&_img]:max-w-[220px] [&_img]:object-contain">
                {!! $article->content !!}
            </div>
            <div class="mt-12 rounded-2xl bg-navy-950 p-6 text-center text-white sm:p-8">
                <h2 class="font-display text-2xl font-semibold text-white">Need practical support with this topic?</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-300">Book a consultation with CBR Advisory to discuss your business circumstances.</p>
                <a href="{{ site_route('contact') }}" class="btn btn-primary mt-6">Book a Consultation</a>
            </div>
            <div class="mt-12 border-t border-surface-200 pt-8">
                <a href="{{ site_route('resources') }}" class="link-gold inline-flex items-center gap-2 text-sm font-semibold">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    {{ __('Back to Resources') }}
                </a>
            </div>
        </div>
    </article>
@endsection
