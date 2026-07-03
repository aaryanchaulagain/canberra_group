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
        foreach ($this->sites->activeSites() as $key => $site) {
            $this->registerSite($key, $site);
        }
    }

    /**
     * @param  array<string, mixed>  $site
     */
    protected function registerSite(string $key, array $site): void
    {
        $routesFile = $site['routes_file'] ?? "{$key}.php";
        $file = base_path('routes/'.$routesFile);

        if (! file_exists($file)) {
            return;
        }

        $siteKey = SiteKey::from($key);

        if ($this->sites->usesDomainRouting()) {
            if ($siteKey === SiteKey::MainSite && $this->sites->servesMainSiteOnAnyHost()) {
                $this->registerDomainGroup($this->makeSiteGroup($key), $siteKey, $file);

                foreach (['127.0.0.1', 'localhost'] as $localHost) {
                    $this->makeSiteGroup($key)->domain($localHost)->group($file);
                }

                return;
            }

            if ($siteKey !== SiteKey::MainSite && $this->sites->servesMainSiteOnAnyHost()) {
                $this->registerPathGroup($this->makeSiteGroup($key), $site, $file);
                $this->registerDomainGroup($this->makeSiteGroup($key), $siteKey, $file);

                return;
            }

            $this->registerDomainGroup($this->makeSiteGroup($key), $siteKey, $file);
        } else {
            $this->registerPathGroup($this->makeSiteGroup($key), $site, $file);
        }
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
     * @param  \Illuminate\Routing\RouteRegistrar  $group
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
     * @param  \Illuminate\Routing\RouteRegistrar  $group
     * @param  array<string, mixed>  $site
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
