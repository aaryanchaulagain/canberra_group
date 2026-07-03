@extends('layouts.canberra-account')

@section('meta_title', $company->name.' | Our Companies | Canberra Accountants')
@section('meta_description', $company->description ?: 'Learn more about '.$company->name.' at Canberra Accountants.')
@section('canonical', site_url('/companies/'.$company->slug))

@section('content')
    <section class="bg-navy-950 py-20 text-center">
        @if ($company->logo)
            <img src="{{ asset($company->logo) }}" alt="{{ $company->name }}" class="h-20 mx-auto object-contain mb-6">
        @endif
        <h1 class="font-serif text-4xl text-white">{{ $company->name }}</h1>
        @if ($company->description)
            <p class="mt-4 text-slate-300 max-w-2xl mx-auto">{{ $company->description }}</p>
        @endif
    </section>

    <section class="py-20 max-w-3xl mx-auto px-4">
        @if ($company->content)
            <div class="prose prose-slate max-w-none leading-relaxed">
                {!! $company->content !!}
            </div>
        @endif

        @if ($company->url)
            <p class="mt-8">
                <a href="{{ $company->url }}" class="text-gold-600 font-semibold hover:text-gold-500" target="_blank" rel="noopener noreferrer">Visit website →</a>
            </p>
        @endif

        <div class="mt-12 border-t border-slate-200 pt-8">
            <a href="{{ site_url('/companies') }}" class="text-gold-600 font-semibold hover:text-gold-500">← Back to companies</a>
        </div>
    </section>
@endsection
