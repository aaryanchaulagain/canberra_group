@props(['company', 'variant' => 'grid'])

@if ($variant === 'home')
    <a href="{{ site_url('/companies/'.$company->slug) }}" class="bg-white p-6 rounded-xl shadow-sm text-center hover:shadow-md transition">
        @if ($company->logo)
            <img src="{{ asset($company->logo) }}" alt="{{ $company->name }}" class="h-16 mx-auto object-contain">
        @else
            <div class="h-16 flex items-center justify-center font-serif text-xl text-navy-800">{{ $company->name }}</div>
        @endif
        @if ($company->description)
            <p class="mt-4 text-sm text-slate-600 line-clamp-2">{{ $company->description }}</p>
        @endif
    </a>
@else
    <a href="{{ site_url('/companies/'.$company->slug) }}" class="bg-white p-8 rounded-xl shadow-sm border hover:shadow-md transition text-center">
        @if ($company->logo)
            <img src="{{ asset($company->logo) }}" alt="{{ $company->name }}" class="h-20 mx-auto object-contain">
        @endif
        <h2 class="mt-4 font-semibold text-navy-900">{{ $company->name }}</h2>
        @if ($company->description)
            <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $company->description }}</p>
        @endif
    </a>
@endif
