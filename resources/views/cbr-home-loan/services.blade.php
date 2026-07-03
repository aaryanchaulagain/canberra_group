@extends('layouts.master')

@section('title', 'Our Services')
@section('meta_description', 'Home loans, investment finance, refinancing, and loan review services.')

@section('content')
    <x-ui.page-hero
        title="Our Services"
        description="End-to-end mortgage broking services for every stage of your property journey."
        :breadcrumbs="[__('Home') => site_route('home'), __('Services') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site space-y-16">
            @forelse ($services as $service)
                <article id="{{ $service->slug }}" class="grid gap-8 scroll-mt-24 lg:grid-cols-3">
                    <div class="card-premium">
                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-gold-500/10 text-gold-600">
                            <x-ui.icon :name="$service->icon ?? 'default'" />
                        </div>
                        <h2 class="text-xl font-semibold">{{ $service->title }}</h2>
                        <p class="mt-3 text-sm text-slate-600">{{ $service->short_description }}</p>
                    </div>
                    <div class="lg:col-span-2">
                        <p class="text-slate-700 leading-relaxed">{{ $service->full_description }}</p>
                    </div>
                </article>
            @empty
                <p class="text-center text-slate-500">{{ __('No services available.') }}</p>
            @endforelse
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

    <x-ui.cta title="Get Pre-Approved Today" :button-url="site_route('contact')" />
@endsection
