<?php

namespace App\Http\Controllers\CBRAdvisory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use Illuminate\Contracts\View\View;

class WhyChooseUsController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function __invoke(): View
    {
        return $this->siteView('why-choose-us', [
            'whyChoose' => config('cbr-asset-finance.why_choose', []),
            'processSteps' => config('cbr-asset-finance.why_process_steps', config('cbr-asset-finance.process_steps', [])),
            'faqs' => config('cbr-asset-finance.why_choose_faqs', []),
        ]);
    }
}
