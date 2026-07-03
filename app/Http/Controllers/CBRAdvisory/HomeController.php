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
            'services' => $this->publishedServices(limit: 4),
            'articles' => $this->publishedArticles(limit: 2),
            'testimonials' => $this->publishedTestimonials(limit: 1),
        ]);
    }
}
