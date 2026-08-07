<?php

namespace App\Support;

use App\Enums\SiteKey;
use Illuminate\Support\Facades\Route;

class SiteRouteRegistrar
{
    public function __construct(
        protected SiteManager $sites,
    ) {}

    public function register(): void
    {
        $sites = $this->sites->activeSites();

        // Register domain-bound subsites before the main site catch-all so
        // subdomain hosts are not claimed by unbound main-site routes.
        $ordered = collect($sites)
            ->sortBy(fn (array $site, string $key): int => $key === SiteKey::MainSite->value ? 1 : 0);

        foreach ($ordered as $key => $site) {
            $this->registerSite($key, $site);
        }
    }

    /**
     * @param  array<string, mixed> $site
     */
    protected function registerSite(string $key, array $site): void
    {
        $routesFile = $site['routes_file'] ?? "{$key}.php";
        $file = base_path('routes/'.$routesFile);

        if (! file_exists($file)) {
            return;
        }

        $siteKey = SiteKey::from($key);
        $localDualAccess = $this->sites->servesMainSiteOnAnyHost();

        if ($this->sites->usesDomainRouting()) {
            if ($siteKey === SiteKey::MainSite && $localDualAccess) {
                // One unbound registration: works on canberragroup.test, 127.0.0.1,
                // and localhost, and stays serializable for route:cache / optimize.
                $this->makeSiteGroup($key)->group($file);

                return;
            }

            if ($siteKey !== SiteKey::MainSite && $localDualAccess) {
                // Path variants use unique names ({site}.path.*) so route:cache
                // can include both path and domain registrations without collisions.
                $this->registerPathGroup($this->makePathSiteGroup($key), $site, $file);
                $this->registerDomainGroup($this->makeSiteGroup($key), $siteKey, $file);

                return;
            }

            $this->registerDomainGroup($this->makeSiteGroup($key), $siteKey, $file);

            return;
        }

        $this->registerPathGroup($this->makeSiteGroup($key), $site, $file);
    }

    /**
     * @return \Illuminate\Routing\RouteRegistrar
     */
    protected function makeSiteGroup(string $key)
    {
        return Route::middleware(['web', 'site:'.$key])
            ->name($key.'.');
    }

    /**
     * Local dual-access path routes (cache-safe unique names).
     *
     * @return \Illuminate\Routing\RouteRegistrar
     */
    protected function makePathSiteGroup(string $key)
    {
        return Route::middleware(['web', 'site:'.$key])
            ->name($key.'.path.');
    }

    /**
     * @param  \Illuminate\Routing\RouteRegistrar $group
     */
    protected function registerDomainGroup($group, SiteKey $siteKey, string $file): void
    {
        $host = $this->sites->hostFor($siteKey);

        if ($host === null) {
            return;
        }

        $group->domain($host)->group($file);
    }

    /**
     * @param  \Illuminate\Routing\RouteRegistrar $group
     * @param  array<string, mixed> $site
     */
    protected function registerPathGroup($group, array $site, string $file): void
    {
        $prefix = $site['path_prefix'] ?? '';

        if ($prefix !== '') {
            $group->prefix($prefix);
        }

        $group->group($file);
    }
}
