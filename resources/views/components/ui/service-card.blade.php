@props(['service'])

@php
    $href = site_route('contact');
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'card-premium group flex h-full flex-col transition hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gold-500']) }}>
    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-navy-900/5 text-gold-600 transition-colors group-hover:bg-gold-500/10">
        <x-ui.icon :name="$service->icon ?? 'default'" class="h-6 w-6" />
    </div>
    <h3 class="text-xl font-semibold text-navy-900">{{ $service->title }}</h3>
    <p class="mt-3 flex-1 text-sm leading-relaxed text-slate-600">{{ $service->short_description }}</p>
    @if ($service->full_description)
        <p class="mt-4 hidden text-sm leading-relaxed text-slate-500 md:block">{{ \Illuminate\Support\Str::limit($service->full_description, 160) }}</p>
    @endif
    <span class="mt-5 text-sm font-semibold text-gold-600">{{ __('Enquire') }} →</span>
</a>
