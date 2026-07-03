@extends('layouts.cbr-home-loan')

@section('meta_title', 'Blogs & Resources | CBR Home Loan')
@section('meta_description', 'Home loan tips, market updates and buyer guides from CBR Home Loan.')
@section('canonical', site_url('/blogs'))

@section('content')
    <section class="hl-page-hero">
        <div class="hl-container">
            <h1>Blogs & Resources</h1>
            <p>Practical insights for home buyers, investors and refinancers.</p>
        </div>
    </section>

    <section class="hl-section">
        <div class="hl-container">
            <form method="GET" class="flex flex-wrap gap-4 mb-10">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search articles..." class="hl-input flex-1 min-w-[200px]">
                <select name="category" class="hl-input w-auto">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ ucwords(str_replace('-', ' ', $category)) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="hl-btn hl-btn--primary">Search</button>
            </form>

            <div class="grid md:grid-cols-3 gap-6">
                @forelse ($articles as $article)
                    <x-cbr-home-loan.insight-card :article="$article" />
                @empty
                    <p class="col-span-full text-center text-slate-500">No articles published yet.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
