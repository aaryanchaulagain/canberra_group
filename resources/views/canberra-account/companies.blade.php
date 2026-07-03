@extends('layouts.canberra-account')

@section('meta_title', 'Our Companies | Canberra Accountants')
@section('meta_description', 'Explore the Canberra Accountants group of companies and affiliated professional services.')
@section('canonical', site_url('/companies'))

@section('content')
    <section class="bg-navy-950 py-20 text-center">
        <h1 class="font-serif text-4xl text-white">Our Companies</h1>
    </section>

    <section class="py-20 max-w-7xl mx-auto px-4 grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($companies as $company)
            <x-canberra-account.company-card :company="$company" />
        @empty
            <p class="col-span-full text-center text-slate-600">Companies will appear here once published.</p>
        @endforelse
    </section>
@endsection
