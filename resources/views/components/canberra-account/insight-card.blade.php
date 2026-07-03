@props(['article', 'variant' => 'grid'])

@if ($variant === 'home')
    <article class="group">
        <a href="{{ site_url('/insights/'.$article->slug) }}">
            @if ($article->image)
                <div class="w-full bg-slate-50 flex items-center justify-center p-4 min-h-[9rem] max-h-44 border-b border-slate-100 rounded-lg overflow-hidden">
                    <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="max-w-full max-h-36 w-auto h-auto object-contain" loading="lazy" decoding="async">
                </div>
            @else
                <div class="w-full h-48 bg-navy-800 rounded-lg flex items-center justify-center">
                    <span class="font-serif text-white/40 text-lg">Insights</span>
                </div>
            @endif
            <h3 class="mt-4 text-lg font-semibold text-navy-900 group-hover:text-gold-600">{{ $article->title }}</h3>
            @if ($article->excerpt)
                <p class="mt-2 text-sm text-slate-600">{{ Str::limit($article->excerpt, 160) }}</p>
            @endif
        </a>
    </article>
@else
    <article class="group bg-white rounded-xl border border-slate-100 overflow-hidden hover:shadow-md transition">
        <a href="{{ site_url('/insights/'.$article->slug) }}" class="block">
            @if ($article->image)
                <div class="w-full bg-slate-50 flex items-center justify-center p-4 min-h-[9rem] max-h-44 border-b border-slate-100">
                    <img src="{{ asset($article->image) }}" alt="{{ $article->title }}" class="max-w-full max-h-36 w-auto h-auto object-contain" loading="lazy" decoding="async">
                </div>
            @else
                <div class="w-full h-36 bg-gradient-to-br from-navy-800 to-navy-950 flex items-center justify-center">
                    <span class="font-serif text-white/40 text-lg">Insights</span>
                </div>
            @endif
            <div class="p-5">
                @if ($article->published_at)
                    <p class="text-xs text-gold-600 font-medium">{{ $article->published_at->format('d M Y') }}</p>
                @endif
                <h2 class="mt-1.5 text-base font-semibold text-navy-900 group-hover:text-gold-600 transition line-clamp-2">{{ $article->title }}</h2>
                @if ($article->excerpt)
                    <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $article->excerpt }}</p>
                @endif
                <span class="inline-block mt-4 text-sm font-medium text-gold-600">Read more →</span>
            </div>
        </a>
    </article>
@endif
