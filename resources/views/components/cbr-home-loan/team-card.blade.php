@props(['member'])

<article class="hl-card text-center h-full">
    @if ($member->image)
        <img src="{{ public_upload_url($member->image) }}" alt="{{ $member->name }}" class="w-24 h-24 rounded-full object-cover mx-auto mb-4 ring-4 ring-gold-500/20" loading="lazy">
    @else
        <div class="w-24 h-24 rounded-full bg-navy-900 text-white flex items-center justify-center mx-auto mb-4 text-xl font-semibold">
            {{ collect(explode(' ', $member->name))->map(fn ($w) => substr($w, 0, 1))->take(2)->join('') }}
        </div>
    @endif
    <h3 class="font-serif text-lg font-semibold text-navy-900">{{ $member->name }}</h3>
    @if ($member->position)
        <p class="text-sm text-gold-600 mt-1">{{ $member->position }}</p>
    @endif
    @if ($member->bio)
        <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ Str::limit($member->bio, 120) }}</p>
    @endif
</article>
