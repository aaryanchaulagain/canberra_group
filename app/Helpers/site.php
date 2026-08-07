<?php

use App\Enums\SiteKey;
use App\Support\SiteManager;
use App\Support\SiteUrlGenerator;
use Illuminate\Support\Arr;

if (! function_exists('current_site')) {
    function current_site(): ?SiteKey
    {
        return app(SiteManager::class)->current();
    }
}

if (! function_exists('site_config')) {
    /**
     * @return ($key is null ? array<string, mixed> : mixed)
     */
    function site_config(?string $key = null, SiteKey|string|null $site = null): mixed
    {
        $manager = app(SiteManager::class);

        if ($site === null) {
            $site = $manager->currentOrFail();
        } elseif (is_string($site)) {
            $site = SiteKey::from($site);
        }

        $config = $manager->config($site);

        if ($key === null) {
            return $config;
        }

        return Arr::get($config, $key);
    }
}

if (! function_exists('site_route')) {
    function site_route(
        string $name,
        array $parameters = [],
        bool $absolute = true,
        SiteKey|string|null $site = null,
    ): string {
        return app(SiteUrlGenerator::class)->route($name, $parameters, $absolute, $site);
    }
}

if (! function_exists('site_url')) {
    function site_url(
        string $path = '/',
        SiteKey|string|null $site = null,
        bool $absolute = true,
    ): string {
        return app(SiteUrlGenerator::class)->url($path, $site, $absolute);
    }
}

if (! function_exists('site_asset')) {
    /**
     * Resolve the Vite entry path for a site.
     */
    function site_asset(string $type = 'css', SiteKey|string|null $site = null): string
    {
        if ($site === null) {
            $site = app(SiteManager::class)->currentOrFail();
        } elseif (is_string($site)) {
            $site = SiteKey::from($site);
        }

        $key = $site->assetKey();

        return match ($type) {
            'js' => "resources/js/{$key}/".$site->javascriptEntry(),
            default => "resources/css/{$key}/style.css",
        };
    }
}

if (! function_exists('site_logo_url')) {
    function site_logo_url(SiteKey|string|null $site = null): string
    {
        return asset(site_config('logo', $site));
    }
}

if (! function_exists('site_setting')) {
    function site_setting(string $key, ?string $default = null, SiteKey|string|null $site = null): ?string
    {
        if ($site === null) {
            $site = app(SiteManager::class)->currentOrFail();
        } elseif (is_string($site)) {
            $site = SiteKey::from($site);
        }

        $value = \App\Models\Setting::query()
            ->where('site_key', $site->value)
            ->where('key', $key)
            ->value('value');

        return $value ?? $default;
    }
}

if (! function_exists('subsites')) {
    /**
     * @return array<string, array<string, mixed>>
     */
    function subsites(): array
    {
        return app(SiteManager::class)->subsites();
    }
}

if (! function_exists('owner_notification_emails')) {
    /**
     * Trusted owner notification recipients for a site.
     * Never accepts a client-supplied recipient email.
     *
     * @return array<int, string>
     */
    function owner_notification_emails(SiteKey|string|null $site = null): array
    {
        return app(\App\Support\SiteOwnerMailResolver::class)->recipientsFor($site);
    }
}

if (! function_exists('insight_category_label')) {
    function insight_category_label(?string $category): ?string
    {
        if ($category === null || $category === '') {
            return null;
        }

        return match ($category) {
            'tax-insights' => 'Tax tips',
            'business-advice' => 'Business advice',
            'smsf' => 'SMSF',
            'guides' => 'Asset Finance Guide',
            'structures' => 'Finance Structures',
            'equipment' => 'Equipment Finance',
            'vehicles' => 'Vehicle Finance',
            'trucks' => 'Truck Finance',
            'machinery' => 'Machinery Finance',
            'business' => 'Business Growth',
            'insights' => 'Business Insights',
            default => ucwords(str_replace('-', ' ', $category)),
        };
    }
}

if (! function_exists('public_upload_url')) {
    function public_upload_url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $normalized = str_starts_with($path, 'storage/') ? $path : 'storage/'.$path;

        return asset($normalized);
    }
}
