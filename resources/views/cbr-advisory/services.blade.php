@extends('layouts.master')

@section('title', 'Business Advisory Services')
@section('meta_description', 'Explore CBR Advisory services including business advisory, tax advisory, virtual CFO, cash flow planning, structuring and growth strategy.')
@section('canonical', site_url('/services'))

@section('content')
    <x-ui.page-hero
        title="Business Advisory Services"
        description="Practical advice for better cash flow, stronger reporting, smarter structure and confident business decisions."
        :breadcrumbs="[__('Home') => site_route('home'), __('Services') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service)
                    <a href="{{ site_route('services.show', ['service' => $service->slug]) }}" class="card-premium group block h-full">
                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-gold-500/10 text-gold-600">
                            <x-ui.icon :name="$service->icon ?? 'default'" />
                        </div>
                        <h2 class="text-xl font-semibold text-navy-900 group-hover:text-gold-600">{{ $service->title }}</h2>
                        <p class="mt-3 text-sm text-slate-600">{{ $service->short_description }}</p>
                        <span class="mt-5 inline-flex text-sm font-semibold text-gold-600">Learn more</span>
                    </a>
            @empty
                    <p class="col-span-full text-center text-slate-500">{{ __('No services available.') }}</p>
            @endforelse
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="section-padding bg-surface-50" x-data="{ open: null }">
            <div class="container-site max-w-3xl">
                <x-ui.section-heading title="Frequently Asked Questions" />
                <div class="mt-10 space-y-3">
                    @foreach ($faqs as $index => $faq)
                        <div class="card-premium !p-0 overflow-hidden">
                            <button type="button" class="flex w-full items-center justify-between px-6 py-4 text-left font-semibold" @click="open = open === {{ $index }} ? null : {{ $index }}">
                                {{ $faq->question }}
                                <svg class="h-5 w-5 text-gold-500" :class="open === {{ $index }} && 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="open === {{ $index }}" x-collapse x-cloak class="border-t border-surface-200 px-6 py-4 text-sm text-slate-600">{{ $faq->answer }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section-padding bg-navy-950 text-white">
        <div class="container-site max-w-3xl text-center">
            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gold-400">Need advice?</p>
            <h2 class="mt-3 font-display text-3xl font-semibold text-white md:text-4xl">Book a business advisory consultation</h2>
            <p class="mt-4 text-slate-300">Tell us what you need help with and our team will guide you through the next steps.</p>
            <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg mt-8">Book a Consultation</a>
        </div>
    </section>
@endsection
