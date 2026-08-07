<?php

namespace App\Support;

use App\Enums\SiteKey;
use App\Models\Article;
use App\Models\Service;
use Illuminate\Support\Collection;

class SitemapBuilder
{
    public function __construct(
        protected SiteUrlGenerator $urls,
    ) {}

    /**
     * @return Collection<int, array{loc: string, lastmod: ?string, changefreq: string, priority: string}>
     */
    public function build(): Collection
    {
        $entries = collect();

        foreach (SiteKey::cases() as $siteKey) {
            $entries = $entries->merge($this->staticPages($siteKey));
            $entries = $entries->merge($this->servicePages($siteKey));
            $entries = $entries->merge($this->articlePages($siteKey));
        }

        return $entries;
    }

    /**
     * @return Collection<int, array{loc: string, lastmod: ?string, changefreq: string, priority: string}>
     */
    protected function staticPages(SiteKey $siteKey): Collection
    {
        $routes = match ($siteKey) {
            SiteKey::MainSite => [
                ['route' => 'home', 'priority' => '1.0', 'changefreq' => 'weekly'],
                ['route' => 'contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ],
            SiteKey::CanberraAccount => [
                ['route' => 'home', 'priority' => '1.0', 'changefreq' => 'weekly'],
                ['route' => 'about', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['route' => 'services', 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['route' => 'articles.index', 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['route' => 'contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ],
            SiteKey::CbrHomeLoan => [
                ['route' => 'home', 'priority' => '1.0', 'changefreq' => 'weekly'],
                ['route' => 'about', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['route' => 'services', 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['route' => 'calculators', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['route' => 'blogs', 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['route' => 'faqs', 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['route' => 'contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ],
            SiteKey::CbrAdvisory => [
                ['route' => 'home', 'priority' => '1.0', 'changefreq' => 'weekly'],
                ['route' => 'about', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['route' => 'services', 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['route' => 'industries', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['route' => 'why-choose-us', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['route' => 'resources', 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['route' => 'contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['route' => 'quote', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ],
        };

        return collect($routes)->map(fn (array $item): array => [
            'loc' => $this->urls->route($item['route'], [], true, $siteKey),
            'lastmod' => null,
            'changefreq' => $item['changefreq'],
            'priority' => $item['priority'],
        ]);
    }

    /**
     * @return Collection<int, array{loc: string, lastmod: ?string, changefreq: string, priority: string}>
     */
    protected function servicePages(SiteKey $siteKey): Collection
    {
        if (! in_array($siteKey, [SiteKey::CanberraAccount, SiteKey::CbrHomeLoan, SiteKey::CbrAdvisory], true)) {
            return collect();
        }

        return Service::query()
            ->forSite($siteKey)
            ->published()
            ->orderBy('display_order')
            ->get()
            ->map(function (Service $service) use ($siteKey): array {
                $route = match ($siteKey) {
                    SiteKey::CbrHomeLoan, SiteKey::CbrAdvisory => $this->urls->route('services.show', ['service' => $service->slug], true, $siteKey),
                    default => $this->urls->route('services', [], true, $siteKey).'#'.$service->slug,
                };

                return [
                    'loc' => $route,
                    'lastmod' => $service->updated_at?->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.7',
                ];
            });
    }

    /**
     * @return Collection<int, array{loc: string, lastmod: ?string, changefreq: string, priority: string}>
     */
    protected function articlePages(SiteKey $siteKey): Collection
    {
        $routeName = match ($siteKey) {
            SiteKey::CanberraAccount => 'articles.show',
            SiteKey::CbrAdvisory => 'resources.show',
            SiteKey::CbrHomeLoan => 'blogs.show',
            default => null,
        };

        if ($routeName === null) {
            return collect();
        }

        return Article::query()
            ->forSite($siteKey)
            ->published()
            ->orderByDesc('published_at')
            ->get()
            ->map(fn (Article $article): array => [
                'loc' => $this->urls->route($routeName, ['article' => $article->slug], true, $siteKey),
                'lastmod' => ($article->updated_at ?? $article->published_at)?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ]);
    }
}
