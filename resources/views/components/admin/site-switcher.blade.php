@props([
    'module' => null,
])

@if (isset($adminSiteSlug, $adminSites) && $module)
    <div class="min-w-[220px]">
        <label for="admin-site-switcher" class="sr-only">{{ __('Switch site') }}</label>
        <select
            id="admin-site-switcher"
            class="form-select text-sm"
            onchange="if (this.value) window.location.href = this.value"
        >
            @foreach ($adminSites as $site)
                @php
                    $targetUrl = app(\App\Support\AdminSiteRegistry::class)->moduleUrl($site['slug'], $module);
                @endphp
                @if (in_array($module, $site['modules'], true))
                    <option value="{{ $targetUrl }}" @selected($adminSiteSlug === $site['slug'])>
                        {{ $site['name'] }}
                    </option>
                @endif
            @endforeach
        </select>
    </div>
@endif
