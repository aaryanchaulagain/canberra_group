@props(['article'])

<article class="hl-card group h-full flex flex-col">
    @if ($article->image)
        <img src="{{ asset('storage/'.$article->image) }}" alt="" class="w-full h-44 object-cover rounded-t-xl -mt-6 -mx-6 mb-4 max-w-[calc(100%+3rem)]" loading="lazy">
    @endif
    @if ($article->category)
        <p class="text-xs font-semibold uppercase tracking-wider text-gold-600 mb-2">{{ $article->category }}</p>
    @endif
    <h3 class="hl-card__title group-hover:text-gold-600 transition">
        <a href="{{ site_url('/blogs/'.$article->slug) }}">{{ $article->title }}</a>
    </h3>
    <p class="hl-card__text flex-1">{{ $article->excerpt }}</p>
    <a href="{{ site_url('/blogs/'.$article->slug) }}" class="hl-card__link mt-4">Read article &rarr;</a>
</article>
