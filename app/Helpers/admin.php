<?php

use App\Support\AdminSiteRegistry;
use Illuminate\Database\Eloquent\Model;

if (! function_exists('admin_route')) {
  function admin_route(string $module, string $action = 'index', array $parameters = [], ?string $siteSlug = null): string
  {
    $siteSlug ??= request()->route('siteSlug') ?? app(AdminSiteRegistry::class)->defaultSiteSlug();

    return app(AdminSiteRegistry::class)->moduleUrl($siteSlug, $module, $action, $parameters);
  }
}

if (! function_exists('admin_site_key')) {
  function admin_site_key(?string $siteSlug = null): string
  {
    $siteSlug ??= request()->route('siteSlug') ?? app(AdminSiteRegistry::class)->defaultSiteSlug();

    return app(AdminSiteRegistry::class)->siteKeyFromSlug($siteSlug);
  }
}

if (! function_exists('admin_site_name')) {
  function admin_site_name(?string $siteSlug = null): string
  {
    $siteSlug ??= request()->route('siteSlug') ?? app(AdminSiteRegistry::class)->defaultSiteSlug();

    return app(AdminSiteRegistry::class)->siteName($siteSlug);
  }
}

if (! function_exists('admin_module_label')) {
  function admin_module_label(?string $module = null): string
  {
    $module ??= app(AdminSiteRegistry::class)->currentModuleFromRoute();

    return $module ? app(AdminSiteRegistry::class)->moduleLabel($module) : '';
  }
}

if (! function_exists('admin_belongs_to_site')) {
  function admin_belongs_to_site(Model $model, ?string $siteSlug = null): void
  {
    $siteKey = admin_site_key($siteSlug);

    if (($model->site_key ?? null) !== $siteKey) {
      abort(404);
    }
  }
}

if (! function_exists('admin_slug_for_site_key')) {
  function admin_slug_for_site_key(string $siteKey): ?string
  {
    $slug = array_search($siteKey, config('admin.site_slugs', []), true);

    return is_string($slug) ? $slug : null;
  }
}

if (! function_exists('enquiry_reference')) {
  function enquiry_reference(int|string $id): string
  {
    return '#'.str_pad((string) $id, 5, '0', STR_PAD_LEFT);
  }
}
