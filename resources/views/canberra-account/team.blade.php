@extends('layouts.canberra-account')

@section('meta_title', 'Our Team | Canberra Accountants')
@section('meta_description', 'Meet the experienced accountants and advisors at Canberra Accountants.')
@section('canonical', site_url('/team'))

@section('content')
    <section class="bg-navy-950 py-20 text-center">
        <h1 class="font-serif text-4xl text-white">Our Team</h1>
        <p class="mt-4 text-slate-300">Experienced professionals dedicated to your financial success.</p>
    </section>

    <section class="py-20 max-w-7xl mx-auto px-4 grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($teamMembers as $member)
            <x-canberra-account.team-card :member="$member" />
        @empty
            <p class="col-span-full text-center text-slate-600">Team members will appear here once published.</p>
        @endforelse
    </section>
@endsection
