<?php

namespace App\Http\Controllers\CBRHomeLoan;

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
            'services' => $this->publishedServices(),
            'testimonials' => $this->publishedTestimonials(limit: 3),
            'faqs' => $this->publishedFaqs(limit: 4),
        ]);
    }
}
