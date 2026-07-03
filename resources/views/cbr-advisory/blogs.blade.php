@extends('layouts.master')

@section('title', 'Blog')
@section('meta_description', 'Financial planning insights and wealth creation advice from CBR Advisory.')

@section('content')
    <x-ui.page-hero
        title="Blog"
        description="Insights on financial planning, investing, and retirement."
        :breadcrumbs="[__('Home') => site_route('home'), __('Blog') => null]"
    />

    <section class="section-padding bg-white">
        <div class="container-site">
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($articles as $article)
                    <x-ui.article-card :article="$article" route-name="blogs.show" />
                @empty
                    <p class="col-span-full text-center text-slate-500">{{ __('No blog posts yet.') }}</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
