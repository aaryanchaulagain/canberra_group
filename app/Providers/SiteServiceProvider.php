<?php

namespace App\Providers;

use App\Support\SiteManager;
use App\Support\SiteUrlGenerator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class SiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SiteManager::class);
        $this->app->singleton(SiteUrlGenerator::class);
    }

    public function boot(): void
    {
        $this->app->booted(function (): void {
            $sites = $this->app->make(SiteManager::class);

            if ($sites->current() === null) {
                return;
            }

            $site = $sites->currentOrFail();

            View::share('currentSite', $site);
            View::share('siteConfig', $sites->config($site));
        });
    }
}
