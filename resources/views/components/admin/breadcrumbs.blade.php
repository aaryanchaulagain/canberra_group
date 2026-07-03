@props([
    'items' => [],
])

@if (count($items))
    <nav class="admin-breadcrumbs" aria-label="{{ __('Breadcrumb') }}">
        <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @foreach ($items as $label => $url)
                <li class="flex items-center gap-2">
                    @if (! $loop->first)
                        <span class="text-slate-300">/</span>
                    @endif
                    @if ($url)
                        <a href="{{ $url }}" class="hover:text-gold-600 transition">{{ $label }}</a>
                    @else
                        <span class="font-medium text-navy-900">{{ $label }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
