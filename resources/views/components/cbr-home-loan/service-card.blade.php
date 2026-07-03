@props(['service'])

<a href="{{ site_url('/services/'.$service->slug) }}" class="hl-card group block h-full">
    <div class="hl-card__icon">
        <x-ui.icon :name="$service->icon ?? 'home'" class="w-5 h-5" />
    </div>
    <h3 class="hl-card__title group-hover:text-gold-600 transition">{{ $service->title }}</h3>
    <p class="hl-card__text">{{ $service->short_description }}</p>
    <span class="hl-card__link">Learn more &rarr;</span>
</a>
