@extends('layouts.master')

@section('title', 'Loan Products')
@section('meta_description', 'Explore home loan, investment, refinancing, and loan review options with CBR Home Loan.')

@section('content')
    <x-ui.page-hero
        title="Loan Products"
        description="Find the right loan product for your property goals with guidance from our expert brokers."
        :breadcrumbs="[__('Home') => site_route('home'), __('Loans') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="grid gap-8 md:grid-cols-2">
                @forelse ($services as $service)
                    <article id="{{ $service->slug }}" class="card-premium scroll-mt-24">
                        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-navy-900 text-gold-400">
                            <x-ui.icon :name="$service->icon ?? 'default'" class="text-gold-400" />
                        </div>
                        <h2 class="text-xl font-semibold text-navy-900">{{ $service->title }}</h2>
                        <p class="mt-3 text-sm text-slate-600">{{ $service->short_description }}</p>
                        <p class="mt-4 text-sm leading-relaxed text-slate-700">{{ $service->full_description }}</p>
                        <a href="{{ site_route('contact') }}" class="btn btn-outline btn-sm mt-6">{{ __('Enquire Now') }}</a>
                    </article>
                @empty
                    <p class="col-span-full text-center text-slate-500">{{ __('No loan products available.') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="section-padding bg-surface-50">
            <div class="container-site max-w-3xl">
                <x-ui.section-heading title="Common Questions" />
                <dl class="mt-10 space-y-6">
                    @foreach ($faqs as $faq)
                        <div class="card-premium">
                            <dt class="font-semibold text-navy-900">{{ $faq->question }}</dt>
                            <dd class="mt-2 text-sm text-slate-600">{{ $faq->answer }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>
    @endif

    <x-ui.cta title="Ready to Apply?" :button-url="site_route('contact')" />
@endsection
