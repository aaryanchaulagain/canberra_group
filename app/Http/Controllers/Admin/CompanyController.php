<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesAdminSiteContent;
use App\Http\Controllers\Concerns\HandlesAdminUploads;
use App\Http\Requests\Admin\CompanyRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyController extends Controller
{
    use HandlesAdminUploads, ManagesAdminSiteContent;

    public function index(Request $request): View
    {
        $companies = $this->applyAdminListFilters(
            Company::query()->orderBy('display_order'),
            $request,
            ['name', 'slug']
        )->paginate(15)->withQueryString();

        return view('admin.companies.index', $this->adminViewData([
            'companies' => $companies,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function create(): View
    {
        return view('admin.companies.create', $this->adminViewData([
            'company' => new Company(['site_key' => $this->adminSiteKey()]),
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function store(CompanyRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->publicAssetPath(
                $this->storePublicUpload($request->file('logo'), 'uploads/companies')
            );
        }

        Company::query()->create($data);

        return $this->redirectToAdminModule('companies', __('Company created successfully.'));
    }

    public function edit(string $siteSlug, Company $company): View
    {
        $this->ensureBelongsToAdminSite($company);

        return view('admin.companies.edit', $this->adminViewData([
            'company' => $company,
            'statusOptions' => $this->statusOptionsForModule(),
        ]));
    }

    public function update(CompanyRequest $request, string $siteSlug, Company $company): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($company);

        $data = $request->validated();
        unset($data['logo']);

        if ($request->hasFile('logo')) {
            $this->deletePublicUpload($company->logo);
            $data['logo'] = $this->publicAssetPath(
                $this->storePublicUpload($request->file('logo'), 'uploads/companies')
            );
        }

        $company->update($data);

        return $this->redirectToAdminModule('companies', __('Company updated successfully.'));
    }

    public function destroy(string $siteSlug, Company $company): RedirectResponse
    {
        $this->ensureBelongsToAdminSite($company);
        $this->deletePublicUpload($company->logo);
        $company->delete();

        return $this->redirectToAdminModule('companies', __('Company deleted successfully.'));
    }
}
