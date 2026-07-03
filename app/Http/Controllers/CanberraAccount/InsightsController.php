<?php

namespace App\Http\Controllers\CanberraAccount;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class InsightsController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function index(Request $request): View
    {
        return $this->siteView('insights', [
            'articles' => $this->publishedArticlesFiltered(
                search: $request->string('q')->toString() ?: null,
                category: $request->string('category')->toString() ?: null,
            ),
            'categories' => $this->publishedArticleCategories(),
        ]);
    }

    public function show(string $article): View
    {
        $record = Article::query()
            ->forSite(current_site())
            ->published()
            ->where('slug', $article)
            ->firstOrFail();

        return $this->siteView('insight-details', [
            'article' => $record,
        ]);
    }
}
