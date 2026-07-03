@extends('layouts.master')

@section('title', 'Our Team')
@section('meta_description', 'Meet the CBR Advisory team supporting business owners with advisory, tax planning, reporting and growth decisions.')
@section('canonical', site_url('/team'))

@section('content')
    <x-ui.page-hero
        title="Our Team"
        description="Advisers focused on practical business guidance, clear reporting and better decision support."
        :breadcrumbs="[__('Home') => site_route('home'), __('Team') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($teamMembers as $member)
                    <article class="card-premium text-center">
                        @if ($member->image)
                            <img src="{{ public_upload_url($member->image) }}" alt="{{ $member->name }}" class="mx-auto h-32 w-32 rounded-full object-cover">
                        @else
                            <div class="mx-auto flex h-32 w-32 items-center justify-center rounded-full bg-gold-500/10 text-3xl font-semibold text-gold-700">{{ $member->initials() }}</div>
                        @endif
                        <h2 class="mt-6 text-xl font-semibold text-navy-900">{{ $member->name }}</h2>
                        @if ($member->position)
                            <p class="mt-1 text-sm font-medium text-gold-600">{{ $member->position }}</p>
                        @endif
                        @if ($member->bio)
                            <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $member->bio }}</p>
                        @endif
                    </article>
                @empty
                    <p class="col-span-full text-center text-slate-500">Team profiles are coming soon.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-padding bg-surface-50">
        <div class="container-site max-w-3xl text-center">
            <h2 class="font-display text-3xl font-semibold text-navy-900">Speak with an adviser</h2>
            <p class="mt-4 text-slate-600">Tell us what you need help with and we will connect you with the right person.</p>
            <a href="{{ site_route('contact') }}" class="btn btn-primary btn-lg mt-8">Book a Consultation</a>
        </div>
    </section>
@endsection
