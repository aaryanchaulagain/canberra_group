<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use ManagesAdminSiteContent;

    public function index(Request $request): View
    {
        $services = $this->applyAdminListFilters(
            Service::query()->orderBy('display_order'),
            $request,
            ['title', 'slug']
        )->paginate(15)->withQueryString();

        return view('admin.services.index', $this->adminViewData([
            'services' => $services,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function create(): View
    {
        return view('admin.services.create', $this->adminViewData([
            'service' => new Service(['site_key' => $this->adminSiteKey()]),
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        Service::query()->create($request->validated());

        return $this->redirectToAdminModule('services', __('Service created successfully.'));
    }

    public function edit(string $siteSlug, Service $service): View
    {
        $this->ensureBelongsToAdminSite($service);

        return view('admin.services.edit', $this->adminViewData([
            'service' => $service,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function update(ServiceRequest $request, string $siteSlug, Service $service): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($service);
        $service->update($request->validated());

        return $this->redirectToAdminModule('services', __('Service updated successfully.'));
    }

    public function destroy(string $siteSlug, Service $service): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($service);
        $service->delete();

        return $this->redirectToAdminModule('services', __('Service deleted successfully.'));
    }
}
