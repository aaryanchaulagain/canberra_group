@props([
    'title',
    'description' => null,
    'breadcrumbs' => [],
])

<section class="bg-surface-50 border-b border-surface-200">
    <div class="container-site py-12 md:py-16">
        @if (count($breadcrumbs))
            <nav class="mb-4 text-sm text-slate-500" aria-label="{{ __('Breadcrumb') }}">
                <ol class="flex flex-wrap items-center gap-2">
                    @foreach ($breadcrumbs as $label => $url)
                        @if ($url)
                            <li><a href="{{ $url }}" class="hover:text-gold-600">{{ $label }}</a></li>
                            @if (! $loop->last)<li aria-hidden="true">/</li>@endif
                        @else
                            <li class="text-navy-900" aria-current="page">{{ $label }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif
        <h1 class="text-3xl font-semibold text-navy-900 md:text-4xl lg:text-5xl">{{ $title }}</h1>
        @if ($description)
            <p class="mt-4 max-w-3xl text-lg text-slate-600">{{ $description }}</p>
        @endif
    </div>
</section>
