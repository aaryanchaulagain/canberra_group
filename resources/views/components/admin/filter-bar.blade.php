@props([
    'siteOptions' => [],
    'statusOptions' => [],
    'showStatus' => true,
    'scopedToSite' => isset($adminSiteSlug),
])

<form method="GET" class="admin-card mb-6 flex flex-wrap items-end gap-4">
    @if (count($siteOptions) && ! $scopedToSite)
        <div class="min-w-[160px] flex-1">
            <label for="site_key" class="form-label">{{ __('Website') }}</label>
            <select name="site_key" id="site_key" class="form-select">
                <option value="">{{ __('All Websites') }}</option>
                @foreach ($siteOptions as $key => $label)
                    <option value="{{ $key }}" @selected(request('site_key') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    @endif

    @if ($showStatus && count($statusOptions))
        <div class="min-w-[160px] flex-1">
            <label for="status" class="form-label">{{ __('Status') }}</label>
            <select name="status" id="status" class="form-select">
                <option value="">{{ __('All statuses') }}</option>
                @foreach ($statusOptions as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ ucfirst(str_replace('_', ' ', $status->value)) }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <div class="min-w-[200px] flex-1">
        <label for="search" class="form-label">{{ __('Search') }}</label>
        <input type="search" name="search" id="search" value="{{ request('search') }}" class="form-input" placeholder="{{ __('Search...') }}">
    </div>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-navy">{{ __('Filter') }}</button>
        <a href="{{ url()->current() }}" class="btn btn-outline">{{ __('Reset') }}</a>
    </div>
</form>
