@props(['article', 'variant' => 'grid'])

@if ($variant === 'home')
    <article class="group">
        <a href="{{ site_url('/insights/'.$article->slug) }}" class="block">
            @if ($article->image)
                <div class="w-full bg-slate-50 flex items-center justify-center p-4 min-h-[9rem] max-h-44 border border-slate-100 rounded-xl overflow-hidden">
                    <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="max-w-full max-h-36 w-auto h-auto object-contain" loading="lazy" decoding="async">
                </div>
            @else
                <div class="w-full h-44 bg-gradient-to-br from-navy-800 to-navy-950 rounded-xl flex items-center justify-center">
                    <span class="font-serif text-white/50 text-lg">Article</span>
                </div>
            @endif
            <div class="mt-4">
                @if ($article->category)
                    <p class="text-xs font-medium text-gold-600">{{ insight_category_label($article->category) }}</p>
                @endif
                <h3 class="mt-1 text-lg font-semibold text-navy-900 group-hover:text-gold-600 transition line-clamp-2">{{ $article->title }}</h3>
                @if ($article->excerpt)
                    <p class="mt-2 text-sm text-slate-600 line-clamp-2">{{ $article->excerpt }}</p>
                @endif
                <span class="inline-block mt-3 text-sm font-medium text-gold-600">Read article</span>
            </div>
        </a>
    </article>
@else
    <article class="group h-full bg-white rounded-xl border border-slate-200/80 overflow-hidden hover:shadow-md hover:border-gold-500/20 transition">
        <a href="{{ site_url('/insights/'.$article->slug) }}" class="flex h-full flex-col">
            @if ($article->image)
                <div class="w-full bg-slate-50 flex items-center justify-center p-4 min-h-[9rem] max-h-44 border-b border-slate-100">
                    <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="max-w-full max-h-36 w-auto h-auto object-contain" loading="lazy" decoding="async">
                </div>
            @else
                <div class="w-full h-36 bg-gradient-to-br from-navy-800 to-navy-950 flex items-center justify-center">
                    <span class="font-serif text-white/50 text-lg">Article</span>
                </div>
            @endif
            <div class="flex flex-1 flex-col p-5">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    @if ($article->category)
                        <span class="rounded-full bg-gold-500/10 px-2.5 py-1 font-medium text-gold-700">{{ insight_category_label($article->category) }}</span>
                    @endif
                    @if ($article->published_at)
                        <time datetime="{{ $article->published_at->toDateString() }}" class="text-slate-500">{{ $article->published_at->format('d M Y') }}</time>
                    @endif
                </div>
                <h2 class="mt-3 text-base font-semibold text-navy-900 group-hover:text-gold-600 transition line-clamp-2">{{ $article->title }}</h2>
                @if ($article->excerpt)
                    <p class="mt-2 text-sm text-slate-600 line-clamp-3 flex-1">{{ $article->excerpt }}</p>
                @endif
                <span class="inline-block mt-4 text-sm font-medium text-gold-600">Read article</span>
            </div>
        </a>
    </article>
@endif
