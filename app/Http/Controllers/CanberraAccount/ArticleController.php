<?php

namespace App\Http\Controllers\CanberraAccount;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use App\Models\Article;
use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function index(): View
    {
        return $this->siteView('articles', [
            'articles' => $this->publishedArticles(),
        ]);
    }

    public function show(string $article): View
    {
        $record = Article::query()
            ->forSite(current_site())
            ->published()
            ->where('slug', $article)
            ->firstOrFail();

        return $this->siteView('article-details', [
            'article' => $record,
        ]);
    }
}
