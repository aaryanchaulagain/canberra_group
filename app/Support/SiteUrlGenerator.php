<?php

namespace App\Support;

use App\Enums\SiteKey;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class SiteUrlGenerator
{
    public function __construct(
        protected SiteManager $sites,
    ) {}

    public function route(
        string $name,
        array $parameters = [],
        bool $absolute = true,
        SiteKey|string|null $site = null,
    ): string {
        $routeName = $this->normalizeRouteName($name, $site);

        if ($this->isGlobalRoute($routeName)) {
            return route($routeName, $parameters, $absolute);
        }

        if ($this->sites->usesDomainRouting()) {
            if ($this->sites->usesLocalPathLinks()) {
                $pathRouteName = $this->pathVariantRouteName($routeName);

                if (Route::has($pathRouteName)) {
                    $relative = route($pathRouteName, $parameters, false);

                    return $absolute ? url($relative) : $relative;
                }
            }

            if ($absolute) {
                return $this->absoluteRouteOnSiteHost($routeName, $parameters);
            }
        }

        return route($routeName, $parameters, $absolute);
    }

    public function url(
        string $path = '/',
        SiteKey|string|null $site = null,
        bool $absolute = true,
    ): string {
        if ($site === null && $path !== '/' && ! str_starts_with($path, '/')) {
            $resolved = $this->sites->resolveSiteIdentifier($path);

            if ($resolved !== null) {
                return $this->url('/', $resolved, $absolute);
            }
        }

        $siteKey = $this->resolveSiteKey($site);
        $path = '/'.ltrim($path, '/');

        if ($this->sites->usesPathRouting()) {
            return $this->pathModeUrl($siteKey, $path, $absolute);
        }

        if ($this->sites->usesLocalPathLinks() && $siteKey !== SiteKey::MainSite) {
            return $this->pathModeUrl($siteKey, $path, $absolute);
        }

        $host = $this->sites->hostFor($siteKey);

        if ($host === null) {
            return $this->pathModeUrl($siteKey, $path, $absolute);
        }

        $built = $this->sites->absoluteUrl($host, $path);

        return $absolute ? $built : Str::after($built, '://');
    }

    /**
     * Convert cbr-advisory.home → cbr-advisory.path.home for local dual path routes.
     */
    public function pathVariantRouteName(string $routeName): string
    {
        $parts = explode('.', $routeName, 2);

        if (count($parts) === 2 && SiteKey::tryFrom($parts[0]) !== null) {
            if (str_starts_with($parts[1], 'path.')) {
                return $routeName;
            }

            return $parts[0].'.path.'.$parts[1];
        }

        return $routeName;
    }

    protected function pathModeUrl(SiteKey $site, string $path, bool $absolute): string
    {
        $prefix = $site->config()['path_prefix'] ?? '';

        if ($prefix !== '') {
            $prefixed = '/'.$prefix;

            if ($path === '/' || $path === $prefixed || str_starts_with($path, $prefixed.'/')) {
                $path = $path === '/' ? $prefixed : $path;
            } else {
                $path = $prefixed.($path === '/' ? '' : $path);
            }
        }

        // IMPORTANT: url() third arg is $secure, NOT $absolute.
        $generated = url($path);

        if ($absolute) {
            return $generated;
        }

        $parts = parse_url($generated);

        return ($parts['path'] ?? '/').(isset($parts['query']) ? '?'.$parts['query'] : '');
    }

    protected function absoluteRouteOnSiteHost(string $routeName, array $parameters): string
    {
        $relative = route($routeName, $parameters, false);
        $siteKey = $this->sites->siteKeyFromRouteName($routeName);

        if ($siteKey === null) {
            return url($relative);
        }

        $relative = $this->stripPathPrefixForDomainHost($siteKey, $relative);

        $host = $this->sites->hostFor($siteKey);

        if ($host === null) {
            return url($relative);
        }

        return $this->sites->absoluteUrl($host, $relative);
    }

    protected function stripPathPrefixForDomainHost(SiteKey $site, string $path): string
    {
        $prefix = $site->config()['path_prefix'] ?? '';

        if ($prefix === '') {
            return $path;
        }

        $prefixed = '/'.$prefix;

        if ($path === $prefixed) {
            return '/';
        }

        if (str_starts_with($path, $prefixed.'/')) {
            return substr($path, strlen($prefixed));
        }

        return $path;
    }

    protected function normalizeRouteName(string $name, SiteKey|string|null $site): string
    {
        if ($this->isGlobalRoute($name)) {
            return $name;
        }

        $prefix = explode('.', $name, 2)[0];

        if (SiteKey::tryFrom($prefix) !== null) {
            return $name;
        }

        $siteKey = $this->resolveSiteKey($site);

        return "{$siteKey->value}.{$name}";
    }

    protected function resolveSiteKey(SiteKey|string|null $site): SiteKey
    {
        if ($site instanceof SiteKey) {
            return $site;
        }

        if (is_string($site) && $site !== '') {
            $resolved = $this->sites->resolveSiteIdentifier($site);

            if ($resolved !== null) {
                return $resolved;
            }

            return SiteKey::from($site);
        }

        return $this->sites->currentOrFail();
    }

    protected function isGlobalRoute(string $name): bool
    {
        return str_starts_with($name, 'auth.');
    }
}
