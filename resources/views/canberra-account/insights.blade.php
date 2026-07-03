@extends('layouts.canberra-account')

@section('meta_title', 'Insights & Articles | Canberra Accountants')
@section('meta_description', 'Expert insights on taxation, accounting, SMSF and business advisory from Canberra Accountants.')
@section('canonical', site_url('/insights'))

@section('content')
    <section class="bg-navy-950 py-20 text-center">
        <h1 class="font-serif text-4xl text-white">Insights &amp; Articles</h1>
        <p class="mt-4 text-slate-300 max-w-xl mx-auto">Expert advice on tax, accounting and business strategy.</p>
    </section>

    <section class="py-12 max-w-7xl mx-auto px-4">
        <form method="GET" class="flex flex-wrap gap-4 mb-12">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search insights..." class="flex-1 min-w-[200px] rounded-lg border-slate-300">
            <select name="category" class="rounded-lg border-slate-300">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ ucwords(str_replace('-', ' ', $category)) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-6 py-2 bg-navy-900 text-white rounded-lg hover:bg-navy-800">Search</button>
        </form>

        <div class="grid md:grid-cols-3 gap-8">
            @forelse ($articles as $article)
                <x-canberra-account.insight-card :article="$article" />
            @empty
                <p class="col-span-full text-center text-slate-600">No insights published yet.</p>
            @endforelse
        </div>
    </section>
@endsection
