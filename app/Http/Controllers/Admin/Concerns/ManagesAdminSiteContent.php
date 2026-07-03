<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Enums\ContentStatus;
use App\Enums\ContactStatus;
use App\Support\AdminSiteRegistry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait ManagesAdminSiteContent
{
  protected function adminSiteSlug(): string
  {
    return (string) request()->route('siteSlug');
  }

  protected function adminSiteKey(): string
  {
    return admin_site_key($this->adminSiteSlug());
  }

  protected function adminModule(): ?string
  {
    return app(AdminSiteRegistry::class)->currentModuleFromRoute();
  }

  protected function scopedSiteQuery(Builder $query): Builder
  {
    return $query->where($query->getModel()->getTable().'.site_key', $this->adminSiteKey());
  }

  protected function ensureBelongsToAdminSite(Model $model): void
  {
    admin_belongs_to_site($model, $this->adminSiteSlug());
  }

  /**
   * @param  array<int, string>  $searchColumns
   */
  protected function applyAdminListFilters(Builder $query, Request $request, array $searchColumns = ['title']): Builder
  {
    $query = $this->scopedSiteQuery($query);

    if ($request->filled('status')) {
      $query->where('status', $request->string('status')->toString());
    }

    if ($request->filled('search')) {
      $search = $request->string('search')->toString();

      $query->where(function (Builder $builder) use ($searchColumns, $search): void {
        foreach ($searchColumns as $column) {
          $builder->orWhere($column, 'like', "%{$search}%");
        }
      });
    }

    return $query;
  }

  /**
   * @return array<string, mixed>
   */
  protected function adminViewData(array $extra = []): array
  {
    $module = $this->adminModule();

    return array_merge([
      'adminSiteSlug' => $this->adminSiteSlug(),
      'adminSiteKey' => $this->adminSiteKey(),
      'adminSiteName' => admin_site_name($this->adminSiteSlug()),
      'adminModule' => $module,
      'adminModuleLabel' => $module ? admin_module_label($module) : null,
      'adminSites' => app(AdminSiteRegistry::class)->sites(),
    ], $extra);
  }

  protected function redirectToAdminModule(string $module, string $message, string $action = 'index'): RedirectResponse
  {
    return redirect()
      ->to(admin_route($module, $action, [], $this->adminSiteSlug()))
      ->with('success', $message);
  }

  /**
   * @return array<int, \App\Enums\ContentStatus|\App\Enums\ContactStatus>
   */
  protected function statusOptionsForModule(?string $module = null): array
  {
    $module ??= $this->adminModule();

    return $module === 'contacts'
      ? ContactStatus::cases()
      : ContentStatus::cases();
  }
}
