@extends('layouts.master')

@section('title', 'Our Team | CBR Asset Finance')
@section('meta_description', 'Meet the CBR Asset Finance specialists supporting Australian businesses with vehicle, equipment and machinery finance conversations.')
@section('canonical', site_url('/team'))

@section('content')
    <x-ui.page-hero
        title="Our Team"
        description="Finance specialists focused on clear communication and practical asset finance support."
        :breadcrumbs="[__('Home') => site_route('home'), __('Team') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($teamMembers as $member)
                    <article class="af-solution-card text-center">
                        @if ($member->image)
                            <img src="{{ public_upload_url($member->image) }}" alt="{{ $member->name }}" class="mx-auto h-32 w-32 rounded-full object-cover">
                        @else
                            <div class="mx-auto flex h-32 w-32 items-center justify-center rounded-full bg-[color:var(--af-copper)]/10 text-3xl font-semibold text-[color:var(--af-copper)]">{{ $member->initials() }}</div>
                        @endif
                        <h2 class="mt-6 text-xl font-semibold text-navy-900">{{ $member->name }}</h2>
                        @if ($member->position)
                            <p class="mt-1 text-sm font-medium text-[color:var(--af-copper)]">{{ $member->position }}</p>
                        @endif
                        @if ($member->bio)
                            <p class="mt-4 text-sm leading-relaxed text-slate-600">{{ $member->bio }}</p>
                        @endif
                    </article>
                @empty
                    <div class="af-solution-card col-span-full text-center">
                        <h2 class="text-xl font-semibold text-navy-900">Speak with a finance specialist</h2>
                        <p class="mt-3 text-slate-600">Team profiles can be published here once confirmed. In the meantime, contact us to discuss your asset finance enquiry.</p>
                        <a href="{{ site_route('quote') }}" class="btn btn-primary mt-6">Get a Finance Quote</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
