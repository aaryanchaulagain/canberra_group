<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AdminSiteRegistry
{
  /**
   * @return array<string, string>
   */
  public function slugToSiteKeyMap(): array
  {
    return config('admin.site_slugs', []);
  }

  /**
   * @return array<string, string>
   */
  public function siteKeyToSlugMap(): array
  {
    return array_flip($this->slugToSiteKeyMap());
  }

  public function siteKeyFromSlug(string $slug): string
  {
    $siteKey = $this->slugToSiteKeyMap()[$slug] ?? null;

    if ($siteKey === null) {
      throw new NotFoundHttpException('Admin site not found.');
    }

    return $siteKey;
  }

  public function slugFromSiteKey(string $siteKey): string
  {
    return $this->siteKeyToSlugMap()[$siteKey]
      ?? throw new NotFoundHttpException('Admin site slug not found.');
  }

  public function defaultSiteSlug(): string
  {
    return (string) config('admin.default_site_slug', 'canberra-account');
  }

  /**
   * @return Collection<int, array{slug: string, site_key: string, name: string, modules: array<int, string>}>
   */
  public function sites(): Collection
  {
    $siteNames = collect(config('sites.sites', []))
      ->mapWithKeys(fn (array $site, string $key) => [$key => $site['name'] ?? $key]);

    return collect($this->slugToSiteKeyMap())
      ->map(function (string $siteKey, string $slug) use ($siteNames): array {
        return [
          'slug' => $slug,
          'site_key' => $siteKey,
          'name' => (string) $siteNames->get($siteKey, $siteKey),
          'modules' => $this->modulesForSiteKey($siteKey),
        ];
      })
      ->values();
  }

  /**
   * @return array<int, string>
   */
  public function modulesForSiteKey(string $siteKey): array
  {
    return config("admin.site_modules.{$siteKey}", []);
  }

  public function siteHasModule(string $siteKey, string $module): bool
  {
    return in_array($module, $this->modulesForSiteKey($siteKey), true);
  }

  public function siteSlugHasModule(string $siteSlug, string $module): bool
  {
    return $this->siteHasModule($this->siteKeyFromSlug($siteSlug), $module);
  }

  /**
   * @return array{label: string, icon: string, parameter: string}
   */
  public function moduleConfig(string $module): array
  {
    $config = config("admin.modules.{$module}");

    if (! is_array($config)) {
      throw new NotFoundHttpException('Admin module not found.');
    }

    return $config;
  }

  public function moduleLabel(string $module, ?string $siteKey = null): string
  {
    $siteKey ??= request()->attributes->get('admin_site_key');

    if (is_string($siteKey) && $siteKey !== '') {
      $override = config("admin.module_label_overrides.{$siteKey}.{$module}");
      if (is_string($override) && $override !== '') {
        return $override;
      }
    }

    return (string) ($this->moduleConfig($module)['label'] ?? ucfirst($module));
  }

  public function moduleParameter(string $module): string
  {
    return (string) ($this->moduleConfig($module)['parameter'] ?? $module);
  }

  public function siteName(string $siteSlug): string
  {
    $siteKey = $this->siteKeyFromSlug($siteSlug);

    return (string) (config("sites.sites.{$siteKey}.name") ?? $siteKey);
  }

  public function moduleRouteName(string $module, string $action): string
  {
    return "admin.site.{$module}.{$action}";
  }

  public function moduleUrl(string $siteSlug, string $module, string $action = 'index', array $parameters = []): string
  {
    if (! $this->siteSlugHasModule($siteSlug, $module)) {
      $fallbackModule = $this->modulesForSiteKey($this->siteKeyFromSlug($siteSlug))[0] ?? null;

      if ($fallbackModule === null) {
        return route('admin.dashboard');
      }

      $module = $fallbackModule;
      $action = $module === 'about' ? 'edit' : 'index';
      $parameters = [];
    }

    if ($module === 'overview') {
      return route('admin.site.overview', array_merge(['siteSlug' => $siteSlug], $parameters));
    }

    if ($module === 'about' && in_array($action, ['index', 'edit'], true)) {
      return route('admin.site.about.edit', array_merge(['siteSlug' => $siteSlug], $parameters));
    }

    return route(
      $this->moduleRouteName($module, $action),
      array_merge(['siteSlug' => $siteSlug], $parameters),
    );
  }

  public function currentModuleFromRoute(?string $routeName = null): ?string
  {
    $routeName ??= request()->route()?->getName();

    if ($routeName === null || ! str_starts_with($routeName, 'admin.site.')) {
      return null;
    }

    $parts = explode('.', $routeName);

    return $parts[2] ?? null;
  }
}
