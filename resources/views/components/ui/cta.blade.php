@props([
    'title',
    'description' => null,
    'buttonText' => 'Get in Touch',
    'buttonUrl' => null,
])

@php
    $buttonUrl ??= site_route('contact');
@endphp

<section class="relative overflow-hidden bg-navy-900">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_rgba(201,162,39,0.12),_transparent_70%)]"></div>
    <div class="container-site relative section-padding">
        <div class="mx-auto max-w-3xl text-center">
            <h2 class="text-3xl font-semibold text-white md:text-4xl">{{ $title }}</h2>
            @if ($description)
                <p class="mt-4 text-lg text-white/80">{{ $description }}</p>
            @endif
            @if ($slot->isNotEmpty())
                <div class="mt-4 text-white/80">{{ $slot }}</div>
            @endif
            <a href="{{ $buttonUrl }}" class="btn btn-primary btn-lg mt-8">{{ $buttonText }}</a>
        </div>
    </div>
</section>
