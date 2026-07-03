@extends('layouts.cbr-home-loan')

@section('meta_title', ($article->meta_title ?: $article->title).' | CBR Home Loan')
@section('meta_description', $article->meta_description ?: $article->excerpt)
@section('canonical', site_url('/blogs/'.$article->slug))

@section('content')
    <article>
        <section class="hl-page-hero">
            <div class="hl-container max-w-3xl">
                @if ($article->category)
                    <p class="hl-eyebrow text-gold-400">{{ $article->category }}</p>
                @endif
                <h1>{{ $article->title }}</h1>
                @if ($article->published_at)
                    <p class="text-sm text-slate-400 mt-3">{{ $article->published_at->format('j F Y') }}</p>
                @endif
            </div>
        </section>

        <section class="hl-section">
            <div class="hl-container max-w-3xl">
                @if ($article->image)
                    <div class="hl-article-media">
                        <img src="{{ public_upload_url($article->image) }}" alt="{{ $article->title }}" loading="lazy">
                    </div>
                @endif
                <div class="hl-prose">
                    {!! $article->content !!}
                </div>
                <div class="mt-10 pt-8 border-t">
                    <a href="{{ site_url('/blogs') }}" class="text-gold-600 font-semibold hover:underline">&larr; Back to blogs</a>
                </div>
            </div>
        </section>
    </article>
@endsection
