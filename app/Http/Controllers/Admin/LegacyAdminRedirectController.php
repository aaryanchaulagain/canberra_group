<?php

namespace App\Http\Controllers\Admin;

use App\Support\AdminSiteRegistry;
use Illuminate\Http\RedirectResponse;

class LegacyAdminRedirectController extends Controller
{
  public function __construct(
    private readonly AdminSiteRegistry $registry,
  ) {}

  public function pages(): RedirectResponse
  {
    return $this->redirect('pages');
  }

  public function services(): RedirectResponse
  {
    return $this->redirect('services');
  }

  public function team(): RedirectResponse
  {
    return $this->redirect('team');
  }

  public function insights(): RedirectResponse
  {
    return $this->redirect('insights');
  }

  public function companies(): RedirectResponse
  {
    return $this->redirect('companies', 'canberra-group');
  }

  public function testimonials(): RedirectResponse
  {
    return $this->redirect('testimonials');
  }

  public function faqs(): RedirectResponse
  {
    return $this->redirect('faqs');
  }

  public function contacts(): RedirectResponse
  {
    return $this->redirect('contacts', 'canberra-group');
  }

  public function settings(): RedirectResponse
  {
    return redirect()->route('admin.dashboard');
  }

  private function redirect(string $module, ?string $preferredSlug = null): RedirectResponse
  {
    $slug = $preferredSlug ?? $this->registry->defaultSiteSlug();

    if (! $this->registry->siteSlugHasModule($slug, $module)) {
      $slug = $this->registry->defaultSiteSlug();
    }

    return redirect()->to($this->registry->moduleUrl($slug, $module));
  }
}
