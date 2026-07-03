@extends('layouts.canberra-account')

@section('meta_title', 'Tax & Business Articles | Canberra Accountants')
@section('meta_description', 'Simple tax tips, accounting advice and business guides from Canberra Accountants. Easy-to-read articles for Australian businesses and individuals.')
@section('canonical', site_url('/insights'))

@section('content')
    <section class="bg-navy-950 py-20 text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="font-serif text-4xl text-white">Insights</h1>
            <p class="mt-4 text-slate-300 max-w-xl mx-auto">Helpful tax and business articles — written in plain English.</p>
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="ca-insight-search mb-8">
                <form method="GET" class="flex flex-col sm:flex-row gap-3">
                    <label for="insight-search" class="sr-only">Search articles</label>
                    <input
                        type="search"
                        id="insight-search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search by topic or keyword..."
                        class="form-input flex-1"
                    >
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <button type="submit" class="btn btn-navy shrink-0">Search</button>
                </form>
            </div>

            @if ($categories->isNotEmpty())
                <nav aria-label="Article topics" class="flex flex-wrap gap-2 mb-10">
                    <a
                        href="{{ site_url('/insights') }}"
                        class="ca-insight-pill {{ ! request('category') ? 'is-active' : '' }}"
                    >All topics</a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ site_url('/insights?category='.$category.(request('q') ? '&q='.urlencode(request('q')) : '')) }}"
                            class="ca-insight-pill {{ request('category') === $category ? 'is-active' : '' }}"
                        >{{ insight_category_label($category) }}</a>
                    @endforeach
                </nav>
            @endif

            @if (request('q') || request('category'))
                <p class="mb-8 text-sm text-slate-600">
                    {{ $articles->count() }} {{ Str::plural('article', $articles->count()) }} found.
                    <a href="{{ site_url('/insights') }}" class="ml-2 font-medium text-gold-600 hover:text-gold-500">Clear filters</a>
                </p>
            @endif

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($articles as $article)
                    <x-canberra-account.insight-card :article="$article" />
                @empty
                    <div class="col-span-full rounded-2xl border border-slate-200 bg-white px-6 py-14 text-center">
                        <p class="text-slate-600">No articles match your search yet.</p>
                        <a href="{{ site_url('/insights') }}" class="mt-4 inline-block text-sm font-medium text-gold-600 hover:text-gold-500">View all articles</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
