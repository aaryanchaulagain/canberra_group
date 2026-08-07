<?php

namespace App\Http\Controllers\CBRAdvisory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use Illuminate\Contracts\View\View;

class IndustriesController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function __invoke(): View
    {
        return $this->siteView('industries', [
            'industries' => config('cbr-asset-finance.industries', []),
            'services' => $this->publishedServices(limit: 6),
        ]);
    }
}
