@props(['article', 'routeName' => 'articles.show'])

<article {{ $attributes->merge(['class' => 'card-premium group flex h-full flex-col !p-0 overflow-hidden']) }}>
    <div class="aspect-[16/10] w-full overflow-hidden bg-navy-900">
        @if ($article->image)
            <img
                src="{{ public_upload_url($article->image) }}"
                alt="{{ $article->title }}"
                class="h-full w-full object-cover object-center"
                loading="lazy"
                decoding="async"
            >
        @else
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-navy-900 to-navy-700">
                <span class="font-display text-2xl text-gold-400/80">{{ site_config('name') }}</span>
            </div>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-5">
        <time class="text-xs font-medium uppercase tracking-wider text-gold-600" datetime="{{ $article->published_at?->toDateString() }}">
            {{ $article->published_at?->format('d M Y') }}
        </time>
        <h3 class="mt-2 text-lg font-semibold text-navy-900 group-hover:text-gold-600">
            <a href="{{ site_route($routeName, ['article' => $article->slug]) }}">{{ $article->title }}</a>
        </h3>
        <p class="mt-2 flex-1 text-sm text-slate-600">{{ Str::limit(strip_tags($article->excerpt), 140) }}</p>
        <a href="{{ site_route($routeName, ['article' => $article->slug]) }}" class="link-gold mt-4 inline-flex items-center gap-1 text-sm font-semibold">
            {{ __('Read more') }}
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</article>
