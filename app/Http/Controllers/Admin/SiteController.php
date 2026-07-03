<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesAdminUploads;
use App\Http\Requests\Admin\SiteRequest;
use App\Models\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    use HandlesAdminUploads;

    public function index(Request $request): View
    {
        $sites = $this->applyListFilters(
            Site::query()->orderBy('name'),
            $request,
            ['site_key', 'name']
        )->paginate(15)->withQueryString();

        return view('admin.sites.index', compact('sites'));
    }

    public function create(): View
    {
        return view('admin.sites.create', ['site' => new Site]);
    }

    public function store(SiteRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->publicAssetPath(
                $this->storePublicUpload($request->file('logo'), 'uploads/sites/logos')
            );
        }

        Site::query()->create($data);

        return redirect()->route('admin.sites.index')->with('success', __('Site created successfully.'));
    }

    public function edit(Site $site): View
    {
        return view('admin.sites.edit', ['site' => $site]);
    }

    public function update(SiteRequest $request, Site $site): RedirectResponse
    {
        $data = $request->validated();
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $this->deletePublicUpload($site->logo);
            $data['logo'] = $this->publicAssetPath(
                $this->storePublicUpload($request->file('logo'), 'uploads/sites/logos')
            );
        }

        $site->update($data);

        return redirect()->route('admin.sites.index')->with('success', __('Site updated successfully.'));
    }

    public function destroy(Site $site): RedirectResponse
    {
        $this->deletePublicUpload($site->logo);
        $site->delete();

        return redirect()->route('admin.sites.index')->with('success', __('Site deleted successfully.'));
    }
}
