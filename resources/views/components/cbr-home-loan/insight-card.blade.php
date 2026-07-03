@props(['article'])

<article class="hl-card group h-full flex flex-col overflow-hidden">
    @if ($article->image)
        <div class="hl-card-media">
            <img src="{{ public_upload_url($article->image) }}" alt="{{ $article->title }}" loading="lazy" decoding="async">
        </div>
    @endif
    <div class="flex flex-1 flex-col">
        @if ($article->category)
            <p class="text-xs font-semibold uppercase tracking-wider text-gold-600 mb-2">{{ insight_category_label($article->category) ?? ucwords(str_replace('-', ' ', $article->category)) }}</p>
        @endif
        <h3 class="hl-card__title group-hover:text-gold-600 transition">
            <a href="{{ site_url('/blogs/'.$article->slug) }}">{{ $article->title }}</a>
        </h3>
        @if ($article->excerpt)
            <p class="hl-card__text flex-1">{{ Str::limit(strip_tags($article->excerpt), 140) }}</p>
        @endif
        <a href="{{ site_url('/blogs/'.$article->slug) }}" class="hl-card__link mt-4">Read article &rarr;</a>
    </div>
</article>
