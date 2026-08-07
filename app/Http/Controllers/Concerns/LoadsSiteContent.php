<?php

namespace App\Http\Controllers\Concerns;

use App\Enums\SiteKey;
use App\Models\Article;
use App\Models\Company;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\SiteManager;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

trait LoadsSiteContent
{
    /**
     * @return Collection<int, Service>
     */
    protected function publishedServices(?SiteKey $site = null, ?int $limit = null): Collection
    {
        $siteKey = $this->resolveSiteKey($site);

        $query = Service::query()
            ->forSite($siteKey)
            ->published()
            ->orderBy('display_order');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * @return Collection<int, Article>
     */
    protected function publishedArticles(?SiteKey $site = null, ?int $limit = null): Collection
    {
        $siteKey = $this->resolveSiteKey($site);

        $query = Article::query()
            ->forSite($siteKey)
            ->live()
            ->orderByDesc('published_at');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * @return Collection<int, Testimonial>
     */
    protected function publishedTestimonials(?SiteKey $site = null, ?int $limit = null): Collection
    {
        $siteKey = $this->resolveSiteKey($site);

        $query = Testimonial::query()
            ->forSite($siteKey)
            ->published()
            ->orderBy('display_order')
            ->orderByDesc('created_at');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * @return Collection<int, Faq>
     */
    protected function publishedFaqs(?SiteKey $site = null, ?int $limit = null): Collection
    {
        $siteKey = $this->resolveSiteKey($site);

        $query = Faq::query()
            ->forSite($siteKey)
            ->published()
            ->orderBy('display_order');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * @return Collection<int, TeamMember>
     */
    protected function publishedTeamMembers(?SiteKey $site = null, ?int $limit = null): Collection
    {
        $siteKey = $this->resolveSiteKey($site);

        $query = TeamMember::query()
            ->forSite($siteKey)
            ->published()
            ->orderBy('display_order');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * @return Collection<int, Company>
     */
    protected function publishedCompanies(?SiteKey $site = null, ?int $limit = null): Collection
    {
        $siteKey = $this->resolveSiteKey($site);

        $query = Company::query()
            ->forSite($siteKey)
            ->published()
            ->orderBy('display_order');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * @return SupportCollection<int, string>
     */
    protected function publishedArticleCategories(?SiteKey $site = null): SupportCollection
    {
        $siteKey = $this->resolveSiteKey($site);

        return Article::query()
            ->forSite($siteKey)
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
    }

    /**
     * @return Collection<int, Article>
     */
    protected function publishedArticlesFiltered(
        ?SiteKey $site = null,
        ?string $search = null,
        ?string $category = null,
        ?int $limit = null,
    ): Collection {
        $siteKey = $this->resolveSiteKey($site);

        $query = Article::query()
            ->forSite($siteKey)
            ->live()
            ->orderByDesc('published_at');

        if ($search !== null && $search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($category !== null && $category !== '') {
            $query->where('category', $category);
        }

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * @return SupportCollection<string, string|null>
     */
    protected function siteSettings(?SiteKey $site = null): SupportCollection
    {
        $siteKey = $this->resolveSiteKey($site);

        return Setting::query()
            ->where('site_key', $siteKey->value)
            ->pluck('value', 'key');
    }

    protected function resolveSiteKey(?SiteKey $site = null): SiteKey
    {
        return $site ?? app(SiteManager::class)->currentOrFail();
    }
}
