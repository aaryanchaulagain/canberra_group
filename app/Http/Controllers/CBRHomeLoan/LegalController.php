<?php

namespace App\Http\Controllers\CBRHomeLoan;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\RendersSiteViews;
use Illuminate\Contracts\View\View;

class LegalController extends Controller
{
    use RendersSiteViews;

    public function privacyPolicy(): View
    {
        return $this->render('privacy-policy', 'Privacy Policy');
    }

    public function terms(): View
    {
        return $this->render('terms', 'Terms of Use');
    }

    public function creditGuide(): View
    {
        return $this->render('credit-guide', 'Credit Guide');
    }

    public function complaints(): View
    {
        return $this->render('complaints', 'Complaints');
    }

    protected function render(string $slug, string $title): View
    {
        return $this->siteView('legal.'.$slug, [
            'pageTitle' => $title,
        ]);
    }
}
