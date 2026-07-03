@props(['member', 'variant' => 'card'])

@if ($variant === 'home')
    <a href="{{ site_url('/team/'.$member->slug) }}" class="text-center group">
        @if ($member->image)
            <img src="{{ asset($member->image) }}" alt="{{ $member->name }}" class="w-32 h-32 rounded-full mx-auto object-cover ring-2 ring-gold-500/30" loading="lazy">
        @else
            <div class="w-32 h-32 rounded-full mx-auto bg-navy-800 flex items-center justify-center text-2xl font-serif">{{ $member->initials() }}</div>
        @endif
        <h3 class="mt-4 font-semibold group-hover:text-gold-400">{{ $member->name }}</h3>
        @if ($member->position)
            <p class="text-sm text-slate-400">{{ $member->position }}</p>
        @endif
    </a>
@else
    <a href="{{ site_url('/team/'.$member->slug) }}" class="block bg-white rounded-xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-md transition group">
        @if ($member->image)
            <img src="{{ asset($member->image) }}" alt="{{ $member->name }}" class="w-full h-64 object-cover object-top" loading="lazy">
        @else
            <div class="w-full h-64 bg-navy-100 flex items-center justify-center font-serif text-4xl text-navy-700">{{ $member->initials() }}</div>
        @endif
        <div class="p-6">
            <h3 class="font-semibold text-navy-900 group-hover:text-gold-600">{{ $member->name }}</h3>
            @if ($member->position)
                <p class="text-sm text-gold-600">{{ $member->position }}</p>
            @endif
        </div>
    </a>
@endif
