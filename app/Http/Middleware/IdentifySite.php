<?php

namespace App\Http\Middleware;

use App\Support\SiteManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifySite
{
    public function __construct(
        protected SiteManager $sites,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('admin', 'admin/*', 'sitemap.xml', 'robots.txt')) {
            return $next($request);
        }

        $site = $this->sites->resolveFromRequest($request);

        if ($site !== \App\Enums\SiteKey::MainSite && ! $this->sites->isActive($site)) {
            abort(404);
        }

        $this->sites->setCurrent($site);

        return $next($request);
    }
}
