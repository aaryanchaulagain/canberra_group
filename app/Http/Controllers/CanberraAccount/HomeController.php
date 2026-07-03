<?php

namespace App\Http\Controllers\CanberraAccount;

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
            'teamMembers' => $this->publishedTeamMembers(limit: 4),
            'companies' => $this->publishedCompanies(limit: 3),
            'articles' => $this->publishedArticles(limit: 3),
        ]);
    }
}
