<?php

namespace App\Http\Middleware;

use App\Support\AdminSiteRegistry;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class EnsureAdminSite
{
  public function __construct(
    private readonly AdminSiteRegistry $registry,
  ) {}

  public function handle(Request $request, Closure $next): Response
  {
    $siteSlug = $request->route('siteSlug');

    if (! is_string($siteSlug) || $siteSlug === '') {
      throw new NotFoundHttpException('Admin site not specified.');
    }

    $siteKey = $this->registry->siteKeyFromSlug($siteSlug);
    $module = $this->registry->currentModuleFromRoute($request->route()?->getName());

    if ($module !== null && ! $this->registry->siteHasModule($siteKey, $module)) {
      throw new NotFoundHttpException('This module is not available for the selected site.');
    }

    $request->attributes->set('admin_site_slug', $siteSlug);
    $request->attributes->set('admin_site_key', $siteKey);
    $request->attributes->set('admin_module', $module);

    view()->share('adminSiteSlug', $siteSlug);
    view()->share('adminSiteKey', $siteKey);
    view()->share('adminSiteName', $this->registry->siteName($siteSlug));
    view()->share('adminModule', $module);
    view()->share('adminModuleLabel', $module ? $this->registry->moduleLabel($module, $siteKey) : null);
    view()->share('adminSites', $this->registry->sites());

    return $next($request);
  }
}
