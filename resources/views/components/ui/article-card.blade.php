@props(['article', 'routeName' => 'articles.show'])

<article {{ $attributes->merge(['class' => 'card-premium group flex h-full flex-col']) }}>
    <div class="mb-4 aspect-[16/9] overflow-hidden rounded-xl bg-surface-100">
        @if ($article->image)
            <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy" decoding="async">
        @else
            <div class="flex h-full items-center justify-center bg-gradient-to-br from-navy-900 to-navy-700">
                <span class="font-display text-2xl text-gold-400/80">{{ site_config('name') }}</span>
            </div>
        @endif
    </div>
    <time class="text-xs font-medium uppercase tracking-wider text-gold-600" datetime="{{ $article->published_at?->toDateString() }}">
        {{ $article->published_at?->format('d M Y') }}
    </time>
    <h3 class="mt-2 text-lg font-semibold text-navy-900 group-hover:text-gold-600">
        <a href="{{ site_route($routeName, ['article' => $article->slug]) }}">{{ $article->title }}</a>
    </h3>
    <p class="mt-2 flex-1 text-sm text-slate-600">{{ $article->excerpt }}</p>
    <a href="{{ site_route($routeName, ['article' => $article->slug]) }}" class="link-gold mt-4 inline-flex items-center gap-1 text-sm font-semibold">
        {{ __('Read more') }}
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    </a>
</article>
