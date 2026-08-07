<?php

namespace App\Http\Controllers\CBRAdvisory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class ServiceController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function index(): View
    {
        return $this->siteView('services', [
            'services' => $this->publishedServices(),
            'faqs' => $this->publishedFaqs(),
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
            'guide' => config('cbr-asset-finance.service_guides.'.$record->slug, []),
            'relatedServices' => $this->relatedServicesFor($record),
        ]);
    }

    /**
     * @return Collection<int, Service>
     */
    protected function relatedServicesFor(Service $service): Collection
    {
        $slugs = config('cbr-asset-finance.related_services.'.$service->slug, []);

        if (! is_array($slugs) || $slugs === []) {
            return $this->publishedServices()
                ->where('id', '!=', $service->id)
                ->take(3)
                ->values();
        }

        $related = $this->publishedServices()
            ->whereIn('slug', $slugs)
            ->keyBy('slug');

        return collect($slugs)
            ->map(fn (string $slug) => $related->get($slug))
            ->filter()
            ->values();
    }
}
