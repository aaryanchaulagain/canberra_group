<?php

namespace App\Http\Controllers\MainSite;

use App\Enums\SiteKey;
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
            'services' => $this->publishedServices(limit: 4),
            'testimonials' => $this->publishedTestimonials(SiteKey::MainSite, 3),
        ]);
    }
}
