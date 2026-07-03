<?php

namespace App\Http\Requests\Admin;

use App\Support\AdminSiteRegistry;
use Illuminate\Foundation\Http\FormRequest;

abstract class AdminSiteFormRequest extends FormRequest
{
  protected function prepareForValidation(): void
  {
    $siteSlug = $this->route('siteSlug');

    if (! is_string($siteSlug) || $siteSlug === '') {
      return;
    }

    $this->merge([
      'site_key' => app(AdminSiteRegistry::class)->siteKeyFromSlug($siteSlug),
    ]);
  }
}
