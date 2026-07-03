@props(['testimonial'])

<article class="hl-card h-full">
    <div class="flex gap-1 text-gold-500 mb-4" aria-label="{{ __('Rating') }}: {{ $testimonial->rating }}/5">
        @for ($i = 0; $i < ($testimonial->rating ?? 5); $i++)
            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
        @endfor
    </div>
    <blockquote class="text-sm text-slate-600 leading-relaxed">&ldquo;{{ $testimonial->review }}&rdquo;</blockquote>
    <footer class="mt-5 pt-4 border-t border-slate-100">
        <p class="font-semibold text-navy-900 text-sm">{{ $testimonial->name }}</p>
        @if ($testimonial->position)
            <p class="text-xs text-slate-500 mt-0.5">{{ $testimonial->position }}</p>
        @endif
    </footer>
</article>
