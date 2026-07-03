@extends('layouts.master')

@section('title', 'About CBR Advisory')
@section('meta_description', 'Learn about CBR Advisory, our practical business advisory approach, values and support for Australian business owners.')
@section('canonical', site_url('/about'))

@section('content')
    <x-ui.page-hero
        title="About CBR Advisory"
        description="Practical business advisory for owners who want clearer numbers, stronger decisions and steady support."
        :breadcrumbs="[__('Home') => site_route('home'), __('About') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="grid gap-12 lg:grid-cols-[1fr_0.9fr] lg:items-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gold-600">About us</p>
                    <h2 class="mt-3 font-display text-3xl font-semibold text-navy-900 md:text-4xl">Advice that helps owners act with confidence</h2>
                    <div class="mt-6 space-y-4 leading-relaxed text-slate-600">
                        <p>CBR Advisory supports business owners with practical advice across cash flow, reporting, tax planning, structuring and growth decisions.</p>
                        <p>We focus on making complex financial information easier to understand, so owners can make decisions with better context and fewer surprises.</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    @foreach (['Clear reporting', 'Cash flow focus', 'Practical planning', 'Owner support'] as $item)
                        <div class="card-premium flex items-center justify-center p-4 text-center text-sm font-semibold text-navy-900">
                            {{ $item }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-surface-50">
        <div class="container-site">
            <x-ui.section-heading eyebrow="Our Approach" title="Simple, structured and practical" />
            <div class="mt-12 grid gap-6 md:grid-cols-3">
                @foreach ([
                    ['Understand first', 'We start with your goals, current numbers and immediate business pressures.'],
                    ['Explain clearly', 'We turn reports and obligations into plain-English options and next steps.'],
                    ['Support regularly', 'We help you review progress and adapt as the business changes.'],
                ] as [$title, $text])
                    <div class="card-premium">
                        <h3 class="text-lg font-semibold text-navy-900">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container-site">
            <x-ui.section-heading eyebrow="Values" title="How we work" />
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['Clarity', 'Integrity', 'Practicality', 'Long-term thinking'] as $value)
                    <div class="rounded-2xl border border-surface-200 bg-white p-6 text-center text-lg font-semibold text-navy-900 shadow-sm">{{ $value }}</div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($teamMembers->isNotEmpty())
        <section class="section-padding bg-surface-50">
            <div class="container-site">
                <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <x-ui.section-heading eyebrow="Team" title="Meet the advisory team" align="left" />
                    <a href="{{ site_route('team') }}" class="link-gold text-sm font-semibold">View team</a>
                </div>
                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($teamMembers->take(3) as $member)
                        <article class="card-premium text-center">
                            @if ($member->image)
                                <img src="{{ public_upload_url($member->image) }}" alt="{{ $member->name }}" class="mx-auto h-28 w-28 rounded-full object-cover">
                            @else
                                <div class="mx-auto flex h-28 w-28 items-center justify-center rounded-full bg-gold-500/10 text-2xl font-semibold text-gold-700">{{ $member->initials() }}</div>
                            @endif
                            <h3 class="mt-5 text-lg font-semibold text-navy-900">{{ $member->name }}</h3>
                            @if ($member->position)
                                <p class="mt-1 text-sm text-gold-600">{{ $member->position }}</p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section-padding bg-navy-950 text-white">
        <div class="container-site max-w-3xl text-center">
            <h2 class="font-display text-3xl font-semibold text-white md:text-4xl">Want clearer numbers and better decisions?</h2>
            <p class="mt-4 text-slate-300">Book a consultation with CBR Advisory to discuss your business goals and current challenges.</p>
            <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg mt-8">Book a Consultation</a>
        </div>
    </section>
@endsection
