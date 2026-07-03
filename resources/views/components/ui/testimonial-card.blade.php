@props(['testimonial'])

<blockquote {{ $attributes->merge(['class' => 'card-premium h-full']) }}>
    <div class="mb-4 flex gap-1 text-gold-500" aria-label="{{ __('Rating') }}: {{ $testimonial->rating }} {{ __('out of 5') }}">
        @for ($i = 0; $i < ($testimonial->rating ?? 5); $i++)
            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
        @endfor
    </div>
    <p class="text-sm leading-relaxed text-slate-700">&ldquo;{{ $testimonial->review }}&rdquo;</p>
    <footer class="mt-6 border-t border-surface-200 pt-4 flex items-center gap-3">
        @if ($testimonial->image)
            <img src="{{ public_upload_url($testimonial->image) }}" alt="{{ $testimonial->name }}" class="h-12 w-12 rounded-full object-cover ring-2 ring-gold-500/20" loading="lazy">
        @else
            <div class="h-12 w-12 rounded-full bg-gold-500/10 text-gold-700 flex items-center justify-center text-sm font-semibold">
                {{ mb_substr($testimonial->name, 0, 1) }}
            </div>
        @endif
        <cite class="not-italic">
            <span class="block font-semibold text-navy-900">{{ $testimonial->name }}</span>
            @if ($testimonial->position || $testimonial->company)
                <span class="text-xs text-slate-500">
                    {{ collect([$testimonial->position, $testimonial->company])->filter()->join(', ') }}
                </span>
            @endif
        </cite>
    </footer>
</blockquote>
