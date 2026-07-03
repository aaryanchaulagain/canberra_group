@extends('layouts.canberra-account')

@section('meta_title', ($article->meta_title ?: $article->title).' | Canberra Accountants')
@section('meta_description', $article->meta_description ?: $article->excerpt)
@section('canonical', site_url('/insights/'.$article->slug))

@section('content')
    <section class="bg-navy-950 py-20">
        <div class="max-w-4xl mx-auto px-4 text-center">
            @if ($article->published_at)
                <time class="text-sm text-gold-400" datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('d M Y') }}</time>
            @endif
            <h1 class="mt-4 font-serif text-4xl text-white">{{ $article->title }}</h1>
            @if ($article->excerpt)
                <p class="mt-4 text-slate-300">{{ $article->excerpt }}</p>
            @endif
        </div>
    </section>

    <article class="py-20 max-w-3xl mx-auto px-4">
        @if ($article->image)
            <div class="mb-10 flex justify-center">
                <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="max-h-80 w-auto object-contain rounded-lg">
            </div>
        @endif

        <div class="prose prose-slate max-w-none leading-relaxed">
            {!! $article->content !!}
        </div>

        <div class="mt-12 border-t border-slate-200 pt-8">
            <a href="{{ site_url('/insights') }}" class="text-gold-600 font-semibold hover:text-gold-500">← Back to insights</a>
        </div>
    </article>
@endsection
