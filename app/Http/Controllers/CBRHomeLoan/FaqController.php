<?php

namespace App\Http\Controllers\CBRHomeLoan;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use Illuminate\Contracts\View\View;

class FaqController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function __invoke(): View
    {
        return $this->siteView('faqs', [
            'faqs' => $this->publishedFaqs(),
        ]);
    }
}
