@extends('layouts.master')

@section('content')
    <x-ui.hero
        title="Strategic Financial Advice"
        subtitle="CBR Advisory"
        primary-cta="Our Services"
        :primary-url="site_route('services')"
        secondary-cta="Book Consultation"
        :secondary-url="site_route('contact')"
    >
        Personalised financial planning and wealth strategies to help you build, protect, and enjoy your financial future.
    </x-ui.hero>

    @if ($services->isNotEmpty())
        <section class="section-padding bg-white">
            <div class="container-site">
                <x-ui.section-heading eyebrow="Expertise" title="How We Help" />
                <div class="mt-12 grid gap-6 sm:grid-cols-2">
                    @foreach ($services as $service)
                        <x-ui.service-card :service="$service" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($articles->isNotEmpty())
        <section class="section-padding bg-surface-50">
            <div class="container-site">
                <x-ui.section-heading eyebrow="Insights" title="From Our Blog" />
                <div class="mt-12 grid gap-8 md:grid-cols-2">
                    @foreach ($articles as $article)
                        <x-ui.article-card :article="$article" route-name="blogs.show" />
                    @endforeach
                </div>
                <div class="mt-10 text-center">
                    <a href="{{ site_route('blogs') }}" class="btn btn-outline">{{ __('View All Blogs') }}</a>
                </div>
            </div>
        </section>
    @endif

    @if ($testimonials->isNotEmpty())
        <section class="section-padding bg-white">
            <div class="container-site max-w-2xl">
                @foreach ($testimonials as $testimonial)
                    <x-ui.testimonial-card :testimonial="$testimonial" />
                @endforeach
            </div>
        </section>
    @endif

    <x-ui.cta title="Plan Your Financial Future" :button-url="site_route('contact')" />

    <section class="section-padding bg-surface-50">
        <div class="container-site max-w-3xl">
            <x-ui.flash-messages />
            <div class="card-premium">
                <x-ui.lead-form service-type="Advisory Enquiry" :heading="__('Quick Advisory Enquiry')" />
            </div>
        </div>
    </section>
@endsection
