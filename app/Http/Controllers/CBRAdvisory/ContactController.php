<?php

namespace App\Http\Controllers\CBRAdvisory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use App\Http\Controllers\Concerns\StoresContactSubmission;
use App\Http\Requests\AssetFinanceContactRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    use LoadsSiteContent, RendersSiteViews, StoresContactSubmission;

    public function create(): View
    {
        return $this->siteView('contact', [
            'settings' => $this->siteSettings(),
            'faqs' => config('cbr-asset-finance.contact_faqs', []),
            'helpTopics' => config('cbr-asset-finance.contact_help_topics', []),
            'assetTypes' => config('cbr-asset-finance.contact_asset_types', []),
        ]);
    }

    public function store(AssetFinanceContactRequest $request): RedirectResponse
    {
        return $this->storeContact($request);
    }
}
