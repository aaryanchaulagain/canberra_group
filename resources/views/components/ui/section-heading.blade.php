@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'center',
    'light' => false,
])

@php
    $alignClass = match ($align) {
        'left' => 'text-left',
        default => 'text-center mx-auto max-w-3xl',
    };
    $titleClass = $light ? 'text-white' : 'text-navy-900';
    $descClass = $light ? 'text-white/80' : 'text-slate-600';
    $eyebrowClass = $light ? 'text-gold-400' : 'text-gold-600';
@endphp

<div {{ $attributes->merge(['class' => $alignClass]) }}>
    @if ($eyebrow)
        <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] {{ $eyebrowClass }}">{{ $eyebrow }}</p>
    @endif
    <h2 class="text-3xl font-semibold md:text-4xl {{ $titleClass }}">{{ $title }}</h2>
    @if ($description)
        <p class="mt-4 text-base leading-relaxed md:text-lg {{ $descClass }}">{{ $description }}</p>
    @endif
</div>
