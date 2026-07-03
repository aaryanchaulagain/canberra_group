@extends('layouts.master')

@section('title', 'Business Resources')
@section('meta_description', 'Practical business advisory resources on cash flow, management reporting, tax planning, structure and growth strategy.')
@section('canonical', site_url('/resources'))

@section('content')
    <x-ui.page-hero
        title="Business Resources"
        description="Simple, practical articles to help business owners understand their numbers and make better decisions."
        :breadcrumbs="[__('Home') => site_route('home'), __('Resources') => null]"
    />

    <section class="section-padding bg-surface-50">
        <div class="container-site">
            <form method="GET" class="mb-10 grid gap-3 rounded-2xl border border-surface-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_220px_auto]">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search resources..." class="form-input">
                <select name="category" class="form-select">
                    <option value="">All topics</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ insight_category_label($category) ?? ucwords(str_replace('-', ' ', $category)) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Search</button>
            </form>

            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($articles as $article)
                    <x-ui.article-card :article="$article" route-name="resources.show" />
                @empty
                    <div class="card-premium col-span-full text-center text-slate-500">No resources match your search yet.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
