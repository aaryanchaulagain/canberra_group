<div class="admin-card max-w-3xl">
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="site_key" class="form-label">{{ __('Site Key') }}</label>
                <input type="text" name="site_key" id="site_key" value="{{ old('site_key', $site->site_key) }}" class="form-input" required>
            </div>
            <div>
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input type="text" name="name" id="name" value="{{ old('name', $site->name) }}" class="form-input" required>
            </div>
            <div>
                <label for="domain" class="form-label">{{ __('Domain') }}</label>
                <input type="text" name="domain" id="domain" value="{{ old('domain', $site->domain) }}" class="form-input">
            </div>
            <div>
                <label for="subdomain" class="form-label">{{ __('Subdomain') }}</label>
                <input type="text" name="subdomain" id="subdomain" value="{{ old('subdomain', $site->subdomain) }}" class="form-input">
            </div>
            <div>
                <label for="path_prefix" class="form-label">{{ __('Path Prefix') }}</label>
                <input type="text" name="path_prefix" id="path_prefix" value="{{ old('path_prefix', $site->path_prefix) }}" class="form-input">
            </div>
            <div>
                <label for="theme_color" class="form-label">{{ __('Theme Color') }}</label>
                <input type="text" name="theme_color" id="theme_color" value="{{ old('theme_color', $site->theme_color) }}" class="form-input">
            </div>
            <div>
                <label for="status" class="form-label">{{ __('Status') }}</label>
                <select name="status" id="status" class="form-select" required>
                    @foreach ($statusOptions as $status)
                        <option value="{{ $status->value }}" @selected(old('status', $site->status?->value) === $status->value)>{{ ucfirst($status->value) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="logo" class="form-label">{{ __('Logo') }}</label>
                <input type="file" name="logo" id="logo" accept="image/*" class="form-input">
                @if ($site->logo)
                    <p class="mt-2 text-xs text-slate-500">{{ __('Current:') }} {{ $site->logo }}</p>
                @endif
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
            <a href="{{ route('admin.sites.index') }}" class="btn btn-outline">{{ __('Cancel') }}</a>
        </div>
    </form>
</div>
