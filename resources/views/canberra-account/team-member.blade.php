@extends('layouts.canberra-account')

@section('meta_title', $teamMember->name.' | Our Team | Canberra Accountants')
@section('meta_description', $teamMember->position ?: 'Meet '.$teamMember->name.' at Canberra Accountants.')
@section('canonical', site_url('/team/'.$teamMember->slug))

@section('content')
    <section class="bg-navy-950 py-20 text-center">
        <h1 class="font-serif text-4xl text-white">{{ $teamMember->name }}</h1>
        @if ($teamMember->position)
            <p class="mt-4 text-gold-400">{{ $teamMember->position }}</p>
        @endif
    </section>

    <section class="py-20 max-w-4xl mx-auto px-4">
        <div class="flex flex-col items-center text-center">
            @if ($teamMember->image)
                <img src="{{ asset($teamMember->image) }}" alt="{{ $teamMember->name }}" class="w-48 h-48 rounded-full object-cover ring-4 ring-gold-500/30" loading="lazy">
            @else
                <div class="w-48 h-48 rounded-full bg-navy-100 flex items-center justify-center font-serif text-5xl text-navy-700">{{ $teamMember->initials() }}</div>
            @endif

            @if ($teamMember->bio)
                <div class="mt-10 prose prose-slate max-w-none text-left w-full">
                    {!! nl2br(e($teamMember->bio)) !!}
                </div>
            @endif
        </div>

        <div class="mt-12 text-center">
            <a href="{{ site_url('/team') }}" class="text-gold-600 font-semibold hover:text-gold-500">← Back to team</a>
        </div>
    </section>
@endsection
