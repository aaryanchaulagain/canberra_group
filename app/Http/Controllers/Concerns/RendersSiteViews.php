<?php

namespace App\Http\Controllers\Concerns;

use App\Support\SiteManager;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

trait RendersSiteViews
{
    protected function siteView(string $view, array $data = []): View
    {
        $site = app(SiteManager::class)->currentOrFail();
        $namespace = $site->viewNamespace();

        return view("{$namespace}.{$view}", $data);
    }

    protected function placeholder(): Response
    {
        return response('', Response::HTTP_NO_CONTENT);
    }
}
