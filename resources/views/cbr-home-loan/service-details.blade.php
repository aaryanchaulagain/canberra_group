@extends('layouts.cbr-home-loan')

@section('meta_title', $service->title.' | CBR Home Loan')
@section('meta_description', $service->short_description)
@section('canonical', site_url('/services/'.$service->slug))

@section('content')
    <section class="hl-page-hero">
        <div class="hl-container">
            <p class="hl-eyebrow text-gold-400 mb-2">Loan Service</p>
            <h1>{{ $service->title }}</h1>
            <p>{{ $service->short_description }}</p>
        </div>
    </section>

    <section class="hl-section">
        <div class="hl-container grid lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2 hl-prose">
                {!! nl2br(e($service->full_description)) !!}
            </div>
            <aside class="space-y-6">
                <div class="hl-card bg-navy-950 text-white">
                    <h2 class="font-serif text-xl font-semibold">Ready to discuss?</h2>
                    <p class="text-sm text-slate-300 mt-2">Speak with a broker about {{ strtolower($service->title) }} options suited to your situation.</p>
                    <a href="{{ site_url('/contact') }}" class="hl-btn hl-btn--gold w-full mt-5">Apply Now</a>
                </div>
                @if ($related->isNotEmpty())
                    <div class="hl-card">
                        <h3 class="font-semibold text-navy-900 mb-4">Related Services</h3>
                        <ul class="space-y-2 text-sm">
                            @foreach ($related as $item)
                                <li><a href="{{ site_url('/services/'.$item->slug) }}" class="text-gold-600 hover:underline">{{ $item->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>

    <section class="hl-section hl-section--muted">
        <div class="hl-container">
            <x-cbr-home-loan.disclaimer />
        </div>
    </section>
@endsection
