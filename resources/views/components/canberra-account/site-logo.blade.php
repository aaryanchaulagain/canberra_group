@props([
    'variant' => 'header',
    'link' => false,
])

@php
    $logoUrl = is_file(public_path('images/canberra-account/logo.png'))
        ? asset('images/canberra-account/logo.png')
        : asset('images/canberra-account/logo.svg');

    $alt = 'Canberra Accountants — Tax, CFO Advisory, SMSF';
    $imgClass = trim('ca-logo ca-logo--'.$variant.' '.$attributes->get('class', ''));
@endphp

@if ($link)
    <a
        href="{{ site_url('/') }}"
        class="ca-logo-link ca-logo-link--{{ $variant }}"
        aria-label="Canberra Accountants — Home"
    >
        <img
            src="{{ $logoUrl }}"
            alt="{{ $alt }}"
            class="{{ $imgClass }}"
            @if ($variant === 'header') width="112" height="72" fetchpriority="high" @elseif ($variant === 'footer') width="176" height="112" loading="lazy" @elseif ($variant === 'hero') width="220" height="140" loading="lazy" @elseif ($variant === 'compact') width="88" height="56" loading="lazy" @else width="140" height="90" loading="lazy" @endif
            decoding="async"
        >
    </a>
@else
    <img
        src="{{ $logoUrl }}"
        alt="{{ $alt }}"
        class="{{ $imgClass }}"
        @if ($variant === 'header') width="112" height="72" fetchpriority="high" @else loading="lazy" @endif
        decoding="async"
    >
@endif
