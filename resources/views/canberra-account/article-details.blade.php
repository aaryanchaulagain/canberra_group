@extends('layouts.master')

@section('title', $article->title)
@section('meta_title', $article->meta_title ?? $article->title)
@section('meta_description', $article->meta_description ?? $article->excerpt)
@section('canonical', site_route('articles.show', ['article' => $article->slug]))
@section('og_type', 'article')

@section('content')
    <x-ui.page-hero
        :title="$article->title"
        :description="$article->excerpt"
        :breadcrumbs="[__('Home') => site_route('home'), __('Articles') => site_route('articles.index'), $article->title => null]"
    />

    <article class="section-padding bg-white">
        <div class="container-site max-w-3xl">
            <time class="text-sm font-medium text-gold-600" datetime="{{ $article->published_at?->toDateString() }}">
                {{ $article->published_at?->format('d F Y') }}
            </time>
            <div class="prose prose-slate mt-8 max-w-none leading-relaxed">
                {!! $article->content !!}
            </div>
            <div class="mt-12 border-t border-surface-200 pt-8">
                <a href="{{ site_route('articles.index') }}" class="link-gold inline-flex items-center gap-2 text-sm font-semibold">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    {{ __('Back to Articles') }}
                </a>
            </div>
        </div>
    </article>
@endsection
