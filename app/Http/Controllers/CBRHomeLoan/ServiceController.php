<?php

namespace App\Http\Controllers\CBRHomeLoan;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use App\Models\Service;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function index(): View
    {
        return $this->siteView('services', [
            'services' => $this->publishedServices(),
            'faqs' => $this->publishedFaqs(limit: 4),
        ]);
    }

    public function show(string $service): View
    {
        $record = Service::query()
            ->forSite(current_site())
            ->published()
            ->where('slug', $service)
            ->firstOrFail();

        return $this->siteView('service-details', [
            'service' => $record,
            'related' => $this->publishedServices()->where('id', '!=', $record->id)->take(3),
        ]);
    }
}
