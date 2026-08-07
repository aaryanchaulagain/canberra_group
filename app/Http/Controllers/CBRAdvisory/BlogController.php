<?php

namespace App\Http\Controllers\CBRAdvisory;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Concerns\LoadsSiteContent;
use App\Http\Controllers\Concerns\RendersSiteViews;
use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class BlogController extends Controller
{
    use LoadsSiteContent, RendersSiteViews;

    public function index(Request $request): View
    {
        $category = $request->string('category')->toString() ?: null;

        $articles = $this->publishedArticlesFiltered(
            search: $request->string('q')->toString() ?: null,
            category: $category,
        );

        $featured = $articles->firstWhere('is_featured', true)
            ?? $articles->firstWhere('slug', 'what-is-asset-finance')
            ?? $articles->first();

        $latest = $featured
            ? $articles->where('id', '!=', $featured->id)->values()
            : $articles;

        return $this->siteView('blogs', [
            'articles' => $articles,
            'featured' => $featured,
            'latest' => $latest,
            'categories' => $this->publishedArticleCategories(),
            'resourceNav' => config('cbr-asset-finance.resource_nav', []),
            'resourceTopics' => config('cbr-asset-finance.resource_topics', []),
            'activeCategory' => $category ?? '',
        ]);
    }

    public function show(string $article): View
    {
        $record = Article::query()
            ->forSite(current_site())
            ->live()
            ->where('slug', $article)
            ->firstOrFail();

        return $this->siteView('blog-details', [
            'article' => $record,
            'relatedArticles' => $this->relatedArticlesFor($record),
            'relatedServices' => $this->relatedServicesForArticle($record),
            'readingMinutes' => $this->estimateReadingMinutes($record->content ?? ''),
        ]);
    }

    /**
     * @return Collection<int, Article>
     */
    protected function relatedArticlesFor(Article $article): Collection
    {
        $related = Article::query()
            ->forSite(current_site())
            ->live()
            ->where('id', '!=', $article->id)
            ->when($article->category, fn ($query) => $query->where('category', $article->category))
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        if ($related->count() >= 3) {
            return $related;
        }

        $extra = Article::query()
            ->forSite(current_site())
            ->live()
            ->where('id', '!=', $article->id)
            ->whereNotIn('id', $related->pluck('id'))
            ->orderByDesc('published_at')
            ->limit(3 - $related->count())
            ->get();

        return $related->concat($extra)->values();
    }

    /**
     * @return Collection<int, \App\Models\Service>
     */
    protected function relatedServicesForArticle(Article $article): Collection
    {
        $slugs = config('cbr-asset-finance.article_related_services.'.($article->category ?? ''), []);

        if (! is_array($slugs) || $slugs === []) {
            $slugs = ['vehicle-finance', 'equipment-finance', 'machinery-finance'];
        }

        $services = $this->publishedServices()->keyBy('slug');

        return collect($slugs)
            ->map(fn (string $slug) => $services->get($slug))
            ->filter()
            ->values();
    }

    protected function estimateReadingMinutes(string $html): int
    {
        $words = str_word_count(strip_tags($html));

        return max(1, (int) ceil($words / 200));
    }
}
