@extends('layouts.master')

@section('title', 'Articles')
@section('meta_description', 'Accounting insights, tax tips, and business advice from Canberra Account.')

@section('content')
    <x-ui.page-hero
        title="Articles & Insights"
        description="Practical advice to help you stay informed and make better financial decisions."
        :breadcrumbs="[__('Home') => site_route('home'), __('Articles') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($articles as $article)
                    <x-ui.article-card :article="$article" />
                @empty
                    <p class="col-span-full text-center text-slate-500">{{ __('No articles published yet.') }}</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
