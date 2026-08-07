<?php

namespace App\Http\Controllers\CBRAdvisory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function __invoke(): View
    {
        return $this->siteView('home', [
            'services' => $this->publishedServices(limit: 12),
            'articles' => $this->publishedArticles(limit: 3),
            'faqs' => $this->publishedFaqs(limit: 6),
            'testimonials' => $this->publishedTestimonials()
                ->sortBy([
                    fn ($item) => $item->is_featured ? 0 : 1,
                    fn ($item) => $item->display_order ?? 0,
                ])
                ->take(3)
                ->values(),
            'featuredSolutions' => config('cbr-asset-finance.featured_solutions', []),
            'trustStrip' => config('cbr-asset-finance.trust_strip', []),
            'assetCategories' => config('cbr-asset-finance.asset_categories', []),
            'industries' => config('cbr-asset-finance.industries', []),
            'processSteps' => config('cbr-asset-finance.process_steps', []),
            'financeStructures' => config('cbr-asset-finance.finance_structures', []),
            'whyChoose' => config('cbr-asset-finance.why_choose', []),
        ]);
    }
}
