<?php

namespace App\Http\Controllers\CBRAdvisory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use App\Http\Controllers\Concerns\StoresContactSubmission;
use App\Http\Requests\AssetFinanceQuoteRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    use LoadsSiteContent, RendersSiteViews, StoresContactSubmission;

    public function create(Request $request): View
    {
        $guides = config('cbr-asset-finance.service_guides', []);
        $serviceSlug = (string) $request->query('service', '');
        $guide = is_array($guides[$serviceSlug] ?? null) ? $guides[$serviceSlug] : [];

        $financeType = (string) ($request->query('finance_type')
            ?: $this->titleForSlug($serviceSlug)
            ?: '');

        $assetType = (string) ($request->query('asset_type')
            ?: ($guide['quote_asset_type'] ?? ''));

        $allowedAssetTypes = config('cbr-asset-finance.quote_asset_types', []);
        if ($assetType !== '' && ! in_array($assetType, $allowedAssetTypes, true)) {
            $assetType = '';
        }

        return $this->siteView('quote', [
            'settings' => $this->siteSettings(),
            'assetTypes' => $allowedAssetTypes,
            'selectedServiceSlug' => $serviceSlug,
            'selectedFinanceType' => $financeType,
            'selectedAssetType' => $assetType,
        ]);
    }

    public function store(AssetFinanceQuoteRequest $request): RedirectResponse
    {
        return $this->storeContact($request, 'quote');
    }

    protected function titleForSlug(string $slug): string
    {
        if ($slug === '') {
            return '';
        }

        foreach (config('cbr-asset-finance.nav_service_groups', []) as $group) {
            foreach ($group['items'] ?? [] as $item) {
                if (($item['slug'] ?? '') === $slug) {
                    return (string) ($item['title'] ?? '');
                }
            }
        }

        return '';
    }
}
