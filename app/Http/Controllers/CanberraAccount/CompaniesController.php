<?php

namespace App\Http\Controllers\CanberraAccount;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use App\Models\Company;
use Illuminate\Contracts\View\View;

class CompaniesController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function index(): View
    {
        return $this->siteView('companies', [
            'companies' => $this->publishedCompanies(),
        ]);
    }

    public function show(string $company): View
    {
        $record = Company::query()
            ->forSite(current_site())
            ->published()
            ->where('slug', $company)
            ->firstOrFail();

        return $this->siteView('company-details', [
            'company' => $record,
        ]);
    }
}
